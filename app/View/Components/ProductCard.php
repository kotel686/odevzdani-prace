<?php

namespace App\View\Components;

use App\Services\ProductPricingService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Lunar\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class ProductCard
 * * Blade component for displaying a product card.
 * Handles both Lunar Product models and pre-formatted data arrays.
 */
class ProductCard extends Component
{
    /**
     * @var array<string, mixed> The normalized product data ready for the view.
     */
    public array $productData;

    /**
     * @var string The display mode for the card ('grid' or 'list').
     */
    public string $viewMode;

    /**
     * Create a new component instance and validate incoming data.
     *
     * @param Product|array $product  The Lunar product model or pre-formatted array.
     * @param string        $viewMode The display mode for the card ('grid' or 'list').
     *
     * @throws ValidationException If the provided array is missing required keys.
     * @return void
     */
    public function __construct(
        Product|array $product,
        string $viewMode = 'grid'
    ) {
        $this->viewMode = $viewMode;

        if ($product instanceof Product) {
            $this->productData = $this->formatProduct($product);
        } else {
            $this->productData = $this->validateProductArray($product);
        }
    }

    /**
     * Validate and normalize the provided array to ensure view integrity.
     *
     * @param array $data The raw product data array.
     *
     * @throws ValidationException
     * @return array<string, mixed>
     */
    protected function validateProductArray(array $data): array
    {
        // Set default values to prevent undefined key errors in Blade
        $defaults = [
            'id' => null,
            'variant_id' => null,
            'name' => 'Unknown Product',
            'description' => null,
            'price' => null,
            'price_with_tax' => null,
            'has_discount' => false,
            'is_fallback_price' => false,
            'strike_through_price' => null,
            'image' => asset('images/placeholder.jpg'),
            'badge' => null,
            'in_stock' => false,
            'has_multiple_variants' => false,
            'url' => '#',
        ];

        $mergedData = array_merge($defaults, $data);

        // Optional: Hard validation if you want it to fail loudly during development
        Validator::make($mergedData, [
            'name' => 'required|string',
            'url' => 'required|string',
        ])->validate();

        return $mergedData;
    }

    /**
     * Format the Lunar product into a standardized array for the view.
     *
     * @param Product $product The product to format.
     *
     * @return array<string, mixed>
     */
    protected function formatProduct(Product $product): array
    {
        $defaultVariant = $product->variants->first();
        $variantCount = $product->variants->count();

        $pricingData = app(ProductPricingService::class)->getPricingData($defaultVariant);

        return [
            'id' => $product->id,
            'variant_id' => $defaultVariant?->id,
            'name' => $product->translateAttribute('name'),
            'description' => $product->translateAttribute('description'),
            'brand' => $product->brand->name ?? null,
            'category' => $product->category->name ?? null,
            'rating' => $product->rating ?? 0,
            'price' => $pricingData['current']?->formatted(),
            'price_with_tax' => $pricingData['currentWithTax']?->formatted(),
            'has_discount' => $pricingData['hasDiscount'],
            'is_fallback_price' => $pricingData['isFallback'] ?? false,
            'strike_through_price' => $pricingData['strikeThrough']?->formatted(),
            'image' => $product->thumbnail?->getUrl('medium') ?? asset('images/placeholder.jpg'),
            'badge' => $product->badge ?? null,
            'in_stock' => $product->variants->sum('stock') > 0,
            'has_multiple_variants' => $variantCount > 1,
            'url' => route('product.view', $product->defaultUrl->slug),
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.product-card');
    }
}