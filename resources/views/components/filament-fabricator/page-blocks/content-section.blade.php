@aware(['page'])
@props(['title', 'content', 'anchor', 'is_contained', 'custom_class'])

<section @if ($anchor) id="{{ $anchor }}" @endif
    class="py-12 {{ $custom_class ?? '' }} bg-gray-50 ">
    <div class="{{ $is_contained ? 'container mx-auto max-w-4xl shadow-md bg-white p-8' : 'w-full' }}">
        @if ($title)
            <h2 class="text-3xl font-bold mb-8 text-gray-900">
                {{ $title }}
            </h2>
        @endif

        <div class="prose prose-lg prose-primary max-w-none text-gray-700">
            {!! $content !!}
        </div>
    </div>
</section>
