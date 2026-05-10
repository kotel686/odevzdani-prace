<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Lunar\Models\ProductOptionValue;

/**
 * Trait for handling product database-level filtering and sorting.
 */
trait ProductFilterable
{
    /**
     * Apply brand filters to the query.
     */
    public function applyBrandFilter(Builder $query, array $selectedBrands): Builder
    {
        if (!empty($selectedBrands) && !in_array('none', $selectedBrands)) {
            $query->whereHas('brand', fn($q) => $q->whereIn('name', $selectedBrands));
        }

        return $query;
    }

    /**
     * Apply stock availability filters.
     */
    public function applyStockFilter(Builder $query, ?string $stockStatus): Builder
    {
        if ($stockStatus === 'in') {
            $query->whereHas('variants', fn($q) => $q->where('stock', '>', 0));
        } elseif ($stockStatus === 'out') {
            $query->whereHas('variants', fn($q) => $q->where('stock', '<=', 0));
        }

        return $query;
    }

    /**
     * Apply attribute/option filters via nested whereHas.
     * Fixed table name to match Lunar's schema.
     */
    public function applyOptionFilter(Builder $query, array $selectedOptions, ?int $excludeOptionId = null): Builder
    {
        foreach ($selectedOptions as $optionId => $selectedValueIds) {
            if ($excludeOptionId && $optionId == $excludeOptionId) continue;

            $selectedValueIds = array_filter((array) $selectedValueIds);
            if (empty($selectedValueIds)) continue;

            $query->whereHas('variants.values', function ($q) use ($selectedValueIds) {
                $table = (new ProductOptionValue())->getTable();
                $q->whereIn("{$table}.id", $selectedValueIds);
            });
        }

        return $query;
    }
}