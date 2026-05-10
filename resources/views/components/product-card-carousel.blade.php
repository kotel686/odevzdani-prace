@props(['products' => [], 'productClass' => 'w-1/2 md:w-1/3 lg:w-1/4'])

@php
    $slides = array_chunk($products, 4);
@endphp

@foreach ($slides as $slide)
    <div class="flex w-full" style="min-width: 100%;">
        @foreach ($slide as $product)
            <div class="p-2 {{ $productClass }}">
                <div
                    class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-lg transition-all duration-300 flex flex-col min-h-full">

                    <div class="relative">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                            class="w-full h-48 object-cover rounded-t-lg">
                        @if(!empty($product['badge']))
                            <span
                                class="absolute top-2 left-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                        {{ $product['badge'] === 'Bestseller' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $product['badge'] }}
                            </span>
                        @endif
                    </div>

                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-semibold text-neutral">{{ $product['name'] }}</h3>
                        @if(!empty($product['description']))
                            <p class="text-gray-600 text-sm line-clamp-3 mt-2">{{ $product['description'] }}</p>
                        @endif
                    </div>

                    <div class="p-4 pt-0 mt-auto">
                        <div class="flex items-center space-x-2 mb-3">
                            <span class="text-2xl font-bold text-primary-500">
                                {{ number_format($product['price'], 2) }} zł
                            </span>
                            @if(!empty($product['original_price']))
                                <span class="text-lg text-gray-500 line-through">
                                    {{ number_format($product['original_price'], 2) }} zł
                                </span>
                            @endif
                        </div>
                        <a
                            class="w-full bg-primary-500 text-white hover:bg-primary-600 font-medium rounded-lg text-sm px-5 py-2.5 flex items-center justify-center">
                            <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Zapytaj o cenę
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endforeach