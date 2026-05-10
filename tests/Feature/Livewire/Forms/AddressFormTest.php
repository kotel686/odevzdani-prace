<?php

namespace Tests\Feature\Livewire\Forms;

use App\Livewire\Forms\Checkout\AddressForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Livewire\Component as LivewireComponent;
use Lunar\Models\Country;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('livewire.forms.address')]
class AddressFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Instantiate an address form with the common happy-path fields set
     * and apply the given overrides.
     *
     * @param  array<string, mixed>  $overrides  Attribute overrides.
     */
    protected function makeForm(array $overrides = []): AddressForm
    {
        $country = Country::factory()->create(['iso2' => 'CZ', 'iso3' => 'CZE']);

        $component = new class extends LivewireComponent
        {
            /**
             * Render a blank view so the component can be instantiated in isolation.
             *
             * @return string
             */
            public function render(): string
            {
                return '<div></div>';
            }
        };

        $form = new AddressForm($component, 'addressForm');
        $form->first_name = 'Jan';
        $form->last_name = 'Novák';
        $form->line_one = 'Václavské náměstí 1';
        $form->city = 'Praha';
        $form->postcode = '11000';
        $form->country_id = $country->id;
        $form->contact_email = 'jan@example.com';

        foreach ($overrides as $key => $value) {
            $form->{$key} = $value;
        }

        return $form;
    }

    /**
     * Validate the form's rules against the attributes currently set on it.
     *
     * @param  AddressForm  $form  The form instance under test.
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validate(AddressForm $form)
    {
        $attributes = collect((new \ReflectionObject($form))->getProperties(\ReflectionProperty::IS_PUBLIC))
            ->mapWithKeys(fn (\ReflectionProperty $p) => [$p->getName() => $form->{$p->getName()}])
            ->toArray();

        return Validator::make($attributes, $form->rules());
    }

    /**
     * Non-business checkout needs no company fields.
     */
    public function test_individual_checkout_is_valid_without_business_fields(): void
    {
        $form = $this->makeForm();

        $this->assertTrue($this->validate($form)->passes());
    }

    /**
     * Enabling is_business requires company_name and registration number.
     */
    public function test_business_toggle_requires_company_fields(): void
    {
        $form = $this->makeForm(['is_business' => true]);

        $validator = $this->validate($form);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('company_name', $validator->errors()->toArray());
        $this->assertArrayHasKey('company_registration_number', $validator->errors()->toArray());
    }

    /**
     * Enabling is_vat_payer on top of is_business requires a VAT number.
     */
    public function test_vat_payer_toggle_requires_vat_number(): void
    {
        $form = $this->makeForm([
            'is_business' => true,
            'company_name' => 'Acme s.r.o.',
            'company_registration_number' => '25596641',
            'is_vat_payer' => true,
        ]);

        $validator = $this->validate($form);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('vat_number', $validator->errors()->toArray());
    }

    /**
     * A fully populated business form with a valid IČO and VAT ID passes.
     */
    public function test_full_business_form_with_valid_identifiers_passes(): void
    {
        $form = $this->makeForm([
            'is_business' => true,
            'company_name' => 'Acme s.r.o.',
            'company_registration_number' => '25596641',
            'is_vat_payer' => true,
            'vat_number' => 'CZ25596641',
        ]);

        $this->assertTrue($this->validate($form)->passes());
    }

    /**
     * toModel() clears company data when is_business is false.
     */
    public function test_to_model_wipes_company_fields_when_not_business(): void
    {
        $form = $this->makeForm([
            'is_business' => false,
            'company_name' => 'Ignored Corp',
            'company_registration_number' => '25596641',
            'is_vat_payer' => true,
            'vat_number' => 'CZ25596641',
        ]);

        $model = $form->toModel();

        $this->assertNull($model->company_name);
        $this->assertNull($model->company_registration_number);
        $this->assertNull($model->vat_number);
        $this->assertFalse((bool) $model->is_vat_payer);
    }

    /**
     * toModel() clears the VAT number when is_vat_payer is false.
     */
    public function test_to_model_wipes_vat_number_when_not_vat_payer(): void
    {
        $form = $this->makeForm([
            'is_business' => true,
            'company_name' => 'Acme s.r.o.',
            'company_registration_number' => '25596641',
            'is_vat_payer' => false,
            'vat_number' => 'CZ25596641',
        ]);

        $model = $form->toModel();

        $this->assertSame('Acme s.r.o.', $model->company_name);
        $this->assertSame('25596641', $model->company_registration_number);
        $this->assertNull($model->vat_number);
    }
}
