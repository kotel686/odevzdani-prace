<nav aria-label="Progress" class="mb-8">
    <ol role="list" class="flex space-x-4 sm:space-x-8">
        <li class="flex-1">
            <div
                class="{{ $currentStep >= $steps['shipping_address'] ? 'border-primary-600 ' : 'border-gray-200 text-gray-500' }} flex flex-col border-t-4 pt-2 pb-3 transition-colors duration-200">
                <span
                    class="text-xs font-semibold tracking-wide uppercase text-primary-600">{{ __('checkout.steps.step_1') }}</span>
                <span class="text-sm font-medium">{{ __('checkout.steps.shipping') }}</span>
            </div>
        </li>
        <li class="flex-1">
            <div
                class="{{ $currentStep >= $steps['shipping_option'] ? 'border-primary-600 ' : 'border-gray-200 text-gray-500' }} flex flex-col border-t-4 pt-2 pb-3 transition-colors duration-200">
                <span
                    class="text-xs font-semibold tracking-wide uppercase text-primary-600">{{ __('checkout.steps.step_2') }}</span>
                <span class="text-sm font-medium">{{ __('checkout.steps.delivery') }}</span>
            </div>
        </li>
        <li class="flex-1">
            <div
                class="{{ $currentStep >= $steps['billing_address'] ? 'border-primary-600 ' : 'border-gray-200 text-gray-500' }} flex flex-col border-t-4 pt-2 pb-3 transition-colors duration-200">
                <span
                    class="text-xs font-semibold tracking-wide text-primary-600 uppercase">{{ __('checkout.steps.step_3') }}</span>
                <div class="flex flex-col">
                    <span class="text-sm font-medium">{{ __('checkout.steps.billing') }}</span>
                    @if ($shippingIsBilling)
                        <span
                            class="text-xs font-normal text-gray-500 mt-0.5">{{ __('checkout.steps.same_as_shipping') }}</span>
                    @endif
                </div>
            </div>
        </li>
        <li class="flex-1">
            <div
                class="{{ $currentStep >= $steps['payment'] ? 'border-primary-600 ' : 'border-gray-200 text-gray-500' }} flex flex-col border-t-4 pt-2 pb-3 transition-colors duration-200">
                <span
                    class="text-xs font-semibold tracking-wide uppercase text-primary-600">{{ __('checkout.steps.step_4') }}</span>
                <span class="text-sm font-medium">{{ __('checkout.steps.payment') }}</span>
            </div>
        </li>
    </ol>
</nav>