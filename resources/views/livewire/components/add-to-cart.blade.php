<div>
    <div class="{{ $compact ? 'w-full' : 'flex flex-wrap items-center gap-3' }}">

        @unless ($compact)
            <div class="relative">
                <label for="quantity" class="sr-only">
                    {{ __('product.add_to_cart.quantity') }}
                </label>

                <div
                    class="flex items-center border border-gray-200 rounded-xl bg-white overflow-hidden focus-within:ring-2 focus-within:ring-primary-500 focus-within:border-primary-500 shadow-sm">

                    <button type="button" wire:click="decrementQuantity"
                        class="px-4 py-3 text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition-colors outline-none font-bold">
                        &minus;
                    </button>

                    <input
                        class="w-12 p-0 text-center text-gray-900 bg-transparent border-none focus:ring-0 no-spinner font-bold"
                        type="number" id="quantity" min="{{ $this->minQuantity() }}"
                        step="{{ $this->minQuantity() }}" wire:model.live="quantity" />

                    <button type="button" wire:click="incrementQuantity"
                        class="px-4 py-3 text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition-colors outline-none font-bold">
                        &plus;
                    </button>
                </div>
            </div>
        @endunless

        <x-button @class([
            'w-full font-bold' => $compact,
            'flex-1 sm:flex-none font-bold' => ! $compact,
        ]) :size="$compact ? 'md' : 'lg'"
            wire:click.prevent="addToCart" wire:loading.attr="disabled">

            <span wire:loading.remove wire:target="addToCart" class="flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
                {{ __('product.add_to_cart.add') }}
            </span>

            <span wire:loading wire:target="addToCart" class="flex items-center justify-center gap-2">
                <svg class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                {{ __('product.add_to_cart.adding') }}
            </span>
        </x-button>
    </div>

    @if ($errors->has('quantity'))
        <div class="p-3 mt-3 text-xs font-medium text-red-700 rounded-xl bg-red-50 border border-red-100 shadow-sm"
            role="alert">
            @foreach ($errors->get('quantity') as $error)
                <p class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    {{ $error }}
                </p>
            @endforeach
        </div>
    @endif
</div>
