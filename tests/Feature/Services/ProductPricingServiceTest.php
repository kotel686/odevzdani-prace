<?php

namespace Tests\Feature\Services;

use App\Services\ProductPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Price;
use Lunar\Models\Product;
use Lunar\Models\ProductVariant;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Tests for ProductPricingService including native pricing resolution
 * and fallback currency conversion when a product lacks a price in the
 * active storefront currency.
 */
#[Group('services.product-pricing')]
class ProductPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    private ProductPricingService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new ProductPricingService;

        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);
    }

    /**
     * Test that pricing data is returned for a variant with a price in the active currency.
     */
    public function test_returns_pricing_for_active_currency(): void
    {
        $currency = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $variant = $this->createVariantWithPrice($currency, 5000);

        app()->instance('activeStorefrontCurrency', $currency);

        $data = $this->service->getPricingData($variant);

        $this->assertNotNull($data['current']);
        $this->assertFalse($data['isFallback']);
    }

    /**
     * Test that a fallback price is returned when no price exists in the active currency.
     */
    public function test_returns_fallback_when_no_price_in_active_currency(): void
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

        $variant = $this->createVariantWithPrice($gbp, 10000);

        app()->instance('activeStorefrontCurrency', $eur);

        $data = $this->service->getPricingData($variant);

        $this->assertNotNull($data['current']);
        $this->assertTrue($data['isFallback']);
        $this->assertEquals(11500, $data['current']->value);
    }

    /**
     * Test that empty pricing data is returned for a null variant.
     */
    public function test_returns_empty_for_null_variant(): void
    {
        $data = $this->service->getPricingData(null);

        $this->assertNull($data['current']);
        $this->assertNull($data['currentWithTax']);
        $this->assertFalse($data['hasDiscount']);
        $this->assertFalse($data['isFallback']);
    }

    /**
     * Test that fallback returns empty when even the default currency has no price.
     */
    public function test_fallback_returns_empty_when_no_default_price(): void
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

        $variant = ProductVariant::factory()
            ->for(Product::factory())
            ->create();

        app()->instance('activeStorefrontCurrency', $eur);

        $data = $this->service->getPricingData($variant);

        $this->assertNull($data['current']);
        $this->assertFalse($data['isFallback']);
    }

    /**
     * Test that isFallback is false when pricing exists natively.
     */
    public function test_is_fallback_false_for_native_price(): void
    {
        Currency::factory()->create([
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

        $variant = $this->createVariantWithPrice($eur, 8000);

        app()->instance('activeStorefrontCurrency', $eur);

        $data = $this->service->getPricingData($variant);

        $this->assertNotNull($data['current']);
        $this->assertFalse($data['isFallback']);
    }

    /**
     * Helper to create a product variant with a single price.
     *
     * @param  Currency  $currency  The currency for the price.
     * @param  int       $amount    The price amount in minor units.
     * @return ProductVariant
     */
    private function createVariantWithPrice(Currency $currency, int $amount): ProductVariant
    {
        $variant = ProductVariant::factory()
            ->for(Product::factory())
            ->create();

        $variant->prices()->create(
            Price::factory()->make([
                'currency_id' => $currency->id,
                'price' => $amount,
                'min_quantity' => 1,
            ])->getAttributes()
        );

        $variant->load('prices');

        return $variant;
    }
}
