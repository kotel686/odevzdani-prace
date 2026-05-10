<?php

return [
    'navigation_group' => 'CMS',
    'model_label' => 'Baner kampanii',
    'plural_model_label' => 'Banery kampanii',

    'form' => [
        'is_active' => 'Aktywny',
        'is_active_helper' => 'Włącz lub wyłącz ten baner globalnie.',
        'title' => 'Tekst kampanii / Tytuł',
        'discount' => 'Powiązany rabat Lunar',
        'discount_helper' => 'Wybierz konkretny rabat Lunar, który ten baner promuje.',
        'starts_at' => 'Czas rozpoczęcia (opcjonalnie)',
        'ends_at' => 'Czas zakończenia (cel odliczania)',
        'background_color' => 'Kolor tła',
        'text_color' => 'Kolor tekstu',

        'discount_placeholder' => 'Wybierz kod rabatowy Lunar',
        'discount_name' => 'Nazwa rabatu',
        'discount_name_placeholder' => 'np. Letnia wyprzedaż 20%',
        'coupon_code' => 'Kod kuponu',
        'coupon_code_placeholder' => 'LATO20',
        'percentage_off' => 'Procent zniżki (%)',
    ],

    'table' => [
        'title' => 'Tytuł',
        'is_active' => 'Aktywny',
        'starts_at' => 'Początek',
        'ends_at' => 'Koniec',
        'discount' => 'Rabat',
        'background_color' => 'Tło',
        'text_color' => 'Tekst',
    ],

    'frontend' => [
        'ends_in' => 'kończy się za',
        'code' => 'kod:',
    ],
];
