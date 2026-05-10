<?php

return [
    'navigation_group' => 'Správa obsahu',
    'model_label' => 'Banner kampaně',
    'plural_model_label' => 'Bannery kampaní',

    'form' => [
        'is_active' => 'Aktivní',
        'is_active_helper' => 'Povolit nebo zakázat tento banner globálně.',
        'title' => 'Text banneru / Titulek',
        'discount' => 'Propojená sleva Lunar',
        'discount_helper' => 'Vyberte konkrétní Lunar slevu, kterou tento banner propaguje.',
        'starts_at' => 'Čas začátku (Volitelné)',
        'ends_at' => 'Čas konce (cíl pro odpočet)',
        'background_color' => 'Barva pozadí',
        'text_color' => 'Barva textu',

        'discount_placeholder' => 'Vyberte slevový kód Lunar',
        'discount_name' => 'Název slevy',
        'discount_name_placeholder' => 'např. Letní výprodej 20%',
        'coupon_code' => 'Slevový kupón',
        'coupon_code_placeholder' => 'LETO20',
        'percentage_off' => 'Sleva v procentech (%)',
    ],

    'table' => [
        'title' => 'Titulek',
        'is_active' => 'Aktivní',
        'starts_at' => 'Začíná',
        'ends_at' => 'Končí',
        'discount' => 'Sleva',
        'background_color' => 'Pozadí',
        'text_color' => 'Text',
    ],

    'frontend' => [
        'ends_in' => 'končí za',
        'code' => 'kód:',
    ],
];
