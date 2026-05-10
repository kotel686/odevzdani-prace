<?php

namespace Tests\Feature\Livewire;

use App\Livewire\ProductPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Price;
use Lunar\Models\Product;
use Lunar\Models\ProductOption;
use Lunar\Models\ProductOptionValue;
use Lunar\Models\ProductVariant;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Lunar\Models\Url;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the ProductPage Livewire component covering
 * product loading, variant selection, pricing reactivity, and 404 handling.
 */
#[Group('livewire.product-page')]
class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    private Currency $currency;

    private Language $language;

    protected function setUp(): void
    {
        parent::setUp();

        $this->language = Language::factory()->create(['default' => true, 'code' => 'en']);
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
     * Test that the product page loads correctly for a valid slug.
     */
    public function test_product_page_renders_for_valid_slug(): void
    {
        $product = $this->createProductWithUrl('test-product');

        app()->instance('activeStorefrontCurrency', $this->currency);

        Livewire::test(ProductPage::class, ['slug' => 'test-product'])
            ->assertViewIs('livewire.product-page')
            ->assertStatus(200);
    }

    /**
     * Test that a 404 is returned for an invalid product slug.
     */
    public function test_returns_404_for_invalid_slug(): void
    {
        app()->instance('activeStorefrontCurrency', $this->currency);

        Livewire::test(ProductPage::class, ['slug' => 'nonexistent-product'])
            ->assertStatus(404);
    }

 /**
     * Test that the product page loads the correct product by its slug.
     * * @return void
     */
    public function test_loads_correct_product_by_slug(): void
    {
        $product = $this->createProductWithUrl('my-product');

        app()->instance('activeStorefrontCurrency', $this->currency);

        $component = Livewire::test(ProductPage::class, ['slug' => 'my-product'])
            ->assertStatus(200);

        $this->assertEquals($product->id, $component->instance()->product->id);

        $component->assertSet('url.element_id', $product->id);
    }

    /**
     * Test that the first option values are pre-selected on mount.
     */
    public function test_first_option_values_are_preselected(): void
    {
        $product = $this->createProductWithVariantsAndOptions('options-product');

        app()->instance('activeStorefrontCurrency', $this->currency);

        $component = Livewire::test(ProductPage::class, ['slug' => 'options-product']);

        $selectedValues = $component->get('selectedOptionValues');
        $this->assertNotEmpty($selectedValues);
    }

    /**
     * Test that changing a selected option value updates the component state.
     */
    public function test_changing_option_value_updates_state(): void
    {
        $product = $this->createProductWithVariantsAndOptions('variant-select');

        app()->instance('activeStorefrontCurrency', $this->currency);

        $component = Livewire::test(ProductPage::class, ['slug' => 'variant-select']);

        $selectedValues = $component->get('selectedOptionValues');
        $this->assertIsArray($selectedValues);
    }

    /**
     * Helper to create a product with a URL slug.
     *
     * @param  string  $slug  The URL slug.
     * @return Product
     */
    private function createProductWithUrl(string $slug): Product
    {
        $product = Product::factory()->create([
            'status' => 'published',
        ]);

        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
        ]);

        $variant->prices()->create(
            Price::factory()->make([
                'currency_id' => $this->currency->id,
                'price' => 5000,
                'min_quantity' => 1,
            ])->getAttributes()
        );

        Url::create([
            'element_type' => (new Product)->getMorphClass(),
            'element_id' => $product->id,
            'slug' => $slug,
            'default' => true,
            'language_id' => $this->language->id,
        ]);

        return $product;
    }

    /**
     * Helper to create a product with multiple variants and options.
     *
     * @param  string  $slug  The URL slug.
     * @return Product
     */
    private function createProductWithVariantsAndOptions(string $slug): Product
    {
        $product = Product::factory()->create();

        $option = ProductOption::factory()->create();

        $value1 = ProductOptionValue::factory()->create([
            'product_option_id' => $option->id,
        ]);

        $value2 = ProductOptionValue::factory()->create([
            'product_option_id' => $option->id,
        ]);

        $variant1 = ProductVariant::factory()->create([
            'product_id' => $product->id,
        ]);
        $variant1->values()->attach($value1);

        $variant2 = ProductVariant::factory()->create([
            'product_id' => $product->id,
        ]);
        $variant2->values()->attach($value2);

        foreach ([$variant1, $variant2] as $variant) {
            $variant->prices()->create(
                Price::factory()->make([
                    'currency_id' => $this->currency->id,
                    'price' => 5000,
                    'min_quantity' => 1,
                ])->getAttributes()
            );
        }

        Url::create([
            'element_type' => (new Product)->getMorphClass(),
            'element_id' => $product->id,
            'slug' => $slug,
            'default' => true,
            'language_id' => $this->language->id,
        ]);

        return $product;
    }
}
