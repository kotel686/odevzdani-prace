@extends('layouts.storefront')
@section('content')
    <div class="px-6 py-8 space-y-4 bg-white border border-gray-100 rounded-xl">
        <h3 class="font-medium">{{ __('checkout.summary.title') }}</h3>

        <div class="flow-root">
            <div class="-my-4 divide-y divide-gray-100">
                @foreach ($cart->lines as $line)
                    <div class="flex items-center py-4" wire:key="cart_line_{{ $line->id }}">
                        <img class="object-cover w-16 h-16 rounded" src="{{ $line->purchasable->getThumbnail()->getUrl() }}" />
                        <div class="flex-1 ml-4">
                            <p class="text-sm font-medium max-w-[35ch]">{{ $line->purchasable->getDescription() }}</p>
                            <span class="block mt-1 text-xs text-gray-500">
                                {{ $line->quantity }} @ {{ $line->subTotal->formatted() }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flow-root">
            <dl class="-my-4 text-sm divide-y divide-gray-100">
                <div class="flex flex-wrap py-4">
                    <dt class="w-1/2 font-medium">{{ __('checkout.summary.sub_total') }}</dt>
                    <dd class="w-1/2 text-right">{{ $cart->subTotal->formatted() }}</dd>
                </div>

                @if ($shippingOption)
                    <div class="flex flex-wrap py-4">
                        <dt class="w-1/2 font-medium">{{ $shippingOption->getDescription() }}</dt>
                        <dd class="w-1/2 text-right">{{ $shippingOption->getPrice()->formatted() }}</dd>
                    </div>
                @endif

                @foreach ($cart->taxBreakdown->amounts as $tax)
                    <div class="flex flex-wrap py-4">
                        <dt class="w-1/2 font-medium">{{ $tax->description }}</dt>
                        <dd class="w-1/2 text-right">{{ $tax->price->formatted() }}</dd>
                    </div>
                @endforeach

                <div class="flex flex-wrap py-4">
                    <dt class="w-1/2 font-medium">{{ __('checkout.summary.total') }}</dt>
                    <dd class="w-1/2 text-right">{{ $cart->total->formatted() }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection