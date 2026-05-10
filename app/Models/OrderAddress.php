<?php

namespace App\Models;

use Lunar\Models\OrderAddress as LunarOrderAddress;

/**
 * Extends Lunar's OrderAddress so the business-identity columns captured at
 * checkout are persisted onto the order and are available when the invoice
 * PDF is rendered.
 *
 * The extra columns must be declared fillable here because Lunar's base
 * model uses an explicit `$fillable` whitelist.
 */
class OrderAddress extends LunarOrderAddress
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
