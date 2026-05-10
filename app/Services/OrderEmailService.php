<?php

namespace App\Services;

use App\Mail\OrderConfirmationMail;
use App\Mail\PaymentSuccessMail;
use App\Mail\ShippingNotificationMail;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Lunar\Models\Order;

/**
 * Centralises all order-related email dispatching.
 *
 * The service maps order statuses to the corresponding Mailable class,
 * resolves the customer email from the order addresses, and queues
 * the message. It acts as the single source of truth so that every
 * entry-point (observer, admin action, artisan command) sends the
 * same email for a given status transition.
 */
class OrderEmailService
{
    /**
     * Maps order statuses to the Mailable class that should be sent
     * when an order transitions into that status.
     *
     * @var array<string, class-string<Mailable>>
     */
    private array $statusMailableMap = [
        'payment-received' => PaymentSuccessMail::class,
        'dispatched' => ShippingNotificationMail::class,
    ];

    /**
     * Statuses that should NOT trigger any email.
     *
     * @var array<int, string>
     */
    private array $silentStatuses = [
        'awaiting-payment',
    ];

    /**
     * Handle a status change on an order and dispatch the appropriate email.
     *
     * @param  Order   $order      The order whose status changed.
     * @param  string  $newStatus  The status the order transitioned into.
     */
    public function handleStatusChange(Order $order, string $newStatus): void
    {
        if (in_array($newStatus, $this->silentStatuses, true)) {
            return;
        }

        $mailable = $this->buildMailable($order, $newStatus);

        if (! $mailable) {
            return;
        }

        $email = $this->resolveRecipientEmail($order);

        if (! $email) {
            Log::warning('OrderEmailService: No recipient email found for order.', [
                'order_id' => $order->id,
                'status' => $newStatus,
            ]);

            return;
        }

        Mail::to($email)
            ->locale($this->resolveLocale($order))
            ->queue($mailable);
    }

    /**
     * Send the order confirmation email right after checkout.
     *
     * @param  Order  $order  The newly created order.
     */
    public function sendOrderConfirmation(Order $order): void
    {
        $email = $this->resolveRecipientEmail($order);

        if (! $email) {
            Log::warning('OrderEmailService: No recipient email for order confirmation.', [
                'order_id' => $order->id,
            ]);

            return;
        }

        Mail::to($email)
            ->locale($this->resolveLocale($order))
            ->queue(new OrderConfirmationMail($order));
    }

    /**
     * Resolve the locale to render the email in.
     *
     * Prefers the locale captured on the order at checkout time, falling
     * back to the application's configured fallback locale. This ensures
     * queued mail is always rendered in the customer's language, even when
     * the job runs outside of any HTTP request context.
     *
     * @param  Order  $order  The order being emailed about.
     * @return string The locale code to use (e.g. 'cs', 'en', 'pl').
     */
    private function resolveLocale(Order $order): string
    {
        return $order->locale
            ?: config('app.fallback_locale', 'en');
    }

    /**
     * Resolve the customer email address from the order's billing
     * or shipping address.
     *
     * @param  Order  $order  The order to extract the email from.
     * @return string|null The email address, or null if none found.
     */
    public function resolveRecipientEmail(Order $order): ?string
    {
        return $order->billingAddress?->contact_email
            ?? $order->shippingAddress?->contact_email;
    }

    /**
     * Build the Mailable instance for the given status, or null when the
     * status has no dedicated mailable.
     *
     * @param  Order   $order   The order model.
     * @param  string  $status  The new order status.
     */
    private function buildMailable(Order $order, string $status): ?Mailable
    {
        $mailableClass = $this->statusMailableMap[$status] ?? null;

        if (! $mailableClass) {
            return null;
        }

        return new $mailableClass($order);
    }
}
