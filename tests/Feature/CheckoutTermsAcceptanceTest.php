<?php

namespace Tests\Feature;

use App\Actions\Checkout\ProcessCheckoutAction;
use App\Exceptions\PaymentAuthorizationException;
use App\Livewire\CheckoutPage;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;

/**
 * Tests that the Terms & Conditions acceptance is enforced during checkout.
 *
 * These tests validate the presence and behaviour of the `termsAccepted`
 * validation rule on the {@see CheckoutPage} Livewire component.
 */
class CheckoutTermsAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    private Currency $currency;

    protected function setUp(): void
    {
        parent::setUp();

        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);

        $this->currency = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);
    }

    /**
     * The SiteSetting model has the correct fillable attributes and cast types.
     */
    public function test_site_setting_model_is_correctly_configured(): void
    {
        $setting = SiteSetting::instance();

        $this->assertInstanceOf(SiteSetting::class, $setting);
        $this->assertNull($setting->terms_page_id);
        $this->assertNull($setting->privacy_page_id);
        $this->assertNull($setting->gdpr_page_id);
        $this->assertNull($setting->footer_data);
    }

    /**
     * SiteSetting::instance() always returns the same row on repeated calls.
     */
    public function test_site_setting_instance_is_a_singleton(): void
    {
        $first  = SiteSetting::instance();
        $second = SiteSetting::instance();

        $this->assertSame($first->id, $second->id);
        $this->assertEquals(1, SiteSetting::count());
    }

    /**
     * The CheckoutPage component exposes a `termsAccepted` property initialised to false.
     */
    public function test_checkout_page_has_terms_accepted_property(): void
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->assertSet('termsAccepted', false);
    }

    /**
     * Submitting checkout without accepting T&C produces a validation error.
     */
    public function test_checkout_fails_validation_when_terms_not_accepted(): void
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $this->mock(ProcessCheckoutAction::class, function ($mock) {
            $mock->shouldReceive('execute')->andThrow(new PaymentAuthorizationException);
        });

        Livewire::test(CheckoutPage::class)
            ->set('termsAccepted', false)
            ->set('gdprAccepted', true)
            ->call('checkout')
            ->assertHasErrors(['termsAccepted' => 'accepted']);
    }

    /**
     * Checkout proceeds past T&C validation when both checkboxes are accepted.
     */
    public function test_checkout_passes_terms_validation_when_accepted(): void
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $this->mock(ProcessCheckoutAction::class, function ($mock) {
            $mock->shouldReceive('execute')->once()->andThrow(new PaymentAuthorizationException);
        });

        Livewire::test(CheckoutPage::class)
            ->set('termsAccepted', true)
            ->set('gdprAccepted', true)
            ->call('checkout')
            ->assertHasNoErrors(['termsAccepted', 'gdprAccepted']);
    }
}