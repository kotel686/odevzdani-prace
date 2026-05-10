<?php

namespace App\Livewire;

use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;
use Lunar\Models\Product;
use Lunar\Search\Facades\Search;
use Throwable;

/**
 * Livewire component for product search using Lunar and Meilisearch.
 * Handles pagination and result hydration without brand metadata.
 */
class SearchPage extends Component
{
    use WithPagination;

    /**
     * Search term bound to the query string.
     * * @var string|null
     */
    public ?string $term = null;

    /**
     * Query string configuration.
     * * @var array<string, array<string, string>>
     */
    protected $queryString = [
        'term' => ['except' => ''],
    ];

    /**
     * Reset pagination when the search term is updated.
     * * @return void
     */
    public function updatingTerm(): void
    {
        $this->resetPage();
    }

    /**
     * Render the search results view.
     * * @return View
     */
    public function render(): View
    {
        if (empty($this->term)) {
            return view('livewire.search-page', [
                'results' => null,
                'products' => collect(),
            ]);
        }

        try {
            /**
             * Execute the search query via Lunar's Search facade.
             */
            $results = Search::query($this->term)
                ->perPage(50)
                ->get();

            // Safely resolve hits to prevent crashes if response format differs
            $hits = is_object($results) && property_exists($results, 'hits') ? $results->hits : [];
            
            $productIds = collect($hits)->pluck('document.id');

            /**
             * Hydrate models from the database.
             */
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->with([
                    'thumbnail',
                    'variants.prices.currency',
                ])
                ->get()
                ->sortBy(fn($product) => array_search($product->id, $productIds->toArray()));

            return view('livewire.search-page', [
                'results' => $results,
                'products' => $products,
            ]);

        } catch (Throwable $e) {
            report($e);

            return view('livewire.search-page', [
                'results' => null,
                'products' => collect(),
                'error' => 'The search service is currently unavailable.'
            ]);
        }
    }
}