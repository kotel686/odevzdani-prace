<?php

/**
 * Czech translations for the Site Settings Filament resource.
 *
 * @return array<string, string>
 */
return [
    'model_label' => 'Nastavení webu',
    'plural_model_label' => 'Nastavení webu',
    'setup_action' => 'Nastavit web',

    'tabs' => [
        'legal' => 'Právní stránky',
        'footer' => 'Zápatí',
        'company_identity' => 'Identifikace',
        'company_contact' => 'Kontakt',
        'company_address' => 'Sídlo',
        'company_banking' => 'Bankovní údaje',
    ],

    'fields' => [
        'terms_page' => 'Stránka Obchodních podmínek',
        'terms_page_helper' => 'Stránka Fabricatoru obsahující vaše Obchodní podmínky.',
        'privacy_page' => 'Stránka Zásad ochrany osobních údajů',
        'privacy_page_helper' => 'Stránka Fabricatoru obsahující vaše Zásady ochrany osobních údajů.',
        'gdpr_page' => 'Stránka GDPR',
        'gdpr_page_helper' => 'Stránka Fabricatoru obsahující vaše GDPR oznámení.',

        'company_name' => 'Název společnosti',
        'company_registration_number' => 'IČO / Registrační číslo',
        'company_registration_number_helper' => 'Identifikační číslo organizace (v ČR IČO, v jiných zemích ekvivalent).',
        'vat_number' => 'DIČ / VAT ID',
        'vat_number_helper' => 'Daňové identifikační číslo (formát např. CZ12345678).',
        'is_vat_payer' => 'Plátce DPH',
        'is_vat_payer_helper' => 'Zaškrtněte, pokud je firma registrovaným plátcem DPH.',

        'company_email' => 'Kontaktní e-mail',
        'company_phone' => 'Kontaktní telefon',
        'company_website' => 'Webová stránka',

        'company_line_one' => 'Adresa – řádek 1',
        'company_line_two' => 'Adresa – řádek 2',
        'company_city' => 'Město',
        'company_postcode' => 'PSČ',
        'company_country' => 'Země',

        'bank_name' => 'Název banky',
        'bank_account_number' => 'Číslo účtu',
        'bank_iban' => 'IBAN',
        'bank_swift' => 'SWIFT / BIC',
    ],

    'actions' => [
        'view_site' => 'Zobrazit web',
    ],

    'notifications' => [
        'saved' => 'Nastavení webu uloženo.',
    ],

    'columns' => [
        'brand' => 'Značka',
        'last_updated' => 'Poslední aktualizace',
    ],

    'sections' => [
        'legal_identity' => 'Právní identita',
        'legal_description' => 'Spravujte své právní stránky',
        'footer_config' => 'Konfigurace zápatí',
        'footer_description' => 'Nastavte zápatí webu',
        'company_identity' => 'Údaje dodavatele (provozovatele)',
        'company_description' => 'Identifikace, kontakt, sídlo a bankovní spojení používané na fakturách.',
    ],
];
