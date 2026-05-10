@php
    $columnCount = 1 + count($data['menus'] ?? []);
    $gridClass = match (true) {
        $columnCount >= 4 => 'md:grid-cols-2 lg:grid-cols-4',
        $columnCount === 3 => 'md:grid-cols-2 lg:grid-cols-3 lg:max-w-5xl',
        $columnCount === 2 => 'md:grid-cols-2 lg:max-w-3xl',
        default => 'md:grid-cols-1 lg:max-w-md',
    };
@endphp
<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid {{ $gridClass }} gap-8 mx-auto">
            {{-- Brand Section --}}
            <div>
                <a href="/" class="flex items-center space-x-2 mb-4">
                    <span class="text-2xl font-bold">{{ $data['brand'] ?? '' }}</span>
                    <span class="text-lg">{{ $data['brand_suffix'] ?? '' }}</span>
                </a>
                <p class="text-gray-300 mb-4">{{ $data['description'] ?? '' }}</p>

                <div class="flex space-x-4">
                    @foreach ($data['socials'] ?? [] as $social)
                        <a href="{{ $social['url'] ?? '#' }}" class="text-gray-300 hover:text-white">
                            {!! $social['icon'] ?? '' !!}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Dynamic Menus --}}
            @foreach ($data['menus'] ?? [] as $menu)
                <div>
                    <h3 class="font-bold">{{ $menu['title'] ?? '' }}</h3>
                    <ul class="mt-4 space-y-2">
                        @foreach ($menu['links'] ?? [] as $link)
                            <li>
                                <a href="{{ $link['resolved_url'] ?? '#' }}" class="text-gray-300 hover:text-white">
                                    {{ $link['label'] ?? '' }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</footer>