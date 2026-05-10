<div class="sm:relative" x-data="{ accountVisible: false }">
    <button class="grid w-16 h-16 transition border-l border-gray-100 lg:border-l-transparent hover:opacity-75"
        x-on:click="accountVisible = !accountVisible">
        <span class="sr-only">{{ __('navigation.account_menu.label') }}</span>
        <span class="place-self-center">
            <x-heroicon-o-user class="text-black w-6 h-16" />
        </span>
    </button>

    <div class="absolute inset-x-0 top-auto z-50 w-screen max-w-sm px-6 py-8 mx-auto mt-4 bg-white border border-gray-100 shadow-xl sm:left-auto rounded-xl"
        x-show="accountVisible" x-on:click.away="accountVisible = false" x-transition x-cloak>

        <button class="absolute text-gray-500 transition-transform top-3 right-3 hover:scale-110" type="button"
            aria-label="{{ __('navigation.account_menu.close') }}" x-on:click="accountVisible = false">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="space-y-4 text-sm">
            @auth
                <div class="mb-4">
                    <p class="font-medium text-gray-700">
                        {{ __('navigation.account_menu.greeting', ['name' => auth()->user()->name]) }}
                    </p>

                    <livewire:customer.customer-switcher />
                </div>

                <a href="{{ route('dashboard') }}" class="block p-2 transition rounded-lg hover:bg-gray-100">
                    {{ __('navigation.account_menu.dashboard') }}
                </a>

                <a href="{{ route('profile.orders') }}" class="block p-2 transition rounded-lg hover:bg-gray-100">
                    {{ __('navigation.account_menu.my_orders') }}
                </a>

                <a href="{{ route('profile.edit') }}" class="block p-2 transition rounded-lg hover:bg-gray-100">
                    {{ __('navigation.account_menu.settings') }}
                </a>

                <a href="{{ route('profile.team') }}" class="block p-2 transition rounded-lg hover:bg-gray-100">
                    {{ __('navigation.account_menu.team') }}
                </a>

                <button wire:click="logout"
                    class="block w-full p-2 text-left text-red-600 transition rounded-lg hover:bg-red-50">
                    {{ __('navigation.account_menu.logout') }}
                </button>
            @else
                <a href="{{ route('login') }}"
                    class="block w-full p-3 text-center font-medium border border-gray-200 rounded-lg hover:bg-gray-100">
                    {{ __('navigation.account_menu.login') }}
                </a>

                <a href="{{ route('register') }}"
                    class="block w-full p-3 text-center font-medium border border-gray-200 rounded-lg hover:bg-gray-100">
                    {{ __('navigation.account_menu.register') }}
                </a>
            @endauth
        </div>
    </div>
</div>
