<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Lunar\Models\Customer as LunarCustomer;

/**
 * Custom Customer model extending Lunar's base functionality.
 */
class Customer extends LunarCustomer
{
    /**
     * Overriding the users relationship.
     * * Redefining the relation ensures the 'role' pivot column is
     * properly hydrated during both reads and writes.
     */
    public function users(): BelongsToMany
    {
        $prefix = config('lunar.database.table_prefix');

        return $this->belongsToMany(
            config('auth.providers.users.model', User::class),
            "{$prefix}customer_user"
        )->withPivot('role')->withTimestamps();
    }

    /**
     * Get the pending invitations for this customer organization.
     *
     * @return HasMany<CustomerInvitation>
     */
    public function pendingInvitations(): HasMany
    {
        return $this->hasMany(CustomerInvitation::class);
    }
}
