@props(['brands', 'counts' => [], 'prefix' => '', 'selectedBrands' => []])

<x-filters.accordion title="{{ __('product.product-page.brand') }}">
    @foreach ($brands as $brand)
        @php 
            $id = "{$prefix}-brand-" . \Str::slug($brand); 
            $count = $counts[$brand] ?? 0;
            $isSelected = in_array($brand, $selectedBrands);
            $isDisabled = $count === 0 && !$isSelected;
        @endphp

        <div class="flex items-center outline-none mb-2">
            <input type="checkbox" wire:model.live="brand" value="{{ $brand }}" id="{{ $id }}"
                class="mr-2 text-primary-500 disabled:opacity-50" 
                @if($isDisabled) disabled @endif />
            <label for="{{ $id }}" class="flex items-center gap-1 @if($isDisabled) text-gray-400 cursor-not-allowed @else cursor-pointer @endif">
                {{ $brand }}
                <span class="text-xs text-gray-400">({{ $count }})</span>
            </label>
        </div>
    @endforeach
</x-filters.accordion>