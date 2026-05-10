<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <meta name="description" content="flexible eshop">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <x-embed-styles />
    @livewireStyles
    @filamentStyles
</head>

<body class="antialiased text-gray-900">
    <x-top-banner />
    @livewire('components.navigation')
    @livewire('notifications')

    <main>
        @yield('content')
        @isset($slot)
            {{ $slot }}
        @endisset
    </main>

    <x-layout.footer />
    @vite('resources/js/app.js')
    @livewireScripts
    @filamentScripts
</body>

</html>
