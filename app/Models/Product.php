<?php

namespace App\Models;

use Lunar\Models\Product as LunarProduct;

class Product extends LunarProduct
{
/**
 * @return array<string, mixed>
 */
public function toSearchableArray(): array
{
    // Extract the raw numeric decimal from the Lunar Price data type
    $minPrice = $this->variants->flatMap->prices
        ->map(fn($price) => $price->price->decimal) 
        ->min();

    return [
        'id' => $this->id,
        'brand' => $this->brand?->name,
        'collection_ids' => $this->collections->pluck('id')->toArray(),
        'stock_status' => $this->variants->sum('stock') > 0 ? 'in' : 'out',
        'option_value_ids' => $this->variants->flatMap->values->pluck('id')->toArray(),
        
        // Ensure created_at is a timestamp for proper numeric sorting
        'created_at' => $this->created_at->timestamp,
        'price' => (float) ($minPrice ?? 0), 
    ];
}
public function searchableAs(): string
{
    return 'products'; 
}
}
