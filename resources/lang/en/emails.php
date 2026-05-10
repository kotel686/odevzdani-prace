<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Email Subjects
    |--------------------------------------------------------------------------
    */
    'order_confirmation_subject' => 'Order Confirmation #:order_number',
    'payment_success_subject' => 'Payment Confirmed – Order #:order_number',
    'shipping_notification_subject' => 'Your Order #:order_number Has Been Shipped!',

    /*
    |--------------------------------------------------------------------------
    | Common
    |--------------------------------------------------------------------------
    */
    'greeting' => 'Hello :name,',
    'team_signature' => 'Team :app_name',
    'all_rights_reserved' => 'All rights reserved.',

    /*
    |--------------------------------------------------------------------------
    | Order Details Table
    |--------------------------------------------------------------------------
    */
    'order_details_heading' => 'Order Details:',
    'product' => 'Product',
    'quantity' => 'Quantity',
    'price' => 'Price',
    'total' => 'Total:',

    /*
    |--------------------------------------------------------------------------
    | Order Confirmation
    |--------------------------------------------------------------------------
    */
    'order_confirmation_title' => 'Order Confirmation',
    'order_confirmation_heading' => 'Thank you for your order!',
    'order_confirmation_body' => 'Your order #:order_number has been successfully received.',
    'order_confirmation_footer_note' => 'We will keep you informed about the next steps via email.',

    /*
    |--------------------------------------------------------------------------
    | Payment Success
    |--------------------------------------------------------------------------
    */
    'payment_success_title' => 'Payment Successful',
    'payment_success_heading' => 'Payment received!',
    'payment_success_body' => 'Your payment for order #:order_number has been successfully processed.',
    'payment_success_amount_paid' => 'Amount paid:',
    'payment_success_preparing' => 'We are preparing your order for dispatch. We will notify you by email once it has been shipped.',
    'payment_success_thank_you' => 'Thank you for choosing :app_name.',

    /*
    |--------------------------------------------------------------------------
    | Shipping Notification
    |--------------------------------------------------------------------------
    */
    'shipping_notification_title' => 'Order Dispatched',
    'shipping_notification_heading' => 'Your order has been dispatched!',
    'shipping_notification_body' => 'Order #:order_number has been dispatched and will arrive soon.',
    'shipping_notification_track_link' => 'You can track your shipment here:',
    'shipping_notification_button' => 'Track shipment',
    'shipping_notification_thank_you' => 'Thank you for your purchase and have a great day!',

    /*
    |--------------------------------------------------------------------------
    | Team Invitations
    |--------------------------------------------------------------------------
    */
    'team_invitation_subject' => 'You\'ve been invited to join :team',
    'team_invitation_body' => 'You have been invited to join **:team** as a **:role**.',
    'team_invitation_action' => 'Accept Invitation',
    'team_invitation_footer' => 'If you did not expect this invitation, you can ignore this email.',
    'team_invitation_invalid' => 'This invitation link is invalid or has already been used.',
    'team_invitation_register_first' => 'Please create an account first, then use the invitation link again.',
    'team_invitation_accepted' => 'You have successfully joined :team.',
];
