<?php

namespace App\Traits;

/**
 * Manages the checkout flow steps and progression.
 */
trait ManagesCheckoutSteps
{
    /** @var int The current checkout step. */
    public int $currentStep = 1;

    /** @var string|null The chosen shipping option identifier. */
    public ?string $chosenShipping = null;

    /** @var array<string, int> The checkout steps mapping. */
    public array $steps = [
        'shipping_address' => 1,
        'shipping_option' => 2,
        'billing_address' => 3,
        'payment' => 4,
    ];

    /**
     * Determine which checkout step the user should currently be on.
     * Checks requirements for each stage sequentially.
     */
    public function determineCheckoutStep(): void
    {
        $shippingAddress = $this->cart->shippingAddress;

        if (! $shippingAddress || ! $shippingAddress->contact_email) {
            $this->currentStep = $this->steps['shipping_address'];

            return;
        }

        if (! $shippingAddress->shipping_option) {
            $this->currentStep = $this->steps['shipping_option'];
            $this->chosenShipping = $this->shippingOptions->first()?->getIdentifier();

            return;
        }

        $this->chosenShipping = $shippingAddress->shipping_option;

        if (! $this->shippingIsBilling) {
            $billingAddress = $this->cart->billingAddress;

            if (! $billingAddress || ! $billingAddress->first_name) {
                $this->currentStep = $this->steps['billing_address'];

                return;
            }
        }

        $this->currentStep = $this->steps['payment'];
    }
}
