<?php

return [
    'orders' => [
        'reorder' => 'Objednat znovu',
        'detail_title' => 'Detail objednávky # :reference',
        'status' => [
            'payment-received' => 'Platba přijata',
            'dispatched' => 'Odesláno',
            'processing' => 'Zpracovává se',
        ],
        'billing_address' => 'Fakturační adresa',
        'summary' => 'Shrnutí objednávky',
        'subtotal' => 'Mezisoučet',
        'tax' => 'DPH',
        'total' => 'Celková částka',
        'download_invoice' => 'Stáhnout fakturu',
        'empty' => 'Zatím nemáte žádné objednávky.',
        'items_title' => 'Položky objednávky',
        'items' => [
            'description' => 'Produkt',
            'quantity' => 'Množství',
            'unit_price' => 'Jednotková cena',
            'total' => 'Celkem',
        ],
    ],

    'team' => [
        'title' => 'Tým (:name)',
        'columns' => [
            'user' => 'Uživatel',
            'email' => 'E-mail',
            'role' => 'Role',
        ],
        'roles' => [
            'admin' => 'Administrátor',
            'member' => 'Člen',
        ],
        'actions' => [
            'invite' => 'Pozvat člena',
            'change_role' => 'Změnit roli',
            'remove' => 'Odebrat',
            'remove_confirmation' => 'Opravdu chcete tohoto člena odebrat?',
        ],
        'form' => [
            'email' => 'E-mailová adresa',
            'role' => 'Role v týmu',
            'errors' => [
                'user_not_found' => 'Tento uživatel není zaregistrován. Pozvat lze pouze registrované uživatele.',
            ],
        ],
        'notifications' => [
            'sent' => 'Pozvánka odeslána',
            'sent_body' => 'Uživatel :email obdrží pozvánku do týmu.',
            'already_member' => 'Uživatel je již členem tohoto týmu.',
            'accepted' => 'Pozvánka přijata! Nyní jste členem týmu :name.',
            'not_logged_in' => 'Pozvánka přijata! Pro přístup k týmu se prosím přihlaste.',
        ],
    ],
];
