<?php

return [
    'orders' => [
        'reorder' => 'Reorder',
        'detail_title' => 'Order Detail # :reference',
        'status' => [
            'payment-received' => 'Payment Received',
            'dispatched' => 'Dispatched',
            'processing' => 'Processing',
        ],
        'billing_address' => 'Billing Address',
        'summary' => 'Order Summary',
        'subtotal' => 'Subtotal',
        'tax' => 'VAT',
        'total' => 'Total Amount',
        'download_invoice' => 'Download Invoice',
        'empty' => 'You have no orders yet.',
        'items_title' => 'Order Items',
        'items' => [
            'description' => 'Product',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'total' => 'Total',
        ],
    ],

'team' => [
        'title' => 'Team (:name)',
        'columns' => [
            'user' => 'User',
            'email' => 'Email',
            'role' => 'Role',
        ],
        'roles' => [
            'admin' => 'Administrator',
            'member' => 'Member',
        ],
        'actions' => [
            'invite' => 'Invite Member',
            'change_role' => 'Change Role',
            'remove' => 'Remove',
            'remove_confirmation' => 'Are you sure you want to remove this member?',
        ],
        'form' => [
            'email' => 'Email Address',
            'role' => 'Team Role',
            'errors' => [
                'user_not_found' => 'This user is not registered. Only registered users can be invited.',
            ],
        ],
        'notifications' => [
            'sent' => 'Invitation Sent',
            'sent_body' => 'User :email will receive an invitation to join the team.',
            'already_member' => 'User is already a member of this team.',
            'accepted' => 'Invitation accepted! You are now a member of :name.',
            'not_logged_in' => 'Invitation accepted! Please log in to access your team.',
        ],
    ],
];