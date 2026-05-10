<?php

namespace App\Livewire\Components;

use Illuminate\View\View;
use Livewire\Component;
use Lunar\Base\Purchasable;
use Lunar\Facades\CartSession;
use Lunar\Models\ProductVariant;

/**
 * Livewire component for handling adding items to the cart.
 */
class AddToCart extends Component
{
    /**
     * The purchasable model we want to add to the cart.
     */
    public ?Purchasable $purchasable = null;

    /**
     * The quantity to add to the cart.
     * Accepts string as well to prevent strict type errors from empty HTML inputs.
     */
    public int|string $quantity = 1;

    /**
     * Whether to render the compact button-only variant used on product cards.
     */
    public bool $compact = false;

    /**
     * Define the validation rules for the component.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        $min = $this->minQuantity();
        $rule = "required|numeric|min:{$min}|max:10000";

        if ($min > 1) {
            $rule .= "|multiple_of:{$min}";
        }

        return [
            'quantity' => $rule,
        ];
    }

    /**
     * The purchasable ID used to lazily resolve a ProductVariant when the
     * parent view cannot inject the model directly (e.g. product cards).
     */
    public ?int $purchasableId = null;

    /**
     * Ensure the default quantity meets the purchasable's minimum.
     * Resolves the purchasable from $purchasableId if only an ID was given.
     */
    public function mount(): void
    {
        if (! $this->purchasable && $this->purchasableId) {
            $this->purchasable = ProductVariant::find($this->purchasableId);
        }

        $this->quantity = $this->minQuantity();
    }

    /**
     * Resolve the minimum quantity allowed for the current purchasable.
     */
    public function minQuantity(): int
    {
        return max(1, (int) ($this->purchasable->min_quantity ?? 1));
    }

    /**
     * Process the cart addition.
     * Validates input, checks stock availability, and dispatches the event.
     */
    public function addToCart(): void
    {
        $this->validate();

        $validatedQuantity = (int) $this->quantity;

        if ($this->purchasable->stock < $validatedQuantity) {
            $this->addError('quantity', 'The quantity exceeds the available stock.');

            return;
        }

        CartSession::manager()->add($this->purchasable, $validatedQuantity);

        $this->dispatch('add-to-cart');
    }

    /**
     * Increment the quantity by the purchasable's minimum/step.
     */
    public function incrementQuantity(): void
    {
        $this->quantity = (int) $this->quantity + $this->minQuantity();
    }

    /**
     * Decrement the quantity by the purchasable's minimum/step,
     * ensuring it doesn't go below the minimum.
     */
    public function decrementQuantity(): void
    {
        $current = (int) $this->quantity;
        $min = $this->minQuantity();
        $next = $current - $min;

        if ($next >= $min) {
            $this->quantity = $next;
        }
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.components.add-to-cart');
    }
}
