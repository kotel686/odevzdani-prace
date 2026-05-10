<?php

/**
 * Polish translations for the Site Settings Filament resource.
 *
 * @return array<string, string>
 */
return [
    'model_label' => 'Ustawienie witryny',
    'plural_model_label' => 'Ustawienia witryny',
    'setup_action' => 'Skonfiguruj ustawienia witryny',

    'tabs' => [
        'legal' => 'Strony prawne',
        'footer' => 'Stopka',
        'company_identity' => 'Identyfikacja',
        'company_contact' => 'Kontakt',
        'company_address' => 'Siedziba',
        'company_banking' => 'Dane bankowe',
    ],

    'fields' => [
        'terms_page' => 'Strona regulaminu',
        'terms_page_helper' => 'Strona Fabricator zawierająca Twój regulamin.',
        'privacy_page' => 'Strona polityki prywatności',
        'privacy_page_helper' => 'Strona Fabricator zawierająca Twoją politykę prywatności.',
        'gdpr_page' => 'Strona informacji RODO',
        'gdpr_page_helper' => 'Strona Fabricator zawierająca Twoją informację RODO.',

        'company_name' => 'Nazwa firmy',
        'company_registration_number' => 'REGON / Numer rejestrowy',
        'company_registration_number_helper' => 'Krajowy numer identyfikacyjny firmy (w PL REGON, w CZ IČO).',
        'vat_number' => 'NIP / VAT ID',
        'vat_number_helper' => 'Numer VAT UE (np. PL1234567890).',
        'is_vat_payer' => 'Płatnik VAT',
        'is_vat_payer_helper' => 'Zaznacz, jeśli firma jest zarejestrowanym płatnikiem VAT.',

        'company_email' => 'E-mail kontaktowy',
        'company_phone' => 'Telefon kontaktowy',
        'company_website' => 'Strona WWW',

        'company_line_one' => 'Adres – linia 1',
        'company_line_two' => 'Adres – linia 2',
        'company_city' => 'Miasto',
        'company_postcode' => 'Kod pocztowy',
        'company_country' => 'Kraj',

        'bank_name' => 'Nazwa banku',
        'bank_account_number' => 'Numer konta',
        'bank_iban' => 'IBAN',
        'bank_swift' => 'SWIFT / BIC',
    ],

    'actions' => [
        'view_site' => 'Zobacz witrynę',
    ],

    'notifications' => [
        'saved' => 'Ustawienia witryny zostały zapisane.',
    ],

    'columns' => [
        'brand' => 'Marka',
        'last_updated' => 'Ostatnia aktualizacja',
    ],

    'sections' => [
        'legal_identity' => 'Tożsamość prawna',
        'legal_description' => 'Zarządzaj swoimi stronami prawnymi',
        'footer_config' => 'Konfiguracja stopki',
        'footer_description' => 'Skonfiguruj swoją stopkę',
        'company_identity' => 'Dane dostawcy (operatora sklepu)',
        'company_description' => 'Identyfikacja, kontakt, siedziba i dane bankowe używane na fakturach.',
    ],
];
