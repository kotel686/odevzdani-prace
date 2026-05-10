<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Select Your Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-700 mb-6">
                        Jste přiřazeni k více účtům. Vyberte, pod kterým chcete nyní pokračovat:
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($customers as $customer)
                            <button wire:click="selectCustomer({{ $customer->id }})"
                                class="flex flex-col text-left p-5 border border-gray-200 rounded-xl hover:bg-blue-50 hover:border-blue-300 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm">
                                <span class="font-bold text-gray-900 text-lg">
                                    {{ $customer->first_name }} {{ $customer->last_name }}
                                </span>

                                @if ($customer->company_name)
                                    <span class="text-sm text-gray-500 mt-1">
                                        🏢 {{ $customer->company_name }}
                                    </span>
                                @endif

                                <span class="text-xs text-blue-600 font-medium mt-3">
                                    Vybrat tento profil &rarr;
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
