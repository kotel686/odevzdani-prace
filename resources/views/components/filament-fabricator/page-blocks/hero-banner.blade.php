@props([
    'title',
    'title_highlight',
    'subtitle',
    'features',
    'primary_button_text',
    'primary_button_url',
    'secondary_button_text',
    'secondary_button_url',
    'image',
    'badge_text',
])



<section class="py-20 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-neutral dark:to-gray-800">
    <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <h1 class="text-4xl md:text-5xl font-bold text-neutral dark:text-white leading-tight">
                        {!! str_replace(
                            $title_highlight,
                            "<span class='text-primary dark:text-blue-400'>{$title_highlight}</span>",
                            $title,
                        ) !!}
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300">
                        {{ $subtitle }}
                    </p>
                </div>

                <div class="space-y-3">
                    @foreach ($features as $feature)
                        <div class="flex items-center space-x-3">
                            <svg class="h-5 w-5 text-primary dark:text-blue-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-neutral dark:text-white">{{ $feature['text'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <x-button size="lg" href="{{ $primary_button_url }}"
                        class="text-lg dark:bg-primary-400 dark:hover:bg-primary-500">
                        {{ $primary_button_text }}
                        <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </x-button>
                    @if ($secondary_button_text)
                        <x-button size="lg" variant="outline" href="{{ $secondary_button_url }}"
                            class="text-lg bg-transparent text-neutral dark:text-white dark:border-gray-600 dark:hover:bg-gray-700">
                            {{ $secondary_button_text }}
                        </x-button>
                    @endif
                </div>
            </div>

            <!-- Image Content -->
            <div class="relative">
                <img src="{{ asset('storage/' . $image) }}" alt="{{ __('blocks.hero_banner.label') }}"
                    class="w-full h-auto rounded-lg shadow-lg" />
                @if ($badge_text)
                    <div
                        class="absolute -top-4 -right-4 bg-primary-500 text-white px-4 py-2 rounded-lg font-semibold dark:bg-primary-500">
                        {{ $badge_text }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
