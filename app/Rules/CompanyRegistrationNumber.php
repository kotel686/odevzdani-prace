<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Lunar\Models\Country;

/**
 * Validates a national company registration number.
 *
 * The format and checksum differ per country:
 *  - CZ / SK: 8 digits, with a mod-11 checksum on the first 7 digits.
 *  - PL:      9 digits (REGON-9) or 14 digits (REGON-14).
 *  - DE / AT: 1..15 alphanumeric characters (Handelsregisternummer / Firmenbuchnummer).
 *  - Fallback: 4..32 alphanumeric characters with optional separators (-/ ).
 *
 * The country is resolved from a Lunar country_id (stored on the address).
 */
class CompanyRegistrationNumber implements ValidationRule
{
    /**
     * @param  int|null  $countryId  The Lunar country_id used to pick the country-specific rule.
     */
    public function __construct(protected ?int $countryId = null) {}

    /**
     * Run the validation rule.
     *
     * @param  string  $attribute  The attribute name being validated.
     * @param  mixed  $value  The candidate registration number.
     * @param  Closure  $fail  Callback used to report a validation failure.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value) && ! is_numeric($value)) {
            $fail(__('checkout.validation.company_registration_number_invalid'));

            return;
        }

        $normalized = preg_replace('/\s+/', '', (string) $value);
        $iso = $this->resolveIso($this->countryId);

        $valid = match ($iso) {
            'CZE', 'SVK' => $this->validateCzSk($normalized),
            'POL' => $this->validatePl($normalized),
            'DEU', 'AUT' => (bool) preg_match('/^[A-Za-z0-9\-\/]{1,32}$/', $normalized),
            default => (bool) preg_match('/^[A-Za-z0-9\-\/]{4,32}$/', $normalized),
        };

        if (! $valid) {
            $fail(__('checkout.validation.company_registration_number_invalid'));
        }
    }

    /**
     * Validate a Czech or Slovak IČO using the mod-11 checksum on the first 7 digits.
     *
     * @param  string  $value  Normalized registration number.
     */
    protected function validateCzSk(string $value): bool
    {
        if (! preg_match('/^\d{8}$/', $value)) {
            return false;
        }

        $sum = 0;
        for ($i = 0; $i < 7; $i++) {
            $sum += ((int) $value[$i]) * (8 - $i);
        }

        $remainder = $sum % 11;
        $checksum = match ($remainder) {
            0 => 1,
            1 => 0,
            default => 11 - $remainder,
        };

        return $checksum === (int) $value[7];
    }

    /**
     * Validate a Polish REGON-9 or REGON-14 number.
     *
     * @param  string  $value  Normalized registration number.
     */
    protected function validatePl(string $value): bool
    {
        if (preg_match('/^\d{9}$/', $value)) {
            $weights = [8, 9, 2, 3, 4, 5, 6, 7];
            $sum = 0;
            for ($i = 0; $i < 8; $i++) {
                $sum += ((int) $value[$i]) * $weights[$i];
            }
            $check = $sum % 11 % 10;

            return $check === (int) $value[8];
        }

        if (preg_match('/^\d{14}$/', $value)) {
            $weights = [2, 4, 8, 5, 0, 9, 7, 3, 6, 1, 2, 4, 8];
            $sum = 0;
            for ($i = 0; $i < 13; $i++) {
                $sum += ((int) $value[$i]) * $weights[$i];
            }
            $check = $sum % 11 % 10;

            return $check === (int) $value[13];
        }

        return false;
    }

    /**
     * Resolve a Lunar country_id to its ISO3 code.
     */
    protected function resolveIso(?int $countryId): ?string
    {
        if (! $countryId) {
            return null;
        }

        return Country::query()->whereKey($countryId)->value('iso3');
    }
}
