<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CheckoutPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Livewire\Livewire;
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;
use Lunar\Models\CartAddress;
use Lunar\Models\Country;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('livewire.components.checkout')]
class CheckoutPageTest extends TestCase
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
     * Test the component mounts correctly.
     *
     * @return void
     */
    public function test_component_can_mount()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->assertViewIs('livewire.checkout-page');
    }

    /**
     * Test the checkout step is correct on initial load with no addresses.
     *
     * @return void
     */
    public function test_checkout_step_is_correct_on_load()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->assertViewIs('livewire.checkout-page')
            ->assertSet('currentStep', 1);
    }

    /**
     * Test the checkout step advances when a shipping address is present.
     *
     * @return void
     */
    public function test_checkout_step_is_correct_with_shipping_on_load()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);

        CartAddress::factory()->create([
            'cart_id' => $cart->id,
            'type' => 'shipping',
            'contact_email' => 'test@example.com',
        ]);

        $cart->refresh();
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->assertViewIs('livewire.checkout-page')
            ->assertSet('currentStep', 2);
    }

    /**
     * Test the checkout reaches the payment step when shipping option is set
     * and shippingIsBilling is true (default).
     *
     * @return void
     */
    public function test_checkout_on_payment_if_we_have_shipping_option()
    {
        Config::set('shipping-tables.enabled', false);

        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);

        CartAddress::factory()->create([
            'cart_id' => $cart->id,
            'type' => 'shipping',
            'shipping_option' => 'BASDEL',
            'contact_email' => 'test@example.com',
        ]);

        $cart->refresh();
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->assertViewIs('livewire.checkout-page')
            ->assertSet('currentStep', 4);
    }

    /**
     * Test the checkout reaches the payment step when both addresses are present.
     *
     * @return void
     */
    public function test_checkout_on_payment_if_we_have_billing_address()
    {
        Config::set('shipping-tables.enabled', false);

        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);

        CartAddress::factory()->create([
            'cart_id' => $cart->id,
            'type' => 'shipping',
            'shipping_option' => 'BASDEL',
            'contact_email' => 'test@example.com',
        ]);

        CartAddress::factory()->create([
            'cart_id' => $cart->id,
            'type' => 'billing',
            'contact_email' => 'test@example.com',
        ]);

        $cart->refresh();
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(CheckoutPage::class)
            ->set('paymentType', 'cash')
            ->assertViewIs('livewire.checkout-page')
            ->assertSet('currentStep', 4);
    }

    /**
     * Test we can save the shipping address.
     *
     * @return void
     */
    public function test_can_save_shipping_address()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $country = Country::factory()->create();

        Livewire::test(CheckoutPage::class)
            ->set('paymentType', 'cash')
            ->assertViewIs('livewire.checkout-page')
            ->call('saveAddress', 'shipping')
            ->assertHasErrors([
                'shippingForm.first_name' => 'required',
                'shippingForm.last_name' => 'required',
                'shippingForm.line_one' => 'required',
                'shippingForm.country_id' => 'required',
                'shippingForm.city' => 'required',
                'shippingForm.postcode' => 'required',
                'shippingForm.contact_email' => 'required',
            ])
            ->set('shippingForm.first_name', 'Tony')
            ->set('shippingForm.last_name', 'Stark')
            ->set('shippingForm.is_business', true)
            ->set('shippingForm.company_name', 'Stark Industries')
            ->set('shippingForm.company_registration_number', 'HRB123456')
            ->set('shippingForm.line_one', '1200 Industrial Ave')
            ->set('shippingForm.line_two', null)
            ->set('shippingForm.line_three', null)
            ->set('shippingForm.city', 'Long Beach')
            ->set('shippingForm.state', 'CA')
            ->set('shippingForm.postcode', '90803')
            ->set('shippingForm.delivery_instructions', 'Press the buzzer')
            ->set('shippingForm.contact_email', 'deliveries@stark.co')
            ->set('shippingForm.contact_phone', '123123123')
            ->set('shippingForm.country_id', $country->id)
            ->call('saveAddress', 'shipping')
            ->assertHasNoErrors();

        $this->assertDatabaseHas((new CartAddress)->getTable(), [
            'first_name' => 'Tony',
            'last_name' => 'Stark',
            'company_name' => 'Stark Industries',
            'line_one' => '1200 Industrial Ave',
            'city' => 'Long Beach',
            'state' => 'CA',
            'postcode' => '90803',
            'delivery_instructions' => 'Press the buzzer',
            'contact_email' => 'deliveries@stark.co',
            'contact_phone' => '123123123',
            'country_id' => $country->id,
            'type' => 'shipping',
        ]);
    }

    /**
     * Persisting a billing address with the is_business + is_vat_payer toggles
     * on must validate the IČO / VAT ID and store them alongside the address.
     *
     * @return void
     */
    public function test_can_save_business_billing_address_with_vat_number()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $country = Country::factory()->create(['iso2' => 'CZ', 'iso3' => 'CZE']);

        Livewire::test(CheckoutPage::class)
            ->set('paymentType', 'cash')
            ->set('shippingIsBilling', false)
            ->set('billingForm.first_name', 'Jan')
            ->set('billingForm.last_name', 'Novák')
            ->set('billingForm.is_business', true)
            ->set('billingForm.company_name', 'Acme s.r.o.')
            ->set('billingForm.company_registration_number', '25596641')
            ->set('billingForm.is_vat_payer', true)
            ->set('billingForm.vat_number', 'CZ25596641')
            ->set('billingForm.line_one', 'Václavské náměstí 1')
            ->set('billingForm.city', 'Praha')
            ->set('billingForm.postcode', '11000')
            ->set('billingForm.contact_email', 'jan@acme.cz')
            ->set('billingForm.country_id', $country->id)
            ->call('saveAddress', 'billing')
            ->assertHasNoErrors();

        $this->assertDatabaseHas((new CartAddress)->getTable(), [
            'company_name' => 'Acme s.r.o.',
            'is_business' => true,
            'company_registration_number' => '25596641',
            'is_vat_payer' => true,
            'vat_number' => 'CZ25596641',
            'type' => 'billing',
        ]);
    }

    /**
     * Toggling is_business on without filling IČO or company name must
     * surface validation errors (required_if rules kick in).
     *
     * @return void
     */
    public function test_business_toggle_requires_company_name_and_registration_number()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $country = Country::factory()->create(['iso2' => 'CZ', 'iso3' => 'CZE']);

        Livewire::test(CheckoutPage::class)
            ->set('paymentType', 'cash')
            ->set('shippingIsBilling', false)
            ->set('billingForm.first_name', 'Jan')
            ->set('billingForm.last_name', 'Novák')
            ->set('billingForm.is_business', true)
            ->set('billingForm.line_one', 'Václavské náměstí 1')
            ->set('billingForm.city', 'Praha')
            ->set('billingForm.postcode', '11000')
            ->set('billingForm.contact_email', 'jan@acme.cz')
            ->set('billingForm.country_id', $country->id)
            ->call('saveAddress', 'billing')
            ->assertHasErrors([
                'billingForm.company_name',
                'billingForm.company_registration_number',
            ]);
    }

    /**
     * An invalid Czech IČO checksum must fail validation even when the
     * other fields are present and valid.
     *
     * @return void
     */
    public function test_invalid_ico_checksum_is_rejected()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $country = Country::factory()->create(['iso2' => 'CZ', 'iso3' => 'CZE']);

        Livewire::test(CheckoutPage::class)
            ->set('paymentType', 'cash')
            ->set('shippingIsBilling', false)
            ->set('billingForm.first_name', 'Jan')
            ->set('billingForm.last_name', 'Novák')
            ->set('billingForm.is_business', true)
            ->set('billingForm.company_name', 'Acme s.r.o.')
            ->set('billingForm.company_registration_number', '12345678')
            ->set('billingForm.line_one', 'Václavské náměstí 1')
            ->set('billingForm.city', 'Praha')
            ->set('billingForm.postcode', '11000')
            ->set('billingForm.contact_email', 'jan@acme.cz')
            ->set('billingForm.country_id', $country->id)
            ->call('saveAddress', 'billing')
            ->assertHasErrors(['billingForm.company_registration_number']);
    }

    /**
     * Test we can save the billing address.
     *
     * @return void
     */
    public function test_can_save_billing_address()
    {
        $cart = Cart::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        $country = Country::factory()->create();

        Livewire::test(CheckoutPage::class)
            ->set('paymentType', 'cash')
            ->set('shippingIsBilling', false)
            ->assertViewIs('livewire.checkout-page')
            ->call('saveAddress', 'billing')
            ->assertHasErrors([
                'billingForm.first_name' => 'required',
                'billingForm.last_name' => 'required',
                'billingForm.line_one' => 'required',
                'billingForm.country_id' => 'required',
                'billingForm.city' => 'required',
                'billingForm.postcode' => 'required',
                'billingForm.contact_email' => 'required',
            ])
            ->set('billingForm.first_name', 'Tony')
            ->set('billingForm.last_name', 'Stark')
            ->set('billingForm.is_business', true)
            ->set('billingForm.company_name', 'Stark Industries')
            ->set('billingForm.company_registration_number', 'HRB123456')
            ->set('billingForm.line_one', '1200 Industrial Ave')
            ->set('billingForm.line_two', null)
            ->set('billingForm.line_three', null)
            ->set('billingForm.city', 'Long Beach')
            ->set('billingForm.state', 'CA')
            ->set('billingForm.postcode', '90803')
            ->set('billingForm.delivery_instructions', 'Press the buzzer')
            ->set('billingForm.contact_email', 'deliveries@stark.co')
            ->set('billingForm.contact_phone', '123123123')
            ->set('billingForm.country_id', $country->id)
            ->call('saveAddress', 'billing')
            ->assertHasNoErrors();

        $this->assertDatabaseHas((new CartAddress)->getTable(), [
            'first_name' => 'Tony',
            'last_name' => 'Stark',
            'company_name' => 'Stark Industries',
            'line_one' => '1200 Industrial Ave',
            'city' => 'Long Beach',
            'state' => 'CA',
            'postcode' => '90803',
            'delivery_instructions' => 'Press the buzzer',
            'contact_email' => 'deliveries@stark.co',
            'contact_phone' => '123123123',
            'country_id' => $country->id,
            'type' => 'billing',
        ]);
    }
}
