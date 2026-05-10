@props([
    'show_statistics' => true,
    'show_references' => true,
    'show_industries' => true,
    'references' => [],
    'statistics' => [],
    'industries' => [],
    'title' => null,
    'subtitle' => null,
])

<section class="py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-6">
        
        {{-- Header: Clean & Centered --}}
        <div class="text-center max-w-4xl mx-auto mb-20">
            <div class="inline-flex items-center justify-center p-4 bg-primary-50 rounded-xl mb-6 shadow-sm">
                <x-heroicon-o-chat-bubble-bottom-center-text class="h-10 w-10 text-primary-500" />
            </div>
            <h2 class="text-4xl md:text-6xl font-black text-gray-900 tracking-tight mb-6">
                {{ $title ?? __('blocks.references.label') }}
            </h2>
            @if($subtitle)
                <p class="text-xl text-gray-500 font-medium leading-relaxed max-w-2xl mx-auto">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        {{-- Statistics: Elevated Red Impact --}}
        @if($show_statistics && count($statistics) > 0)
            <div class="grid gap-8 mb-24 justify-center [grid-template-columns:repeat(auto-fit,minmax(220px,1fr))] max-w-6xl mx-auto">
                    @foreach ($statistics as $stat)
                    <div class="bg-white p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-gray-50 text-center hover:shadow-2xl hover:shadow-primary-500/10 transition-all duration-500">
                        <div class="text-5xl font-black text-primary-500 mb-3 tracking-tighter">{{ $stat['number'] }}</div>
                        <div class="text-sm font-bold uppercase tracking-widest text-gray-400">{{ $stat['label'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Testimonials: Shadowed Cards with Red Detailing --}}
        @if($show_references && count($references) > 0)
            <div class="grid lg:grid-cols-2 gap-12 mb-24">
                @foreach ($references as $reference)
                    <div class="group bg-white p-12 rounded-3xl shadow-[0_30px_60px_rgba(0,0,0,0.04)] border border-gray-100 hover:border-primary-200 transition-all duration-500 relative flex flex-col justify-between">
                        
                        {{-- Large Decorative Red Quote --}}
                        <div class="absolute -top-6 -left-4 text-primary-500/10 group-hover:text-primary-500/20 transition-colors">
                            <svg class="h-32 w-32" fill="currentColor" viewBox="0 0 32 32"><path d="M10 8v8H6v4h4v4H2v-8h4V8h4zm16 0v8h-4v4h4v4h-8v-8h4V8h4z"/></svg>
                        </div>
                        
                        <div class="relative z-10">
                            {{-- Rating Stars in Red --}}
                            <div class="flex items-center space-x-1 mb-8">
                                @for ($i = 0; $i < 5; $i++)
                                    <x-heroicon-s-star class="h-6 w-6 {{ $i < ($reference['rating'] ?? 5) ? 'text-primary-500' : 'text-gray-100' }}" />
                                @endfor
                            </div>
                            
                            <blockquote class="text-2xl text-gray-800 font-bold leading-snug mb-10 tracking-tight">
                                "{{ $reference['testimonial'] }}"
                            </blockquote>
                        </div>

                        <div class="flex items-center pt-10 border-t border-gray-50">
                            <div class="flex-1">
                                <h4 class="text-xl font-black text-gray-900">{{ $reference['author'] }}</h4>
                                <div class="flex flex-wrap items-center gap-2 mt-1">
                                    <span class="text-sm font-extrabold text-primary-500 uppercase tracking-wider">
                                        {{ $reference['position'] }}
                                    </span>
                                    <span class="text-gray-300">•</span>
                                    <span class="text-sm font-bold text-gray-500">{{ $reference['company'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Industry Grid: Minimal Red Accents --}}
        @if($show_industries && count($industries) > 0)
            <div class="bg-gray-50 rounded-3xl p-12 md:p-20">
                <div class="text-center mb-16">
                    <h3 class="text-3xl font-black text-gray-900 mb-4">{{ __('blocks.references.used_in_industries') }}</h3>
                    <p class="text-gray-500 font-medium">{{ __('blocks.references.works_in_all') }}</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    @foreach ($industries as $industry)
                        <div class="bg-white shadow-sm border border-primary-500 rounded-lg p-5 text-center text-sm font-bold text-gray-700 hover:bg-primary-500 hover:text-white hover:border-primary-500 hover:shadow-xl hover:shadow-primary-500/20 transition-all duration-300 cursor-default">
                            {{ $industry['name'] }}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>