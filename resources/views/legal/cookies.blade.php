@extends('layouts.storefront')


@section('content')

    <div class="max-w-4xl mx-auto px-4 py-12 leading-relaxed text-gray-800">
        <h1 class="text-3xl font-bold mb-6">{{ __('cookie.title') }}</h1>

        <p class="mb-4">{{ __('cookie.intro') }}</p>

        <hr class="my-8 border-gray-200">

        <h2 class="text-2xl font-semibold mb-4 text-gray-900">{{ __('cookie.what_are_cookies') }}</h2>
        <p class="mb-4">{{ __('cookie.what_are_cookies_text') }}</p>

        <h2 class="text-2xl font-semibold mt-8 mb-4 text-gray-900">{{ __('cookie.list_header') }}</h2>
        <p class="mb-4 font-medium">{{ __('cookie.list_subheader') }}</p>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3 border-b">{{ __('cookie.table_name') }}</th>
                        <th class="px-6 py-3 border-b">{{ __('cookie.table_purpose') }}</th>
                        <th class="px-6 py-3 border-b">{{ __('cookie.table_validity') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <tr>
                        <td class="px-6 py-4 font-mono">laravel_session</td>
                        <td class="px-6 py-4">{{ __('cookie.session_purpose') }}</td>
                        <td class="px-6 py-4 text-gray-500">2h</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-mono">XSRF-TOKEN</td>
                        <td class="px-6 py-4">{{ __('cookie.xsrf_purpose') }}</td>
                        <td class="px-6 py-4 text-gray-500">Session</td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-mono">lunar_cart</td>
                        <td class="px-6 py-4">{{ __('cookie.lunar_purpose') }}</td>
                        <td class="px-6 py-4 text-gray-500">Auto</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="text-2xl font-semibold mt-8 mb-4 text-gray-900">{{ __('cookie.analytics_header') }}</h2>
        <p class="mb-4 italic text-gray-600">{{ __('cookie.analytics_text') }}</p>

        <h2 class="text-2xl font-semibold mt-8 mb-4 text-gray-900">{{ __('cookie.management_header') }}</h2>
        <p class="mb-4">{{ __('cookie.management_text') }}</p>

        <div class="mt-12 p-6 bg-blue-50 rounded-lg border border-blue-100">
            <h3 class="text-lg font-bold text-blue-900 mb-2">{{ __('cookie.questions_header') }}</h3>
            <p class="text-blue-800">
                {{ __('cookie.questions_text') }}
                <a href="mailto:info@vas-eshop.cz" class="underline font-semibold text-blue-900"></a>.
            </p>
        </div>
    </div>
@endsection