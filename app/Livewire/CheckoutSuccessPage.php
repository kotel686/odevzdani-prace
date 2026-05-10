<?php

namespace App\Livewire;

use App\Services\OrderEmailService;
use Illuminate\View\View;
use Livewire\Component;
use Lunar\Facades\CartSession;
use Lunar\Models\Order;

/**
 * Handles the display of the order success and summary page.
 */
class CheckoutSuccessPage extends Component
{
    /**
     * @var Order The completed order instance.
     */
    public Order $order;

    /**
     * Mount the component, load the order, send the confirmation email, and clear the active cart.
     *
     * @param  int|string         $orderId            The ID of the completed order passed via the route.
     * @param  OrderEmailService  $orderEmailService  Service responsible for dispatching order emails.
     */
    public function mount($orderId, OrderEmailService $orderEmailService): void
    {
        $this->order = Order::with(['lines', 'shippingAddress', 'billingAddress'])->findOrFail($orderId);

        $orderEmailService->sendOrderConfirmation($this->order);

        CartSession::forget();
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.checkout-success-page')
            ->layout('layouts.storefront');
    }
}
