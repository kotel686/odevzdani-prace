<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CollectionPage;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Livewire\Livewire;
use Lunar\Models\Collection;
use Lunar\Models\Language;
use Lunar\Models\Url;
use Lunar\Search\Facades\Search;
use Mockery;
use Tests\TestCase;

/**
 * Class CollectionPageTest
 *
 * Tests the functionality and state management of the CollectionPage Livewire component.
 */
class CollectionPageTest extends TestCase
{
    use RefreshDatabase;


     /* Set up the test environment.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Mock the Lunar Search facade to prevent "NULL driver" exceptions.
        $mockBuilder = Mockery::mock();
        $mockBuilder->shouldReceive('filter')->andReturnSelf();
        $mockBuilder->shouldReceive('perPage')->andReturnSelf();
        $mockBuilder->shouldReceive('sort')->andReturnSelf();
        
        // Return a dummy object containing empty facets, hits, and the required links string.
        $mockBuilder->shouldReceive('get')->andReturn((object) [
            'facets' => [],
            'hits' => [],
            'links' => '', // <-- Added this to satisfy the Blade view
        ]);

        Search::shouldReceive('query')->andReturn($mockBuilder);
    }

    /**
     * Set up the necessary models for testing the FetchesUrls trait.
     * Includes the creation of a default language required by Lunar.
     *
     * @return Collection
     */
    protected function setupCollectionWithUrl(): Collection
    {
        $language = Language::factory()->create([
            'default' => true,
            'code' => 'en',
        ]);

        $collection = Collection::factory()->create();
        
        Url::factory()->create([
            'slug' => 'test-collection',
            'element_type' => $collection->getMorphClass(),
            'element_id' => $collection->id,
            'language_id' => $language->id,
        ]);

        return $collection;
    }

    /**
     * Test that the component mounts successfully with a valid slug.
     *
     * @return void
     */
    public function test_it_mounts_with_valid_slug(): void
    {
        $this->setupCollectionWithUrl();

        Livewire::test(CollectionPage::class, ['slug' => 'test-collection'])
            ->assertStatus(Response::HTTP_OK)
            ->assertSet('collection.id', function ($value) {
                return $value !== null;
            });
    }

    /**
     * Test that the component aborts with a 404 when given an invalid slug.
     *
     * @return void
     */
    public function test_it_returns_404_for_invalid_slug(): void
    {
        Livewire::test(CollectionPage::class, ['slug' => 'invalid-slug'])
            ->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * Test that updating the brand property resets the pagination.
     *
     * @return void
     */
    public function test_updating_brand_resets_pagination(): void
    {
        $this->setupCollectionWithUrl();

        Livewire::test(CollectionPage::class, ['slug' => 'test-collection'])
            ->set('paginators.page', 3)
            ->set('brand', ['brand-1'])
            ->assertSet('paginators.page', 1);
    }

    /**
     * Test that updating the stock property resets the pagination.
     *
     * @return void
     */
    public function test_updating_stock_resets_pagination(): void
    {
        $this->setupCollectionWithUrl();

        Livewire::test(CollectionPage::class, ['slug' => 'test-collection'])
            ->set('paginators.page', 2)
            ->set('stock', 'in-stock')
            ->assertSet('paginators.page', 1);
    }

    /**
     * Test that the toggleOption method correctly adds and removes values.
     *
     * @return void
     */
    public function test_toggle_option_adds_and_removes_values_and_resets_page(): void
    {
        $this->setupCollectionWithUrl();

        Livewire::test(CollectionPage::class, ['slug' => 'test-collection'])
            ->set('paginators.page', 2)
            ->call('toggleOption', 1, 100)
            ->assertSet('selectedOptionValues', [1 => [100]])
            ->assertSet('paginators.page', 1)
            ->call('toggleOption', 1, 101)
            ->assertSet('selectedOptionValues', [1 => [100, 101]])
            ->call('toggleOption', 1, 100)
            ->assertSet('selectedOptionValues', [1 => [101]]);
    }

    /**
     * Test the computed isFiltered property reacts correctly to state changes.
     *
     * @return void
     */
    public function test_is_filtered_computed_property_works_correctly(): void
    {
        $this->setupCollectionWithUrl();

        Livewire::test(CollectionPage::class, ['slug' => 'test-collection'])
            ->assertSet('isFiltered', false)
            ->set('brand', ['brand-1'])
            ->assertSet('isFiltered', true)
            ->set('brand', [])
            ->set('stock', 'out-of-stock')
            ->assertSet('isFiltered', true)
            ->set('stock', null)
            ->call('toggleOption', 1, 100)
            ->assertSet('isFiltered', true)
            ->call('toggleOption', 1, 100)
            ->assertSet('isFiltered', false);
    }
}