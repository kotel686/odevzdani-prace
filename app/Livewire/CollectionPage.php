<?php

namespace App\Livewire;

use App\Models\Product;
use App\Traits\FetchesUrls;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
use Lunar\Models\Collection as CollectionModel;
use MeiliSearch\Endpoints\Indexes;

/**
 * Class CollectionPage
 *
 * Handles product listing, filtering via Meilisearch, and manual pagination.
 */
class CollectionPage extends Component
{
    use FetchesUrls, WithPagination;

    /** @var string Current sort method */
    public string $sort = 'latest';

    /** @var array Filtered brand slugs */
    public array $brand = [];

    /** @var array Selected option value IDs */
    public array $selectedOptionValues = [];

    /** @var string|null Stock filter status */
    public ?string $stock = null;

    /** @var int Pagination limit */
    protected int $perPage = 12;

    /**
     * Determine whether any filter is currently active.
     *
     * @return bool
     */
    #[Computed]
    public function isFiltered(): bool
    {
        return ! empty($this->brand)
            || ! empty($this->stock)
            || collect($this->selectedOptionValues)->flatten()->filter()->isNotEmpty();
    }

    /**
     * Extract facet counts from the raw Meilisearch response.
     *
     * * @return array<string, array>
     */
    #[Computed]
    public function counts(): array
    {
        // The raw response from your dump uses 'facetDistribution'
        $facets = $this->searchResponse['facetDistribution'] ?? [];

        return [
            'brands' => $facets['brand'] ?? [],
            'stock' => $facets['stock_status'] ?? [],
            'options' => $facets['option_value_ids'] ?? [],
        ];
    }

    /**
     * Retrieve the Lunar collection associated with the current URL.
     */
    #[Computed]
    public function collection(): ?CollectionModel
    {
        return $this->url?->element;
    }

    /** @var array Filters available on initial load to prevent UI flickering */
    public array $initialAvailableFilters = [
        'brands' => [],
        'options' => [],
        'stock' => false,
    ];

    /** @var array Mapping of properties to the URL query string */
    protected $queryString = [
        'brand' => ['except' => []],
        'selectedOptionValues' => ['except' => []],
        'stock' => ['except' => null],
        'sort' => ['except' => 'latest'],
    ];

    /**
     * Set up the component state.
     */
    public function mount(?string $slug = null): void
    {
        if ($slug) {
            $this->url = $this->fetchUrl($slug, (new CollectionModel)->getMorphClass(), ['element']);
            if (! $this->url) {
                abort(404);
            }
        }

        $this->loadInitialFilters();
    }

    /**
     * Load the initial facet distribution from Meilisearch.
     */
    protected function loadInitialFilters(): void
    {
        $collectionId = $this->url?->element_id;

        $results = Product::search('', function (Indexes $meilisearch, $query, $options) use ($collectionId) {
            $options['facets'] = ['brand', 'option_value_ids', 'stock_status'];
            if ($collectionId) {
                $options['filter'] = "collection_ids = {$collectionId}";
            }

            return $meilisearch->search($query, $options);
        })->raw();

        $facets = $results['facetDistribution'] ?? [];

        $this->initialAvailableFilters['brands'] = array_keys($facets['brand'] ?? []);
        $this->initialAvailableFilters['options'] = array_keys($facets['option_value_ids'] ?? []);
        $this->initialAvailableFilters['stock'] = ! empty($facets['stock_status'] ?? []);
    }

    /**
     * Retrieve the raw search response from Meilisearch.
     */
    #[Computed]
    public function searchResponse(): array
    {
        return Product::search('', function (Indexes $meilisearch, $query, $options) {
            $options['facets'] = ['brand', 'option_value_ids', 'stock_status'];
            $options['filter'] = $this->buildFilterString();

            $options['sort'] = match ($this->sort) {
                'price_low' => ['price:asc'],
                'price_high' => ['price:desc'],
                default => ['created_at:desc'],
            };

            $options['hitsPerPage'] = $this->perPage;
            $options['page'] = $this->getPage();

            return $meilisearch->search($query, $options);
        })->raw();
    }

    /**
     * Fetch products and wrap them in a paginator for the view.
     */
    #[Computed]
    public function products(): LengthAwarePaginator
    {
        $response = $this->searchResponse;
        $hits = collect($response['hits'] ?? []);
        $ids = $hits->pluck('id')->toArray();
        $total = $response['totalHits'] ?? 0;

        if (empty($ids)) {
            return new LengthAwarePaginator([], $total, $this->perPage, $this->getPage());
        }

        // Fetch Eloquent models and maintain Meilisearch sort order
        $products = Product::whereIn('id', $ids)
            ->with(['thumbnail', 'brand', 'variants.prices.currency'])
            ->get()
            ->sortBy(fn ($p) => array_search($p->id, $ids))
            ->values(); // Reset keys to ensure correct serialization

        return new LengthAwarePaginator(
            $products,
            $total,
            $this->perPage,
            $this->getPage(),
            ['path' => request()->url()]
        );
    }

    /**
     * Handle the toggling of product option values.
     *
     * * @param int|string $optionId
     * @param  int|string  $valueId
     */
    public function toggleOption($optionId, $valueId): void
    {
        $values = (array) ($this->selectedOptionValues[$optionId] ?? []);

        if (in_array($valueId, $values)) {
            $this->selectedOptionValues[$optionId] = array_values(array_diff($values, [$valueId]));
        } else {
            $this->selectedOptionValues[$optionId][] = $valueId;
        }

        // Reset pagination so a filter change doesn't leave the user on an out-of-range page.
        $this->resetPage();
    }

    /**
     * Construct the filter string for the Meilisearch engine.
     */
    protected function buildFilterString(): string
    {
        $filters = [];

        if ($this->url) {
            $filters[] = "collection_ids = {$this->url->element_id}";
        }

        if (! empty($this->brand)) {
            $brandValues = collect($this->brand)->map(fn ($b) => "'$b'")->implode(',');
            $filters[] = "brand IN [{$brandValues}]";
        }

        if ($this->stock) {
            $filters[] = "stock_status = '{$this->stock}'";
        }

        $allOptions = collect($this->selectedOptionValues)->flatten()->filter();
        if ($allOptions->isNotEmpty()) {
            $optionValues = $allOptions->map(fn ($o) => "'$o'")->implode(',');
            $filters[] = "option_value_ids IN [{$optionValues}]";
        }

        return implode(' AND ', $filters);
    }

    /**
     * Reset pagination when filters change.
     */
    public function updatedBrand(): void
    {
        $this->resetPage();
    }

    public function updatedStock(): void
    {
        $this->resetPage();
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        // Computed properties are automatically available in the view as $this->products
        return view('livewire.collection-page');
    }
}
