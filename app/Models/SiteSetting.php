<?php

namespace App\Models;

use App\Models\Overrides\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Spatie\Translatable\HasTranslations;

/**
 * Singleton model for global site configuration.
 *
 * Stores legal page references (Terms & Conditions, Privacy Policy, GDPR),
 * footer layout data and the shop operator's legal/billing identity used
 * in generated invoices. Only a single row of this model should ever exist.
 *
 * @property int $id
 * @property array|null $terms_page_id
 * @property array|null $privacy_page_id
 * @property array|null $gdpr_page_id
 * @property array|null $footer_data
 * @property string|null $company_name
 * @property string|null $company_registration_number
 * @property string|null $vat_number
 * @property bool $is_vat_payer
 * @property string|null $company_email
 * @property string|null $company_phone
 * @property string|null $company_website
 * @property string|null $company_line_one
 * @property string|null $company_line_two
 * @property string|null $company_city
 * @property string|null $company_postcode
 * @property string|null $company_country
 * @property string|null $bank_name
 * @property string|null $bank_account_number
 * @property string|null $bank_iban
 * @property string|null $bank_swift
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class SiteSetting extends Model
{
    use HasTranslations;

    /**
     * Attributes that are translatable.
     * Required by Spatie HasTranslations.
     *
     * @var array<string>
     */
    public array $translatable = [
        'terms_page_id',
        'privacy_page_id',
        'gdpr_page_id',
        'footer_data',
    ];

    /** @var array<string> */
    protected $fillable = [
        'terms_page_id',
        'privacy_page_id',
        'gdpr_page_id',
        'footer_data',
        'company_name',
        'company_registration_number',
        'vat_number',
        'is_vat_payer',
        'company_email',
        'company_phone',
        'company_website',
        'company_line_one',
        'company_line_two',
        'company_city',
        'company_postcode',
        'company_country',
        'bank_name',
        'bank_account_number',
        'bank_iban',
        'bank_swift',
    ];

    /**
     * Retrieve the singleton SiteSetting instance, creating it if it does not exist.
     * * @return static
     */
    public static function instance(): static
    {
        return static::firstOrCreate([]);
    }

    /**
     * Get the casts for model attributes.
     * * IMPORTANT: Do not cast translatable fields to 'array'.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_vat_payer' => 'boolean',
        ];
    }

    /**
     * The Fabricator page used for the Terms & Conditions.
     * * @return BelongsTo
     */
    public function termsPage(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'terms_page_id');
    }

    /**
     * The Fabricator page used for the Privacy Policy.
     * * @return BelongsTo
     */
    public function privacyPage(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'privacy_page_id');
    }

    /**
     * The Fabricator page used for the GDPR notice.
     * * @return BelongsTo
     */
    public function gdprPage(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'gdpr_page_id');
    }
}