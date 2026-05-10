<div class="min-h-screen container mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">
            {{ __('blog.blog') }}
        </h1>
        <p class="mt-2 text-lg text-gray-600">
            {{ __('blog.read_latest_news') }}
        </p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-6">
            @foreach($posts as $post)
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
                    @if($post->banner)
                        <img src="{{ $this->resolveBannerUrl($post) }}" alt="{{ $post->title }}"
                            class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <div class="text-sm text-primary-600 font-medium mb-2">
                            {{ $post->category?->name }}
                        </div>
                        <a href="{{ route('blog.show', $post->slug) }}" wire:navigate class="block group">
                            <h2 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">
                                {{ $post->title }}
                            </h2>
                        </a>
                        <p class="text-gray-500 text-sm mb-4">{{ $post->excerpt }}</p>
                        <div class="text-xs text-gray-400">
                            {{ $post->published_at->format('M d, Y') }} • By {{ $post->author?->name }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>