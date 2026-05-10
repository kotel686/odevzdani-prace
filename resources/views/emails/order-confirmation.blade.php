@php
    $billingAddress = $order->billingAddress ?? $order->shippingAddress ?? null;
    $firstName = $order->customer?->first_name ?? $billingAddress?->first_name ?? '';
    $lastName = $order->customer?->last_name ?? $billingAddress?->last_name ?? '';
    $greetingName = trim($firstName.' '.$lastName);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('emails.order_confirmation_title') }}</title>
    <style>
        body, table, td, p { margin: 0; padding: 0; }

        body {
            width: 100% !important;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            color: #333333;
        }

        a { color: #cf2730; text-decoration: none; }

        .container {
            max-width: 600px;
            width: 100%;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background-color: #cf2730;
            color: #ffffff;
            text-align: center;
            padding: 20px;
        }

        .content { padding: 30px 20px; }

        .content h1 {
            color: #cf2730;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .content h3 {
            font-size: 18px;
            margin: 20px 0 10px;
            color: #333333;
        }

        .content p {
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .order-details {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .order-details th, .order-details td {
            padding: 8px 5px;
            font-size: 15px;
            text-align: left;
            border-bottom: 1px solid #eeeeee;
        }

        .order-details th { font-weight: bold; color: #555555; }

        .total {
            font-weight: bold;
            color: #000000;
            font-size: 16px;
        }

        .footer {
            text-align: center;
            font-size: 14px;
            color: #777777;
            padding: 20px;
        }

        @media only screen and (max-width: 600px) {
            .content { padding: 20px 15px; }
            .content h1 { font-size: 20px; }
            .content p, .order-details th, .order-details td { font-size: 15px; }
        }
    </style>
</head>

<body>
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 20px;">
                <table class="container" role="presentation" cellpadding="0" cellspacing="0">
                    <tr>
                        <td class="header">
                            <h2>{{ config('app.name') }}</h2>
                        </td>
                    </tr>
                    <tr>
                        <td class="content">
                            <h1>{{ __('emails.order_confirmation_heading') }}</h1>
                            <p>{{ __('emails.greeting', ['name' => $greetingName]) }}</p>

                            <p>{{ __('emails.order_confirmation_body', ['order_number' => $order->reference ?? $order->id]) }}</p>

                            <h3>{{ __('emails.order_details_heading') }}</h3>
                            <table class="order-details">
                                <thead>
                                    <tr>
                                        <th>{{ __('emails.product') }}</th>
                                        <th>{{ __('emails.quantity') }}</th>
                                        <th>{{ __('emails.price') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->productLines as $item)
                                        <tr>
                                            <td>{{ $item->description }}</td>
                                            <td>{{ $item->quantity }}&times;</td>
                                            <td>{{ $item->unit_price?->formatted() }}</td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="2" class="total">{{ __('emails.total') }}</td>
                                        <td class="total">{{ $order->total?->formatted() }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <p>{{ __('emails.order_confirmation_footer_note') }}</p>

                            <p style="margin-top: 20px; color: #cf2730; font-weight: bold;">
                                {{ __('emails.team_signature', ['app_name' => config('app.name')]) }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td class="footer">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. {{ __('emails.all_rights_reserved') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
