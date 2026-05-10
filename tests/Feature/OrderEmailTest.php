<?php

namespace Tests\Feature;

use App\Mail\ShippingNotificationMail;
use App\Services\OrderEmailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Lunar\Models\Currency;
use Lunar\Models\Order;
use Lunar\Models\OrderAddress;
use Tests\TestCase;

/**
 * Class OrderEmailTest
 * * Integration tests for the OrderObserver and OrderEmailService.
 * * Verifies that status transitions trigger the correct email logic.
 * * @package Tests\Feature
 */
class OrderEmailTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The default currency used for testing.
     * @var Currency
     */
    protected Currency $currency;

    /**
     * Set up the test environment.
     * * * Creates a default currency required by Lunar's Price casts.
     * * Fakes the Mail facade to prevent actual dispatching.
     * * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        Mail::fake();

        // 1. Create a default currency so the Order's Price cast doesn't explode
        $this->currency = Currency::factory()->create([
            'code' => 'USD',
            'decimal_places' => 2,
            'default' => true,
        ]);
    }

    /**
     * Test that changing status to 'dispatched' sends the specific ShippingNotificationMail.
     *
     * @return void
     */
    public function test_dispatched_status_triggers_specific_mail(): void
    {
        // 1. Arrange: Create order with a billing address email
        $order = Order::factory()->create(['status' => 'awaiting-payment']);
        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'billing',
            'contact_email' => 'customer@example.com',
        ]);

        // 2. Act: Trigger the observer by updating the status
        $order->update(['status' => 'dispatched']);

        // 3. Assert: Verify the correct Mailable was queued
        Mail::assertQueued(ShippingNotificationMail::class, function ($mail) use ($order) {
            return $mail->order->id === $order->id;
        });
        
        Mail::assertQueuedCount(1);
    }

    /**
     * Test that silent statuses (like awaiting-payment) do not trigger any mail.
     *
     * @return void
     */
    public function test_silent_status_does_not_send_mail(): void
    {
        $order = Order::factory()->create(['status' => 'something-else']);
        OrderAddress::factory()->create(['order_id' => $order->id, 'contact_email' => 'test@test.com']);

        // Changing TO a silent status
        $order->update(['status' => 'awaiting-payment']);

        Mail::assertNothingQueued();
    }

    /**
     * Test that no mail is sent if other columns change but status remains the same.
     *
     * @return void
     */
    public function test_updating_other_columns_does_not_trigger_mail(): void
    {
        $order = Order::factory()->create(['status' => 'payment-received', 'reference' => 'OLD-REF']);
        OrderAddress::factory()->create(['order_id' => $order->id, 'contact_email' => 'test@test.com']);

        // Reset mail fake to clear the creation mail if any
        Mail::fake();

        $order->update(['reference' => 'NEW-REF']);

        Mail::assertNothingQueued();
    }

    /**
     * Test that the shipping notification renders for guest orders
     * that have no customer relationship, falling back to the billing address.
     *
     * @return void
     */
    public function test_shipping_notification_renders_for_guest_order(): void
    {
        $order = Order::factory()->create([
            'status' => 'awaiting-payment',
            'customer_id' => null,
        ]);

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'billing',
            'first_name' => 'Tony',
            'last_name' => 'Stark',
            'contact_email' => 'tony@stark.co',
        ]);

        $rendered = (new ShippingNotificationMail($order->fresh()))->render();

        $this->assertStringContainsString('Tony Stark', $rendered);
    }
}