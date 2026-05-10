<?php

namespace Tests\Feature\Actions;

use App\Actions\Checkout\ProcessCheckoutAction;
use App\Exceptions\PaymentAuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Facades\Payments;
use Lunar\Models\Address;
use Lunar\Models\Cart;
use Lunar\Models\Country;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Order;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for ProcessCheckoutAction covering successful payment
 * authorization, failure handling, and order retrieval.
 */
#[Group('actions.checkout')]
class ProcessCheckoutActionTest extends TestCase
{
    use RefreshDatabase;

    private ProcessCheckoutAction $action;

    private Cart $cart;

    /**
     * Set up the test environment, including required Lunar models and cart address.
     * * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->action = new ProcessCheckoutAction;

        // Setup mandatory Lunar defaults
        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);
        $country = Country::factory()->create(['iso3' => 'GBR']);

        $currency = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $this->cart = Cart::factory()->create(['currency_id' => $currency->id]);

        // Fix: Attach a billing address to satisfy Lunar requirements
        $address = Address::factory()->make([
            'type' => 'billing',
            'country_id' => $country->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'line_1' => '123 Test Street',
            'city' => 'Prague',
            'postcode' => '11000',
        ]);

        $this->cart->setBillingAddress($address);
        $this->cart->save();
        
        $this->cart->calculate();
    }

    /**
     * Test that a successful payment authorization returns an order.
     * * @return void
     */
    public function test_successful_payment_returns_order(): void
    {
        $mockPayment = new \stdClass;
        $mockPayment->success = true;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->andReturnSelf();
        $mockDriver->shouldReceive('withData')->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('cash-in-hand')->andReturn($mockDriver);

        $order = Order::factory()->create(['cart_id' => $this->cart->id]);

        $cartMock = \Mockery::mock($this->cart)->makePartial();
        $cartMock->shouldReceive('completedOrder->first')->andReturn($order);

        $result = $this->action->execute($cartMock, 'cash-in-hand');

        $this->assertInstanceOf(Order::class, $result);
    }

    /**
     * Test that a failed payment authorization throws a PaymentAuthorizationException.
     */
    public function test_failed_payment_throws_exception(): void
    {
        $mockPayment = new \stdClass;
        $mockPayment->success = false;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->andReturnSelf();
        $mockDriver->shouldReceive('withData')->with([])->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('cash-in-hand')->andReturn($mockDriver);

        $this->expectException(PaymentAuthorizationException::class);

        $this->action->execute($this->cart, 'cash-in-hand');
    }

    /**
     * Test if the payment data is correctly passed to the driver and returns a successful order.
     * * @return void
     */
    public function test_payment_data_is_forwarded_to_driver(): void
    {
        $paymentData = ['intent' => 'pi_test_123', 'client_secret' => 'cs_test'];

        $mockPayment = new \stdClass;
        $mockPayment->success = true;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->once()->andReturnSelf();
        $mockDriver->shouldReceive('withData')->once()->with($paymentData)->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->once()->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('stripe')->andReturn($mockDriver);

        // We need to ensure an order can be found or created by the action
        $order = Order::factory()->create(['cart_id' => $this->cart->id]);
        
        $cartMock = \Mockery::mock($this->cart)->makePartial();
        $cartMock->shouldReceive('completedOrder->first')->andReturn($order);

        $result = $this->action->execute($cartMock, 'stripe', $paymentData);

        // FIX: Assert that we got an Order instance, not just a boolean true
        $this->assertInstanceOf(Order::class, $result);
        $this->assertEquals($order->id, $result->id);
    }

    /**
     * Test that when a completed order already exists, it is returned without creating a new one.
     * * @return void
     */
    public function test_returns_existing_completed_order(): void
    {
        $mockPayment = new \stdClass;
        $mockPayment->success = true;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->andReturnSelf();
        $mockDriver->shouldReceive('withData')->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('cash-in-hand')->andReturn($mockDriver);

        $existingOrder = Order::factory()->create(['cart_id' => $this->cart->id]);

        $cartMock = \Mockery::mock($this->cart)->makePartial();
        $cartMock->shouldReceive('completedOrder->first')->andReturn($existingOrder);
        $cartMock->shouldNotReceive('createOrder');

        $result = $this->action->execute($cartMock, 'cash-in-hand');

        $this->assertInstanceOf(Order::class, $result);
        $this->assertEquals($existingOrder->id, $result->id);
    }

    /**
     * Test that the current application locale is persisted on the order.
     */
    public function test_captures_current_locale_onto_created_order(): void
    {
        app()->setLocale('cs');

        $mockPayment = new \stdClass;
        $mockPayment->success = true;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->andReturnSelf();
        $mockDriver->shouldReceive('withData')->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('cash-in-hand')->andReturn($mockDriver);

        $existingOrder = Order::factory()->create([
            'cart_id' => $this->cart->id,
            'locale' => null,
        ]);

        $cartMock = \Mockery::mock($this->cart)->makePartial();
        $cartMock->shouldReceive('completedOrder->first')->andReturn($existingOrder);

        $result = $this->action->execute($cartMock, 'cash-in-hand');

        $this->assertInstanceOf(Order::class, $result);
        $this->assertSame('cs', $result->fresh()->locale);
    }

    /**
     * Test that an order which already has a locale is not overwritten.
     */
    public function test_does_not_overwrite_existing_order_locale(): void
    {
        app()->setLocale('en');

        $mockPayment = new \stdClass;
        $mockPayment->success = true;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->andReturnSelf();
        $mockDriver->shouldReceive('withData')->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('cash-in-hand')->andReturn($mockDriver);

        $existingOrder = Order::factory()->create([
            'cart_id' => $this->cart->id,
            'locale' => 'pl',
        ]);

        $cartMock = \Mockery::mock($this->cart)->makePartial();
        $cartMock->shouldReceive('completedOrder->first')->andReturn($existingOrder);

        $result = $this->action->execute($cartMock, 'cash-in-hand');

        $this->assertSame('pl', $result->fresh()->locale);
    }

    /**
     * Test that a new order is created when no completed order exists.
     * * @return void
     */
    public function test_creates_new_order_when_none_exists(): void
    {
        $mockPayment = new \stdClass;
        $mockPayment->success = true;

        $mockDriver = \Mockery::mock();
        $mockDriver->shouldReceive('cart')->andReturnSelf();
        $mockDriver->shouldReceive('withData')->andReturnSelf();
        $mockDriver->shouldReceive('authorize')->andReturn($mockPayment);

        Payments::shouldReceive('driver')->with('cash-in-hand')->andReturn($mockDriver);

        $newOrder = Order::factory()->make(['id' => 999]);

        $cartMock = \Mockery::mock($this->cart)->makePartial();
        $cartMock->shouldReceive('completedOrder->first')->andReturn(null);
        $cartMock->shouldReceive('createOrder')->once()->andReturn($newOrder);

        $result = $this->action->execute($cartMock, 'cash-in-hand');

        $this->assertInstanceOf(Order::class, $result);
    }
}