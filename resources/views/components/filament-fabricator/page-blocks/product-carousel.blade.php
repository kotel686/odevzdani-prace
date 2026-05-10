@props(['products', 'title', 'description', 'slidesPerView' => 3])

<section id="produkty" class="py-16 md:py-24 bg-gray-50 border-t border-gray-100 overflow-hidden" x-data="carousel()">
    <div class="container mx-auto px-6 ">
        <div class="text-center mb-8">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                {{ $title }}
            </h2>
            @if ($description)
                <div class="text-lg text-gray-600 max-w-2xl mx-auto mt-4">
                    {!! $description !!}
                </div>
            @endif

        </div>
    </div>

    <div class="relative group max-w-[100vw] md:container md:mx-auto px-4 md:px-16">
        <div x-ref="slider"
            class="flex overflow-x-auto snap-x snap-mandatory gap-4 md:gap-6 pb-8 hide-scroll-bar smooth-scroll">

            @foreach ($products as $product)
                <div
                    class="snap-start shrink-0 flex w-[78vw] sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)] max-w-sm lg:max-w-none">
                    <x-product-card :product="$product" view-mode="grid" />
                </div>
            @endforeach

        </div>

        <x-button variant="outline" size="icon" @click="scrollPrev"
            class="absolute top-1/2 -left-5 transform -translate-y-1/2 z-10 bg-white/90 backdrop-blur rounded-full shadow-md text-gray-600 hover:text-primary hover:bg-white transition-all hidden md:flex opacity-0 group-hover:opacity-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M15 19l-7-7 7-7" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </x-button>
        <x-button variant="outline" size="icon" @click="scrollNext"
            class="absolute top-1/2 -right-5 transform -translate-y-1/2 z-10 bg-white/90 backdrop-blur rounded-full shadow-md text-gray-600 hover:text-primary hover:bg-white transition-all hidden md:flex opacity-0 group-hover:opacity-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </x-button>
    </div>

    <style>
        .hide-scroll-bar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .hide-scroll-bar::-webkit-scrollbar {
            display: none;
        }

        .smooth-scroll {
            scroll-behavior: smooth;
        }
    </style>

    <script>
        function carousel() {
            return {
                scrollNext() {
                    const slider = this.$refs.slider;
                    if (!slider || !slider.firstElementChild) return;
                    const cardWidth = slider.firstElementChild.offsetWidth + 24; // width + gap
                    slider.scrollBy({
                        left: cardWidth,
                        behavior: 'smooth'
                    });
                },
                scrollPrev() {
                    const slider = this.$refs.slider;
                    if (!slider || !slider.firstElementChild) return;
                    const cardWidth = slider.firstElementChild.offsetWidth + 24;
                    slider.scrollBy({
                        left: -cardWidth,
                        behavior: 'smooth'
                    });
                }
            }
        }
    </script>
</section>
