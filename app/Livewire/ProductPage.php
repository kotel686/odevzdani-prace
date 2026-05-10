<?php

namespace App\Livewire;

use App\Services\ProductPricingService;
use App\Traits\FetchesUrls;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Lunar\Models\Product;
use Lunar\Models\ProductVariant;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Livewire component for handling the product detail page,
 * including variant selection and reactive pricing logic.
 */
class ProductPage extends Component
{
    use FetchesUrls;

    /**
     * The selected option values for the current product.
     */
    public array $selectedOptionValues = [];

    /**
     * Mount the component and fetch the product by its slug.
     */
    public function mount(string $slug): void
    {
        $this->url = $this->fetchUrl(
            $slug,
            (new Product)->getMorphClass(),
            [
                'element.media',
                'element.variants.basePrices.currency',
                'element.variants.basePrices.priceable',
                'element.variants.values.option',
                'element.variants.taxClass.taxRateAmounts.taxRate',
            ]
        );

        if (! $this->url) {
            abort(404);
        }

        $this->selectedOptionValues = $this->productOptions->mapWithKeys(function ($data) {
            return [$data['option']->id => $data['values']->first()->id];
        })->toArray();
    }

    /**
     * Computed property to get the currently active product variant based on selected options.
     */
    public function getVariantProperty(): ProductVariant
    {
        return $this->product->variants->first(function ($variant) {
            return ! $variant->values->pluck('id')
                ->diff(
                    collect($this->selectedOptionValues)->values()
                )->count();
        });
    }

    /**
     * Computed property to retrieve all pricing data for the active variant.
     * Delegates the calculation to the ProductPricingService.
     *
     * @return array<string, mixed>
     */
    public function getPricingDataProperty(): array
    {
        // Utilizing the service container to resolve our pricing service
        $pricingService = app(ProductPricingService::class);

        return $pricingService->getPricingData($this->variant);
    }

    /**
     * Computed property to return all available option values.
     */
    public function getProductOptionValuesProperty(): Collection
    {
        return $this->product->variants->pluck('values')->flatten();
    }

    /**
     * Computed property to get available product options grouped with their values.
     */
    public function getProductOptionsProperty(): Collection
    {
        return $this->productOptionValues->unique('id')->groupBy('product_option_id')
            ->map(function ($values) {
                return [
                    'option' => $values->first()->option,
                    'values' => $values,
                ];
            })->values();
    }

    /**
     * Computed property to return the product model.
     */
    public function getProductProperty(): Product
    {
        return $this->url->element;
    }

    /**
     * Return all images for the product.
     */
    public function getImagesProperty(): Collection
    {
        return $this->product->media->sortBy('order_column');
    }

    /**
     * Computed property to return the currently active image.
     */
    public function getImageProperty(): ?Media
    {
        if (count($this->variant->images)) {
            return $this->variant->images->first();
        }

        if ($primary = $this->images->first(fn ($media) => $media->getCustomProperty('primary'))) {
            return $primary;
        }

        return $this->images->first();
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.product-page');
    }
}
