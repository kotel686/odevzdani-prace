<?php

namespace Tests\Feature\Controllers;

use App\Models\Customer;
use App\Models\SiteSetting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Lunar\Models\Country;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Order;
use Lunar\Models\OrderAddress;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the OrderController covering invoice download
 * authorization and access control.
 */
#[Group('controllers.order')]
class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);

        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);
    }

    /**
     * Test that an unauthenticated user is redirected when downloading an invoice.
     */
    public function test_unauthenticated_user_is_redirected(): void
    {
        $order = Order::factory()->create();

        $response = $this->get(route('profile.orders.invoice', ['order' => $order->id]));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test that an authenticated user can download their order invoice.
     */
    public function test_authenticated_user_can_download_invoice(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);
        $customer->users()->attach($user->id, ['role' => 'admin']);

        $order = $this->createOrderWithAddresses();

        $response = $this->actingAs($user)
            ->withSession(['active_customer_id' => $customer->id])
            ->get(route('profile.orders.invoice', ['order' => $order->id]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    /**
     * Test that the invoice download returns a PDF with the correct filename.
     */
    public function test_invoice_has_correct_filename(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);
        $customer->users()->attach($user->id, ['role' => 'admin']);

        $order = $this->createOrderWithAddresses(['reference' => 'ORD-001']);

        $response = $this->actingAs($user)
            ->withSession(['active_customer_id' => $customer->id])
            ->get(route('profile.orders.invoice', ['order' => $order->id]));

        $response->assertOk();
        $response->assertDownload('invoice-ORD-001.pdf');
    }

    /**
     * The rendered invoice view must contain the business identity data
     * stored on the order's billing address as well as the supplier
     * information from SiteSetting.
     */
    public function test_invoice_view_renders_business_identity_fields(): void
    {
        SiteSetting::create([
            'company_name' => 'Shop Operator s.r.o.',
            'company_registration_number' => '12345678',
            'vat_number' => 'CZ12345678',
            'is_vat_payer' => true,
            'company_email' => 'info@shop.example',
            'company_line_one' => 'Main Street 1',
            'company_city' => 'Prague',
            'company_postcode' => '11000',
            'company_country' => 'Czechia',
            'bank_iban' => 'CZ6508000000192000145399',
        ]);

        $country = Country::factory()->create(['name' => 'Czechia']);
        $order = Order::factory()->create(['reference' => 'ORD-B2B-1']);

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'billing',
            'first_name' => 'Jan',
            'last_name' => 'Novák',
            'company_name' => 'Acme s.r.o.',
            'is_business' => true,
            'company_registration_number' => '25596641',
            'vat_number' => 'CZ25596641',
            'is_vat_payer' => true,
            'line_one' => 'Václavské náměstí 1',
            'city' => 'Praha',
            'postcode' => '11000',
            'country_id' => $country->id,
        ]);

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'shipping',
            'first_name' => 'Jan',
            'last_name' => 'Novák',
            'line_one' => 'Václavské náměstí 1',
            'city' => 'Praha',
            'postcode' => '11000',
            'country_id' => $country->id,
        ]);

        $order->load(['lines.purchasable', 'billingAddress', 'shippingAddress', 'currency']);

        $html = view('pdf.invoice', [
            'order' => $order,
            'settings' => SiteSetting::instance(),
        ])->render();

        // Customer business identity is printed.
        $this->assertStringContainsString('Acme s.r.o.', $html);
        $this->assertStringContainsString('25596641', $html);
        $this->assertStringContainsString('CZ25596641', $html);

        // Supplier (shop operator) identity is printed from SiteSetting.
        $this->assertStringContainsString('Shop Operator s.r.o.', $html);
        $this->assertStringContainsString('12345678', $html);
        $this->assertStringContainsString('CZ6508000000192000145399', $html);

        // Hardcoded fallback must not appear once SiteSetting is populated.
        $this->assertStringNotContainsString('Your Company Name', $html);
    }

    /**
     * Test that requesting an invoice for a non-existent order returns 404.
     */
    public function test_non_existent_order_returns_404(): void
    {
        $user = User::factory()->create();
        $customer = Customer::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);
        $customer->users()->attach($user->id, ['role' => 'admin']);

        $response = $this->actingAs($user)
            ->withSession(['active_customer_id' => $customer->id])
            ->get(route('profile.orders.invoice', ['order' => 99999]));

        $response->assertNotFound();
    }

    /**
     * Create an order with billing and shipping addresses for invoice rendering.
     *
     * @param  array<string, mixed>  $orderAttrs  Additional order attributes.
     * @return Order
     */
    private function createOrderWithAddresses(array $orderAttrs = []): Order
    {
        $country = Country::factory()->create();
        $order = Order::factory()->create($orderAttrs);

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'billing',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'line_one' => '123 Test St',
            'city' => 'London',
            'postcode' => 'SW1A 1AA',
            'country_id' => $country->id,
        ]);

        OrderAddress::factory()->create([
            'order_id' => $order->id,
            'type' => 'shipping',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'line_one' => '123 Test St',
            'city' => 'London',
            'postcode' => 'SW1A 1AA',
            'country_id' => $country->id,
        ]);

        return $order;
    }
}
