<?php

namespace Tests\Feature\Rules;

use App\Rules\CompanyRegistrationNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Lunar\Models\Country;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

#[Group('rules.company_registration_number')]
class CompanyRegistrationNumberTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Invoke the rule and capture whether it reported a failure.
     *
     * @param  mixed  $value  The candidate value.
     * @param  int|null  $countryId  Lunar country id used for country-specific validation.
     */
    protected function assertRulePasses(mixed $value, ?int $countryId = null): void
    {
        $failed = false;
        (new CompanyRegistrationNumber($countryId))->validate('company_registration_number', $value, function () use (&$failed): void {
            $failed = true;
        });

        $this->assertFalse($failed, 'Expected the value to pass but it failed.');
    }

    /**
     * Invoke the rule and assert it fails.
     *
     * @param  mixed  $value  The candidate value.
     * @param  int|null  $countryId  Lunar country id used for country-specific validation.
     */
    protected function assertRuleFails(mixed $value, ?int $countryId = null): void
    {
        $failed = false;
        (new CompanyRegistrationNumber($countryId))->validate('company_registration_number', $value, function () use (&$failed): void {
            $failed = true;
        });

        $this->assertTrue($failed, 'Expected the value to fail but it passed.');
    }

    /**
     * Empty values must always pass; the rule is not a presence rule.
     */
    public function test_empty_values_pass(): void
    {
        $this->assertRulePasses(null);
        $this->assertRulePasses('');
    }

    /**
     * A valid Czech IČO must pass when a Czech country is provided.
     */
    public function test_valid_cz_ico_passes(): void
    {
        $country = Country::factory()->create(['iso3' => 'CZE']);

        // 25596641 is a real, valid IČO pattern (mod-11 checksum valid).
        $this->assertRulePasses('25596641', $country->id);
    }

    /**
     * A Czech IČO with an invalid checksum must fail.
     */
    public function test_invalid_cz_ico_checksum_fails(): void
    {
        $country = Country::factory()->create(['iso3' => 'CZE']);

        $this->assertRuleFails('12345678', $country->id);
    }

    /**
     * Czech IČO must be exactly 8 digits.
     */
    public function test_cz_ico_with_wrong_length_fails(): void
    {
        $country = Country::factory()->create(['iso3' => 'CZE']);

        $this->assertRuleFails('1234567', $country->id);
        $this->assertRuleFails('123456789', $country->id);
        $this->assertRuleFails('ABCDEFGH', $country->id);
    }

    /**
     * Whitespace around a valid IČO must be tolerated and stripped.
     */
    public function test_cz_ico_whitespace_is_trimmed(): void
    {
        $country = Country::factory()->create(['iso3' => 'CZE']);

        $this->assertRulePasses(' 25596641 ', $country->id);
    }

    /**
     * A valid Polish REGON-9 must pass when a Polish country is provided.
     */
    public function test_valid_pl_regon_9_passes(): void
    {
        $country = Country::factory()->create(['iso3' => 'POL']);

        // 192598184 is a valid REGON-9 checksum example.
        $this->assertRulePasses('192598184', $country->id);
    }

    /**
     * An invalid Polish REGON-9 checksum must fail.
     */
    public function test_invalid_pl_regon_fails(): void
    {
        $country = Country::factory()->create(['iso3' => 'POL']);

        $this->assertRuleFails('123456789', $country->id);
    }

    /**
     * With an unknown country the fallback format applies (alphanumeric 4–32 chars).
     */
    public function test_fallback_format_for_unknown_country(): void
    {
        $this->assertRulePasses('HRB123456', null);
        $this->assertRuleFails('ABC', null);
        $this->assertRuleFails(str_repeat('A', 33), null);
    }

    /**
     * Non-string, non-numeric values fail.
     */
    public function test_non_scalar_values_fail(): void
    {
        $this->assertRuleFails([]);
        $this->assertRuleFails((object) []);
    }
}
