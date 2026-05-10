<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use App\Models\CustomerInvitation;
use App\Models\User;
use App\Notifications\TeamInvitationNotification;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Illuminate\Support\Str;

/**
 * Filament relation manager for managing team members and invitations
 * on the Lunar admin Customer resource.
 *
 * Displays current team members with their roles, allows inviting new
 * members by email, changing roles, and removing members. Also shows
 * pending invitations with the ability to cancel them.
 */
class TeamMembersRelationManager extends RelationManager
{
    /**
     * The Eloquent relationship name on the Customer model.
     *
     * @var string
     */
    protected static string $relationship = 'users';

    /**
     * The title displayed on the relation manager tab.
     *
     * @return string
     */
    public static function getTitle($ownerRecord, string $pageClass): string
    {
        return __('admin_team.tab_title');
    }

    /**
     * Configure the relation manager form (used for inline editing if needed).
     *
     * @param Form $form The Filament form instance.
     * @return Form
     */
    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->label(__('admin_team.fields.name'))
                ->required(),
            TextInput::make('email')
                ->label(__('admin_team.fields.email'))
                ->email()
                ->required(),
        ]);
    }

    /**
     * Configure the team members table with columns, header actions,
     * row actions, and the pending invitations footer.
     *
     * @param Table $table The Filament table instance.
     * @return Table
     */
    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin_team.fields.name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label(__('admin_team.fields.email'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('pivot.role')
                    ->label(__('admin_team.fields.role'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin' => __('admin_team.roles.admin'),
                        'member' => __('admin_team.roles.member'),
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('pivot.created_at')
                    ->label(__('admin_team.fields.joined_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                Action::make('invite')
                    ->label(__('admin_team.actions.invite'))
                    ->icon('heroicon-o-user-plus')
                    ->color('primary')
                    ->form([
                        TextInput::make('email')
                            ->label(__('admin_team.fields.email'))
                            ->email()
                            ->required()
                            ->rules([
                                function () {
                                    return function (string $attribute, $value, $fail) {
                                        $customer = $this->getOwnerRecord();

                                        if ($customer->users()->where('email', $value)->exists()) {
                                            $fail(__('admin_team.validation.already_member'));
                                        }

                                        if (CustomerInvitation::where('customer_id', $customer->id)->where('email', $value)->exists()) {
                                            $fail(__('admin_team.validation.already_invited'));
                                        }
                                    };
                                },
                            ]),
                        Select::make('role')
                            ->label(__('admin_team.fields.role'))
                            ->options([
                                'admin' => __('admin_team.roles.admin'),
                                'member' => __('admin_team.roles.member'),
                            ])
                            ->default('member')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $this->sendInvitation($data['email'], $data['role']);
                    }),

                Action::make('attach_existing')
                    ->label(__('admin_team.actions.attach_existing'))
                    ->icon('heroicon-o-link')
                    ->color('gray')
                    ->form([
                        Select::make('user_id')
                            ->label(__('admin_team.fields.user'))
                            ->options(function () {
                                $existingIds = $this->getOwnerRecord()->users()->pluck('users.id');

                                return User::whereNotIn('id', $existingIds)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->required(),
                        Select::make('role')
                            ->label(__('admin_team.fields.role'))
                            ->options([
                                'admin' => __('admin_team.roles.admin'),
                                'member' => __('admin_team.roles.member'),
                            ])
                            ->default('member')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $this->getOwnerRecord()->users()->attach($data['user_id'], [
                            'role' => $data['role'],
                        ]);

                        Notification::make()
                            ->title(__('admin_team.notifications.member_added'))
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                Action::make('change_role')
                    ->label(__('admin_team.actions.change_role'))
                    ->icon('heroicon-o-pencil')
                    ->color('warning')
                    ->form([
                        Select::make('role')
                            ->label(__('admin_team.fields.role'))
                            ->options([
                                'admin' => __('admin_team.roles.admin'),
                                'member' => __('admin_team.roles.member'),
                            ])
                            ->default(fn (User $record): string => $record->pivot->role ?? 'member')
                            ->required(),
                    ])
                    ->action(function (User $record, array $data): void {
                        $this->getOwnerRecord()->users()->updateExistingPivot($record->id, [
                            'role' => $data['role'],
                        ]);

                        Notification::make()
                            ->title(__('admin_team.notifications.role_updated'))
                            ->success()
                            ->send();
                    }),

                Action::make('detach')
                    ->label(__('admin_team.actions.remove'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading(__('admin_team.confirmations.remove_heading'))
                    ->modalDescription(__('admin_team.confirmations.remove_description'))
                    ->action(function (User $record): void {
                        $this->getOwnerRecord()->users()->detach($record->id);

                        Notification::make()
                            ->title(__('admin_team.notifications.member_removed'))
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                BulkAction::make('detach_bulk')
                    ->label(__('admin_team.actions.remove_selected'))
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->deselectRecordsAfterCompletion()
                    ->action(function (Collection $records): void {
                        $this->getOwnerRecord()->users()->detach($records->pluck('id'));

                        Notification::make()
                            ->title(__('admin_team.notifications.members_removed'))
                            ->success()
                            ->send();
                    }),
            ])
            ->emptyStateHeading(__('admin_team.empty.heading'))
            ->emptyStateDescription(__('admin_team.empty.description'))
            ->emptyStateIcon('heroicon-o-user-group')
            ->contentFooter(view('filament.resources.customer-resource.relation-managers.pending-invitations', [
                'invitations' => $this->getOwnerRecord()->pendingInvitations()->latest()->get(),
                'customerId' => $this->getOwnerRecord()->id,
            ]));
    }

    /**
     * Send a team invitation email and create the invitation record.
     *
     * @param string $email The invitee's email address.
     * @param string $role  The role to assign ('admin' or 'member').
     */
    protected function sendInvitation(string $email, string $role): void
    {
        $customer = $this->getOwnerRecord();
        $token = Str::random(32);

        CustomerInvitation::updateOrCreate(
            ['customer_id' => $customer->id, 'email' => $email],
            ['role' => $role, 'token' => $token]
        );

        $customerName = trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? ''))
            ?: ($customer->company_name ?? __('admin_team.default_team_name'));

        NotificationFacade::route('mail', $email)
            ->notify(new TeamInvitationNotification(
                token: $token,
                customerName: $customerName,
                role: $role,
            ));

        Notification::make()
            ->title(__('admin_team.notifications.invitation_sent'))
            ->success()
            ->send();
    }
}
