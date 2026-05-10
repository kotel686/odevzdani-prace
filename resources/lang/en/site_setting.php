<?php

/**
 * English translations for the Site Settings Filament resource.
 *
 * @return array<string, string>
 */
return [
    'model_label' => 'Site Setting',
    'plural_model_label' => 'Site Settings',
    'setup_action' => 'Set Up Site Settings',

    'tabs' => [
        'legal' => 'Legal Pages',
        'footer' => 'Footer',
        'company_identity' => 'Identity',
        'company_contact' => 'Contact',
        'company_address' => 'Registered Address',
        'company_banking' => 'Banking',
    ],

    'fields' => [
        'terms_page' => 'Terms & Conditions Page',
        'terms_page_helper' => 'The Fabricator page that contains your Terms & Conditions.',
        'privacy_page' => 'Privacy Policy Page',
        'privacy_page_helper' => 'The Fabricator page that contains your Privacy Policy.',
        'gdpr_page' => 'GDPR Notice Page',
        'gdpr_page_helper' => 'The Fabricator page that contains your GDPR notice.',

        'company_name' => 'Company name',
        'company_registration_number' => 'Company registration number',
        'company_registration_number_helper' => 'National company ID (e.g. IČO in CZ, REGON in PL, Handelsregisternummer in DE).',
        'vat_number' => 'VAT ID',
        'vat_number_helper' => 'EU VAT number (e.g. CZ12345678, DE123456789).',
        'is_vat_payer' => 'VAT payer',
        'is_vat_payer_helper' => 'Enable if the company is registered for VAT.',

        'company_email' => 'Contact email',
        'company_phone' => 'Contact phone',
        'company_website' => 'Website',

        'company_line_one' => 'Address line 1',
        'company_line_two' => 'Address line 2',
        'company_city' => 'City',
        'company_postcode' => 'Postcode',
        'company_country' => 'Country',

        'bank_name' => 'Bank name',
        'bank_account_number' => 'Account number',
        'bank_iban' => 'IBAN',
        'bank_swift' => 'SWIFT / BIC',
    ],

    'actions' => [
        'view_site' => 'View Site',
    ],

    'notifications' => [
        'saved' => 'Site settings saved.',
    ],

    'columns' => [
        'brand' => 'Brand',
        'last_updated' => 'Last Updated',
    ],

    'sections' => [
        'legal_identity' => 'Legal Identity',
        'legal_description' => 'Manage your legal pages',
        'footer_config' => 'Footer Configuration',
        'footer_description' => 'Configure your footer',
        'company_identity' => 'Supplier (shop operator) details',
        'company_description' => 'Identity, contact, registered address and banking details used on invoices.',
    ],
];
