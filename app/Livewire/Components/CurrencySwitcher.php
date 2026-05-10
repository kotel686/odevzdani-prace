<?php

namespace App\Livewire\Components;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Livewire\Component;
use Lunar\Exceptions\MissingCurrencyPriceException;
use Lunar\Facades\CartSession;
use Lunar\Facades\Discounts;
use Lunar\Models\Cart;
use Lunar\Models\Currency;

/**
 * Component for switching the active currency in the storefront.
 * Synchronizes the selected currency with the active cart so that
 * prices, checkout totals, and Stripe payment intents all use the
 * correct currency.
 */
class CurrencySwitcher extends Component
{
    /**
     * The currently selected currency code.
     */
    public string $currentCurrencyCode;

    /**
     * Initialize the component and set the default or session currency.
     */
    public function mount(): void
    {
        $this->currentCurrencyCode = Session::get(
            'currency_code',
            Currency::getDefault()?->code ?? 'USD'
        );
    }

    /**
     * Switch the active currency, synchronize the cart, and refresh the page.
     *
     * When the currency changes the cart's currency_id must be updated and the
     * cart recalculated so that line prices, shipping, discounts, taxes, and any
     * subsequent Stripe PaymentIntent are created in the new currency.
     *
     * @param  string  $code  The ISO currency code to switch to.
     */
    public function switchCurrency(string $code): void
    {
        $currency = Currency::where('code', $code)->first();

        if (! $currency) {
            return;
        }

        Session::put('currency_code', $currency->code);
        $this->currentCurrencyCode = $currency->code;

        // Bind the new currency into the container so any downstream
        // service (pricing, shipping modifier, …) picks it up immediately.
        app()->instance('activeStorefrontCurrency', $currency);

        $this->syncCartCurrency($currency);

        $this->redirect(request()->header('Referer', '/'));
    }

    /**
     * Update the cart's currency and recalculate totals.
     *
     * @param  Currency  $currency  The new currency model.
     */
    private function syncCartCurrency(Currency $currency): void
    {
        try {
            $cart = CartSession::current();
        } catch (MissingCurrencyPriceException) {
            $this->revertCartToDefault();

            return;
        }

        if (! $cart) {
            return;
        }

        if ((int) $cart->currency_id === (int) $currency->id) {
            return;
        }

        $previousCurrencyId = $cart->currency_id;

        $cart->update(['currency_id' => $currency->id]);

        try {
            Discounts::resetDiscounts();
            $cart->calculate();
        } catch (MissingCurrencyPriceException) {
            $cart->update(['currency_id' => $previousCurrencyId]);

            $previousCurrency = Currency::find($previousCurrencyId);

            if ($previousCurrency) {
                Session::put('currency_code', $previousCurrency->code);
                $this->currentCurrencyCode = $previousCurrency->code;
                app()->instance('activeStorefrontCurrency', $previousCurrency);
            }

            Notification::make()
                ->title(__('cart.messages.currency_not_available'))
                ->danger()
                ->send();
        }
    }

    /**
     * Recover from a cart stuck with a currency that has missing prices.
     * Loads the cart via Eloquent (bypassing calculate) and reverts to default currency.
     */
    private function revertCartToDefault(): void
    {
        $cartId = Session::get(config('lunar.cart_session.session_key', 'lunar_cart'));

        if (! $cartId) {
            return;
        }

        $cart = Cart::find($cartId);

        if (! $cart) {
            return;
        }

        $default = Currency::getDefault();

        if (! $default) {
            return;
        }

        $cart->update(['currency_id' => $default->id]);

        Session::put('currency_code', $default->code);
        $this->currentCurrencyCode = $default->code;
        app()->instance('activeStorefrontCurrency', $default);

        Notification::make()
            ->title(__('cart.messages.currency_not_available'))
            ->danger()
            ->send();
    }

    /**
     * Render the currency switcher view.
     *
     * @return View
     */
    public function render(): View
    {
        /** @var Collection<int, Currency> $currencies */
        $currencies = Currency::where('enabled', true)->get();

        return view('livewire.components.currency-switcher', [
            'currencies' => $currencies,
        ]);
    }
}
