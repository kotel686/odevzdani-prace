<?php

namespace App\Filament\Fabricator\PageBlocks;

use App\Services\ProductPricingService;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Illuminate\Support\Collection as SupportCollection;
use Lunar\Models\Collection;
use Lunar\Models\Currency;
use Lunar\Models\CustomerGroup;
use Lunar\Models\Product;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

/**
 * Class ProductCarouselBlock
 * Handles the configuration and data preparation for the product carousel page block.
 * Supports manual product selection, fetching from a collection, or fetching products on sale.
 */
class ProductCarouselBlock extends PageBlock
{
    /**
     * Get the block schema for the Filament form.
     *
     * @return Block
     */
    public static function getBlockSchema(): Block
    {
        return Block::make('product-carousel')
            ->label(__('blocks.product_carousel.label'))
            ->schema([
                TextInput::make('title')
                    ->label(__('blocks.product_carousel.title'))
                    ->required(),
                Textarea::make('description')
                    ->label(__('blocks.product_carousel.description')),

                Radio::make('source_type')
                    ->label(__('blocks.product_carousel.source_type') ?? 'Data Source')
                    ->options([
                        'products' => __('blocks.product_carousel.specific_products') ?? 'Specific Products',
                        'collection' => __('blocks.product_carousel.specific_collection') ?? 'Specific Collection',
                        'sale' => __('blocks.product_carousel.sale_products') ?? 'Products in Sale',
                    ])
                    ->default('products')
                    ->inline()
                    ->live(),

                Select::make('products')
                    ->label(__('blocks.product_carousel.select_products'))
                    ->multiple()
                    ->searchable()
                    ->getSearchResultsUsing(fn (string $search) => Product::where('status', 'published')
                        ->where('attribute_data->name', 'like', "%{$search}%")
                        ->limit(50)
                        ->get()
                        ->mapWithKeys(fn ($product) => [$product->id => $product->translateAttribute('name')])
                    )
                    ->getOptionLabelsUsing(fn (array $values) => Product::whereIn('id', $values)
                        ->get()
                        ->mapWithKeys(fn ($product) => [$product->id => $product->translateAttribute('name')])
                    )
                    ->hidden(fn (Get $get) => $get('source_type') !== 'products')
                    ->required(fn (Get $get) => $get('source_type') === 'products'),

                Select::make('collection_id')
                    ->label(__('blocks.product_carousel.select_collection') ?? 'Select Collection')
                    ->searchable()
                    ->getSearchResultsUsing(fn (string $search) => Collection::where('attribute_data->name', 'like', "%{$search}%")
                        ->limit(50)
                        ->get()
                        ->mapWithKeys(fn ($collection) => [$collection->id => $collection->translateAttribute('name')])
                    )
                    ->getOptionLabelUsing(fn ($value): ?string => Collection::find($value)?->translateAttribute('name'))
                    ->hidden(fn (Get $get) => $get('source_type') !== 'collection')
                    ->required(fn (Get $get) => $get('source_type') === 'collection'),

                TextInput::make('collection_limit')
                    ->label(__('blocks.product_carousel.collection_limit') ?? 'Product Limit')
                    ->numeric()
                    ->default(10)
                    ->minValue(1)
                    ->maxValue(50)
                    ->hidden(fn (Get $get) => $get('source_type') !== 'collection')
                    ->required(fn (Get $get) => $get('source_type') === 'collection'),

                TextInput::make('sale_limit')
                    ->label(__('blocks.product_carousel.sale_limit') ?? 'Sale Product Limit')
                    ->numeric()
                    ->default(10)
                    ->minValue(1)
                    ->maxValue(50)
                    ->hidden(fn (Get $get) => $get('source_type') !== 'sale')
                    ->required(fn (Get $get) => $get('source_type') === 'sale'),
            ]);
    }

    /**
     * Mutate the data before passing it to the view.
     * Delegates fetching and formatting to dedicated methods to avoid nesting.
     *
     * @param array $data The raw block data from the database.
     * @return array
     */
    public static function mutateData(array $data): array
    {
        $sourceType = $data['source_type'] ?? 'products';

        $productModels = match ($sourceType) {
            'sale' => self::getSaleProducts($data),
            'collection' => self::getCollectionProducts($data),
            default => self::getSpecificProducts($data),
        };

        return [
            'title' => $data['title'],
            'description' => $data['description'],
            'products' => self::formatProducts($productModels),
        ];
    }

