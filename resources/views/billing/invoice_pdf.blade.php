<!DOCTYPE html>
<html>

<head>
    <title>Invoice</title>

    <!-- ✅ YOUR CUSTOM CSS -->
    <style>
        @page {
            size: A4;
            margin: 10px 15px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #3a3a3a;
            font-size: 12px;
            margin: 0;
            padding: 0;
            page-break-inside: avoid;
        }

        .header {
            background: #0dcaf0;
            color: #fff;
            padding: 15px 20px;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .invoice-box {
            padding: 20px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 15px;
            color: #0dcaf0;
            border-bottom: 1px solid #EEE;
            padding-bottom: 4px;
        }

        table {
            width: 100%;
            margin-top: 6px;
            border-collapse: collapse;
        }

        td {
            padding: 4px 0;
        }

        .label {
            font-weight: bold;
            width: 130px;
        }

        .amount-box {
            background: #f7f5ff;
            border-left: 5px solid #0dcaf0;
            padding: 10px;
            margin-top: 15px;
            border-radius: 10px;
        }

        .amount-value {
            font-weight: bold;
            font-size: 18px;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 11px;
        }

        /* 🔥 PREVENT PAGE BREAK */
        .header,
        .invoice-box,
        .info-card,
        .amount-box,
        .section-title {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <!-- ✅ HEADER -->
    <div class="header">
        <h1>Invoice</h1>
    </div>

    <div class="invoice-box">

        <!-- ✅ BASIC INFO -->
        <div class="section-title">Invoice Info</div>
        <div class="info-card">
            <table>
                <tr>
                    <td class="label">Invoice No:</td>
                    <td>{{ $invoice->invoice_number }}</td>
                </tr>
                <tr>
                    <td class="label">Date:</td>
                    <td>{{ $invoice->created_at->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="label">Status:</td>
                    <td>{{ $invoice->status }}</td>
                </tr>
            </table>
        </div>


        <!-- ✅ CUSTOMER INFO -->
        <div class="section-title">Customer Details</div>
        <div class="info-card">
            <table>
                <tr>
                    <td class="label">Name:</td>
                    <td>{{ $invoice->customer_name }}</td>
                </tr>
                <tr>
                    <td class="label">Parcel Type:</td>
                    <td>{{ $invoice->parcel_type }}</td>
                </tr>
                <tr>
                    <td class="label">Delivery Time:</td>
                    <td>
                        {{ $invoice->delivery_datetime
                            ? \Carbon\Carbon::parse($invoice->delivery_datetime)->format('d M Y h:i A')
                            : 'N/A' }}
                    </td>
                </tr>
            </table>
        </div>


        <!-- ✅ ROUTE -->
        <div class="section-title">Route Details</div>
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
            </table>
        </div>


        <!-- ✅ BREAKDOWN -->
        <div class="section-title">Charges Breakdown</div>
        <div class="info-card">
            <table>
                @foreach ($breakdown as $item)
                    <tr>
                        <td>{{ $item['title'] }}</td>
                        <td style="text-align:right;">{{ config('currency.symbol') }}{{ number_format($item['amount'], 2) }}</td>
                    </tr>
                @endforeach
            </table>
        </div>


        <!-- ✅ TOTAL -->
        <div class="amount-box">
            Total Amount:
            <span class="amount-value">
               {{ config('currency.symbol') }}{{ number_format($invoice->amount, 2) }}
            </span>
        </div>


        <!-- ✅ FOOTER -->
        <div class="footer">
            Thank you for choosing our service 🚀 <br>
            This is a system generated invoice.
        </div>

    </div>

</body>

</html>
