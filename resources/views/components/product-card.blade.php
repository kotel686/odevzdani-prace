<div
    class="bg-white w-full border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 flex overflow-hidden {{ $viewMode === 'list' ? 'flex-row h-52' : 'flex-col min-h-full' }}">
    {{-- Image Section --}}
    <a href="{{ $productData['url'] }}" wire:navigate
        class="relative block {{ $viewMode === 'list' ? 'w-48 shrink-0' : '' }}">
        <img src="{{ $productData['image'] }}" alt="{{ $productData['name'] }}"
            class="{{ $viewMode === 'list' ? 'w-full h-full' : 'w-full h-56' }} object-cover bg-gray-100 transition-transform duration-300 hover:scale-105">
        {{-- Badges: Prioritize Sale Badge over standard badges --}}
        @if (isset($productData['has_discount']) && $productData['has_discount'])
            <span
                class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm bg-red-600 text-white z-10">
                {{ __('product.product-card.sale') }}
            </span>
        @elseif(isset($productData['badge']) && $productData['badge'])
            <span
                class="absolute top-3 left-3 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm {{ $productData['badge'] === 'Bestseller' ? 'bg-red-500 text-white' : 'bg-white text-gray-800' }} z-10">
                {{ $productData['badge'] }}
            </span>
        @endif

        {{-- Out of stock --}}
        @if (!(isset($productData['in_stock']) && $productData['in_stock']))
            <span
                class="absolute top-3 right-3 px-2 py-1 text-xs rounded bg-gray-800 text-white font-medium shadow-sm z-10">
                {{ __('product.product-card.out_of_stock') ?? 'Nedostupné' }}
            </span>
        @endif
    </a>

    {{-- Content Section --}}
    <div class="p-5 mt-2 flex flex-col flex-grow">
        <a href="{{ $productData['url'] }}" wire:navigate class="space-y-1 flex-1 block group">
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-primary transition-colors">
                {{ $productData['name'] }}</h3>

            @if (isset($productData['description']) && $productData['description'])
                <p class="text-gray-600 text-sm line-clamp-2 mt-2">
                    {{ $productData['description'] }}
                </p>
            @endif

            @if (
                (isset($productData['brand']) && $productData['brand']) ||
                    (isset($productData['category']) && $productData['category']))
                <p class="text-xs text-gray-500 mt-1">
                    {{ $productData['brand'] ?? '' }}
                    {{ isset($productData['brand'], $productData['category']) ? '•' : '' }}
                    {{ $productData['category'] ?? '' }}
                </p>
            @endif
        </a>



        {{-- Footer (Price + Button) --}}
        <div
            class="mt-4 pt-3 border-t border-gray-100 flex {{ $viewMode === 'list' ? 'flex-row items-end justify-between' : 'flex-col mt-auto' }}">
            <div class="flex flex-col justify-end {{ $viewMode === 'list' ? '' : 'mb-4 ' }}">
                @if (isset($productData['price']) && $productData['price'])
                    <div class="flex items-baseline gap-1.5">
                        @if (!empty($productData['is_fallback_price']))
                            <span class="text-sm font-medium text-amber-500"
                                title="{{ __('product.product-card.approximate_price') }}">≈</span>
                        @endif
                        <span
                            class="text-xl font-bold {{ isset($productData['has_discount']) && $productData['has_discount'] ? 'text-red-600' : 'text-primary' }}">
                            {{ $productData['price'] }}
                        </span>
                        <span
                            class="text-xs font-normal text-gray-500">{{ __('product.product-card.excl_vat') }}</span>
                    </div>

                    @if (isset($productData['price_with_tax']) && $productData['price_with_tax'])
                        <div class="text-xs text-gray-500 mt-0.5">
                            {{ $productData['price_with_tax'] }} <span
                                class="text-gray-400">{{ __('product.product-card.incl_vat') }}</span>
                        </div>
                    @endif

                    @if (isset($productData['has_discount']) &&
                            $productData['has_discount'] &&
                            isset($productData['strike_through_price']) &&
                            $productData['strike_through_price']
                    )
                        <div class="mt-1 flex items-center gap-1.5 text-xs">
                            <span class="text-gray-400 line-through">
                                {{ $productData['strike_through_price'] }}
                            </span>
                        </div>
                    @endif
                @else
                    <span class="text-xl font-bold text-gray-400 my-auto">
                        {{ __('product.product-card.unavailable') ?? 'Nedostupné' }}
                    </span>
                @endif
            </div>

            <div class="{{ $viewMode === 'list' ? 'w-48' : 'w-full' }}">
                @if (isset($productData['has_multiple_variants']) && $productData['has_multiple_variants'])
                    <x-button href="{{ $productData['url'] }}" class="w-full">
                        {{ __('product.product-card.view_variants') }}
                    </x-button>
                @elseif (!empty($productData['variant_id']) && isset($productData['in_stock']) && $productData['in_stock'])
                    <livewire:components.add-to-cart
                        :purchasable-id="$productData['variant_id']"
                        :compact="true"
                        :key="'add-to-cart-'.$productData['variant_id']" />
                @else
                    <x-button href="{{ $productData['url'] }}" class="w-full" :disabled="true">
                        {{ __('product.product-card.out_of_stock') }}
                    </x-button>
                @endif
            </div>
        </div>
    </div>
</div>
