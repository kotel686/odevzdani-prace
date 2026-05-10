<?php

namespace Tests\Feature\Traits;

use App\Traits\FetchesUrls;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Models\Language;
use Lunar\Models\Product;
use Lunar\Models\Url;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Unit tests for the FetchesUrls trait covering URL slug resolution
 * with element type filtering and eager loading.
 */
#[Group('traits.fetches-urls')]
class FetchesUrlsTest extends TestCase
{
    use RefreshDatabase;
    use FetchesUrls;

    private Language $language;

    protected function setUp(): void
    {
        parent::setUp();

        $this->language = Language::factory()->create(['default' => true, 'code' => 'en']);
    }

    /**
     * Test that fetchUrl returns the URL model for a valid slug.
     */
    public function test_fetch_url_returns_model_for_valid_slug(): void
    {
        $product = Product::factory()->create();

        Url::create([
            'element_type' => (new Product)->getMorphClass(),
            'element_id' => $product->id,
            'slug' => 'test-product',
            'default' => true,
            'language_id' => $this->language->id,
        ]);

        $result = $this->fetchUrl('test-product', (new Product)->getMorphClass());

        $this->assertNotNull($result);
        $this->assertEquals('test-product', $result->slug);
        $this->assertEquals($product->id, $result->element_id);
    }

    /**
     * Test that fetchUrl returns null for a non-existent slug.
     */
    public function test_fetch_url_returns_null_for_invalid_slug(): void
    {
        $result = $this->fetchUrl('nonexistent', (new Product)->getMorphClass());

        $this->assertNull($result);
    }

    /**
     * Test that fetchUrl filters by element type.
     */
    public function test_fetch_url_filters_by_element_type(): void
    {
        $product = Product::factory()->create();

        Url::create([
            'element_type' => (new Product)->getMorphClass(),
            'element_id' => $product->id,
            'slug' => 'shared-slug',
            'default' => true,
            'language_id' => $this->language->id,
        ]);

        // Should not find when querying with wrong type
        $result = $this->fetchUrl('shared-slug', 'App\\Models\\Collection');
        $this->assertNull($result);

        // Should find with correct type
        $result = $this->fetchUrl('shared-slug', (new Product)->getMorphClass());
        $this->assertNotNull($result);
    }

}
