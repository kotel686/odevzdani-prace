<section x-data="{
    imageGalleryOpened: false,
    imageGalleryActiveUrl: null,
    openModal(url) {
        this.imageGalleryActiveUrl = url;
        this.imageGalleryOpened = true;
    },
    closeModal() {
        this.imageGalleryOpened = false;
        this.imageGalleryActiveUrl = null;
    }
}" class="bg-gray-50 min-h-screen pb-12">

    <div class="max-w-screen-xl px-4 py-8 mx-auto sm:px-6 lg:px-8">

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="grid items-stretch grid-cols-1 lg:grid-cols-12">

                {{-- Image Gallery --}}
                <div class="p-6 lg:border-r border-gray-100 lg:col-span-5 bg-white flex flex-col">
                    @if ($this->image)
                        <div class="relative w-full rounded-2xl cursor-zoom-in group flex-grow overflow-hidden"
                            @click="openModal('{{ $this->image->getUrl('large') }}')">

                            {{-- Sale Badge --}}
                            @if ($this->pricingData['hasDiscount'])
                                <span
                                    class="absolute top-4 left-4 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm bg-red-600 text-white z-10 pointer-events-none">
                                    {{ __('product.product-card.sale') ?? 'Sale' }}
                                </span>
                            @endif

                            <picture>
                                @if ($this->image->hasGeneratedConversion('large'))
                                    <source srcset="{{ $this->image->getUrl('large') }}" type="image/webp">
                                @endif
                                <img class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105 rounded-2xl"
                                    src="{{ $this->image->getUrl('large') }}"
                                    alt="{{ $this->product->translateAttribute('name') }}"
                                    fetchpriority="high"
                                    loading="eager" />
                            </picture>
                        </div>
                    @endif

                    @if ($this->images->count() > 1)
                        <div class="grid grid-cols-4 gap-3 mt-4">
                            @foreach ($this->images as $image)
                                <div class="rounded-xl cursor-pointer overflow-hidden ring-2 ring-transparent hover:ring-primary-300 transition-all aspect-w-1 aspect-h-1"
                                    wire:key="image_{{ $image->id }}"
                                    @click="openModal('{{ $image->getUrl('large') }}')">
                                    <img loading="lazy"
                                        class="object-cover w-full h-full"
                                        src="{{ $image->getUrl('small') }}"
                                        alt="{{ $this->product->translateAttribute('name') }}"
                                        decoding="async" />
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Product Details --}}
                <div class="p-6 lg:col-span-7 flex flex-col">

                    {{-- Header Section --}}
                    <div
                        class="flex flex-col sm:flex-row sm:justify-between sm:items-start border-b border-gray-100 pb-6 mb-6">
                        <div class="flex-1 pr-4">
                            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
                                {{ $this->product->translateAttribute('name') }}
                            </h1>
                            <p
                                class="mt-3 text-sm text-gray-500 font-mono bg-gray-50 inline-block px-3 py-1 rounded-lg">
                                {{ __('product.product-page.sku') }} <span
                                    class="font-bold text-gray-900">{{ $this->variant->sku }}</span>
                            </p>
                        </div>

                        {{-- B2B Pricing Box --}}
                        <div
                            class="mt-4 sm:mt-0 text-left sm:text-right bg-gray-50/50 p-4 rounded-2xl min-w-[200px] flex flex-col justify-center">
                            <div class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">
                                {{ __('product.product-page.your_price') }}
                            </div>

                            @if ($this->pricingData['current'])
                                @if (!empty($this->pricingData['isFallback']))
                                    <div class="text-xs font-medium text-amber-500 mb-1">
                                        ≈ {{ __('product.product-page.approximate_price') }}
                                    </div>
                                @endif

                                {{-- Main B2B Price excl. VAT --}}
                                <div
                                    class="text-3xl font-bold flex items-baseline justify-start sm:justify-end gap-1.5 {{ $this->pricingData['hasDiscount'] ? 'text-red-600' : 'text-primary' }}">
                                    {{ $this->pricingData['current']->formatted() }}
                                    <span
                                        class="text-sm font-normal text-gray-500">{{ __('product.product-page.excl_vat') }}</span>
                                </div>

                                {{-- Secondary Price incl. VAT --}}
                                @if ($this->pricingData['currentWithTax'])
                                    <div class="text-sm font-medium text-gray-500 mt-1">
                                        {{ $this->pricingData['currentWithTax']->formatted() }} <span
                                            class="text-xs font-normal">{{ __('product.product-page.incl_vat') }}</span>
                                    </div>
                                @endif

                                {{-- Original Strikethrough Price (if on sale) --}}
                                @if ($this->pricingData['hasDiscount'] && $this->pricingData['strikeThrough'])
                                    <div
                                        class="mt-3 pt-3 border-t border-gray-200 flex items-center justify-start sm:justify-end space-x-2 text-sm">
                                        <span
                                            class="text-gray-400">{{ __('product.product-page.regular_price') ?? 'Regular price:' }}</span>
                                        <span class="text-gray-400 line-through">
                                            {{ $this->pricingData['strikeThrough']->formatted() }}
                                        </span>
                                    </div>
                                @endif
                            @else
                                <div class="text-3xl font-bold text-gray-400">
                                    {{ __('product.product-page.unavailable') }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Technical Data --}}
                    <div class="mb-6 overflow-hidden rounded-xl border border-gray-100">
                        <table class="w-full text-sm text-left text-gray-600">
                            <tbody>
                                <tr class="border-b border-gray-50 bg-gray-50/50">
                                    <th class="px-5 py-3 font-medium text-gray-900 w-1/3">
                                        {{ __('product.product-page.availability') }}</th>
                                    <td class="px-5 py-3">
                                        @if ($this->variant->stock > 0)
                                            <span class="inline-flex items-center text-green-600 font-semibold">
                                                <svg class="w-5 h-5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('product.product-page.in_stock', ['count' => $this->variant->stock]) }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center text-red-500 font-semibold">
                                                <svg class="w-5 h-5 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ __('product.product-page.out_of_stock') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr class="bg-white">
                                    <th class="px-5 py-3 font-medium text-gray-900 w-1/3">
                                        {{ __('product.product-page.brand') }}</th>
                                    <td class="px-5 py-3">
                                        {{ $this->product->brand->name ?? __('product.product-page.unspecified') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Description --}}
                    <div class="prose prose-sm text-gray-600 max-w-none flex-grow mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3">
                            {{ __('product.product-page.description') }}</h3>
                        {!! $this->product->translateAttribute('description') !!}
                    </div>

                    {{-- Configuration and Cart --}}
                    <form class="mt-auto border border-gray-100 rounded-2xl bg-white overflow-hidden shadow-sm">

                        <div class="p-5 space-y-5">
                            @foreach ($this->productOptions as $option)
                                <fieldset
                                    class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center border-b border-gray-50 pb-5 last:border-0 last:pb-0">
                                    <legend class="text-sm font-semibold text-gray-900 sm:col-span-1">
                                        {{ $option['option']->translate('name') }}
                                    </legend>

                                    <div class="sm:col-span-3 flex flex-wrap gap-2 text-sm" x-data="{
                                        selectedOption: @entangle('selectedOptionValues').live,
                                        selectedValues: [],
                                    }"
                                        x-init="selectedValues = Object.values(selectedOption);
                                        $watch('selectedOption', value => selectedValues = Object.values(selectedOption))">
                                        @foreach ($option['values'] as $value)
                                            <button type="button"
                                                wire:click="$set('selectedOptionValues.{{ $option['option']->id }}', {{ $value->id }})"
                                                class="px-5 py-2 font-medium border rounded-xl focus:outline-none transition-all duration-200"
                                                :class="{
                                                    'bg-gray-900 border-gray-900 text-white shadow-md': selectedValues
                                                        .includes({{ $value->id }}),
                                                    'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50':
                                                        !selectedValues.includes({{ $value->id }})
                                                }">
                                                {{ $value->translate('name') }}
                                            </button>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endforeach
                        </div>

                        {{-- Bottom Action Bar --}}
                        <div
                            class="bg-gray-50/80 p-5 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-5">

                            <div class="text-sm text-gray-500 font-medium w-full sm:w-auto text-center sm:text-left">
                                @if ($this->pricingData['current'])
                                    <div class="flex flex-col sm:flex-row items-center sm:items-baseline gap-2">
                                        @if (!empty($this->pricingData['isFallback']))
                                            <span class="text-sm font-medium text-amber-500" title="{{ __('product.product-page.approximate_price') }}">≈</span>
                                        @endif
                                        <span
                                            class="text-xl font-bold {{ $this->pricingData['hasDiscount'] ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ $this->pricingData['current']->formatted() }}
                                        </span>
                                        <span
                                            class="text-xs text-gray-500">{{ __('product.product-page.excl_vat') }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="w-full sm:w-auto">
                                <livewire:components.add-to-cart :purchasable="$this->variant" :wire:key="$this->variant->id">
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <div x-show="imageGalleryOpened" x-transition.opacity.duration.300ms
        class="fixed inset-0 bg-gray-900/95 backdrop-blur-sm flex items-center justify-center z-50 p-4"
        @click.self="closeModal()" style="display:none;">
        <button @click="closeModal()"
            class="absolute top-6 right-6 text-gray-400 hover:text-white text-5xl font-light z-50 transition-colors">&times;</button>
        <img :src="imageGalleryActiveUrl" class="max-w-full max-h-[90vh] object-contain rounded-2xl shadow-2xl"
            alt="Large product image" />
    </div>
</section>
