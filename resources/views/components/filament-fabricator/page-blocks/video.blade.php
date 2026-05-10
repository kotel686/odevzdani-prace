@props(['title', 'description' => null, 'url'])

<section class="py-20 bg-neutral text-white">
    <div class="container mx-auto px-4 text-center">

        {{-- Header Area: Centered Title and Description --}}
        <div class="max-w-4xl mx-auto mb-12 space-y-6">
            <h2 class="text-3xl md:text-5xl font-bold leading-tight text-gray-50">
                {{ $title }}
            </h2>

            @if ($description)
                {{-- mx-auto is key here because prose classes often have a default max-width --}}
                <div class="text-lg md:text-xl leading-relaxed text-gray-200 prose prose-invert max-w-none mx-auto">
                    {!! $description !!}
                </div>
            @endif
        </div>

        {{-- Video Area: full width on mobile, constrained on desktop --}}
        <div class="w-full">
            <div class="rounded-xl overflow-hidden shadow-2xl border border-white/10 mx-auto max-w-full md:max-w-[60%]">
                <x-embed :url="$url" aspect-ratio="16:9" />
            </div>
        </div>

    </div>
</section>
