<?php

namespace App\Observers;

use App\Models\Customer;
use App\Models\CustomerInvitation;
use App\Models\User;

/**
 * Observer for the User model.
 */
class UserObserver
{
    /**
     * Handle the "created" event.
     *
     * Creates a personal customer profile and accepts any pending team invitations.
     *
     * @param  User  $user  The newly created user instance.
     */
    public function created(User $user): void
    {
        $nameParts = explode(' ', $user->name, 2);

        /** @var Customer $customer */
        $customer = Customer::create([
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
        ]);

        $customer->load('users');

        $customer->users()->attach($user->id, [
            'role' => 'admin',
        ]);

        $this->acceptPendingInvitations($user);
    }

    /**
     * Attach the user to any teams they were invited to before registering.
     *
     * @param User $user The newly created user.
     */
    protected function acceptPendingInvitations(User $user): void
    {
        $invitations = CustomerInvitation::where('email', $user->email)->get();

        foreach ($invitations as $invitation) {
            $customer = $invitation->customer;

            if ($customer && ! $customer->users()->where('user_id', $user->id)->exists()) {
                $customer->users()->attach($user->id, ['role' => $invitation->role]);
            }
        }

        CustomerInvitation::where('email', $user->email)->delete();
    }
}
