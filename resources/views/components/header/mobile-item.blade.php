@props(['collection'])

@php
    $url = route('collection.view', $collection->defaultUrl->slug);
    
    /** @var bool $isActive Checks if current URL matches this collection or its children */
    $isActive = request()->url() === $url || str_starts_with(request()->url(), $url . '/');
    
    $children = $collection->children;
    $hasChildren = $children->count() > 0;
@endphp

<li x-data="{ expanded: {{ $isActive ? 'true' : 'false' }} }" class="space-y-2">
    <div class="flex items-center justify-between">
        <a class="block flex-1 text-sm font-medium pl-3 border-l-4 transition {{ $isActive ? 'text-primary-500 border-primary-500' : 'text-gray-900 border-transparent hover:text-primary-500' }}" 
           href="{{ $url }}"
           wire:navigate>
            {{ $collection->translateAttribute('name') }}
        </a>

        @if ($hasChildren)
            <button @click="expanded = !expanded" 
                    class="p-2 -mr-2 transition-colors {{ $isActive ? 'text-primary-500' : 'text-gray-400' }}">
                <svg class="w-4 h-4 transition-transform duration-200" 
                     :class="expanded ? 'rotate-180' : ''"
                     fill="none" 
                     viewBox="0 0 24 24" 
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
        @endif
    </div>

    @if ($hasChildren)
        <ul x-show="expanded" 
            x-cloak 
            x-collapse 
            class="pl-4 space-y-3 border-l border-gray-100 ml-1">
            @foreach ($children as $child)
                {{-- Recursive call --}}
                <x-header.mobile-item :collection="$child" />
            @endforeach
        </ul>
    @endif
</li>