<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Checkout') }} – {{ config('app.name') }}</title>

    <meta name="description" content="flexible eshop">
    <link rel="icon" href="{{ asset('favicon.svg') }}">

    <script src="https://js.stripe.com/v3/"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @livewireStyles
    @filamentStyles
</head>

<body class="antialiased text-gray-900">
    <x-top-banner />
    @livewire('components.navigation')

    <main>
        {{ $slot }}
    </main>

    <x-layout.footer />
    @livewireScripts
    @filamentScripts
</body>

</html>
