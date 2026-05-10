<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

/**
 * Component for displaying the checkout stepper/progress bar.
 */
class CheckoutStepper extends Component
{
    /**
     * @var int The current active checkout step.
     */
    public int $currentStep;

    /**
     * @var array<string, int> Array containing the available step definitions.
     */
    public array $steps;

    /**
     * @var bool Indicates whether the billing address is set to match the shipping address.
     */
    public bool $shippingIsBilling;

    /**
     * Create a new component instance.
     *
     * @param  array<string, int>  $steps
     * @return void
     */
    public function __construct(int $currentStep, array $steps, bool $shippingIsBilling)
    {
        $this->currentStep = $currentStep;
        $this->steps = $steps;
        $this->shippingIsBilling = $shippingIsBilling;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.checkout-stepper');
    }
}
