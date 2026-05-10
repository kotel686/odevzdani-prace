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
        'shipping' => 'Doprava',
        'delivery' => 'Doručení',
        'billing' => 'Fakturace',
        'payment' => 'Platba',
        'same_as_shipping' => 'Stejná jako dodací',
    ],

    'navigation' => [
        'back_to_shipping' => '&larr; Zpět na dopravu',
        'back_to_delivery' => '&larr; Zpět na doručení',
        'back_to_billing' => '&larr; Zpět na fakturaci',
        'edit' => 'Upravit',
        'continue_shopping' => 'Pokračovat v nákupu',
        'continue' => 'Pokračovat',
    ],

    'shipping_option' => [
        'title' => 'Možnosti dopravy',
        'actions' => [
            'choose' => 'Zvolit dopravu',
        ],
    ],

    'summary' => [
        'title' => 'Shrnutí objednávky',
        'sub_total' => 'Mezisoučet',
        'total' => 'Celkem',
        'total_paid' => 'Celkem zaplaceno',
    ],

    'address_form' => [
        'shipping_details' => 'Dodací údaje',
        'billing_details' => 'Fakturační údaje',
        'same_as_billing' => 'Stejná jako fakturační',

        'labels' => [
            'first_name' => 'Jméno',
            'last_name' => 'Příjmení',
            'company_name' => 'Název společnosti',
            'contact_phone' => 'Kontaktní telefon',
            'contact_email' => 'Kontaktní e-mail',
            'line_one' => 'Adresa – řádek 1',
            'line_two' => 'Adresa – řádek 2',
            'line_three' => 'Adresa – řádek 3',
            'city' => 'Město',
            'state' => 'Kraj / Oblast',
            'postcode' => 'PSČ',
            'country' => 'Země',
            'is_business' => 'Nakupuji na firmu',
            'is_vat_payer' => 'Jsem plátce DPH',
            'company_registration_number' => 'IČO',
            'vat_number' => 'DIČ',
        ],

        'placeholders' => [
            'select_country' => 'Vyberte zemi',
        ],

        'actions' => [
            'save_address' => 'Uložit adresu',
            'saving' => 'Ukládání',
        ],
    ],

    'address_display' => [
        'name' => 'Jméno',
        'company' => 'Společnost',
        'phone_number' => 'Telefonní číslo',
        'email' => 'E-mail',
        'address' => 'Adresa',
        'company_registration_number' => 'IČO',
        'vat_number' => 'DIČ',
    ],

    'validation' => [
        'company_registration_number_invalid' => 'IČO má neplatný formát nebo kontrolní součet.',
        'vat_number_invalid' => 'DIČ má neplatný formát.',
        'vat_number_country_mismatch' => 'Předpona DIČ neodpovídá vybrané zemi.',
    ],

    'payment' => [
        'make_payment' => 'Provést platbu',
        'processing' => 'Zpracování',
        'pay_by_card' => 'Platba kartou',
        'pay_with_cash' => 'Platba hotově',
        'offline_instruction' => 'Platba je offline, nejsou potřeba údaje o kartě.',
        'submit_order' => 'Odeslat objednávku',
        'terms_prefix' => 'Souhlasím s',
        'terms_link_label' => 'Obchodními podmínkami',
        'privacy_prefix' => 'Souhlasím se',
        'privacy_link_label' => 'Zásadami ochrany osobních údajů',
        'accept_terms_to_pay' => 'Pro pokračování v platbě musíte přijmout Obchodní podmínky a Zásady ochrany osobních údajů.',
        'return_policy_prefix' => 'Viz naše',
        'return_policy_link_label' => 'Podmínky vrácení',
    ],

    'trust' => [
        'secure_checkout' => 'Bezpečná pokladna – vaše data jsou chráněna',
        'ssl_encrypted' => 'Šifrované SSL připojení',
        'payment_secure' => 'Platební údaje bezpečně zpracovává Stripe',
    ],

    'success' => [
        'heading' => 'Děkujeme za vaši objednávku!',
        'reference' => 'Číslo vaší objednávky je',
        'confirmation_email' => 'Potvrzovací e-mail jsme odeslali na',
        'shipping_address' => 'Dodací adresa',
    ],
];
