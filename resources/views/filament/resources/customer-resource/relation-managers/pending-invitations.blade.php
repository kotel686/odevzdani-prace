@if($invitations->isNotEmpty())
    <div class="mt-6 border-t pt-6">
        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">
            {{ __('admin_team.pending_invitations') }}
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 dark:text-gray-400 uppercase border-b dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-2">{{ __('admin_team.fields.email') }}</th>
                        <th class="px-4 py-2">{{ __('admin_team.fields.role') }}</th>
                        <th class="px-4 py-2">{{ __('admin_team.fields.invited_at') }}</th>
                        <th class="px-4 py-2 text-right">{{ __('admin_team.fields.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invitations as $invitation)
                        <tr class="border-b dark:border-gray-700">
                            <td class="px-4 py-2 text-gray-900 dark:text-white">
                                {{ $invitation->email }}
                            </td>
                            <td class="px-4 py-2">
                                <span @class([
                                    'inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset',
                                    'bg-green-50 text-green-700 ring-green-600/20 dark:bg-green-500/10 dark:text-green-400 dark:ring-green-500/20' => $invitation->role === 'admin',
                                    'bg-gray-50 text-gray-600 ring-gray-500/10 dark:bg-gray-400/10 dark:text-gray-400 dark:ring-gray-400/20' => $invitation->role !== 'admin',
                                ])>
                                    {{ $invitation->role === 'admin' ? __('admin_team.roles.admin') : __('admin_team.roles.member') }}
                                </span>
                            </td>
                            <td class="px-4 py-2 text-gray-500 dark:text-gray-400">
                                {{ $invitation->created_at->diffForHumans() }}
                            </td>
                            <td class="px-4 py-2 text-right">
                                <form method="POST" action="{{ route('admin.team.invitation.cancel', $invitation) }}"
                                    onsubmit="return confirm('{{ __('admin_team.confirmations.cancel_invitation') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-xs text-danger-600 hover:text-danger-500 dark:text-danger-400 dark:hover:text-danger-300 font-medium">
                                        {{ __('admin_team.actions.cancel_invitation') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
