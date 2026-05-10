<div class="min-h-screen container mx-auto py-12 px-4 sm:px-6 lg:px-8">

    {{-- Back Navigation --}}
    <div class="mb-8">
        <a href="{{ route('blog.index') }}" wire:navigate
            class="text-primary-600 hover:text-primary-700 font-medium inline-flex items-center transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to blog
        </a>
    </div>

    {{-- Article Content --}}
    <article class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        @if($post->banner)
            <img src="{{ $this->resolveBannerUrl($post) }}" alt="{{ $post->title }}"
                class="w-full h-64 sm:h-96 object-cover">
        @endif

        <div class="p-8 sm:p-12">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                @if($post->category)
                    <span
                        class="text-sm text-primary-700 font-medium bg-primary-50 border border-primary-100 px-3 py-1 rounded-full">
                        {{ $post->category->name }}
                    </span>
                @endif
                <span class="text-sm text-gray-500 font-medium">
                    {{ $post->published_at->format('F j, Y') }} • By {{ $post->author?->name ?? 'Admin' }}
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 tracking-tight mb-8">
                {{ $post->title }}
            </h1>

            {{-- Tailwind Typography is required here to render the Filament HTML properly --}}
            <div class="prose prose-lg prose-primary max-w-none text-gray-600">
                {!! $post->content !!}
            </div>
        </div>
    </article>
</div>