 /**
     * Fetch products that are currently on sale for the ACTIVE user's customer group and currency.
     * Includes a fallback to global price tiers (where customer_group_id is null).
     *
     * @param array $data The block configuration data.
     * @return SupportCollection
     */
    private static function getSaleProducts(array $data): SupportCollection
    {
        $limit = $data['sale_limit'] ?? 10;
        
        $activeCurrency = app()->bound('activeStorefrontCurrency')
            ? app('activeStorefrontCurrency')
            : Currency::getDefault();

        $groupIds = []; 
        
        $user = auth()->user();

        if ($user && method_exists($user, 'customers')) {
            $groups = $user->customers->flatMap->customerGroups;
            $groupIds = $groups->pluck('id')->toArray();
        } else {
            $defaultGroup = CustomerGroup::getDefault();
            if ($defaultGroup) {
                $groupIds[] = $defaultGroup->id;
            }
        }

        $groupIds = array_unique(array_filter($groupIds));

        return Product::where('status', 'published')
            ->whereHas('variants.prices', function ($query) use ($activeCurrency, $groupIds) {
                $query->where('currency_id', $activeCurrency?->id)
                      ->where(function ($q) use ($groupIds) {
                          $q->whereNull('customer_group_id');
                          
                          if (!empty($groupIds)) {
                              $q->orWhereIn('customer_group_id', $groupIds);
                          }
                      })
                      ->whereNotNull('compare_price')
                      ->whereColumn('compare_price', '>', 'price');
            })
            ->with(['variants.prices', 'thumbnail', 'defaultUrl'])
            ->limit($limit)
            ->get();
    }

    /**
     * Fetch products belonging to a specific collection.
     * Utilizes early returns to prevent nesting.
     *
     * @param array $data The block configuration data.
     * @return SupportCollection
     */
    private static function getCollectionProducts(array $data): SupportCollection
    {
        if (empty($data['collection_id'])) {
            return collect();
        }

        $collection = Collection::find($data['collection_id']);
        
        if (!$collection) {
            return collect();
        }

        $limit = $data['collection_limit'] ?? 10;

        return $collection->products()
            ->where('status', 'published')
            ->with(['variants.prices', 'thumbnail', 'defaultUrl'])
            ->limit($limit)
            ->get();
    }

    /**
     * Fetch manually selected products.
     * Utilizes early returns to prevent unnecessary queries.
     *
     * @param array $data The block configuration data.
     * @return SupportCollection
     */
    private static function getSpecificProducts(array $data): SupportCollection
    {
        $productIds = $data['products'] ?? [];

        if (empty($productIds)) {
            return collect();
        }

        return Product::whereIn('id', $productIds)
            ->where('status', 'published')
            ->with(['variants.prices', 'thumbnail', 'defaultUrl'])
            ->get();
    }

    /**
     * Format the Eloquent product models into a standardized array for the view component.
     *
     * @param SupportCollection $products The collection of Lunar products.
     * @return array
     */
    private static function formatProducts(SupportCollection $products): array
    {
        return $products->map(function ($product) {
            $defaultVariant = $product->variants->first();
            $variantCount = $product->variants->count();

            $url = route('product.view', $product->defaultUrl->slug); 

            $pricingData = app(ProductPricingService::class)->getPricingData($defaultVariant);

            return [
                'id' => $product->id,
                'variant_id' => $defaultVariant?->id,
                'name' => $product->translateAttribute('name'),
                'description' => $product->translateAttribute('description'),
                'price' => $pricingData['current']?->formatted(),
                'price_with_tax' => $pricingData['currentWithTax']?->formatted(),
                'has_discount' => $pricingData['hasDiscount'],
                'is_fallback_price' => $pricingData['isFallback'] ?? false,
                'strike_through_price' => $pricingData['strikeThrough']?->formatted(),
                'image' => $product->thumbnail?->getUrl() ?? asset('images/placeholder.jpg'),
                'badge' => $product->badge ?? null,
                'in_stock' => $product->variants->sum('stock') > 0,
                'has_multiple_variants' => $variantCount > 1,
                'url' => $url,
            ];
        })->toArray();
    }
}