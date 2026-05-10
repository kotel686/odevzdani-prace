<div>
    @if ($customers->count() > 1)
        <div x-data="{ expanded: false }" class="mt-3 border-t border-b border-gray-100 py-2">
            <button @click="expanded = !expanded" type="button"
                class="flex items-center justify-between w-full p-2 text-left transition rounded-lg hover:bg-gray-50 focus:outline-none">
                <div>
                    <span
                        class="block text-[10px] text-gray-500 uppercase tracking-wider font-bold">{{ __('navigation.account_menu.active_profile') }}</span>
                    <span class="block font-medium text-blue-600">
                        {{ $activeCustomer->company_name ?? $activeCustomer->first_name . ' ' . $activeCustomer->last_name }}
                    </span>
                </div>
                <svg :class="{ 'rotate-180': expanded }" class="w-4 h-4 text-gray-400 transition-transform duration-200"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="expanded" x-cloak class="mt-1 space-y-1 pl-2">
                @foreach ($customers as $customer)
                    <button wire:click="switchCustomer({{ $customer->id }})"
                        class="block w-full p-2 text-left text-sm transition rounded-lg hover:bg-blue-50 {{ $activeCustomer->id === $customer->id ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600' }}">
                        {{ $customer->company_name ?? $customer->first_name . ' ' . $customer->last_name }}

                        @if ($activeCustomer->id === $customer->id)
                            <span class="float-right text-blue-500">&check;</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    @elseif($activeCustomer)
        <div class="mt-2 border-b border-gray-100 pb-3">
            <span
                class="block text-[10px] text-gray-500 uppercase tracking-wider font-bold">{{ __('navigation.account_menu.active_profile') }}</span>
            <span class="block font-medium text-gray-900">
                {{ $activeCustomer->company_name ?? $activeCustomer->first_name . ' ' . $activeCustomer->last_name }}
            </span>
        </div>
    @endif
</div>
