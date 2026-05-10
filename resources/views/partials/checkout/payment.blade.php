<div class="p-6 space-y-6"
    x-data="{
        termsAccepted: @entangle('termsAccepted'),
        gdprAccepted: @entangle('gdprAccepted'),
        showTermsError: false,
        get bothAccepted() { return this.termsAccepted && this.gdprAccepted; },
        get stripeProcessing() { return this.$store.stripeCheckout?.processing ?? false; },
        interceptSubmit($event) {
            if (! this.bothAccepted) {
                $event.stopPropagation();
                $event.preventDefault();
                this.showTermsError = true;
            }
        },
    }"
    x-init="if (! Alpine.store('stripeCheckout')) { Alpine.store('stripeCheckout', { processing: false }); }"
    x-effect="if (bothAccepted) showTermsError = false">
    <div class="flex gap-4">
        {{-- Payment Selectors remain the same --}}
        <x-button variant="outline"
            @class(['px-5 py-2 text-sm font-medium', 'text-primary-700 border-primary-600 bg-primary-50' => $paymentType === 'card'])
            wire:click.prevent="$set('paymentType', 'card')">
            {{ __('checkout.payment.pay_by_card') }}
        </x-button>

        <x-button variant="outline"
            @class(['px-5 py-2 text-sm font-medium', 'text-primary-700 border-primary-600 bg-primary-50' => $paymentType === 'cash-in-hand'])
            wire:click.prevent="$set('paymentType', 'cash-in-hand')">
            {{ __('checkout.payment.pay_with_cash') }}
        </x-button>
    </div>

    {{-- Stripe Payment Element (card fields only; Pay button is rendered below the consents) --}}
    @if ($paymentType == 'card')
        <div x-on:submit.capture="interceptSubmit($event)">
            <livewire:stripe.payment :cart="$cart" :returnUrl="route('checkout.view')" />
        </div>
    @endif

    {{-- Cash Payment Instruction --}}
    @if ($paymentType == 'cash-in-hand')
        <div class="p-4 text-sm text-center text-primary-700 rounded-lg bg-primary-50">
            {{ __('checkout.payment.offline_instruction') }}
        </div>
    @endif

    <hr class="border-gray-100">

    {{-- Shared Legal Consents --}}
    <div class="p-4 space-y-3 rounded-lg bg-gray-50 border border-gray-100">
        {{-- Terms & Conditions --}}
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" wire:model.live="termsAccepted" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600" />
            <span class="text-sm text-gray-700">
                {{ __('checkout.payment.terms_prefix') }}
                <a href="{{ $termsUrl ?? '#' }}" target="_blank" class="font-medium underline text-primary-600">
                    {{ __('checkout.payment.terms_link_label') }}
                </a>
            </span>
        </label>
        @error('termsAccepted') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

        {{-- GDPR / Privacy --}}
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="checkbox" wire:model.live="gdprAccepted" class="mt-0.5 h-4 w-4 rounded border-gray-300 text-primary-600" />
            <span class="text-sm text-gray-700">
                {{ __('checkout.payment.privacy_prefix') }}
                <a href="{{ $privacyUrl ?? '#' }}" target="_blank" class="font-medium underline text-primary-600">
                    {{ __('checkout.payment.privacy_link_label') }}
                </a>
            </span>
        </label>
        @error('gdprAccepted') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

        @if ($returnPolicyUrl ?? false)
            <p class="text-xs text-gray-500 mt-1">
                {{ __('checkout.payment.return_policy_prefix') }}
                <a href="{{ $returnPolicyUrl }}" target="_blank" class="font-medium underline text-primary-600">
                    {{ __('checkout.payment.return_policy_link_label') }}
                </a>
            </p>
        @endif
    </div>

    {{-- Submit / Pay Button (rendered below the consents) --}}
    @if ($paymentType == 'card')
        <div>
            <button
                type="submit"
                form="stripe-payment-form"
                x-bind:disabled="stripeProcessing"
                class="flex items-center justify-center w-full px-5 py-3 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-500 disabled:opacity-50">
                <span x-show="!stripeProcessing">
                    {{ __('checkout.payment.make_payment') }}
                </span>
                <span x-show="stripeProcessing" class="block mr-2">
                    <svg class="w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </span>
                <span x-show="stripeProcessing">
                    {{ __('checkout.payment.processing') }}
                </span>
            </button>
            <p x-show="showTermsError" x-cloak class="mt-2 text-sm text-red-600 text-center">
                {{ __('checkout.payment.accept_terms_to_pay') }}
            </p>
        </div>
    @endif

    @if ($paymentType == 'cash-in-hand')
        <form wire:submit="checkout" x-on:submit.capture="interceptSubmit($event)">
            <x-button size="lg" class="w-full" type="submit">
                {{ __('checkout.payment.submit_order') }}
            </x-button>
            <p x-show="showTermsError" x-cloak class="mt-2 text-sm text-red-600 text-center">
                {{ __('checkout.payment.accept_terms_to_pay') }}
            </p>
        </form>
    @endif
</div>
