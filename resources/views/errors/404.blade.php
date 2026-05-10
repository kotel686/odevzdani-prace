@extends('layouts.storefront')

@section('content')
    <section
        class="relative min-h-[80vh] flex items-center justify-center overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 dark:from-neutral dark:to-gray-800">

        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-primary/10 dark:bg-blue-400/5 blur-[120px] rounded-full">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl mx-auto text-center">

                <div
                    class="inline-block px-4 py-1.5 mb-6 text-sm font-bold tracking-widest uppercase rounded-full bg-primary/10 text-primary dark:bg-blue-400/10 dark:text-blue-400">
                    {{ __('errors.404_badge') }}
                </div>

                <h1 class="text-6xl md:text-8xl font-black text-neutral dark:text-white mb-6 tracking-tighter">
                    {!! str_replace(
        __('errors.404_title_highlight'),
        "<span class='text-primary dark:text-blue-400'>" . __('errors.404_title_highlight') . "</span>",
        __('errors.404_title')
    ) !!}
                </h1>

                <p class="text-xl text-gray-600 dark:text-gray-300 mb-12 max-w-xl mx-auto">
                    {{ __('errors.404_subtitle') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-12">
                    <a href="{{ route('product.index') }}"
                        class="p-6 bg-white dark:bg-gray-700/50 rounded-xl shadow-sm border border-transparent hover:border-primary dark:hover:border-blue-400 transition-all group">
                        <h3
                            class="font-bold text-neutral dark:text-white group-hover:text-primary dark:group-hover:text-blue-400">
                            {{ __('errors.nav_shop_title') }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('errors.nav_shop_desc') }}</p>
                    </a>
                    <a href="{{ route('blog.index') }}"
                        class="p-6 bg-white dark:bg-gray-700/50 rounded-xl shadow-sm border border-transparent hover:border-primary dark:hover:border-blue-400 transition-all group">
                        <h3
                            class="font-bold text-neutral dark:text-white group-hover:text-primary dark:group-hover:text-blue-400">
                            {{ __('errors.nav_blog_title') }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('errors.nav_blog_desc') }}</p>
                    </a>



                </div>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <x-button size="lg" href="{{ url('/') }}"
                        class="text-lg dark:bg-primary-400 dark:hover:bg-primary-500 w-full sm:w-auto">
                        {{ __('errors.btn_home') }}
                        <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </x-button>

                    <x-button size="lg" variant="outline" href="javascript:history.back()"
                        class="text-lg bg-transparent text-neutral dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 w-full sm:w-auto">
                        {{ __('errors.btn_back') }}
                    </x-button>
                </div>
            </div>
        </div>
    </section>
@endsection