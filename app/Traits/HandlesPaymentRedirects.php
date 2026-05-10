<?php

namespace App\Traits;

use Illuminate\Http\RedirectResponse;
use Livewire\Attributes\Url;
use Lunar\Facades\Payments;
use Lunar\Models\Cart;

/**
 * Handles incoming payment intents and redirects from payment gateways.
 */
trait HandlesPaymentRedirects
{
    /**
     * @var string The payment type driver we want to use.
     */
    public string $paymentType = 'cash-in-hand';

    /**
     * @var string|null The Stripe/Payment intent ID.
     */
    #[Url]
    public ?string $payment_intent = null;

    /**
     * @var string|null The Stripe/Payment intent client secret.
     */
    #[Url]
    public ?string $payment_intent_client_secret = null;

    /**
     * Check if there is an active payment intent and authorize it.
     *
     * @param  Cart  $cart  The current cart instance.
     * @return RedirectResponse|void
     */
    public function handlePaymentIntentRedirect(Cart $cart)
    {
        if (! $this->payment_intent) {
            return;
        }

        // A payment_intent in the URL means the user is returning from Stripe.
        // The component is freshly mounted here so paymentType has reset to
        // its default ('cash-in-hand'); force it to 'card' so the right
        // driver authorizes the intent and the order moves to payment-received.
        $this->paymentType = 'card';

        $payment = Payments::driver($this->paymentType)->cart($cart)->withData([
            'payment_intent_client_secret' => $this->payment_intent_client_secret,
            'payment_intent' => $this->payment_intent,
        ])->authorize();

        if ($payment->success) {
            $order = $cart->completedOrder()->first();

            if ($order) {
                return redirect()->route('checkout-success.view', ['orderId' => $order->id]);
            }
        }
    }
}
