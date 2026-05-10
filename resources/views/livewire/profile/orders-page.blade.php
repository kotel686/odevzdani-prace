<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 space-y-6 min-h-screen">
    @forelse ($orders as $order)
        <details class="group bg-white shadow rounded-lg order-detail-wrapper overflow-hidden">
            <summary
                class="flex justify-between items-center p-6 cursor-pointer list-none bg-white hover:bg-gray-50 transition-colors focus:outline-none">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-bold text-gray-900">
                        {{ __('profile.orders.detail_title', ['reference' => $order->reference]) }}
                    </h2>
                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-800">
                        {{ __('profile.orders.status.' . $order->status) }}
                    </span>
                </div>

                <span class="transition-transform duration-300 group-open:-rotate-180">
                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </span>
            </summary>

            <div class="p-6 border-t border-gray-200 bg-gray-50">
                <div class="shadow p-4 m-3 bg-white rounded-xl grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">{{ __('profile.orders.billing_address') }}</h3>
                        @if ($order->billingAddress)
                            <p class="text-gray-600">{{ $order->billingAddress->line_one }}</p>
                            <p class="text-gray-600">{{ $order->billingAddress->city }},
                                {{ $order->billingAddress->postcode }}</p>
                        @endif
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-700 mb-2">{{ __('profile.orders.summary') }}</h3>
                        <div class="space-y-1 text-gray-600">
                            <p>{{ __('profile.orders.subtotal') }}: {{ $order->sub_total->formatted() }}</p>
                            <p>{{ __('profile.orders.tax') }}: {{ $order->tax_total->formatted() }}</p>
                            <p class="font-bold mt-2 text-lg text-gray-900">
                                {{ __('profile.orders.total') }}: {{ $order->total->formatted() }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mb-6 p-4">
                    <h3 class="font-semibold text-gray-700 mb-4">{{ __('profile.orders.items_title') }}</h3>

                    <livewire:profile.order-lines :order="$order" :key="'order-table-' . $order->id" />

                </div>
            </div>
        </details>
    @empty
        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-500">
            {{ __('profile.orders.empty') }}
        </div>
    @endforelse
</div>
