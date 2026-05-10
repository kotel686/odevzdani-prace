{{-- livewire/checkout-success-page.blade.php --}}
<div class="min-h-screen py-12 bg-gray-50">
    <div class="max-w-3xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white border border-gray-100 shadow-sm rounded-xl">

            <div class="px-4 py-10 text-center sm:px-6">
                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-6 rounded-full bg-green-50">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                </div>

                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">
                    {{ __('checkout.success.heading') }}
                </h1>

                <div class="max-w-md mx-auto mt-4 text-base text-gray-500">
                    <p>
                        {{ __('checkout.success.reference') }}
                        <span class="font-bold text-gray-900">{{ $order->reference }}</span>.
                    </p>
                </div>
            </div>

            <div class="border-t border-gray-100">
                <div class="px-6 py-8">
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">
                        {{ __('checkout.success.shipping_address') }}
                    </h2>
                    <div class="overflow-hidden border border-gray-200 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50 w-1/3">
                                        {{ __('checkout.address_display.name') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $order->shippingAddress->first_name }}
                                        {{ $order->shippingAddress->last_name }}
                                    </td>
                                </tr>
                                @if($order->shippingAddress->company_name)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">
                                            {{ __('checkout.address_display.company') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900">
                                            {{ $order->shippingAddress->company_name }}
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">
                                        {{ __('checkout.address_display.address') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $order->shippingAddress->line_one }}
                                        @if($order->shippingAddress->line_two)
                                            <br>{{ $order->shippingAddress->line_two }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">
                                        {{ __('checkout.address_form.labels.city') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }}
                                        {{ $order->shippingAddress->postcode }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-500 bg-gray-50">
                                        {{ __('checkout.address_form.labels.country') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        {{ $order->shippingAddress->country?->native ?? '' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="px-6 py-8">
                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-gray-500">
                        {{ __('checkout.summary.title') }}
                    </h2>

                    <div class="overflow-hidden border border-gray-200 rounded-lg">
                        <div class="overflow-y-auto max-h-72 scrollbar-thin scrollbar-thumb-gray-300">
                            <ul role="list" class="divide-y divide-gray-100">
                                @foreach($order->lines as $line)
                                    <li class="flex items-center justify-between px-4 py-4 transition hover:bg-gray-50">
                                        <div class="flex items-center space-x-3">
                                            <span
                                                class="flex items-center justify-center w-8 h-8 text-xs font-bold rounded-md bg-gray-100 text-gray-600">
                                                {{ $line->quantity }}x
                                            </span>
                                            <span class="text-sm font-medium text-gray-700">
                                                {{ $line->description }}
                                            </span>
                                        </div>
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $line->sub_total->formatted }}
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="flex items-center justify-between px-4 py-5 border-t border-gray-200 bg-gray-50">
                            <div class="text-base font-bold text-gray-900">
                                {{ __('checkout.summary.total_paid') }}
                            </div>
                            <div class="text-xl font-black text-primary-600">
                                {{ $order->total->formatted }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-8 text-center bg-gray-50 sm:px-10">
                <a href="/"
                    class="inline-flex items-center justify-center w-full px-8 py-4 text-base font-bold text-white transition-all duration-200 border border-transparent shadow-md rounded-xl bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:w-auto">
                    {{ __('checkout.navigation.continue_shopping') }}
                </a>
            </div>

        </div>
    </div>
</div>