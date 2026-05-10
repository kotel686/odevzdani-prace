<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmationMail;
use App\Mail\PaymentSuccessMail;
use App\Mail\ShippingNotificationMail;
use App\Services\OrderEmailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Order;
use Lunar\Models\OrderAddress;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests for the OrderEmailService to verify correct email dispatching
 * based on order status transitions.
 */
#[Group('order-emails')]
class OrderEmailServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The service under test.
     */
    private OrderEmailService $service;

    protected function setUp(): void
        {
            parent::setUp();

        Language::factory()->create(['default' => true, 'code' => 'en']);

        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        Mail::fake();

            /** @var Currency $currency */
            Currency::factory()->create([
                'default' => true,
                'code' => 'USD',
                'exchange_rate' => 1,
                'decimal_places' => 2,
            ]);

            $this->service = app(OrderEmailService::class);
        }

    /**
     * Test that transitioning to "payment-received" sends the PaymentSuccessMail.
     */
    public function test_payment_received_status_sends_payment_success_mail(): void
    {
        $order = $this->createOrderWithEmail('customer@example.com');

        $this->service->handleStatusChange($order, 'payment-received');

        Mail::assertQueued(PaymentSuccessMail::class, function (PaymentSuccessMail $mail) use ($order) {
            return $mail->order->id === $order->id;
        });
    }

    /**
     * Test that transitioning to "dispatched" sends the ShippingNotificationMail.
     */
    public function test_dispatched_status_sends_shipping_notification_mail(): void
    {
        $order = $this->createOrderWithEmail('customer@example.com');

        $this->service->handleStatusChange($order, 'dispatched');

        Mail::assertQueued(ShippingNotificationMail::class, function (ShippingNotificationMail $mail) use ($order) {
            return $mail->order->id === $order->id;
        });
    }

    /**
     * Test that statuses without a dedicated mailable do not trigger any email.
     */
    public function test_unmapped_status_does_not_send_email(): void
    {
        $order = $this->createOrderWithEmail('customer@example.com');

        $this->service->handleStatusChange($order, 'payment-offline');

        Mail::assertNothingQueued();
    }

    /**
     * Test that "awaiting-payment" is a silent status and sends no email.
     */
    public function test_awaiting_payment_status_does_not_send_email(): void
    {
        $order = $this->createOrderWithEmail('customer@example.com');

        $this->service->handleStatusChange($order, 'awaiting-payment');

        Mail::assertNothingQueued();
    }

    /**
     * Test that no email is sent when no customer email is found on the order.
     */
    public function test_no_email_sent_when_no_recipient_email(): void
    {
        $order = Order::factory()->create();

        $this->service->handleStatusChange($order, 'payment-received');

        Mail::assertNothingQueued();
    }

    /**
     * Test that sendOrderConfirmation dispatches the OrderConfirmationMail.
     */
    public function test_send_order_confirmation_dispatches_confirmation_mail(): void
    {
        $order = $this->createOrderWithEmail('buyer@example.com');

        $this->service->sendOrderConfirmation($order);

        Mail::assertQueued(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) use ($order) {
            return $mail->order->id === $order->id;
        });
    }

    /**
     * Test that sendOrderConfirmation does not send when no email exists.
     */
    public function test_send_order_confirmation_skips_when_no_email(): void
    {
        $order = Order::factory()->create();

        $this->service->sendOrderConfirmation($order);

        Mail::assertNothingQueued();
    }

    /**
     * Test that the email is sent to the billing address email.
     */
    public function test_email_is_sent_to_billing_address_email(): void
    {
        $order = Order::factory()->create();

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'billing',
            'contact_email' => 'billing@example.com',
        ]);

        $order->load('billingAddress', 'shippingAddress');

        $this->service->handleStatusChange($order, 'payment-received');

        Mail::assertQueued(PaymentSuccessMail::class, function (PaymentSuccessMail $mail) {
            return $mail->hasTo('billing@example.com');
        });
    }

    /**
     * Test that the observer triggers an email when the order status is updated.
     */
    public function test_observer_triggers_email_on_status_change(): void
    {
        $order = $this->createOrderWithEmail('observer-test@example.com');
        $order->status = 'awaiting-payment';
        $order->saveQuietly();

        Mail::fake();

        $order->status = 'payment-received';
        $order->save();

        Mail::assertQueued(PaymentSuccessMail::class);
    }

    /**
     * Test that the observer does not trigger email when non-status fields change.
     */
    public function test_observer_does_not_trigger_email_for_non_status_change(): void
    {
        $order = $this->createOrderWithEmail('observer-test@example.com');
        $order->status = 'payment-received';
        $order->saveQuietly();

        Mail::fake();

        $order->notes = 'Updated internal note';
        $order->save();

        Mail::assertNothingQueued();
    }

    /**
     * Test that the order's stored locale is used when dispatching the mailable.
     */
    public function test_order_locale_is_applied_to_queued_mail(): void
    {
        $order = $this->createOrderWithEmail('cs-customer@example.com');
        $order->locale = 'cs';
        $order->saveQuietly();

        $this->service->handleStatusChange($order, 'payment-received');

        Mail::assertQueued(PaymentSuccessMail::class, function (PaymentSuccessMail $mail) {
            return $mail->locale === 'cs';
        });
    }

    /**
     * Test that the order confirmation email respects the order's locale.
     */
    public function test_order_confirmation_uses_order_locale(): void
    {
        $order = $this->createOrderWithEmail('pl-customer@example.com');
        $order->locale = 'pl';
        $order->saveQuietly();

        $this->service->sendOrderConfirmation($order);

        Mail::assertQueued(OrderConfirmationMail::class, function (OrderConfirmationMail $mail) {
            return $mail->locale === 'pl';
        });
    }

    /**
     * Test that missing locale falls back to the application's fallback locale.
     */
    public function test_missing_locale_falls_back_to_app_fallback(): void
    {
        config(['app.fallback_locale' => 'en']);

        $order = $this->createOrderWithEmail('unknown-locale@example.com');
        $order->locale = null;
        $order->saveQuietly();

        $this->service->handleStatusChange($order, 'dispatched');

        Mail::assertQueued(ShippingNotificationMail::class, function (ShippingNotificationMail $mail) {
            return $mail->locale === 'en';
        });
    }

    /**
     * Create an order with a billing address that has the given email.
     *
     * @param  string  $email  The contact email for the billing address.
     * @return Order The created order with loaded addresses.
     */
    private function createOrderWithEmail(string $email): Order
    {
        $order = Order::factory()->create();

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'billing',
            'contact_email' => $email,
        ]);

        $order->load('billingAddress', 'shippingAddress');

        return $order;
    }
}
