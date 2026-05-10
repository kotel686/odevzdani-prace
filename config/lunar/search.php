<?php

use Lunar\Models\Brand;
use Lunar\Models\Collection;
use Lunar\Models\Customer;
use Lunar\Models\Order;
use Lunar\Models\Product;
use Lunar\Models\ProductOption;
use Lunar\Search\BrandIndexer;
use Lunar\Search\CollectionIndexer;
use Lunar\Search\CustomerIndexer;
use Lunar\Search\OrderIndexer;
use Lunar\Search\ProductIndexer;
use Lunar\Search\ProductOptionIndexer;

return [

    /*
    |--------------------------------------------------------------------------
    | Models for indexing
    |--------------------------------------------------------------------------
    */
    'models' => [
        Brand::class,
        Collection::class,
        Customer::class,
        Order::class,
        Product::class,
        ProductOption::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Facets
    |--------------------------------------------------------------------------
    |
    | Define which indexed fields should be available as facets for each model.
    | These will be returned in the SearchResults object.
    |
    */
    'facets' => [
        Product::class => [
            'brand' => [
                'label' => 'Brand',
            ],
            'stock_status' => [
                'label' => 'Availability',
            ],
            'option_value_ids' => [
                'label' => 'Options',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Search engine mapping
    |--------------------------------------------------------------------------
    */
    'engine_map' => [
        // Product::class => 'meilisearch',
    ],

    'indexers' => [
        Brand::class => BrandIndexer::class,
        Collection::class => CollectionIndexer::class,
        Customer::class => CustomerIndexer::class,
        Order::class => OrderIndexer::class,
        Product::class => ProductIndexer::class,
        ProductOption::class => ProductOptionIndexer::class,
    ],

];