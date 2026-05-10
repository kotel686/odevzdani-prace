<?php

namespace Tests\Feature;

use App\Livewire\Components\CurrencySwitcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Lunar\Models\Cart;
use Lunar\Models\Currency;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests for the CurrencySwitcher Livewire component including
 * session persistence and cart currency synchronization.
 */
#[Group('livewire.components.currency-switcher')]
class CurrencySwitcherTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the component mounts with the default currency when no session value is set.
     */
    public function test_component_mounts_with_default_currency(): void
    {
        $currency = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
        ]);

        Livewire::test(CurrencySwitcher::class)
            ->assertSet('currentCurrencyCode', 'GBP')
            ->assertViewIs('livewire.components.currency-switcher');
    }

    /**
     * Test that switching the currency updates the session value.
     */
    public function test_switch_currency_updates_session(): void
    {
        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
        ]);

        $eur = Currency::factory()->create([
            'code' => 'EUR',
            'default' => false,
            'enabled' => true,
        ]);

        Livewire::test(CurrencySwitcher::class)
            ->assertSet('currentCurrencyCode', 'GBP')
            ->call('switchCurrency', 'EUR')
            ->assertRedirect();

        $this->assertEquals('EUR', session('currency_code'));
    }

    /**
     * Test that switching the currency updates the cart's currency_id.
     */
    public function test_switch_currency_syncs_cart_currency(): void
    {
        $gbp = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
        ]);

        $eur = Currency::factory()->create([
            'code' => 'EUR',
            'default' => false,
            'enabled' => true,
        ]);

        $cart = Cart::factory()->create([
            'currency_id' => $gbp->id,
        ]);

        $cart->calculate();

        session()->put(config('lunar.cart_session.session_key', 'lunar_cart'), $cart->id);

        Livewire::test(CurrencySwitcher::class)
            ->call('switchCurrency', 'EUR')
            ->assertRedirect();

        $cart->refresh();
        $this->assertEquals($eur->id, $cart->currency_id);
    }

    /**
     * Test that switching to an invalid currency code does nothing.
     */
    public function test_switch_to_invalid_currency_does_nothing(): void
    {
        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
        ]);

        Livewire::test(CurrencySwitcher::class)
            ->assertSet('currentCurrencyCode', 'GBP')
            ->call('switchCurrency', 'INVALID')
            ->assertNoRedirect();

        $this->assertNull(session('currency_code'));
    }

    /**
     * Test that only enabled currencies are rendered in the dropdown.
     */
    public function test_only_enabled_currencies_are_shown(): void
    {
        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
        ]);

        Currency::factory()->create([
            'code' => 'EUR',
            'default' => false,
            'enabled' => true,
        ]);

        Currency::factory()->create([
            'code' => 'JPY',
            'default' => false,
            'enabled' => false,
        ]);

        Livewire::test(CurrencySwitcher::class)
            ->assertSee('GBP')
            ->assertSee('EUR')
            ->assertDontSee('JPY');
    }
}
