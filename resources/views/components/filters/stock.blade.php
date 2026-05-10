@props(['counts' => [], 'prefix' => '', 'selectedStock' => null])

@php
    $inCount = $counts['in'] ?? 0;
    $outCount = $counts['out'] ?? 0;
    
    $inDisabled = $inCount === 0 && $selectedStock !== 'in';
    $outDisabled = $outCount === 0 && $selectedStock !== 'out';
@endphp

<x-filters.accordion :title="__('product.product-page.availability')">
    <div class="flex items-center mb-2">
        <input type="radio" class="text-primary-500 mr-2 disabled:opacity-50" wire:model.live="stock" value="in"
            id="{{ $prefix }}-stock-in" @if($inDisabled) disabled @endif>
        <label for="{{ $prefix }}-stock-in" class="flex items-center gap-1 @if($inDisabled) text-gray-400 cursor-not-allowed @else cursor-pointer @endif">
            {{ __('product.product-page.in_stock') }} <span
                class="text-xs text-gray-400">({{ $inCount }})</span>
        </label>
    </div>

    <div class="flex items-center mb-2">
        <input type="radio" class="text-primary-500 mr-2 disabled:opacity-50" wire:model.live="stock" value="out"
            id="{{ $prefix }}-stock-out" @if($outDisabled) disabled @endif>
        <label for="{{ $prefix }}-stock-out" class="flex items-center gap-1 @if($outDisabled) text-gray-400 cursor-not-allowed @else cursor-pointer @endif">
            {{ __('product.product-page.out_of_stock')  }} <span
                class="text-xs text-gray-400">({{ $outCount }})</span>
        </label>
    </div>

    <div class="flex items-center mb-2">
        <input type="radio" class="text-primary-500 mr-2" wire:model.live="stock" value="" id="{{ $prefix }}-stock-all">
        <label for="{{ $prefix }}-stock-all" class="cursor-pointer flex items-center gap-1">
            {{ __('product.product-page.all') }} <span
                class="text-xs text-gray-400">({{ $inCount + $outCount }})</span>
        </label>
    </div>
</x-filters.accordion>