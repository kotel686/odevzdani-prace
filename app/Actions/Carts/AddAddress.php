<?php

namespace App\Actions\Carts;

use App\Models\CartAddress;
use Lunar\Actions\Carts\AddAddress as LunarAddAddress;
use Lunar\Base\Addressable;
use Lunar\Models\Contracts\Cart as CartContract;

/**
 * Customises Lunar's AddAddress action so the business-identity fields
 * collected during checkout are persisted onto the stored CartAddress.
 *
 * Lunar's base implementation hardcodes `new \Lunar\Models\CartAddress(...)`
 * inside `execute()` and maintains a short whitelist in `$fillableAttributes`
 * that excludes our new columns. This override widens the whitelist and
 * instantiates our extended model so the additional attributes survive
 * mass assignment.
 */
class AddAddress extends LunarAddAddress
{
    /**
     * The attributes copied from an incoming Addressable onto the new
     * CartAddress. Mirrors the parent list and appends the business fields.
     *
     * @var array<int, string>
     */
    protected $fillableAttributes = [
        'country_id',
        'title',
        'first_name',
        'last_name',
        'company_name',
        'tax_identifier',
        'line_one',
        'line_two',
        'line_three',
        'city',
        'state',
        'postcode',
        'delivery_instructions',
        'contact_email',
        'contact_phone',
        'meta',
        'is_business',
        'company_registration_number',
        'vat_number',
        'is_vat_payer',
    ];

    /**
     * Attach or replace an address of the given type on the cart.
     *
     * Reproduces the upstream flow while swapping in the extended
     * App\Models\CartAddress so the business-identity columns are writable.
     *
     * @param  CartContract  $cart  The cart being updated.
     * @param  array<string, mixed>|Addressable  $address  Attributes or an addressable source.
     * @param  string  $type  The address type ("shipping" or "billing").
     */
    public function execute(
        CartContract $cart,
        array|Addressable $address,
        string $type
    ): self {
        $cart->addresses()->whereType($type)->delete();

        if (is_array($address)) {
            $cartAddress = new CartAddress(
                array_filter($address, fn ($value) => $value !== null)
            );
        } else {
            $cartAddress = new CartAddress(
                array_filter(
                    $address->only($this->fillableAttributes),
                    fn ($value) => $value !== null
                )
            );
        }

        $cartAddress->type = $type;
        $cartAddress->cart_id = $cart->id;
        $cartAddress->save();

        return $this;
    }
}
