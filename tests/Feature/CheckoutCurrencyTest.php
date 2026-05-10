<?php

namespace Tests\Feature;

use App\Livewire\CheckoutPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;
use Lunar\Models\Currency;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests verifying that the checkout page correctly handles multi-currency
 * scenarios, including cart currency synchronization when the session
 * currency differs from the cart's stored currency.
 */
#[Group('livewire.components.checkout-currency')]
class CheckoutCurrencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);
    }

    /**
     * Test that the checkout page syncs cart currency during hydrate when
     * session currency differs from the cart currency.
     */
    public function test_checkout_syncs_cart_currency_on_hydrate(): void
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

        $cart = Cart::factory()->create([
            'currency_id' => $gbp->id,
        ]);
        $cart->calculate();

        Session::put('currency_code', 'EUR');
        app()->instance('activeStorefrontCurrency', $eur);

        CartSession::shouldReceive('current')->andReturn($cart);

        // Mount sets up the component; hydrate triggers on subsequent requests.
        // Currency sync only happens in hydrate(), so we trigger a follow-up call.
        Livewire::test(CheckoutPage::class)
            ->assertViewIs('livewire.checkout-page')
            ->call('refreshCart');

        $cart->refresh();
        $this->assertEquals($eur->id, $cart->currency_id);
    }

    /**
     * Test that checkout works when cart and session currencies already match.
     */
    public function test_checkout_does_not_recalculate_when_currencies_match(): void
    {
        $gbp = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $cart = Cart::factory()->create([
            'currency_id' => $gbp->id,
        ]);
        $cart->calculate();

        Session::put('currency_code', 'GBP');
        app()->instance('activeStorefrontCurrency', $gbp);

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->assertViewIs('livewire.checkout-page')
            ->assertSet('currentStep', 1);

        $cart->refresh();
        $this->assertEquals($gbp->id, $cart->currency_id);
    }
}
