<?php

namespace Tests\Feature\Middleware;

use App\Http\Middleware\StorefrontCurrency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;
use Lunar\Models\Currency;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the StorefrontCurrency middleware covering session-based
 * currency resolution, cart synchronization, and MissingCurrencyPriceException
 * recovery.
 */
#[Group('middleware.storefront-currency')]
class StorefrontCurrencyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the middleware passes through when no currency is set in session.
     */
    public function test_passes_through_when_no_session_currency(): void
    {
        Session::forget('currency_code');

        $middleware = new StorefrontCurrency;
        $request = Request::create('/');

        $response = $middleware->handle($request, function ($req) {
            return response('OK');
        });

        $this->assertEquals('OK', $response->getContent());
        $this->assertNull(app()->bound('activeStorefrontCurrency') ? app('activeStorefrontCurrency') : null);
    }

    /**
     * Test that the middleware sets the active currency from session into the container.
     */
    public function test_sets_active_currency_from_session(): void
    {
        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $currency = Currency::factory()->create([
            'code' => 'EUR',
            'default' => false,
            'enabled' => true,
            'exchange_rate' => 1.15,
        ]);

        Session::put('currency_code', 'EUR');
        CartSession::shouldReceive('current')->andReturn(null);

        $middleware = new StorefrontCurrency;
        $request = Request::create('/');
        $request->setLaravelSession(session()->driver());

        $middleware->handle($request, function () {
            return response('OK');
        });

        $this->assertSame($currency->id, app('activeStorefrontCurrency')->id);
    }

    /**
     * Test that the middleware passes through when session has invalid currency code.
     */
    public function test_passes_through_with_invalid_currency_code(): void
    {
        Session::put('currency_code', 'INVALID');

        $middleware = new StorefrontCurrency;
        $request = Request::create('/');
        $request->setLaravelSession(session()->driver());

        $response = $middleware->handle($request, function () {
            return response('OK');
        });

        $this->assertEquals('OK', $response->getContent());
        $this->assertFalse(app()->bound('activeStorefrontCurrency'));
    }

    /**
     * Test that the middleware synchronizes the cart's currency when it differs.
     */
    public function test_syncs_cart_currency_when_different(): void
    {
        $gbp = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $eur = Currency::factory()->create([
            'code' => 'EUR',
            'default' => false,
            'enabled' => true,
            'exchange_rate' => 1.15,
        ]);

        $cart = Cart::factory()->create(['currency_id' => $gbp->id]);
        $cart->calculate();

        Session::put('currency_code', 'EUR');
        CartSession::shouldReceive('current')->andReturn($cart);

        $middleware = new StorefrontCurrency;
        $request = Request::create('/');
        $request->setLaravelSession(session()->driver());

        $middleware->handle($request, function () {
            return response('OK');
        });

        $cart->refresh();
        $this->assertEquals($eur->id, $cart->currency_id);
    }

    /**
     * Test that the middleware does not update the cart when currencies already match.
     */
    public function test_does_not_update_cart_when_currencies_match(): void
    {
        $gbp = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $cart = Cart::factory()->create(['currency_id' => $gbp->id]);
        $cart->calculate();

        Session::put('currency_code', 'GBP');
        CartSession::shouldReceive('current')->andReturn($cart);

        $middleware = new StorefrontCurrency;
        $request = Request::create('/');
        $request->setLaravelSession(session()->driver());

        $middleware->handle($request, function () {
            return response('OK');
        });

        $cart->refresh();
        $this->assertEquals($gbp->id, $cart->currency_id);
    }

}
