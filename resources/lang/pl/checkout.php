<?php

/**
 * Translations for the checkout and order success processes.
 *
 * @return array<string, mixed>
 */
return [
    'steps' => [
        'step_1' => 'Krok 1',
        'step_2' => 'Krok 2',
        'step_3' => 'Krok 3',
        'step_4' => 'Krok 4',
        'shipping' => 'Wysyłka',
        'delivery' => 'Dostawa',
        'billing' => 'Fakturowanie',
        'payment' => 'Płatność',
        'same_as_shipping' => 'Taki sam jak adres wysyłki',
    ],

    'navigation' => [
        'back_to_shipping' => '&larr; Powrót do wysyłki',
        'back_to_delivery' => '&larr; Powrót do dostawy',
        'back_to_billing' => '&larr; Powrót do fakturowania',
        'edit' => 'Edytuj',
        'continue_shopping' => 'Kontynuuj zakupy',
        'continue' => 'Kontynuuj',
    ],

    'shipping_option' => [
        'title' => 'Opcje wysyłki',
        'actions' => [
            'choose' => 'Wybierz wysyłkę',
        ],
    ],

    'summary' => [
        'title' => 'Podsumowanie zamówienia',
        'sub_total' => 'Suma częściowa',
        'total' => 'Razem',
        'total_paid' => 'Zapłacono',
    ],

    'address_form' => [
        'shipping_details' => 'Dane wysyłkowe',
        'billing_details' => 'Dane do faktury',
        'same_as_billing' => 'Taki sam jak adres do faktury',

        'labels' => [
            'first_name' => 'Imię',
            'last_name' => 'Nazwisko',
            'company_name' => 'Nazwa firmy',
            'contact_phone' => 'Telefon kontaktowy',
            'contact_email' => 'E-mail kontaktowy',
            'line_one' => 'Adres – wiersz 1',
            'line_two' => 'Adres – wiersz 2',
            'line_three' => 'Adres – wiersz 3',
            'city' => 'Miasto',
            'state' => 'Województwo',
            'postcode' => 'Kod pocztowy',
            'country' => 'Kraj',
            'is_business' => 'Kupuję na firmę',
            'is_vat_payer' => 'Jestem płatnikiem VAT',
            'company_registration_number' => 'REGON / Numer rejestrowy',
            'vat_number' => 'NIP / VAT ID',
        ],

        'placeholders' => [
            'select_country' => 'Wybierz kraj',
        ],

        'actions' => [
            'save_address' => 'Zapisz adres',
            'saving' => 'Zapisywanie',
        ],
    ],

    'address_display' => [
        'name' => 'Imię i nazwisko',
        'company' => 'Firma',
        'phone_number' => 'Numer telefonu',
        'email' => 'E-mail',
        'address' => 'Adres',
        'company_registration_number' => 'REGON',
        'vat_number' => 'NIP',
    ],

    'validation' => [
        'company_registration_number_invalid' => 'Numer rejestrowy ma nieprawidłowy format lub sumę kontrolną.',
        'vat_number_invalid' => 'Numer VAT ma nieprawidłowy format.',
        'vat_number_country_mismatch' => 'Prefiks numeru VAT nie pasuje do wybranego kraju.',
    ],

    'payment' => [
        'make_payment' => 'Zapłać',
        'processing' => 'Przetwarzanie',
        'pay_by_card' => 'Płatność kartą',
        'pay_with_cash' => 'Płatność gotówką',
        'offline_instruction' => 'Płatność offline, dane karty nie są wymagane.',
        'submit_order' => 'Złóż zamówienie',
        'terms_prefix' => 'Akceptuję',
        'terms_link_label' => 'Regulamin',
        'privacy_prefix' => 'Akceptuję',
        'privacy_link_label' => 'Politykę prywatności',
        'accept_terms_to_pay' => 'Aby kontynuować płatność, musisz zaakceptować Regulamin i Politykę prywatności.',
        'return_policy_prefix' => 'Zobacz naszą',
        'return_policy_link_label' => 'Politykę zwrotów',
    ],

    'trust' => [
        'secure_checkout' => 'Bezpieczna kasa – Twoje dane są chronione',
        'ssl_encrypted' => 'Szyfrowane połączenie SSL',
        'payment_secure' => 'Dane płatności bezpiecznie obsługiwane przez Stripe',
    ],

    'success' => [
        'heading' => 'Dziękujemy za zamówienie!',
        'reference' => 'Numer Twojego zamówienia to',
        'confirmation_email' => 'Wysłaliśmy e-mail z potwierdzeniem na',
        'shipping_address' => 'Adres dostawy',
    ],
];
