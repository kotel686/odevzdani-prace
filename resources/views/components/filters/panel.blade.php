@props([
    'brands', 
    'optionGroups', 
    'counts' => [], 
    'prefix' => '', 
    'selectedBrands' => [], 
    'selectedOptions' => [], 
    'selectedStock' => null,
    'initialFilters' => [] 
])

@php
    $brandCounts = $counts['brands'] ?? [];
    $stockCounts = $counts['stock'] ?? [];
    $optionCounts = $counts['options'] ?? [];

    // Check against locked initial state instead of dynamic counts
    $shouldShowBrands = !empty($initialFilters['brands']);
    $shouldShowStock = $initialFilters['stock'] ?? false;
@endphp

{{-- Brand Filter --}}
@if($shouldShowBrands)
    <x-filters.brand 
        :brands="$brands" 
        :counts="$brandCounts" 
        :selectedBrands="$selectedBrands"
        :prefix="$prefix" 
    />
@endif

{{-- Options Filters --}}
@foreach ($optionGroups as $option)
    @php
        // Check if this option group had ANY values in the initial collection load
        $groupWasInitiallyAvailable = collect($option->values)
            ->contains(fn($val) => in_array($val->id, $initialFilters['options'] ?? []));
    @endphp

    @if($groupWasInitiallyAvailable)
        <x-filters.options 
            :optionGroups="[$option]" 
            :counts="$optionCounts" 
            :selectedOptions="$selectedOptions"
            :prefix="$prefix" 
            wire:key="{{ $prefix }}-filter-{{ $option->id }}"
        />
    @endif
@endforeach

{{-- Stock Filter --}}
@if($shouldShowStock)
    <x-filters.stock 
        :counts="$stockCounts" 
        :selectedStock="$selectedStock" 
        :prefix="$prefix" 
    />
@endif