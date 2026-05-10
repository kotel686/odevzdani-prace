<?php

namespace App\Actions\Checkout;

use App\Exceptions\PaymentAuthorizationException;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Lunar\Facades\Payments;
use Lunar\Models\Cart;
use Lunar\Models\Order;

/**
 * Handles the payment authorization and order creation process.
 */
class ProcessCheckoutAction
{
    /**
     * Execute the checkout payment and return the resulting order.
     *
     * @param  Cart  $cart  The current cart instance.
     * @param  string  $paymentType  The payment driver to use (e.g., 'cash-in-hand', 'stripe').
     * @param  array<string, mixed>  $paymentData  The payment intent data.
     * @return Order The completed order.
     *
     * @throws PaymentAuthorizationException When the payment driver rejects the authorization.
     * @throws \Throwable On any underlying driver or persistence failure.
     */
    public function execute(Cart $cart, string $paymentType, array $paymentData = []): Order
    {
        $payment = Payments::driver($paymentType)->cart($cart)->withData($paymentData)->authorize();

        if (! $payment->success) {
            Log::warning('Checkout payment authorization failed.', [
                'cart_id' => $cart->id,
                'payment_type' => $paymentType,
            ]);

            throw new PaymentAuthorizationException('Payment authorization failed.');
        }

        $order = $cart->completedOrder()->first();

        if (! $order) {
            $order = $cart->createOrder();
        }

        if (empty($order->locale)) {
            $order->locale = App::getLocale();

            if ($order->exists) {
                $order->saveQuietly();
            }
        }

        return $order;
    }
}
