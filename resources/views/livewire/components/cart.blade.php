<div class="sm:relative" x-data="{linesVisible: @entangle('linesVisible').live}"
    @keydown.escape.window="linesVisible = false;">


    <!-- Cart Toggle Button -->
    <button class="relative grid w-16 h-16 transition border-l border-gray-100 lg:border-l-transparent hover:opacity-75"
        x-on:click="linesVisible = !linesVisible">
        <span class="sr-only">Cart</span>
        <span class="place-self-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
        </span>

        @php
            $cartCount = collect($lines)->sum('quantity');
        @endphp

        @if($cartCount > 0)
            <span
                class="absolute inline-flex items-center justify-center w-5 h-5 text-[10px] font-bold text-white bg-primary-500 rounded-full top-3 right-3 border-2 border-white">
                {{ $cartCount }}
            </span>
        @endif
    </button>

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/40 z-40" x-show="linesVisible" x-transition.opacity
        x-on:click="linesVisible = false" x-cloak></div>

    <!-- Drawer Panel -->
    <div class="fixed top-0 right-0 z-50 w-full max-w-sm h-full bg-white shadow-xl transform transition-transform duration-300 ease-in-out translate-x-0"
        x-show="linesVisible" x-cloak>

        <!-- Close button -->
        <button class="absolute text-gray-500 transition-transform top-3 right-3 hover:scale-110" type="button"
            aria-label="Close" x-on:click="linesVisible = false">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Drawer content -->
        <div class="p-6 overflow-y-auto h-full">

            @if ($this->cart)

                @if ($lines)

                    <div class="flow-root">
                        <ul class="-my-4 overflow-y-auto divide-y divide-gray-100 max-h-96">
                            @foreach ($lines as $index => $line)
                                <li>
                                    <div class="flex py-4" wire:key="line_{{ $line['id'] }}">
                                        @if($line['thumbnail'])
                                            <img class="object-cover w-16 h-16 rounded" src="{{ $line['thumbnail'] }}">
                                        @endif

                                        <div class="flex-1 ml-4">
                                            <p class="max-w-[20ch] text-sm font-medium">
                                                {{ $line['description'] }}
                                            </p>

                                            <span class="block mt-1 text-xs text-gray-500">
                                                {{ $line['identifier'] }} / {{ $line['options'] }}
                                            </span>

                                            <div class="flex items-center mt-2">
                                                <input
                                                    class="w-16 p-2 text-xs transition-colors border border-gray-100 rounded-lg hover:border-gray-200"
                                                    type="number" min="{{ $line['min_quantity'] ?? 1 }}"
                                                    step="{{ $line['min_quantity'] ?? 1 }}"
                                                    wire:model.live="lines.{{ $index }}.quantity" />

                                                <p class="ml-2 text-xs">
                                                    @ {{ $line['unit_price'] }}
                                                </p>

                                                <x-button variant="ghost" size="icon" class="ml-auto" type="button"
                                                    wire:click="removeLine('{{ $line['id'] }}')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </x-button>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($errors->get('lines.' . $index . '.quantity'))
                                        <div class="p-2 mb-4 text-xs font-medium text-center text-red-700 rounded bg-red-50"
                                            role="alert">
                                            @foreach ($errors->get('lines.' . $index . '.quantity') as $error)
                                                {{ $error }}
                                            @endforeach
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p class="py-4 text-sm font-medium text-center text-gray-500">
                        Your cart is empty
                    </p>
                @endif

                <div class="pt-4 mt-6 border-t border-gray-100">
                    <dl class="flex flex-wrap text-sm">
                        <dt class="w-1/2 font-medium">
                            {{ __('cart.sub_total') }}
                        </dt>
                        <dd class="w-1/2 text-right">
                            {{ $this->cart->subTotal?->formatted() }}
                        </dd>
                    </dl>

                    @if ($this->cart->discountTotal?->value > 0 || $this->cart->coupon_code)
                        <dl class="flex flex-wrap text-sm mt-3 text-primary-600">
                            <dt class="w-1/2 font-medium flex items-center gap-1">
                                {{ __('cart.discount') }}
                                {!! $this->cart->coupon_code ? '<span class="text-xs uppercase px-1 py-0.5 bg-primary-50 rounded">' . $this->cart->coupon_code . '</span>' : '' !!}
                                @if($this->cart->coupon_code)
                                    <button type="button" wire:click="removeCoupon"
                                        class="text-red-500 hover:text-red-700 ml-1 transition-colors"
                                        title="{{ __('cart.remove_coupon') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                @endif
                            </dt>
                            <dd class="w-1/2 text-right">
                                -{{ $this->cart->discountTotal?->formatted() }}
                            </dd>
                        </dl>
                    @endif

                    @foreach ($this->cart->taxBreakdown?->amounts ?? [] as $tax)
                        <dl class="flex flex-wrap text-sm mt-3" wire:key="cart_tax_{{ $tax->identifier }}">
                            <dt class="w-1/2 font-medium text-gray-600">
                                {{ $tax->description }}
                            </dt>
                            <dd class="w-1/2 text-right text-gray-900">
                                {{ $tax->price->formatted() }}
                            </dd>
                        </dl>
                    @endforeach

                    <dl class="flex flex-wrap text-base font-bold mt-4 pt-4 border-t border-gray-100">
                        <dt class="w-1/2">
                            {{ __('cart.total') }}
                        </dt>
                        <dd class="w-1/2 text-right text-primary-600">
                            {{ $this->cart->total?->formatted() }}
                        </dd>
                    </dl>

                    @if (!$this->cart->coupon_code)
                        <div class="mt-4 flex gap-2">
                            <input type="text" wire:model="couponCode" placeholder="{{ __('cart.coupon_placeholder') }}"
                                class="w-full text-xs p-2 border border-gray-200 rounded-lg focus:ring-primary-500 focus:border-primary-500 outline-none transition-shadow"
                                wire:keydown.enter="applyCoupon">
                            <x-button variant="secondary" class="bg-gray-200" size="sm" type="button" wire:click="applyCoupon">
                                {{ __('cart.apply') }}
                            </x-button>
                        </div>
                    @endif

                    @if($couponError)
                        <p class="mt-2 text-xs font-medium text-red-600 bg-red-50 p-2 rounded">{{ $couponError }}</p>
                    @endif
                    @if($couponMessage)
                        <p class="mt-2 text-xs font-medium text-green-600 bg-green-50 p-2 rounded">{{ $couponMessage }}</p>
                    @endif
                </div>
            @else
                <p class="py-4 text-sm font-medium text-center text-gray-500">
                    {{ __('cart.empty') }}
                </p>
            @endif

            @if ($this->cart)
                <div class="mt-4 space-y-4 text-center">
                    <!-- Odstraneno tlacitko Update Cart pro livewire live updates -->

                    <x-button variant="default" class="w-full" href="{{ route('checkout.view') }}" wire:navigate>
                        {{ __('cart.checkout') }}
                    </x-button>

                    <a class="inline-block text-sm font-medium text-gray-600 underline hover:text-gray-500"
                        href="{{ url('/') }}">
                        {{ __('cart.continue_shopping') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>