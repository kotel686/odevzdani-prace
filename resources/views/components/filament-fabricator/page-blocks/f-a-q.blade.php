@props([
    'title' => $title ?? __('blocks.faq.label'),
    'subtitle' => $subtitle ?? null,
    'items' => $items ?? [],
])

<section class="py-16 md:py-24 bg-gray-50 border-t border-gray-100">
    <div class="container mx-auto px-6 md:px-12">
        {{-- Section Header --}}
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">{{ $title }}</h2>
            @if ($subtitle)
                <p class="text-lg text-gray-600 mt-4 max-w-2xl mx-auto">{{ $subtitle }}</p>
            @endif
        </div>

        {{-- FAQ List --}}
        <div class="space-y-4">
            @foreach ($items as $index => $item)
            <div 
                x-data="{ open: false }" 
                class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden"
            >
                <button 
                    @click="open = !open" 
                    class="w-full text-left px-6 py-5 flex justify-between items-center focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-opacity-50 group hover:bg-gray-50 transition-colors"
                >
                    <span class="text-lg font-semibold text-gray-900 group-hover:text-primary transition-colors pr-6">
                        {{ $item['question'] ?? '' }}
                    </span>
        
                    <span 
                        class="flex-shrink-0 p-2 rounded-full bg-gray-100 text-gray-500 group-hover:bg-primary/10 group-hover:text-primary transition-all duration-300"
                        :class="{ 'rotate-180 bg-primary/10 text-primary': open }"
                    >
                        <x-heroicon-s-chevron-down class="w-5 h-5" />
                    </span>
                </button>
        
                <div 
                    class="grid transition-all duration-300 ease-in-out text-gray-600"
                    :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
                >
                    <div class="overflow-hidden">
                        <div class="px-6 pb-5 pt-2 border-t border-gray-100 prose prose-sm md:prose-base max-w-none">
                            {!! nl2br(e($item['answer'] ?? '')) !!}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
