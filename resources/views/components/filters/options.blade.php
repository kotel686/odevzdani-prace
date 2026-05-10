@props(['optionGroups', 'counts' => [], 'prefix' => '', 'selectedOptions' => []])

@foreach ($optionGroups as $option)
    <x-filters.accordion :title="$option->translate('name')" wire:key="opt-group-{{ $option->id }}">
        @foreach ($option->values as $value)
            @php 
                $count = (int) ($counts[$value->id] ?? 0);
                // Check if selected using our clean array logic
                $isSelected = in_array($value->id, (array) ($selectedOptions[$option->id] ?? []));
                $isDisabled = $count === 0 && !$isSelected;
                $id = "{$prefix}-opt-{$value->id}";
            @endphp

            <div class="flex items-center mb-2" wire:key="opt-val-{{ $value->id }}">
                <input 
                    type="checkbox"
                    wire:click="toggleOption({{ $option->id }}, {{ $value->id }})"
                    @checked($isSelected)
                    @disabled($isDisabled)
                    id="{{ $id }}"
                    class="text-primary-500 mr-2 disabled:opacity-50 cursor-pointer"
                />
                <label for="{{ $id }}" class="flex items-center gap-1 {{ $isDisabled ? 'text-gray-400 cursor-not-allowed' : 'cursor-pointer' }}">
                    {{ $value->translate('name') }}
                    <span class="text-xs text-gray-400">({{ $count }})</span>
                </label>
            </div>
        @endforeach
    </x-filters.accordion>
@endforeach