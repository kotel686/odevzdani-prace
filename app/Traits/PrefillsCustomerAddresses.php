<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Lunar\Models\Address;
use Lunar\Models\Cart;

/**
 * Handles prefilling checkout forms with authenticated customer data.
 */
trait PrefillsCustomerAddresses
{
    /**
     * Prefill the address forms with the active customer's default addresses.
     * Falls back to the authenticated user's email and customer profile details.
     *
     * @param  Cart  $cart  The current cart instance.
     */
    public function prefillCustomerAddresses(Cart $cart): void
    {
        if (! Auth::check()) {
            return;
        }

        $user = Auth::user();

        $baseData = [
            'contact_email' => $user->email,
        ];

        // Active customer is set by the EnsureActiveCustomer middleware.
        $activeCustomerId = session('active_customer_id');
        $customer = $activeCustomerId ? $user->customers()->find($activeCustomerId) : null;

        if ($customer) {
            $baseData['first_name'] = $customer->first_name;
            $baseData['last_name'] = $customer->last_name;
            $baseData['company_name'] = $customer->company_name;
        }

        if (! $cart->shippingAddress || ! $cart->shippingAddress->line_one) {
            $shippingData = $baseData;
            $defaultShipping = $customer ? $customer->addresses()->where('shipping_default', true)->first() : null;

            if ($defaultShipping) {
                $shippingData = $this->mergeAddressData($shippingData, $defaultShipping);
            }

            $this->shippingForm->fill($shippingData);
        }

        if (! $cart->billingAddress || ! $cart->billingAddress->line_one) {
            $billingData = $baseData;
            $defaultBilling = $customer ? $customer->addresses()->where('billing_default', true)->first() : null;

            if ($defaultBilling) {
                $billingData = $this->mergeAddressData($billingData, $defaultBilling);
            }

            $this->billingForm->fill($billingData);
        }
    }

    /**
     * Merge address model data into the base array, prioritizing non-empty fields.
     *
     * @param  array<string, mixed>  $baseData  The starting fallback data.
     * @param  Address  $address  The address model to pull from.
     * @return array<string, mixed>
     */
    private function mergeAddressData(array $baseData, $address): array
    {
        $fields = [
            'first_name', 'last_name', 'line_one', 'line_two', 'line_three',
            'country_id', 'city', 'state', 'postcode', 'company_name',
            'is_business', 'company_registration_number', 'is_vat_payer', 'vat_number',
            'contact_email', 'contact_phone',
        ];

        $booleans = ['is_business', 'is_vat_payer'];

        foreach ($fields as $field) {
            $value = $address->{$field} ?? null;

            if (in_array($field, $booleans, true)) {
                if ($value !== null) {
                    $baseData[$field] = (bool) $value;
                }

                continue;
            }

            if (! empty($value)) {
                $baseData[$field] = $value;
            }
        }

        return $baseData;
    }
}
