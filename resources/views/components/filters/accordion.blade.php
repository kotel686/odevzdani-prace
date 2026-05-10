@props(['title', 'expanded' => false])

<div x-data="{ expanded: {{ $expanded ? 'true' : 'false' }} }" class="border-b border-gray-200 py-4 mb-2">
    <h3>
        {{-- Toggle Button --}}
        <button @click="expanded = !expanded" type="button"
            class="flex w-full items-center justify-between text-left font-semibold text-gray-900 focus:outline-none"
            :aria-expanded="expanded.toString()">
            <span>{{ $title }}</span>
            <span class="ml-6 flex items-center">
                {{-- Chevron icon that rotates when open --}}
                <svg :class="{'rotate-180': expanded, 'rotate-0': !expanded}"
                    class="h-5 w-5 transform transition-transform duration-200 text-gray-500" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </span>
        </button>
    </h3>

    {{-- Collapsible Content Area --}}
    <div x-show="expanded" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" class="pt-4"
        style="display: {{ $expanded ? 'block' : 'none' }};">
        {{ $slot }}
    </div>
</div>