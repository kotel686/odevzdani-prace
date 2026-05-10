@php
    $optionGroups = \Lunar\Models\ProductOption::with('values')->get();
    $brands = \Lunar\Models\Brand::pluck('name');
@endphp

{{-- Initialize Alpine state for the mobile drawer --}}
<section x-data="{ mobileFiltersOpen: false }"
    class="min-h-screen max-w-screen-xl px-4 py-12 mx-auto sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-6 relative">
    <x-loading.spinner />

    <div class="lg:hidden flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold lg:hidden">
            {{ $this->collection ? $this->collection->translateAttribute('name') : __('product.collection-page.all-products') }}
        </h1>

        <button @click="mobileFiltersOpen = true"
            class="flex items-center gap-2 px-4 py-2 border rounded-md bg-white shadow-sm hover:bg-gray-50 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
        </button>
    </div>

    <div x-show="mobileFiltersOpen" class="fixed inset-0 z-50 lg:hidden" x-cloak>
        <div x-show="mobileFiltersOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" @click="mobileFiltersOpen = false"
            class="fixed inset-0 bg-black bg-opacity-25"></div>

        <div x-show="mobileFiltersOpen" x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 flex flex-col w-full max-w-xs py-4 pb-12 overflow-y-auto bg-white shadow-xl">
            <div class="flex items-center justify-between px-4 mb-6">
                <h2 class="text-lg font-medium text-gray-900">{{ __('product.collection-page.filters') }}</h2>
                <button @click="mobileFiltersOpen = false" class="p-2 -mr-2 text-gray-400">
                    <span class="sr-only">Close menu</span>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="px-4">
                {{-- Reuse the Panel with "mobile" prefix to avoid ID conflicts --}}
                <x-filters.panel :brands="$brands" :optionGroups="$optionGroups" :counts="$this->counts" :selectedBrands="$this->brand"
                    :selectedOptions="$this->selectedOptionValues" :selectedStock="$this->stock" :initialFilters="$this->initialAvailableFilters" prefix="mobile" />
            </div>
        </div>
    </div>

    <aside class="hidden lg:block w-64 border-r pr-6 sticky top-16 self-start">
        <x-filters.panel :brands="$brands" :optionGroups="$optionGroups" :counts="$this->counts" :selectedBrands="$this->brand" :selectedOptions="$this->selectedOptionValues"
            :selectedStock="$this->stock" :initialFilters="$this->initialAvailableFilters" prefix="desktop" />
    </aside>

    <div class="flex flex-col flex-grow">
        <div class="hidden lg:flex items-center gap-4">
            <h1 class="text-3xl font-bold">
                {{ $this->collection ? $this->collection->translateAttribute('name') : __('product.collection-page.all-products') }}
            </h1>
        </div>

        {{-- Sorting --}}
        <div class="mt-6 mb-4 w-full max-w-xs">
            <x-filters.sort id="sort" class="border rounded p-2 w-full" />
        </div>

        {{-- Products grid --}}
        <div class="grid grid-cols-1 gap-8 mt-8 sm:grid-cols-2 lg:grid-cols-3 justify-items-center">
            @forelse($this->products as $product)
                <x-product-card :product="$product" />
            @empty
                <p class="col-span-full text-gray-500">{{ __('product.collection-page.no-products-found') }}</p>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $this->products->links() }}
        </div>
    </div>
</section>
