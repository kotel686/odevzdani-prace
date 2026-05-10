<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->reference }}</title>
    <style>
        @page {
            margin: 40px;
        }

        body {
            /* DejaVu Sans supports UTF-8 characters (like € or £) much better than standard fonts in dompdf */
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 13px;
            color: #333;
            line-height: 1.4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table {
            margin-bottom: 40px;
        }

        .header-table td {
            vertical-align: top;
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #111;
            text-transform: uppercase;
        }

        .company-info {
            text-align: right;
            font-size: 12px;
            color: #666;
        }

        .address-table {
            margin-bottom: 30px;
        }

        .address-table td {
            width: 50%;
            vertical-align: top;
            padding-right: 20px;
        }

        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            color: #777;
            font-weight: bold;
            margin-bottom: 5px;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px;
        }

        .items-table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #ddd;
            font-weight: bold;
            padding: 10px;
            text-align: left;
            font-size: 12px;
        }

        .items-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
        }

        .items-table .right-align,
        .items-table th.right-align {
            text-align: right;
        }

        .meta-text {
            font-size: 11px;
            color: #777;
            display: block;
            margin-top: 3px;
        }

        .totals-container {
            width: 45%;
            float: right;
            margin-top: 20px;
        }

        .totals-table td {
            padding: 6px 10px;
            border-bottom: 1px solid #f8f9fa;
        }

        .totals-table td.right-align {
            text-align: right;
        }

        .grand-total {
            font-size: 16px;
            font-weight: bold;
            background-color: #f8f9fa;
        }

        .grand-total td {
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 10px;
        }

        .clear {
            clear: both;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 11px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="title">Invoice</div>
                <div style="margin-top: 5px;">
                    <strong>Reference:</strong> {{ $order->reference }}<br>
                    <strong>Date:</strong>
                    {{ $order->placed_at ? $order->placed_at->format('F j, Y') : $order->created_at->format('F j, Y') }}
                </div>
            </td>
            <td class="company-info">
                <strong>{{ $settings?->company_name ?: config('app.name') }}</strong><br>
                @if ($settings?->company_line_one)
                    {{ $settings->company_line_one }}<br>
                @endif
                @if ($settings?->company_line_two)
                    {{ $settings->company_line_two }}<br>
                @endif
                @if ($settings?->company_city || $settings?->company_postcode)
                    {{ trim(($settings->company_postcode ?? '').' '.($settings->company_city ?? '')) }}<br>
                @endif
                @if ($settings?->company_country)
                    {{ $settings->company_country }}<br>
                @endif
                @if ($settings?->company_registration_number)
                    {{ __('invoice.labels.company_registration_number') }}:
                    {{ $settings->company_registration_number }}<br>
                @endif
                @if ($settings?->vat_number)
                    {{ __('invoice.labels.vat_number') }}: {{ $settings->vat_number }}<br>
                @elseif ($settings?->is_vat_payer === false)
                    {{ __('invoice.labels.not_vat_payer') }}<br>
                @endif
                @if ($settings?->company_email)
                    {{ $settings->company_email }}<br>
                @endif
            </td>
        </tr>
    </table>

    <table class="address-table">
        <tr>
            <td>
                <div class="section-title">Billed To</div>
                <strong>{{ $order->billingAddress->first_name }} {{ $order->billingAddress->last_name }}</strong><br>
                @if ($order->billingAddress->company_name)
                    {{ $order->billingAddress->company_name }}<br>
                @endif
                {{ $order->billingAddress->line_one }}<br>
                @if ($order->billingAddress->line_two)
                    {{ $order->billingAddress->line_two }}<br>
                @endif
                {{ $order->billingAddress->city }}, {{ $order->billingAddress->state }}
                {{ $order->billingAddress->postcode }}<br>
                {{ $order->billingAddress->country->name }}
                @if ($order->billingAddress->company_registration_number)
                    <br>{{ __('invoice.labels.company_registration_number') }}:
                    {{ $order->billingAddress->company_registration_number }}
                @endif
                @if ($order->billingAddress->vat_number)
                    <br>{{ __('invoice.labels.vat_number') }}: {{ $order->billingAddress->vat_number }}
                @endif
            </td>
            <td>
                <div class="section-title">Shipped To</div>
                <strong>{{ $order->shippingAddress->first_name }}
                    {{ $order->shippingAddress->last_name }}</strong><br>
                {{ $order->shippingAddress->line_one }}<br>
                @if ($order->shippingAddress->line_two)
                    {{ $order->shippingAddress->line_two }}<br>
                @endif
                {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }}
                {{ $order->shippingAddress->postcode }}<br>
                {{ $order->shippingAddress->country->name }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Description</th>
                <th class="right-align">Qty</th>
                <th class="right-align">Unit Price</th>
                <th class="right-align">Tax</th>
                <th class="right-align">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->lines as $line)
                <tr>
                    <td>
                        {{ $line->description }}
                        @if ($line->purchasable && $line->purchasable->sku)
                            <span class="meta-text">SKU: {{ $line->purchasable->sku }}</span>
                        @endif
                    </td>
                    <td class="right-align">{{ $line->quantity }}</td>
                    <td class="right-align">{{ $line->unit_price->formatted() }}</td>
                    <td class="right-align">{{ $line->tax_total->formatted() }}</td>
                    <td class="right-align">{{ $line->sub_total->formatted() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-container">
        <table class="totals-table">
            <tr>
                <td>Subtotal</td>
                <td class="right-align">{{ $order->sub_total->formatted() }}</td>
            </tr>

            @if ($order->discount_total->value > 0)
                <tr>
                    <td>Discount</td>
                    <td class="right-align">-{{ $order->discount_total->formatted() }}</td>
                </tr>
            @endif

            <tr>
                <td>Shipping</td>
                <td class="right-align">{{ $order->shipping_total->formatted() }}</td>
            </tr>

            @if ($order->tax_breakdown)
                @foreach ($order->tax_breakdown->amounts ?? [] as $tax)
                    <tr>
                        <td>{{ $tax->description }}</td>
                        <td class="right-align">{{ $tax->price->formatted() }}</td>
                    </tr>
                @endforeach
            @endif

            <tr class="grand-total">
                <td>Grand Total</td>
                <td class="right-align">{{ $order->total->formatted() }}</td>
            </tr>
        </table>
    </div>
    <div class="clear"></div>

    @if ($settings && ($settings->bank_account_number || $settings->bank_iban || $settings->bank_swift))
        <div style="margin-top: 30px;">
            <div class="section-title">{{ __('invoice.labels.payment_details') }}</div>
            @if ($settings->bank_name)
                <strong>{{ __('invoice.labels.bank_name') }}:</strong> {{ $settings->bank_name }}<br>
            @endif
            @if ($settings->bank_account_number)
                <strong>{{ __('invoice.labels.bank_account_number') }}:</strong>
                {{ $settings->bank_account_number }}<br>
            @endif
            @if ($settings->bank_iban)
                <strong>IBAN:</strong> {{ $settings->bank_iban }}<br>
            @endif
            @if ($settings->bank_swift)
                <strong>SWIFT / BIC:</strong> {{ $settings->bank_swift }}<br>
            @endif
        </div>
    @endif

    <div class="footer">
        Thank you for your business! If you have any questions about this invoice, please contact us.
    </div>

</body>

</html>
