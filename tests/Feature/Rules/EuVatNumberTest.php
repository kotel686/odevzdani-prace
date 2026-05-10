<?php

namespace Tests\Feature\Rules;

use App\Rules\EuVatNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Models\Country;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('rules.eu_vat_number')]
class EuVatNumberTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Invoke the rule and return whether it reported a failure.
     *
     * @param  mixed  $value  The candidate VAT value.
     * @param  int|null  $countryId  Lunar country id used for prefix matching.
     */
    protected function runRule(mixed $value, ?int $countryId = null): bool
    {
        $failed = false;
        (new EuVatNumber($countryId))->validate('vat_number', $value, function () use (&$failed): void {
            $failed = true;
        });

        return $failed;
    }

    /**
     * Empty values must pass; the rule is not a presence rule.
     */
    public function test_empty_value_passes(): void
    {
        $this->assertFalse($this->runRule(null));
        $this->assertFalse($this->runRule(''));
    }

    /**
     * A well-formed Czech VAT number passes when the country is Czechia.
     */
    public function test_valid_cz_vat_passes(): void
    {
        $country = Country::factory()->create(['iso2' => 'CZ']);

        $this->assertFalse($this->runRule('CZ12345678', $country->id));
        $this->assertFalse($this->runRule('CZ1234567890', $country->id));
    }

    /**
     * A Czech VAT number with the wrong number of digits fails.
     */
    public function test_cz_vat_with_wrong_length_fails(): void
    {
        $country = Country::factory()->create(['iso2' => 'CZ']);

        $this->assertTrue($this->runRule('CZ123', $country->id));
        $this->assertTrue($this->runRule('CZ12345678901', $country->id));
    }

    /**
     * A mismatching prefix fails when the billing country is set.
     */
    public function test_prefix_must_match_country(): void
    {
        $country = Country::factory()->create(['iso2' => 'CZ']);

        $this->assertTrue($this->runRule('SK1234567890', $country->id));
    }

    /**
     * Valid German, Polish, and Slovak formats pass.
     */
    public function test_valid_formats_for_multiple_countries(): void
    {
        $de = Country::factory()->create(['iso2' => 'DE']);
        $pl = Country::factory()->create(['iso2' => 'PL']);
        $sk = Country::factory()->create(['iso2' => 'SK']);

        $this->assertFalse($this->runRule('DE123456789', $de->id));
        $this->assertFalse($this->runRule('PL1234567890', $pl->id));
        $this->assertFalse($this->runRule('SK1234567890', $sk->id));
    }

    /**
     * The rule is case insensitive and tolerates separators like spaces or dashes.
     */
    public function test_case_and_separators_are_normalized(): void
    {
        $country = Country::factory()->create(['iso2' => 'CZ']);

        $this->assertFalse($this->runRule('cz 1234 5678', $country->id));
        $this->assertFalse($this->runRule('CZ-12345678', $country->id));
    }

    /**
     * Greece uses 'EL' as VAT prefix but 'GR' as ISO-2 code.
     */
    public function test_greek_prefix_is_remapped_to_el(): void
    {
        $country = Country::factory()->create(['iso2' => 'GR']);

        $this->assertFalse($this->runRule('EL123456789', $country->id));
        $this->assertTrue($this->runRule('GR123456789', $country->id));
    }

    /**
     * Unknown country prefixes fail.
     */
    public function test_unknown_prefix_fails(): void
    {
        $this->assertTrue($this->runRule('XX123456789'));
    }

    /**
     * Values without the two-letter prefix fail.
     */
    public function test_missing_prefix_fails(): void
    {
        $this->assertTrue($this->runRule('12345678'));
    }
}
