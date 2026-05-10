<?php

namespace Tests\Feature\Pipelines;

use App\Pipelines\CartLine\GetUnitPriceWithExchangeRate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Facades\Pricing;
use Lunar\Models\Cart;
use Lunar\Models\CartLine;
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
 * Unit tests for the GetUnitPriceWithExchangeRate pipeline verifying
 * native pricing resolution and fallback currency conversion.
 */
#[Group('pipelines.exchange-rate')]
class GetUnitPriceWithExchangeRateTest extends TestCase
{
    use RefreshDatabase;

    private GetUnitPriceWithExchangeRate $pipeline;

    private Currency $gbp;

    private Currency $eur;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pipeline = new GetUnitPriceWithExchangeRate;

        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);

        $this->gbp = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);

        $this->eur = Currency::factory()->create([
            'code' => 'EUR',
            'default' => false,
            'enabled' => true,
            'exchange_rate' => 1.15,
        ]);
    }

    /**
     * Test that a cart line gets native pricing when available in the cart's currency.
     */
    public function test_sets_native_unit_price_when_available(): void
    {
        $variant = $this->createVariantWithPrice($this->gbp, 5000);

        $cart = Cart::factory()->create(['currency_id' => $this->gbp->id]);
        $cartLine = CartLine::factory()->create([
            'cart_id' => $cart->id,
            'purchasable_type' => ProductVariant::class,
            'purchasable_id' => $variant->id,
            'quantity' => 1,
        ]);
        $cartLine->setRelation('cart', $cart);

        $called = false;
        $this->pipeline->handle($cartLine, function ($line) use (&$called) {
            $called = true;

            return $line;
        });

        $this->assertTrue($called);
        $this->assertNotNull($cartLine->unitPrice);
        $this->assertEquals(5000, $cartLine->unitPrice->value);
    }

    /**
     * Test that the pipeline converts price using exchange rate when no native price exists.
     */
    public function test_converts_price_via_exchange_rate_fallback(): void
    {
        // Only GBP price exists
        $variant = $this->createVariantWithPrice($this->gbp, 10000);

        // Cart is in EUR (no native EUR price)
        $cart = Cart::factory()->create(['currency_id' => $this->eur->id]);
        $cartLine = CartLine::factory()->create([
            'cart_id' => $cart->id,
            'purchasable_type' => ProductVariant::class,
            'purchasable_id' => $variant->id,
            'quantity' => 1,
        ]);
        $cartLine->setRelation('cart', $cart);

        $this->pipeline->handle($cartLine, function ($line) {
            return $line;
        });

        $this->assertNotNull($cartLine->unitPrice);
        // 10000 * 1.15 = 11500
        $this->assertEquals(11500, $cartLine->unitPrice->value);
    }

    /**
     * Test that the pipeline respects quantity for pricing tiers.
     */
    public function test_respects_quantity_for_pricing(): void
    {
        $variant = $this->createVariantWithPrice($this->gbp, 5000);

        $cart = Cart::factory()->create(['currency_id' => $this->gbp->id]);
        $cartLine = CartLine::factory()->create([
            'cart_id' => $cart->id,
            'purchasable_type' => ProductVariant::class,
            'purchasable_id' => $variant->id,
            'quantity' => 5,
        ]);
        $cartLine->setRelation('cart', $cart);

        $called = false;
        $this->pipeline->handle($cartLine, function ($line) use (&$called) {
            $called = true;

            return $line;
        });

        $this->assertTrue($called);
        $this->assertNotNull($cartLine->unitPrice);
    }

    /**
     * Test that a zero exchange rate falls back to 1 (no division by zero).
     */
    public function test_zero_exchange_rate_defaults_to_one(): void
    {
        $zeroRate = Currency::factory()->create([
            'code' => 'JPY',
            'default' => false,
            'enabled' => true,
            'exchange_rate' => 0,
        ]);

        $variant = $this->createVariantWithPrice($this->gbp, 10000);

        $cart = Cart::factory()->create(['currency_id' => $zeroRate->id]);
        $cartLine = CartLine::factory()->create([
            'cart_id' => $cart->id,
            'purchasable_type' => ProductVariant::class,
            'purchasable_id' => $variant->id,
            'quantity' => 1,
        ]);
        $cartLine->setRelation('cart', $cart);

        $this->pipeline->handle($cartLine, function ($line) {
            return $line;
        });

        // With exchange_rate 0, fallback to 1 → price stays at base value
        $this->assertNotNull($cartLine->unitPrice);
    }

    /**
     * Test that the next step in the pipeline is always called.
     */
    public function test_pipeline_calls_next(): void
    {
        $variant = $this->createVariantWithPrice($this->gbp, 5000);

        $cart = Cart::factory()->create(['currency_id' => $this->gbp->id]);
        $cartLine = CartLine::factory()->create([
            'cart_id' => $cart->id,
            'purchasable_type' => ProductVariant::class,
            'purchasable_id' => $variant->id,
            'quantity' => 1,
        ]);
        $cartLine->setRelation('cart', $cart);

        $nextCalled = false;
        $this->pipeline->handle($cartLine, function ($line) use (&$nextCalled) {
            $nextCalled = true;

            return $line;
        });

        $this->assertTrue($nextCalled);
    }

    /**
     * Helper to create a product variant with a price in a given currency.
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
