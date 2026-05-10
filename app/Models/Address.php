<?php

namespace App\Models;

use Lunar\Models\Address as LunarAddress;

/**
 * Extends Lunar's customer Address with the business-identity columns so the
 * information can be stored alongside a customer's saved addresses.
 *
 * Lunar's base Address uses `$guarded = []` (all attributes are mass
 * assignable) so we only need to layer the boolean casts on top.
 */
class Address extends LunarAddress
{
    /**
     * Register the boolean casts for the business-identity flags.
     *
     * @param  array<string, mixed>  $attributes  Initial attributes.
     */
    public function __construct(array $attributes = [])
    {
        $this->mergeCasts([
            'is_business' => 'boolean',
            'is_vat_payer' => 'boolean',
        ]);

        parent::__construct($attributes);
    }
}
