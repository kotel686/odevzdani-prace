<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Lunar\Models\Country;

/**
 * Validates an EU VAT identification number.
 *
 * The number must start with the ISO-3166-1 alpha-2 country code followed by
 * the country-specific number format. If a billing country is known, the
 * prefix must match it. Formats follow the official EU VAT number layouts.
 */
class EuVatNumber implements ValidationRule
{
    /**
     * Map of ISO2 country code => regex for the part after the country prefix.
     *
     * @var array<string, string>
     */
    protected const FORMATS = [
        'AT' => '/^U\d{8}$/',
        'BE' => '/^\d{10}$/',
        'BG' => '/^\d{9,10}$/',
        'CY' => '/^\d{8}[A-Z]$/',
        'CZ' => '/^\d{8,10}$/',
        'DE' => '/^\d{9}$/',
        'DK' => '/^\d{8}$/',
        'EE' => '/^\d{9}$/',
        'EL' => '/^\d{9}$/',
        'ES' => '/^[A-Z0-9]\d{7}[A-Z0-9]$/',
        'FI' => '/^\d{8}$/',
        'FR' => '/^[A-Z0-9]{2}\d{9}$/',
        'GB' => '/^\d{9}(\d{3})?$|^(GD|HA)\d{3}$/',
        'HR' => '/^\d{11}$/',
        'HU' => '/^\d{8}$/',
        'IE' => '/^\d[A-Z0-9+*]\d{5}[A-Z]{1,2}$/',
        'IT' => '/^\d{11}$/',
        'LT' => '/^(\d{9}|\d{12})$/',
        'LU' => '/^\d{8}$/',
        'LV' => '/^\d{11}$/',
        'MT' => '/^\d{8}$/',
        'NL' => '/^\d{9}B\d{2}$/',
        'PL' => '/^\d{10}$/',
        'PT' => '/^\d{9}$/',
        'RO' => '/^\d{2,10}$/',
        'SE' => '/^\d{12}$/',
        'SI' => '/^\d{8}$/',
        'SK' => '/^\d{10}$/',
    ];

    /**
     * @param  int|null  $countryId  Lunar country_id used to ensure the prefix matches.
     */
    public function __construct(protected ?int $countryId = null) {}

    /**
     * Run the validation rule.
     *
     * @param  string  $attribute  The attribute name being validated.
     * @param  mixed  $value  The candidate VAT number.
     * @param  Closure  $fail  Callback used to report a validation failure.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! is_string($value)) {
            $fail(__('checkout.validation.vat_number_invalid'));

            return;
        }

        $normalized = strtoupper(preg_replace('/[\s\-\.]/', '', $value));

        if (! preg_match('/^([A-Z]{2})(.+)$/', $normalized, $matches)) {
            $fail(__('checkout.validation.vat_number_invalid'));

            return;
        }

        $prefix = $matches[1];
        $body = $matches[2];

        // Greece uses EL as VAT prefix but GR as ISO code.
        $expectedPrefix = $this->resolveIso2($this->countryId);
        if ($expectedPrefix === 'GR') {
            $expectedPrefix = 'EL';
        }

        if ($expectedPrefix && $prefix !== $expectedPrefix) {
            $fail(__('checkout.validation.vat_number_country_mismatch'));

            return;
        }

        $pattern = self::FORMATS[$prefix] ?? null;

        if ($pattern === null || ! preg_match($pattern, $body)) {
            $fail(__('checkout.validation.vat_number_invalid'));
        }
    }

    /**
     * Resolve a Lunar country_id to its ISO2 code.
     */
    protected function resolveIso2(?int $countryId): ?string
    {
        if (! $countryId) {
            return null;
        }

        return Country::query()->whereKey($countryId)->value('iso2');
    }
}
