<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #3a3a3a;
            font-size: 13px;
            margin: 0;
            padding: 0;
        }

        .header {
            background: #5A2EFE;
            color: #fff;
            padding: 20px 30px;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
        }

        .invoice-box {
            padding: 30px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 25px;
            color: #5A2EFE;
            border-bottom: 2px solid #EEE;
            padding-bottom: 6px;
            text-transform: uppercase;
        }

        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }

        td {
            padding: 6px 0;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 140px;
            color: #444;
        }

        .amount-box {
            background: #f7f5ff;
            border-left: 5px solid #5A2EFE;
            padding: 15px;
            margin-top: 20px;
            border-radius: 12px;
            font-size: 16px;
        }

        .amount-value {
            font-weight: bold;
            font-size: 22px;
            color: #000;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #777;
            font-size: 12px;
        }

        .qr-box {
            margin-top: 10px;
            text-align: right;
        }

        .qr-box img {
            width: 90px;
        }

        .info-card {
            background: #fafafa;
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 12px;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">
        <h1>Medigo Logistcs  </h1>
        <p>Invoice - {{ $invoice->invoice_number }}</p>
    </div>

    <div class="invoice-box">

        <!-- QR CODE (Optional) -->
       

        <!-- Order Information -->
        <div class="section-title">Order Information</div>

        <div class="info-card">
            <table>
                <tr>
                    <td class="label">Order ID:</td>
                    <td>{{ $invoice->order->order_number }}</td>
                </tr>
                <tr>
                    <td class="label">Customer:</td>
                    <td>{{ $invoice->customer_name }}</td>
                </tr>
                <tr>
                    <td class="label">Order Date:</td>
                    <td>{{ $invoice->created_at->format('d M Y, h:i A') }}</td>

                </tr>
                <tr>
                    <td class="label">Status:</td>
                    <td>{{ ucfirst($invoice->status) }}</td>
                </tr>
            </table>
        </div>

        <!-- Delivery Details -->
        <div class="section-title">Delivery Details</div>

        <div class="info-card">
            <table>
                <tr>
                    <td class="label">Pickup:</td>
                    <td>{{ $invoice->pickup_address }}</td>
                </tr>
                <tr>
                    <td class="label">Dropoff:</td>
                    <td>{{ $invoice->dropoff_address }}</td>
                </tr>
                <tr>
                    <td class="label">Parcel:</td>
                    <td>{{ $invoice->parcel_type }}</td>
                </tr>
            </table>
        </div>

        <!-- Charges -->
        <div class="section-title">Charges</div>

        <div class="amount-box">
            <div>Total Amount</div>
            <div class="amount-value">{{ config('currency.symbol') }}{{ number_format($invoice->amount, 2) }}</div>
        </div>

        <div class="footer">
            This is a system-generated invoice.  
            <br>Thank you for using Medigo Logistcs  .
        </div>

    </div>

</body>
</html>
