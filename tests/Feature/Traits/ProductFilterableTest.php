<?php

namespace Tests\Feature\Traits;

use App\Traits\ProductFilterable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Models\Brand;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Product;
use Lunar\Models\ProductOption;
use Lunar\Models\ProductOptionValue;
use Lunar\Models\ProductVariant;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Unit tests for the ProductFilterable trait covering brand, stock,
 * and option value filtering logic.
 */
#[Group('traits.product-filterable')]
class ProductFilterableTest extends TestCase
{
    use RefreshDatabase;
    use ProductFilterable;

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
     * Test that the brand filter narrows results to matching brands.
     */
    public function test_apply_brand_filter_narrows_results(): void
    {
        $brand = Brand::factory()->create(['name' => 'Nike']);
        $productWithBrand = Product::factory()->create(['brand_id' => $brand->id]);
        $productWithoutBrand = Product::factory()->create();

        $query = Product::query();
        $result = $this->applyBrandFilter($query, ['Nike']);

        $ids = $result->pluck('id')->toArray();
        $this->assertContains($productWithBrand->id, $ids);
        $this->assertNotContains($productWithoutBrand->id, $ids);
    }

    /**
     * Test that an empty brand filter returns all products.
     */
    public function test_empty_brand_filter_returns_all(): void
    {
        Product::factory()->count(3)->create();

        $query = Product::query();
        $result = $this->applyBrandFilter($query, []);

        $this->assertEquals(3, $result->count());
    }

    /**
     * Test that the 'none' value in brands returns all products.
     */
    public function test_none_brand_filter_returns_all(): void
    {
        Product::factory()->count(2)->create();

        $query = Product::query();
        $result = $this->applyBrandFilter($query, ['none']);

        $this->assertEquals(2, $result->count());
    }

    /**
     * Test that stock filter 'in' returns only products with stock > 0.
     */
    public function test_stock_filter_in_returns_in_stock_products(): void
    {
        $inStock = Product::factory()->create();
        ProductVariant::factory()->create([
            'product_id' => $inStock->id,
            'stock' => 10,
        ]);

        $outOfStock = Product::factory()->create();
        ProductVariant::factory()->create([
            'product_id' => $outOfStock->id,
            'stock' => 0,
        ]);

        $query = Product::query();
        $result = $this->applyStockFilter($query, 'in');

        $ids = $result->pluck('id')->toArray();
        $this->assertContains($inStock->id, $ids);
        $this->assertNotContains($outOfStock->id, $ids);
    }

    /**
     * Test that stock filter 'out' returns only products with stock <= 0.
     */
    public function test_stock_filter_out_returns_out_of_stock_products(): void
    {
        $inStock = Product::factory()->create();
        ProductVariant::factory()->create([
            'product_id' => $inStock->id,
            'stock' => 10,
        ]);

        $outOfStock = Product::factory()->create();
        ProductVariant::factory()->create([
            'product_id' => $outOfStock->id,
            'stock' => 0,
        ]);

        $query = Product::query();
        $result = $this->applyStockFilter($query, 'out');

        $ids = $result->pluck('id')->toArray();
        $this->assertContains($outOfStock->id, $ids);
        $this->assertNotContains($inStock->id, $ids);
    }

    /**
     * Test that null stock filter returns all products.
     */
    public function test_null_stock_filter_returns_all(): void
    {
        Product::factory()->count(3)->create();

        $query = Product::query();
        $result = $this->applyStockFilter($query, null);

        $this->assertEquals(3, $result->count());
    }

    /**
     * Test that option filter narrows results to matching option values.
     */
    public function test_option_filter_narrows_results(): void
    {
        $option = ProductOption::factory()->create();
        $value = ProductOptionValue::factory()->create([
            'product_option_id' => $option->id,
        ]);

        $matchingProduct = Product::factory()->create();
        $variant = ProductVariant::factory()->create([
            'product_id' => $matchingProduct->id,
        ]);
        $variant->values()->attach($value);

        $nonMatchingProduct = Product::factory()->create();
        ProductVariant::factory()->create([
            'product_id' => $nonMatchingProduct->id,
        ]);

        $query = Product::query();
        $result = $this->applyOptionFilter($query, [$option->id => [$value->id]]);

        $ids = $result->pluck('id')->toArray();
        $this->assertContains($matchingProduct->id, $ids);
        $this->assertNotContains($nonMatchingProduct->id, $ids);
    }

    /**
     * Test that empty option filter returns all products.
     */
    public function test_empty_option_filter_returns_all(): void
    {
        Product::factory()->count(3)->create();

        $query = Product::query();
        $result = $this->applyOptionFilter($query, []);

        $this->assertEquals(3, $result->count());
    }

}
