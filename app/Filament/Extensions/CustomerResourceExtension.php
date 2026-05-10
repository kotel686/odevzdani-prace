<?php

namespace App\Filament\Extensions;

use App\Filament\Resources\CustomerResource\RelationManagers\BusinessAddressesRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\TeamMembersRelationManager;
use Lunar\Admin\Support\Extending\ResourceExtension;

/**
 * Extends Lunar's built-in CustomerResource to append the TeamMembers and
 * BusinessAddresses relation managers.
 *
 * This appends a "Team" tab and a "Business details" tab to the customer
 * edit page in the Lunar admin panel, allowing admins to manage team
 * members and audit IČO / VAT numbers on each saved address.
 */
class CustomerResourceExtension extends ResourceExtension
{
    /**
     * Append the TeamMembersRelationManager to the existing relation managers.
     *
     * @param  array<int, class-string>  $managers  The existing relation managers from Lunar.
     * @return array<int, class-string>
     */
    public function getRelations(array $managers): array
    {
        return [
            ...$managers,
            TeamMembersRelationManager::class,
            BusinessAddressesRelationManager::class,
        ];
    }
}
