<?php

/**
 * Translations for the checkout and order success processes.
 *
 * @return array<string, mixed>
 */
return [
    'steps' => [
        'step_1' => 'Step 1',
        'step_2' => 'Step 2',
        'step_3' => 'Step 3',
        'step_4' => 'Step 4',
        'shipping' => 'Shipping',
        'delivery' => 'Delivery',
        'billing' => 'Billing',
        'payment' => 'Payment',
        'same_as_shipping' => 'Same as shipping', // Added for the stepper indicator
    ],

    'navigation' => [
        'back_to_shipping' => '&larr; Back to Shipping',
        'back_to_delivery' => '&larr; Back to Delivery',
        'back_to_billing' => '&larr; Back to Billing',
        'edit' => 'Edit',
        'continue_shopping' => 'Continue Shopping',
        'continue' => 'Continue',
    ],

    'shipping_option' => [
        'title' => 'Shipping Options',
        'actions' => [
            'choose' => 'Choose Shipping',
        ],
    ],

    'summary' => [
        'title' => 'Order Summary',
        'sub_total' => 'Sub Total',
        'total' => 'Total',
        'total_paid' => 'Total Paid',
    ],

    'address_form' => [
        'shipping_details' => 'Shipping Details',
        'billing_details' => 'Billing Details',
        'same_as_billing' => 'Same as billing',

        'labels' => [
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'company_name' => 'Company name',
            'contact_phone' => 'Contact phone',
            'contact_email' => 'Contact email',
            'line_one' => 'Address line 1',
            'line_two' => 'Address line 2',
            'line_three' => 'Address line 3',
            'city' => 'City',
            'state' => 'State / Province',
            'postcode' => 'Postcode',
            'country' => 'Country',
            'is_business' => 'I am purchasing for a company',
            'is_vat_payer' => 'Registered for VAT',
            'company_registration_number' => 'Company registration number',
            'vat_number' => 'VAT ID',
        ],

        'placeholders' => [
            'select_country' => 'Select a country',
        ],

        'actions' => [
            'save_address' => 'Save Address',
            'saving' => 'Saving',
        ],
    ],

    'address_display' => [
        'name' => 'Name',
        'company' => 'Company',
        'phone_number' => 'Phone Number',
        'email' => 'Email',
        'address' => 'Address',
        'company_registration_number' => 'Company Reg. No.',
        'vat_number' => 'VAT ID',
    ],

    'validation' => [
        'company_registration_number_invalid' => 'Company registration number has an invalid format or checksum.',
        'vat_number_invalid' => 'VAT ID has an invalid format.',
        'vat_number_country_mismatch' => 'VAT ID prefix does not match the selected country.',
    ],

    'payment' => [
        'make_payment' => 'Make Payment',
        'processing' => 'Processing',
        'pay_by_card' => 'Pay by card',
        'pay_with_cash' => 'Pay with cash',
        'offline_instruction' => 'Payment is offline, no card details needed.',
        'submit_order' => 'Submit Order',
        'terms_prefix' => 'I agree to the',
        'terms_link_label' => 'Terms & Conditions',
        'privacy_prefix' => 'I agree to the',
        'privacy_link_label' => 'Privacy Policy',
        'accept_terms_to_pay' => 'You must accept the Terms & Conditions and Privacy Policy before proceeding with payment.',
        'return_policy_prefix' => 'See our',
        'return_policy_link_label' => 'Return Policy',
    ],

    'trust' => [
        'secure_checkout' => 'Secure checkout — your data is protected',
        'ssl_encrypted' => 'SSL encrypted connection',
        'payment_secure' => 'Payment details handled securely by Stripe',
    ],

    'success' => [
        'heading' => 'Thank you for your order!',
        'reference' => 'Your order reference is',
        'confirmation_email' => 'We\'ve sent a confirmation email to',
        'shipping_address' => 'Shipping Address',
    ],
];
