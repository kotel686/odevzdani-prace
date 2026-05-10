<div x-data="{ open: false }" class="relative inline-block text-left mr-2 sm:mr-4">
    <button @click="open = !open" @click.away="open = false" type="button"
        class="flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-700 transition rounded-lg hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary-500">

        <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V5.988c0-.754-.726-1.294-1.453-1.096V5.988a60.224 60.224 0 00-16.597 0c-.727.198-1.453.742-1.453 1.496v10.199c0 .754.726 1.294 1.453 1.096z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>

        <span class="uppercase">{{ $currentCurrencyCode }}</span>

        <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
                d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                clip-rule="evenodd" />
        </svg>
    </button>

    <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 z-50 w-40 mt-2 origin-top-right bg-white border border-gray-100 rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">

        <div class="py-2">
            @foreach ($currencies as $currency)
                <button type="button" wire:click="switchCurrency('{{ $currency->code }}')"
                    class="block w-full px-4 py-2 text-sm text-left transition-colors hover:bg-gray-50 hover:text-primary-600 {{ $currentCurrencyCode === $currency->code ? 'font-bold text-primary-600 bg-primary-50' : 'text-gray-700' }}">
                    {{ $currency->code }} - {{ $currency->name }}
                </button>
            @endforeach
        </div>
    </div>
</div>