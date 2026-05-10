<select wire:model.live="sort" {{ $attributes->merge(['class' => 'border rounded p-2']) }}>
    <option value="latest">{{ __('product.sort.lastest') }}</option>
    <option value="price_low">{{ __('product.sort.price_low') }}</option>
    <option value="price_high">{{ __('product.sort.price_high') }}</option>
</select>