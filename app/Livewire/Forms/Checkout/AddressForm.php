<?php

namespace App\Livewire\Forms\Checkout;

use App\Models\CartAddress;
use App\Rules\CompanyRegistrationNumber;
use App\Rules\EuVatNumber;
use Livewire\Form;

/**
 * Handles the state and validation for checkout addresses.
 *
 * Exposes the full personal + business identity block (company registration
 * number, VAT number, VAT payer flag) so the checkout can collect the data
 * required for a legal B2B invoice across the EU.
 */
class AddressForm extends Form
{
    /**
     * @var string|null The first name of the customer.
     */
    public ?string $first_name = null;

    /**
     * @var string|null The last name of the customer.
     */
    public ?string $last_name = null;

    /**
     * @var string|null The first line of the address.
     */
    public ?string $line_one = null;

    /**
     * @var string|null The second line of the address.
     */
    public ?string $line_two = null;

    /**
     * @var string|null The third line of the address.
     */
    public ?string $line_three = null;

    /**
     * @var int|null The ID of the selected country.
     */
    public ?int $country_id = null;

    /**
     * @var string|null The city of the address.
     */
    public ?string $city = null;

    /**
     * @var string|null The state or province.
     */
    public ?string $state = null;

    /**
     * @var string|null The postal or zip code.
     */
    public ?string $postcode = null;

    /**
     * @var bool Whether the customer is purchasing on behalf of a company.
     */
    public bool $is_business = false;

    /**
     * @var string|null The company name, if applicable.
     */
    public ?string $company_name = null;

    /**
     * @var string|null National company registration number (IČO / REGON / HRB / …).
     */
    public ?string $company_registration_number = null;

    /**
     * @var bool Whether the company is registered for VAT.
     */
    public bool $is_vat_payer = false;

    /**
     * @var string|null EU VAT identification number (DIČ / VAT ID).
     */
    public ?string $vat_number = null;

    /**
     * @var string|null Specific instructions for delivery.
     */
    public ?string $delivery_instructions = null;

    /**
     * @var string|null The contact email address.
     */
    public ?string $contact_email = null;

    /**
     * @var string|null The contact phone number.
     */
    public ?string $contact_phone = null;

    /**
     * Define the validation rules for the address form.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required',
            'last_name' => 'required',
            'line_one' => 'required',
            'country_id' => 'required',
            'city' => 'required',
            'postcode' => 'required',
            'line_two' => 'nullable',
            'line_three' => 'nullable',
            'state' => 'nullable',
            'delivery_instructions' => 'nullable',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable',

            'is_business' => 'boolean',
            'is_vat_payer' => 'boolean',
            'company_name' => 'nullable|required_if:is_business,true|string|max:255',
            'company_registration_number' => [
                'nullable',
                'required_if:is_business,true',
                new CompanyRegistrationNumber($this->country_id),
            ],
            'vat_number' => [
                'nullable',
                'required_if:is_vat_payer,true',
                new EuVatNumber($this->country_id),
            ],
        ];
    }

    /**
     * Populate the form properties from a CartAddress model.
     *
     * Accepts any Lunar CartAddress (base or override) so callers aren't
     * coupled to whichever concrete subclass ModelManifest has resolved.
     *
     * @param  \Lunar\Models\CartAddress|null  $address  The address model to pull data from.
     */
    public function setAddress(?\Lunar\Models\CartAddress $address): void
    {
        if (! $address) {
            return;
        }

        $this->fill(
            $address->only([
                'first_name', 'last_name', 'line_one', 'line_two', 'line_three',
                'country_id', 'city', 'state', 'postcode', 'company_name',
                'is_business', 'company_registration_number', 'is_vat_payer', 'vat_number',
                'delivery_instructions', 'contact_email', 'contact_phone',
            ])
        );
    }

    /**
     * Retrieve the current form values as a Lunar CartAddress model.
     *
     * Any non-business data is wiped from the payload when the is_business flag
     * is off, and the VAT number is wiped when the user is not a VAT payer.
     * This keeps persisted addresses consistent with the selected toggles.
     *
     * Callers are expected to invoke `validate()` on the form prior to this
     * method when the values originate from user input.
     */
    public function toModel(): CartAddress
    {
        $data = $this->all();

        if (empty($data['is_business'])) {
            $data['company_name'] = null;
            $data['company_registration_number'] = null;
            $data['is_vat_payer'] = false;
            $data['vat_number'] = null;
        }

        if (empty($data['is_vat_payer'])) {
            $data['vat_number'] = null;
        }

        return new CartAddress($data);
    }
}
