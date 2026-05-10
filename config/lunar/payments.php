<?php

return [

    'default' => env('PAYMENTS_TYPE', 'cash-in-hand'),

    'types' => [
        // Cash on delivery / bank transfer — money has not arrived yet, so the
        // order stays in payment-offline until the operator confirms it.
        'cash-in-hand' => [
            'driver' => 'offline',
            'authorized' => 'payment-offline',
        ],

        // Card payment via Stripe — funds are captured immediately on a
        // successful authorization, so the order can move straight to
        // payment-received and trigger PaymentSuccessMail.
        'card' => [
            'driver' => 'stripe',
            'authorized' => 'payment-received',
        ],
    ],

];
