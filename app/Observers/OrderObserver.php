<?php

namespace App\Observers;

use App\Services\OrderEmailService;
use Lunar\Models\Order;

/**
 * Observes Lunar Order model lifecycle events.
 *
 * When the order's status column changes the observer delegates
 * email dispatching to the OrderEmailService so that the customer
 * is automatically notified about every meaningful status transition.
 */
class OrderObserver
{
    /**
     * Create a new observer instance.
     *
     * @param  OrderEmailService  $orderEmailService  Service responsible for dispatching order emails.
     */
    public function __construct(
        private OrderEmailService $orderEmailService,
    ) {}

    /**
     * Handle the Order "updated" event.
     *
     * Fires an email only when the status column actually changed.
     *
     * @param  Order  $order  The order that was updated.
     */
    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $order->loadMissing(['billingAddress', 'shippingAddress', 'productLines']);

        $this->orderEmailService->handleStatusChange($order, $order->status);
    }
}
