<?php

namespace App\Policies;

use App\Models\User;
use Lunar\Models\Customer;

class CustomerPolicy
{
    /**
     * Determine if the user can manage the customer's team.
     */
    public function manageTeam(User $user, Customer $customer): bool
    {

        $pivot = $customer->users()
            ->where('user_id', $user->id)
            ->withPivot('role')
            ->first()
            ?->pivot;

        return $pivot && $pivot->role === 'admin';
    }
}
