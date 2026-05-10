<?php

namespace App\Models;

use Lunar\Models\CartAddress as LunarCartAddress;

/**
 * Extends Lunar's CartAddress with the business-identity columns collected
 * during the checkout flow (IČO, DIČ/VAT ID, VAT payer flag, business flag).
 *
 * The extra columns must be declared fillable here because Lunar's base
 * model uses an explicit `$fillable` whitelist.
 */
class CartAddress extends LunarCartAddress
{
    /**
     * Merge the new business-identity columns into the parent's fillable set
     * and add the boolean casts.
     *
     * @param  array<string, mixed>  $attributes  Initial attributes.
     */
    public function __construct(array $attributes = [])
    {
        $this->mergeFillable([
            'is_business',
            'company_registration_number',
            'vat_number',
            'is_vat_payer',
        ]);

        $this->mergeCasts([
            'is_business' => 'boolean',
            'is_vat_payer' => 'boolean',
        ]);

        parent::__construct($attributes);
    }
}
