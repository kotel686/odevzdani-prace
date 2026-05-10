@props(['collection'])

@php
    // Use the children relationship built by toTree()
    $children = $collection->children;
    $hasChildren = $children->count() > 0;
@endphp

<div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative group/item">

    <div
        class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 rounded-lg hover:bg-gray-50 hover:text-primary transition-colors cursor-pointer">
        <a href="{{ route('collection.view', $collection->defaultUrl->slug) }}" wire:navigate
            class="flex-1 whitespace-nowrap">
            {{ $collection->translateAttribute('name') }}
        </a>

        @if ($hasChildren)
            <svg class="w-4 h-4 ml-2 -rotate-90 text-gray-400 group-hover/item:text-primary" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        @endif
    </div>

    @if ($hasChildren)
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-x-1" x-transition:enter-end="opacity-100 translate-x-0"
            x-cloak {{-- Level 2+ fly out to the right of Level 1 --}} class="absolute left-full top-0 z-[60] w-56 pl-1">
            <div class="bg-white border border-gray-100 shadow-xl rounded-xl p-2">
                @foreach ($children as $child)
                    <x-header.desktop-item :collection="$child" />
                @endforeach
            </div>
        </div>
    @endif
</div>
