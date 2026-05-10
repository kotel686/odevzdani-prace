<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 min-h-screen">

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">
            {{ __('dashboard.title') }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            {{ __('dashboard.subtitle', ['name' => $customer->first_name]) }}
        </p>
    </div>

    {{-- Metrics Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">

        {{-- Total Orders --}}
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                {{ __('dashboard.metrics.total_orders') }}
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                {{ $this->totalOrders }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('profile.orders') }}" class="text-sm font-medium text-primary-500 hover:text-primary-600" wire:navigate>
                    {{ __('dashboard.metrics.view_all_orders') }}
                </a>
            </div>
        </div>

        {{-- Recent Orders (30 days) --}}
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                {{ __('dashboard.metrics.recent_orders') }}
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                {{ $this->recentOrdersCount }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <span class="text-sm text-gray-500">
                    {{ __('dashboard.metrics.last_30_days') }}
                </span>
            </div>
        </div>

        {{-- Team Members --}}
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                {{ __('dashboard.metrics.team_members') }}
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                {{ $this->teamMembersCount }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('profile.team') }}" class="text-sm font-medium text-primary-500 hover:text-primary-600" wire:navigate>
                    {{ __('dashboard.metrics.manage_team') }}
                </a>
            </div>
        </div>

        {{-- Pending Invitations --}}
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                {{ __('dashboard.metrics.pending_invitations') }}
                            </dt>
                            <dd class="text-lg font-semibold text-gray-900">
                                {{ $this->pendingInvitationsCount }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <a href="{{ route('profile.team') }}" class="text-sm font-medium text-primary-500 hover:text-primary-600" wire:navigate>
                    {{ __('dashboard.metrics.view_invitations') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Order Status Breakdown --}}
    @if (count($this->ordersByStatus) > 0)
        <div class="bg-white shadow rounded-lg mb-8">
            <div class="px-6 py-5 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ __('dashboard.status_breakdown.title') }}
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach ($this->ordersByStatus as $status => $count)
                        @php
                            $statusConfig = config("lunar.orders.statuses.{$status}", []);
                            $label = $statusConfig['label'] ?? ucfirst(str_replace('-', ' ', $status));
                            $color = $statusConfig['color'] ?? '#6b7280';
                        @endphp
                        <div class="text-center p-4 rounded-lg bg-gray-50">
                            <span class="inline-block w-3 h-3 rounded-full mb-2" style="background-color: {{ $color }}"></span>
                            <p class="text-2xl font-bold text-gray-900">{{ $count }}</p>
                            <p class="text-sm text-gray-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Recent Orders --}}
    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-900">
                {{ __('dashboard.recent_orders.title') }}
            </h2>
            <a href="{{ route('profile.orders') }}" class="text-sm font-medium text-primary-500 hover:text-primary-600" wire:navigate>
                {{ __('dashboard.recent_orders.view_all') }}
            </a>
        </div>

        @if ($this->recentOrders->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('dashboard.recent_orders.reference') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('dashboard.recent_orders.status') }}
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('dashboard.recent_orders.date') }}
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('dashboard.recent_orders.total') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($this->recentOrders as $order)
                            @php
                                $statusConfig = config("lunar.orders.statuses.{$order->status}", []);
                                $statusLabel = $statusConfig['label'] ?? ucfirst(str_replace('-', ' ', $order->status));
                                $statusColor = $statusConfig['color'] ?? '#6b7280';
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $order->reference }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $statusColor }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $order->placed_at?->format('M d, Y') ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right">
                                    {{ $order->total?->formatted() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-6 text-center text-gray-500">
                {{ __('dashboard.recent_orders.empty') }}
            </div>
        @endif
    </div>
</div>
