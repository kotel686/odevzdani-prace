<?php

return [
    'orders' => [
        'reorder' => 'Zamów ponownie',
        'detail_title' => 'Szczegóły zamówienia # :reference',
        'status' => [
            'payment-received' => 'Płatność otrzymana',
            'dispatched' => 'Wysłano',
            'processing' => 'W trakcie realizacji',
        ],
        'billing_address' => 'Adres rozliczeniowy',
        'summary' => 'Podsumowanie zamówienia',
        'subtotal' => 'Suma częściowa',
        'tax' => 'VAT',
        'total' => 'Kwota całkowita',
        'download_invoice' => 'Pobierz fakturę',
        'empty' => 'Nie masz jeszcze żadnych zamówień.',
        'items_title' => 'Pozycje zamówienia',
        'items' => [
            'description' => 'Produkt',
            'quantity' => 'Ilość',
            'unit_price' => 'Cena jednostkowa',
            'total' => 'Razem',
        ],
    ],

    'team' => [
        'title' => 'Zespół (:name)',
        'columns' => [
            'user' => 'Użytkownik',
            'email' => 'E-mail',
            'role' => 'Rola',
        ],
        'roles' => [
            'admin' => 'Administrator',
            'member' => 'Członek',
        ],
        'actions' => [
            'invite' => 'Zaproś członka',
            'change_role' => 'Zmień rolę',
            'remove' => 'Usuń',
            'remove_confirmation' => 'Czy na pewno chcesz usunąć tego członka?',
        ],
        'form' => [
            'email' => 'Adres e-mail',
            'role' => 'Rola w zespole',
            'errors' => [
                'user_not_found' => 'Ten użytkownik nie jest zarejestrowany. Zaproszenia mogą otrzymać tylko zarejestrowani użytkownicy.',
            ],
        ],
        'notifications' => [
            'sent' => 'Zaproszenie wysłane',
            'sent_body' => 'Użytkownik :email otrzyma zaproszenie do zespołu.',
            'already_member' => 'Użytkownik jest już członkiem tego zespołu.',
            'accepted' => 'Zaproszenie zaakceptowane! Jesteś teraz członkiem zespołu :name.',
            'not_logged_in' => 'Zaproszenie zaakceptowane! Zaloguj się, aby uzyskać dostęp do zespołu.',
        ],
    ],
];
