<form wire:submit="saveShippingOption" class="bg-white border border-gray-100 rounded-xl shadow-sm">
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-100">
        <h3 class="font-medium text-gray-900">
            {{ __('checkout.shipping_option.title') }}
        </h3>

        @if ($currentStep > $step)
            <button
                class="px-5 py-2 text-sm font-medium text-gray-600 transition rounded-lg hover:bg-gray-100 hover:text-gray-900"
                type="button" wire:click.prevent="$set('currentStep', {{ $step }})">
                {{ __('checkout.navigation.edit') }}
            </button>
        @endif
    </div>

    @if ($currentStep >= $step)
        <div class="p-6">
            @if ($currentStep == $step)
                {{-- Shipping Options Grid --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($this->shippingOptions as $option)
                        <div>
                            <input class="hidden peer" type="radio" wire:model.live="chosenShipping" name="shippingOption"
                                value="{{ $option->getIdentifier() }}" id="{{ $option->getIdentifier() }}" />

                            <label
                                class="flex items-center justify-between p-4 text-sm font-medium border border-gray-100 rounded-lg shadow-sm cursor-pointer transition-all peer-checked:border-primary-500 hover:bg-gray-50 peer-checked:ring-1 peer-checked:ring-primary-500 peer-checked:bg-primary-50/30"
                                for="{{ $option->getIdentifier() }}">
                                <p class="text-gray-700">
                                    {{ $option->getName() }}
                                </p>

                                <p class="font-bold text-gray-900">
                                    {{ $option->getPrice()->formatted() }}
                                </p>
                            </label>
                        </div>
                    @endforeach
                </div>

                @if ($errors->has('chosenShipping'))
                    <p class="mt-4 text-sm text-red-600 font-medium">
                        {{ $errors->first('chosenShipping') }}
                    </p>
                @endif



            @elseif($currentStep > $step && $this->shippingOption)
                {{-- Summary View --}}
                <div class="space-y-2">
                    <dl class="flex flex-wrap max-w-xs text-sm">
                        <dt class="w-1/2 font-medium text-gray-500">
                            {{ $this->shippingOption->getDescription() }}
                        </dt>
                        <dd class="w-1/2 font-bold text-right text-gray-900">
                            {{ $this->shippingOption->getPrice()->formatted() }}
                        </dd>
                    </dl>

                    <p class="text-xs text-gray-500 italic">
                        {{ $shippingIsBilling ? __('checkout.steps.same_as_shipping') : __('checkout.address_form.billing_details') . ': ' . __('checkout.navigation.edit') }}
                    </p>
                </div>
            @endif

            @if ($step == $currentStep)
                <div class="mt-8 text-right">
                    <button
                        class="inline-flex items-center px-6 py-3 text-sm font-bold text-white transition rounded-lg bg-primary-600 hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 disabled:opacity-50"
                        type="submit" wire:key="shipping_submit_btn" wire:loading.attr="disabled">

                        <span wire:loading.remove.delay wire:target="saveShippingOption">
                            {{ __('checkout.shipping_option.actions.choose') }}
                        </span>

                        <span wire:loading.delay wire:target="saveShippingOption" class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                </circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            {{ __('checkout.address_form.actions.saving') }}...
                        </span>
                    </button>
                </div>
            @endif
        </div>
    @endif
</form>