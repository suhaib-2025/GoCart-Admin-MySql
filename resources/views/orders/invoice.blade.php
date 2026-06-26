<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
        }
        table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }
        table td {
            padding: 8px;
            vertical-align: top;
        }
        .header-table td {
            padding: 0;
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            color: #E66239;
        }
        .text-right {
            text-align: right;
        }
        .details-table {
            margin-top: 30px;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
        }
        .details-table th {
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
            padding: 10px;
            text-align: left;
        }
        .details-table td {
            border-bottom: 1px solid #eee;
            padding: 12px 10px;
        }
        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
        }
        .badge-success {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .badge-danger {
            background-color: #f8d7da;
            color: #842029;
        }
        .badge-warning {
            background-color: #fff3cd;
            color: #664d03;
        }
        .total-box {
            float: right;
            width: 250px;
            margin-top: 20px;
        }
        .total-box table td {
            padding: 5px 0;
        }
        .total-row td {
            border-top: 2px solid #333;
            font-weight: bold;
            font-size: 16px;
        }
        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="header-table">
            <tr>
                <td class="title">GoCart Admin.</td>
                <td class="text-right">
                    <strong>Invoice #:</strong> {{ $invoice->invoice_number }}<br>
                    <strong>Order #:</strong> {{ $order->order_no }}<br>
                    <strong>Date:</strong> {{ $invoice->generated_at ? $invoice->generated_at->format('F d, Y') : $invoice->created_at->format('F d, Y') }}<br>
                    <strong>Due Date:</strong> {{ ($invoice->generated_at ? $invoice->generated_at : $invoice->created_at)->addDays(15)->format('F d, Y') }}
                </td>
            </tr>
            <tr>
                <td style="padding-top: 30px;">
                    <strong>Invoiced To:</strong><br>
                    {{ $invoice->customer_name }}<br>
                    {{ $invoice->customer_email }}<br>
                    <div style="white-space: pre-line; line-height: 1.4;">{{ $invoice->billing_address }}</div>
                </td>
                <td class="text-right" style="padding-top: 30px;">
                    <strong>Company Details:</strong><br>
                    GoCart Admin Systems<br>
                    admin@admin.com<br>
                    123 Business Boulevard, NY, USA
                </td>
            </tr>
        </table>

        <div style="margin-top: 20px;">
            <strong>Invoice Status:</strong> 
            @if($invoice->invoice_status == 'paid')
                <span class="badge badge-success">Paid</span>
            @elseif($invoice->invoice_status == 'cancelled')
                <span class="badge badge-danger">Cancelled</span>
            @else
                <span class="badge badge-warning">{{ ucfirst($invoice->invoice_status) }}</span>
            @endif
            
            <span style="margin-left: 20px;"></span>
            
            <strong>Payment Status:</strong> 
            @if($invoice->payment_status == 'paid')
                <span class="badge badge-success">Paid</span>
            @elseif($invoice->payment_status == 'failed')
                <span class="badge badge-danger">Failed</span>
            @else
                <span class="badge badge-warning">Pending</span>
            @endif
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Product Details</th>
                    <th>SKU</th>
                    <th>Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product->name ?? 'Unknown Product' }}</strong>
                            <div style="font-size: 11px; color: #666; margin-top: 4px;">{{ $item->product->description ?? 'No description provided' }}</div>
                        </td>
                        <td><code>{{ $item->product->sku ?? 'N/A' }}</code></td>
                        <td>{{ $item->quantity }}</td>
                        <td class="text-right">${{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right">${{ number_format($item->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-box">
            <table>
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">${{ number_format($invoice->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td>Delivery Charge:</td>
                    <td class="text-right">${{ number_format($invoice->delivery_charge, 2) }}</td>
                </tr>
                <tr>
                    <td>Tax:</td>
                    <td class="text-right">${{ number_format($invoice->tax_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Discount:</td>
                    <td class="text-right">-${{ number_format($invoice->discount_amount, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>Grand Total:</td>
                    <td class="text-right">${{ number_format($invoice->total_amount, 2) }}</td>
                </tr>
            </table>
        </div>
        
        <div style="clear: both;"></div>

        @if($order->notes)
        <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 15px;">
            <strong>Extra Notes:</strong><br>
            <div style="color: #666; font-size: 12px; margin-top: 5px;">{{ $order->notes }}</div>
        </div>
        @endif
        
        <div class="footer">
            Thank you for your business!<br>
            If you have any questions about this invoice, please contact admin@admin.com.
        </div>
    </div>
</body>
</html>