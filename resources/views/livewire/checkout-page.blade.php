<div>
    <div class="max-w-screen-xl px-4 py-12 mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3 lg:items-start">
            
            <div class="space-y-6 lg:col-span-2 min-h-screen">
                
                {{-- Standalone Stepper Component --}}
                <x-checkout-stepper 
                    :current-step="$currentStep" 
                    :steps="$steps" 
                    :shipping-is-billing="$shippingIsBilling" 
                />

                @if ($currentStep === $steps['shipping_address'])
                    @include('partials.checkout.address', [
                        'type' => 'shipping',
                        'step' => $steps['shipping_address'],
                    ])
           
                @elseif ($currentStep === $steps['shipping_option'])
                    @include('partials.checkout.shipping_option', [
                        'step' => $steps['shipping_option'],
                    ])
                    <div class="flex justify-between mt-4">
                        <x-button variant="secondary" wire:click="$set('currentStep', {{ $steps['shipping_address'] }})">
                            {!! __('checkout.navigation.back_to_shipping') !!}
                        </x-button>
                    </div>

                @elseif ($currentStep === $steps['billing_address'])
                    @include('partials.checkout.address', [
                        'type' => 'billing',
                        'step' => $steps['billing_address'],
                    ])
                    <div class="flex justify-between mt-4">
                        <x-button variant="secondary" wire:click="$set('currentStep', {{ $steps['shipping_option'] }})">
                            {!! __('checkout.navigation.back_to_delivery') !!}
                        </x-button>
                    </div>

                @elseif ($currentStep === $steps['payment'])
                    @include('partials.checkout.payment', [
                        'step' => $steps['payment'],
                    ])
                    <div class="flex justify-between mt-4">
                        <x-button variant="secondary" wire:click="goBackFromPayment">
                            @if ($shippingIsBilling)
                                {!! __('checkout.navigation.back_to_delivery') !!}
                            @else
                                {!! __('checkout.navigation.back_to_billing') !!}
                            @endif
                        </x-button>
                    </div>
                @endif
            </div>

            <div class="px-6 py-8 space-y-4 bg-white border border-gray-100 lg:sticky lg:top-8 rounded-xl lg:order-last shadow-sm">
                <h3 class="font-medium text-gray-900">
                    {{ __('checkout.summary.title') }}
                </h3>

                <div class="flow-root">
                    <div class="overflow-y-auto max-h-[40vh] pr-2 -my-4 divide-y divide-gray-100 custom-scrollbar">
                        @foreach ($cart->lines as $line)
                            <div class="flex items-center py-4" wire:key="cart_line_{{ $line->id }}">
                                <img class="object-cover w-16 h-16 rounded border border-gray-100" src="{{ $line->purchasable->getThumbnail()->getUrl() }}" alt="{{ $line->purchasable->getDescription() }}" />
                                <div class="flex-1 ml-4">
                                    <p class="text-sm font-medium max-w-[35ch] text-gray-900">
                                        {{ $line->purchasable->getDescription() }}
                                    </p>
                                    <span class="block mt-1 text-xs text-gray-500">
                                        {{ $line->quantity }} @ {{ $line->subTotal->formatted() }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flow-root pt-4 border-t border-gray-100">
                    <dl class="-my-4 text-sm divide-y divide-gray-100">
                        <div class="flex flex-wrap py-4">
                            <dt class="w-1/2 font-medium text-gray-600">{{ __('checkout.summary.sub_total') }}</dt>
                            <dd class="w-1/2 text-right text-gray-900">{{ $cart->subTotal->formatted() }}</dd>
                        </div>

                        @if ($cart->discountTotal?->value > 0 || $cart->coupon_code)
                        <div class="flex flex-wrap py-4">
                            <dt class="w-1/2 font-medium text-primary-600">
                                {{ __('cart.discount') }} {!! $cart->coupon_code ? '<span class="text-xs uppercase px-1 py-0.5 bg-primary-50 rounded">'.$cart->coupon_code.'</span>' : '' !!}
                            </dt>
                            <dd class="w-1/2 text-right text-primary-600">-{{ $cart->discountTotal->formatted() }}</dd>
                        </div>
                        @endif

                        @if ($this->shippingOption)
                        <div class="flex flex-wrap py-4">
                            <dt class="w-1/2 font-medium text-gray-600">{{ $this->shippingOption->getDescription() }}</dt>
                            <dd class="w-1/2 text-right text-gray-900">{{ $this->shippingOption->getPrice()->formatted() }}</dd>
                        </div>
                        @endif

                        @foreach ($cart->taxBreakdown->amounts as $tax)
                        <div class="flex flex-wrap py-4">
                            <dt class="w-1/2 font-medium text-gray-600">{{ $tax->description }}</dt>
                            <dd class="w-1/2 text-right text-gray-900">{{ $tax->price->formatted() }}</dd>
                        </div>
                        @endforeach

                        <div class="flex flex-wrap py-4 text-base">
                            <dt class="w-1/2 font-bold text-gray-900">{{ __('checkout.summary.total') }}</dt>
                            <dd class="w-1/2 font-bold text-right text-primary-600">{{ $cart->total->formatted() }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Trust Signals --}}
                <div class="pt-4 border-t border-gray-100 space-y-3">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <span>{{ __('checkout.trust.secure_checkout') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>{{ __('checkout.trust.ssl_encrypted') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>{{ __('checkout.trust.payment_secure') }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>