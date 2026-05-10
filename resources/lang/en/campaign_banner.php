<?php

return [
    'navigation_group' => 'CMS',
    'model_label' => 'Campaign Banner',
    'plural_model_label' => 'Campaign Banners',

    'form' => [
        'is_active' => 'Is Active',
        'is_active_helper' => 'Enable or disable this banner globally.',
        'title' => 'Campaign Text / Title',
        'discount' => 'Linked Lunar Discount',
        'discount_helper' => 'Select the specific Lunar discount this banner promotes.',
        'starts_at' => 'Start Time (Optional)',
        'ends_at' => 'End Time (Countdown target)',
        'background_color' => 'Background Color',
        'text_color' => 'Text Color',

        'discount_placeholder' => 'Select a Lunar discount code',
        'discount_name' => 'Discount Name',
        'discount_name_placeholder' => 'e.g., Summer Sale 20%',
        'coupon_code' => 'Coupon Code',
        'coupon_code_placeholder' => 'SUMMER20',
        'percentage_off' => 'Percentage Off (%)',
    ],

    'table' => [
        'title' => 'Title',
        'is_active' => 'Active',
        'starts_at' => 'Starts At',
        'ends_at' => 'Ends At',
        'discount' => 'Discount',
        'background_color' => 'Background',
        'text_color' => 'Text',
    ],

    'frontend' => [
        'ends_in' => 'ends in',
        'code' => 'code:',
    ],
];
