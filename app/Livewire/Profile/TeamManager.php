<?php

namespace App\Livewire\Profile;

use App\Models\CustomerInvitation;
use App\Models\User;
use App\Notifications\TeamInvitationNotification;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Component;
use Lunar\Models\Customer;

/**
 * Livewire component for managing team members using Filament.
 * Handles member display, role updates, removal, and invitations.
 */
class TeamManager extends Component implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    /**
     * The active customer profile.
     */
    public Customer $customer;

    /**
     * Initialize the component with the current customer context.
     */
    public function mount(): void
    {
        /** @var User $user */
        $user = auth()->user();
        $this->customer = $user->currentCustomer();
    }

    /**
     * Define the Filament table for member management.
     */
    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::whereHas('customers', function ($query) {
                    $query->where('lunar_customers.id', $this->customer->id);
                })
            )
            ->columns([
                TextColumn::make('name')
                    ->label(__('team.member')),

                TextColumn::make('email')
                    ->label(__('team.email')),

                TextColumn::make('pivot_role')
                    ->label(__('team.role'))
                    ->getStateUsing(fn (User $record) => ucfirst($record->customers->where('id', $this->customer->id)->first()->pivot->role))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        __('profile.team.roles.admin') => 'success',
                        default => 'gray',
                    }),
            ])
            ->headerActions([
                Action::make('invite')
                    ->label(__('team.invite_member'))
                    ->icon('heroicon-o-user-plus')
                    ->color('primary')
                    ->visible(fn () => auth()->user()->can('manageTeam', $this->customer))
                    ->form([
                        TextInput::make('email')
                            ->label(__('team.email_address'))
                            ->email()
                            ->required()
                            ->exists('users', 'email')
                            ->validationMessages([
                                'exists' => __('profile.team.form.errors.user_not_found'),
                            ]),
                        Select::make('role')
                            ->label(__('team.team_role'))
                            ->options([
                                'admin' => __('team.role_admin'),
                                'member' => __('team.role_member'),
                            ])
                            ->default('member')
                            ->required(),
                    ])
                    ->action(fn (array $data) => $this->sendInvitation($data['email'], $data['role'])),
            ])
            ->actions([
                Action::make('change_role')
                    ->label(__('team.change_role'))
                    ->icon('heroicon-o-pencil')
                    ->color('warning')
                    ->visible(fn (User $record) => auth()->user()->can('manageTeam', $this->customer) && auth()->id() !== $record->id)
                    ->form([
                        Select::make('role')
                            ->options([
                                'admin' => __('team.role_admin'),
                                'member' => __('team.role_member'),
                            ])
                            ->default(fn (User $record) => $record->customers->where('id', $this->customer->id)->first()->pivot->role)
                            ->required(),
                    ])
                    ->action(fn (User $record, array $data) => $this->customer->users()->updateExistingPivot($record->id, ['role' => $data['role']])),

                Action::make('remove')
                    ->label(__('team.remove'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(__('profile.team.actions.remove'))
                    ->modalDescription(__('profile.team.actions.remove_confirmation'))
                    ->visible(fn (User $record) => auth()->user()->can('manageTeam', $this->customer) && auth()->id() !== $record->id)
                    ->action(fn (User $record) => $this->customer->users()->detach($record->id)),
            ]);
    }

    /**
     * Logic to create/update invitation and send the notification email.
     * * @param string $email
     * @param string $role
     */
    protected function sendInvitation(string $email, string $role): void
    {
        $invitedUser = User::where('email', $email)->first();

        if ($this->customer->users()->where('users.id', $invitedUser->id)->exists()) {
            Notification::make()
                ->title(__('profile.team.notifications.already_member'))
                ->warning()
                ->send();
            return;
        }

        CustomerInvitation::updateOrCreate(
            ['customer_id' => $this->customer->id, 'email' => $email],
            ['role' => $role, 'token' => $token]
        );

        NotificationFacade::route('mail', $email)
            ->notify(new TeamInvitationNotification(
                token: $token,
                customerName: $this->customer->fullName ?? $this->customer->first_name,
                role: $role,
            ));

        Notification::make()
            ->title(__('team.invitation_sent'))
            ->success()
            ->send();
    }

    /**
     * Render the Livewire view.
     */
    public function render(): View
    {
        return view('livewire.profile.team-manager');
    }
}
