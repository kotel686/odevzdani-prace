<div class="max-w-screen-xl px-4 py-8 mx-auto sm:px-6 lg:px-8 min-h-screen">
    <div class="flex flex-col gap-6">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ __('search.title') }}</h1>

            <form wire:submit.prevent="$refresh" class="flex flex-col sm:flex-row max-w-2xl gap-3">
                <input type="search" wire:model.defer="term" placeholder="{{ __('search.placeholder') }}"
                    class="flex-1 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors">
                <x-button type="submit" size="lg" variant="default"
                    class="font-bold bg-gray-900 hover:bg-gray-800 transition-colors">
                    {{ __('search.search_button') }}
                </x-button>
            </form>

            @if ($term && $results)
                <p class="mt-4 text-sm text-gray-600">
                    {{ trans_choice('search.found_count', $results->count, ['count' => $results->count]) }}
                    <strong class="text-gray-900">"{{ $term }}"</strong>
                </p>
            @endif
        </div>

        @if ($term && $results && $results->count > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" :wire:key="'search-product-'.$product->id" />
                @endforeach
            </div>

            <div class="mt-8">
                {!! $results->links !!}
            </div>
        @elseif ($term)
            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center flex flex-col items-center">
                <div class="p-4 bg-gray-50 rounded-full mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('search.no_results_title') }}</h3>
                <p class="text-gray-500 max-w-md">{{ __('search.no_results_desc') }}</p>
            </div>
        @endif

    </div>
</div>
