<?php

namespace App\Livewire\Components;

use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;
use Lunar\Exceptions\CartLineIdMismatchException;
use Lunar\Exceptions\Carts\CartException;
use Lunar\Exceptions\MissingCurrencyPriceException;
use Lunar\Facades\CartSession;
use Lunar\Facades\Discounts;

class Cart extends Component
{
    /**
     * The editable cart lines.
     */
    public array $lines = [];

    /**
     * @var bool Whether the cart drawer is visible.
     */
    public bool $linesVisible = false;

    /**
     * @var string The user-entered discount coupon.
     */
    public string $couponCode = '';

    /**
     * @var string Any error relating to the discount coupon.
     */
    public string $couponError = '';

    /**
     * @var string Any success or info message relating to the discount coupon.
     */
    public string $couponMessage = '';

    public function rules(): array
    {
        $rules = [];

        foreach ($this->lines as $index => $line) {
            $min = max(1, (int) ($line['min_quantity'] ?? 1));
            $rule = "required|numeric|min:{$min}|max:10000";

            if ($min > 1) {
                $rule .= "|multiple_of:{$min}";
            }

            $rules["lines.{$index}.quantity"] = $rule;
        }

        if (empty($rules)) {
            $rules['lines.*.quantity'] = 'required|numeric|min:1|max:10000';
        }

        return $rules;
    }

    public function mount(): void
    {
        $this->mapLines();
        $this->couponCode = $this->cart?->coupon_code ?? '';
    }

    /**
     * Get the current cart instance.
     * Returns null if the cart cannot be calculated (e.g. missing currency prices).
     *
     * @return \Lunar\Models\Cart|null
     */
    public function getCartProperty()
    {
        try {
            return CartSession::current();
        } catch (MissingCurrencyPriceException) {
            return null;
        }
    }

    /**
     * Return the cart lines from the cart.
     */
    public function getCartLinesProperty(): Collection
    {
        return $this->cart->lines ?? collect();
    }

    /**
     * Update the cart lines.
     */
    public function updateLines(): void
    {
        $this->validate();

        if (! $this->safeCartOperation(function () {
            CartSession::updateLines(
                collect($this->lines)
            );

            Discounts::resetDiscounts();
            $this->cart?->recalculate();
        })) {
            return;
        }

        $this->mapLines();
        $this->dispatch('cartUpdated');
    }

    /**
     * Automatically update the cart when changing line quantities.
     */
    public function updated(string $property): void
    {
        if (str_starts_with($property, 'lines.')) {
            $this->updateLines();
        }
    }

    /**
     * Apply a discount code to the cart.
     */
    public function applyCoupon(): void
    {
        $this->couponError = '';
        $this->couponMessage = '';

        $cart = $this->cart;

        if (! $cart) {
            return;
        }

        if (empty($this->couponCode)) {
            $this->couponError = __('cart.messages.enter_code');

            return;
        }

        $rateLimitKey = 'apply-coupon:'.(auth()->id() ?: session()->getId());

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $this->couponError = __('cart.messages.too_many_attempts');

            return;
        }

        RateLimiter::hit($rateLimitKey);

        if (! Discounts::validateCoupon($this->couponCode)) {
            $this->couponError = __('cart.messages.invalid_code');

            return;
        }

        $cart->coupon_code = $this->couponCode;
        $cart->save();

        if (! $this->safeCartOperation(function () use ($cart) {
            Discounts::resetDiscounts();
            $cart->recalculate();
        })) {
            return;
        }

        if ($cart->discountTotal?->value === 0) {
            $this->couponMessage = __('cart.messages.conditions_not_met');
        } else {
            RateLimiter::clear($rateLimitKey);
            $this->couponMessage = __('cart.messages.applied');
        }

        $this->mapLines();
        $this->dispatch('cartUpdated');
    }

    /**
     * Remove the currently applied discount code.
     */
    public function removeCoupon(): void
    {
        $cart = $this->cart;

        if ($cart) {
            $cart->coupon_code = null;
            $cart->save();

            if (! $this->safeCartOperation(function () use ($cart) {
                Discounts::resetDiscounts();
                $cart->recalculate();
            })) {
                return;
            }

            $this->couponCode = '';
            $this->couponError = '';
            $this->couponMessage = __('cart.messages.removed');

            $this->mapLines();
            $this->dispatch('cartUpdated');
        }
    }

    /**
     * Remove a cart line by index.
     *
     * @param  mixed  $id  The cart line ID.
     */
    public function removeLine($id): void
    {
        if (! $this->safeCartOperation(function () use ($id) {
            CartSession::remove($id);

            Discounts::resetDiscounts();
            $this->cart?->recalculate();
        })) {
            return;
        }

        $this->mapLines();
        $this->dispatch('cartUpdated');
    }

    /**
     * Map the cart lines from the already-calculated session cart. We do not
     * reload the lines relation here because that replaces Lunar's calculated
     * line instances (which carry subTotal/unitPrice) with raw DB models.
     */
    public function mapLines(): void
    {
        $this->lines = $this->cartLines->map(function ($line) {
            return [
                'id' => $line->id,
                'identifier' => $line->purchasable->getIdentifier(),
                'quantity' => $line->quantity,
                'min_quantity' => max(1, (int) ($line->purchasable->min_quantity ?? 1)),
                'description' => $line->purchasable->getDescription(),
                'thumbnail' => $line->purchasable->getThumbnail()?->getUrl(),
                'option' => $line->purchasable->getOption(),
                'options' => $line->purchasable->getOptions()->implode(' / '),
                'sub_total' => $line->subTotal?->formatted(),
                'unit_price' => $line->unitPrice?->formatted(),
            ];
        })->toArray();
    }

    /**
     * Listen for the event dispatched by the AddToCart component (product
     * page and product card). Refreshes the cart lines and opens the drawer.
     */
    #[On('add-to-cart')]
    public function handleStandaloneCartUpdate(): void
    {
        $this->mapLines();
        $this->linesVisible = true;
    }

    /**
     * Execute a cart operation safely, catching MissingCurrencyPriceException.
     *
     * When a product has no price in the active cart currency, Lunar throws
     * MissingCurrencyPriceException during calculate(). This helper catches
     * it and shows an error notification instead of crashing.
     *
     * @param  callable  $operation  The cart operation to execute.
     * @return bool Whether the operation succeeded.
     */
    private function safeCartOperation(callable $operation): bool
    {
        try {
            $operation();

            return true;
        } catch (MissingCurrencyPriceException) {
            Notification::make()
                ->title(__('cart.messages.currency_not_available'))
                ->danger()
                ->send();

            return false;
        } catch (CartLineIdMismatchException) {
            $this->mapLines();

            Notification::make()
                ->title(__('cart.messages.line_out_of_sync'))
                ->danger()
                ->send();

            return false;
        } catch (CartException $exception) {
            Notification::make()
                ->title($exception->getMessage())
                ->danger()
                ->send();

            return false;
        }
    }

    public function render(): View
    {
        return view('livewire.components.cart');
    }
}
