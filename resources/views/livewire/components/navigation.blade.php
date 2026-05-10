<header class="sticky top-0 z-50 bg-white border-b border-gray-100" x-data="{ mobileMenu: false }">
    <div class="flex items-center justify-between h-16 px-4 mx-auto max-w-screen-2xl sm:px-6 lg:px-8">

        {{-- Logo --}}
        <a class="flex items-center flex-shrink-0" href="{{ url('/') }}" wire:navigate>
            <div class="text-2xl font-bold text-primary-500">PopTime</div>
            <div class="text-sm hidden font-semibold md:block text-muted-foreground">.pl</div>
        </a>

        {{-- Desktop Navigation --}}
        <div class="flex items-center justify-center w-full">
            <nav class="hidden mx-auto lg:flex lg:gap-8">
                @foreach ($this->collections as $collection)
                    @php
                        $url = route('collection.view', $collection->defaultUrl->slug);
                        $isActive = request()->url() === $url || str_starts_with(request()->url(), $url . '/');
                        $children = $collection->children;
                        $hasChildren = $children->count() > 0;
                    @endphp

                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false"
                        class="relative group">

                        <a class="flex items-center gap-1 text-sm font-medium transition py-5 border-b-2 {{ $isActive ? 'text-primary-500 border-primary-500' : 'text-gray-600 border-transparent hover:text-primary-500 hover:border-gray-200' }}"
                            href="{{ $url }}" wire:navigate>
                            {{ $collection->translateAttribute('name') }}
                            
                            @if ($hasChildren)
                                <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            @endif
                        </a>

                        @if ($hasChildren)
                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0" x-cloak
                                class="absolute left-0 z-50 w-56 pt-2">
                                <div class="bg-white border border-gray-100 shadow-2xl rounded-2xl p-2">
                                    @foreach ($children as $child)
                                        <x-header.desktop-item :collection="$child" />
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end flex-1 ml-4">

            {{-- Desktop Search --}}
            <div x-data="{ searchExpanded: false }" @click.away="searchExpanded = false"
                class="hidden md:flex items-center mr-4">
                <button @click="searchExpanded = !searchExpanded" class="p-2 text-gray-500 hover:text-primary-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </button>
                <div class="transition-all duration-300 overflow-hidden" :class="searchExpanded ? 'w-64 ml-2' : 'w-0'">
                    <x-header.search class="w-full" />
                </div>
            </div>

            {{-- Desktop Switchers & Blog --}}
            <div class="hidden lg:flex items-center gap-4 mr-4">
                @livewire('components.language-switcher')
                @livewire('components.currency-switcher')

                @if($hasPublishedPosts)
                    @php $isBlogActive = request()->routeIs('blog.*'); @endphp
                    <a href="{{ route('blog.index') }}"
                        title="{{ __('Blog') }}"
                        aria-label="{{ __('Blog') }}"
                        class="flex items-center transition py-5 border-b-2 {{ $isBlogActive ? 'text-primary-500 border-primary-500' : 'text-gray-600 border-transparent hover:text-primary-500 hover:border-gray-200' }}"
                        wire:navigate>
                        <x-heroicon-o-newspaper class="w-5 h-5" />
                    </a>
                @endif
            </div>

            @livewire('components.cart')
            @livewire('components.account-menu')

            {{-- Mobile Toggle --}}
            <button x-on:click="mobileMenu = !mobileMenu" class="lg:hidden p-4">
                <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-cloak x-show="mobileMenu" x-transition class="absolute inset-x-0 top-16 z-50 p-4 lg:hidden">
        <ul class="p-6 space-y-4 bg-white border shadow-2xl rounded-2xl max-h-[80vh] overflow-y-auto">

            {{-- Mobile Search --}}
            <li class="pb-4 mb-4 border-b border-gray-100">
                <x-header.search class="w-full" />
            </li>

            {{-- Mobile Switchers --}}
            <li class="pb-4 mb-4 border-b border-gray-100 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-700">
                        {{ __('navigation.language') }}
                    </span>
                    @livewire('components.language-switcher', key('mobile-lang'))
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-700">
                        {{ __('navigation.currency') }}
                    </span>
                    @livewire('components.currency-switcher', key('mobile-currency'))
                </div>
            </li>

            @foreach ($this->collections as $collection)
                <x-header.mobile-item :collection="$collection" />
            @endforeach

            @if($hasPublishedPosts)
                @php $isBlogActive = request()->routeIs('blog.*'); @endphp
                <li class="pt-2 ">
                    <a href="{{ route('blog.index') }}"
                        class="block text-base bg-gray-100 rounded-lg py-2 font-semibold pl-3 border-l-4 transition {{ $isBlogActive ? 'text-primary-500 border-primary-500' : 'text-gray-900 border-transparent hover:text-primary-500' }}" 
                        wire:navigate>
                        {{ __('Blog') }}
                    </a>
                </li>
            @endif
        </ul>
    </div>
</header>
