<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Proof of Delivery</title>

    <style>
        @page {
            size: A4;
            margin: 18px;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #263238;
            font-size: 12px;
            line-height: 1.45;
            background: #ffffff;
        }

        .header {
            background: #0dcaf0;
            color: #ffffff;
            padding: 18px 22px;
            border-bottom-left-radius: 18px;
            border-bottom-right-radius: 18px;
        }

        .header-table,
        .details-table,
        .evidence-table,
        .timeline-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 0;
        }

        .header .muted {
            margin-top: 4px;
            font-size: 12px;
            color: #e9fbff;
        }

        .status-pill {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #ffffff;
            color: #0f8da8;
            font-weight: bold;
            font-size: 12px;
        }

        .content {
            padding: 20px 4px 0;
        }

        .section-title {
            color: #0f8da8;
            font-size: 14px;
            font-weight: bold;
            margin: 18px 0 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5edf0;
        }

        .summary-card {
            border: 1px solid #dcebf0;
            border-left: 5px solid #0dcaf0;
            border-radius: 10px;
            padding: 12px 14px;
            background: #f8fdff;
        }

        .details-table td {
            padding: 6px 8px;
            vertical-align: top;
            border-bottom: 1px solid #eef3f5;
        }

        .details-table tr:last-child td {
            border-bottom: none;
        }

        .label {
            color: #607d8b;
            font-weight: bold;
            width: 145px;
        }

        .value {
            color: #263238;
        }

        

        .route-container {
            width: 100%;
            overflow: hidden;
        }

        .route-box {
            width: 47%;
            float: left;
            border: 1px solid #e1edf0;
            border-radius: 10px;
            padding: 12px;
            min-height: 118px;
            box-sizing: border-box;
        }

        .route-box-right {
            float: right;
        }

        .route-label {
            font-size: 11px;
            color: #0f8da8;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .route-name {
            font-weight: bold;
            margin-bottom: 4px;
        }

        .evidence-cell {
            width: 50%;
            padding: 8px;
            vertical-align: top;
        }

        .evidence-box {
            border: 1px solid #e1edf0;
            border-radius: 10px;
            padding: 12px;
            min-height: 138px;
            text-align: center;
        }

        .evidence-box img {
            max-width: 220px;
            max-height: 120px;
            object-fit: contain;
        }

        .empty {
            color: #90a4ae;
            padding-top: 42px;
        }

        .timeline-table th {
            background: #f0f8fb;
            color: #455a64;
            text-align: left;
            padding: 8px;
            font-size: 11px;
            border-bottom: 1px solid #dcebf0;
        }

        .timeline-table td {
            padding: 8px;
            border-bottom: 1px solid #edf3f5;
        }

        .footer {
            margin-top: 22px;
            padding-top: 10px;
            border-top: 1px solid #e5edf0;
            text-align: center;
            color: #90a4ae;
            font-size: 11px;
        }

        .avoid-break {
            page-break-inside: avoid;
        }

        .clearfix::after {
            content: "";
            display: block;
            clear: both;
        }

    </style>
</head>

<body>

    @php
    $signaturePath = $order->signature_image
    ? public_path('storage/' . str_replace('storage/app/public/', '', $order->signature_image))
    : null;

    $photoPath = $order->recipient_image
    ? public_path('storage/' . str_replace('storage/app/public/', '', $order->recipient_image))
    : null;

    $signatureExists = $signaturePath && file_exists($signaturePath);
    $photoExists = $photoPath && file_exists($photoPath);
    @endphp

    <div class="header avoid-break">
        <table class="header-table">
            <tr>
                <td>
                    <h1>Proof of Delivery</h1>
                    <div class="muted">
                        Generated on {{ now()->format('d M Y, h:i A') }}
                    </div>
                </td>
                <td style="text-align: right;">
                    <div class="status-pill">
                        {{ $order->status_label ?? 'Unknown' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="content">

        <div class="summary-card avoid-break">
            <table class="details-table">
                <tr>
                    <td class="label">Order ID</td>
                    <td class="value">
                        #{{ $order->order_number ?? $order->id }}
                    </td>

                    <td class="label">Delivered At</td>
                    <td class="value">
                        {{ $deliveredAt ? \Carbon\Carbon::parse($deliveredAt)->format('d M Y, h:i A') : 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Customer</td>
                    <td class="value">
                        {{ $order->contact_name ?? $order->user->name ?? 'N/A' }}
                    </td>

                    <td class="label">Driver</td>
                    <td class="value">
                        {{ trim(($order->driver->first_name ?? '') . ' ' . ($order->driver->last_name ?? '')) ?: 'N/A' }}
                    </td>
                </tr>
            </table>
        </div>

        <div class="section-title">Route Details</div>

        <table class="route-table avoid-break">
            <tr>
                <td class="route-cell">
                    <div class="route-box">
                        <div class="route-label">Pickup</div>

                        <div class="route-name">
                            {{ $order->pickupFacility->name ?? 'N/A' }}
                        </div>

                        <div><strong>Department:</strong> {{ $order->pickup_department ?? 'N/A' }}</div>
                        <div><strong>Address:</strong> {{ $order->pickup_address ?? 'N/A' }}</div>
                        <div><strong>Contact Name:</strong> {{ $order->contact_name ?? 'N/A' }}</div>
                        <div>
                            <strong>Phone:</strong>
                            {{ $order->pickup_country_code ?? '' }}
                            {{ $order->pickup_phone ?? 'N/A' }}
                        </div>
                    </div>
                </td>

                <td class="route-gap"></td>

                <td class="route-cell">
                    <div class="route-box">
                        <div class="route-label">Dropoff</div>

                        <div class="route-name">
                            {{ $order->dropoffFacility->name ?? 'N/A' }}
                        </div>

                        <div><strong>Department:</strong> {{ $order->dropoff_department ?? 'N/A' }}</div>
                        <div><strong>Address:</strong> {{ $order->dropoff_address ?? 'N/A' }}</div>
                        <div><strong>Recipient:</strong> {{ $order->recipient_name ?? 'N/A' }}</div>
                        <div>
                            <strong>Phone:</strong>
                            {{ $order->dropoff_country_code ?? '' }}
                            {{ $order->dropoff_contact ?? $order->dropoff_phone ?? 'N/A' }}
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="section-title">Delivery Information</div>

        <table class="details-table avoid-break">

            <tr>
                <td class="label">Payment Method</td>
                <td class="value">
                    @if ($order->order_type === 'cod')
                    Cash on Delivery
                    @elseif ($order->order_type === 'prepaid')
                    Prepaid
                    @else
                    N/A
                    @endif
                </td>

                <td class="label">Total Amount</td>
                <td class="value">
                    {{ config('currency.symbol') }} {{ number_format($order->total_amount ?? 0, 2) }}
                </td>
            </tr>

            <tr>
                <td class="label">Status</td>
                <td class="value">{{ $order->status_label ?? 'Unknown' }}</td>

                <td class="label">Package Count</td>
                <td class="value">{{ $order->package_count ?? '0' }}</td>
            </tr>

            <tr>
                <td class="label">Distance</td>
                <td class="value">{{ $order->distance ?? '0' }} KM</td>

                <td class="label">Specimen Type</td>
                <td class="value">{{ $order->itemType->name ?? 'N/A' }}</td>
            </tr>

            <tr>
                <td class="label">Temperature</td>
                <td class="value">
                    {{ $order->delivery_temperature ?? $order->temperature->temperature_name ?? 'N/A' }}
                </td>

                <td class="label">Service</td>
                <td class="value">
                    {{ $order->service->service_name ?? $order->service->name ?? 'N/A' }}
                </td>
            </tr>

            <tr>
                <td class="label">Signature Required</td>
                <td class="value">{{ $order->signature_required ? 'Yes' : 'No' }}</td>

                <td class="label">Photo Required</td>
                <td class="value">{{ $order->photo_required ? 'Yes' : 'No' }}</td>
            </tr>

            @if (trim($order->delivery_note ?? '') !== '')
            <tr>
                <td class="label">Delivery Note</td>
                <td class="value" colspan="3">{{ $order->delivery_note }}</td>
            </tr>
            @endif

            <tr>
                <td class="label">Notes</td>
                <td class="value" colspan="3">{{ $order->notes ?? 'N/A' }}</td>
            </tr>

        </table>

        <div class="section-title">Delivery Evidence</div>

        <table class="evidence-table avoid-break">
            <tr>

                <td class="evidence-cell">
                    <div class="evidence-box">
                        <div class="route-label">Signature</div>

                        @if ($signatureExists)
                        <img src="{{ $signaturePath }}" alt="Recipient Signature">
                        @else
                        <div class="empty">
                            No signature image available
                        </div>
                        @endif
                    </div>
                </td>

                <td class="evidence-cell">
                    <div class="evidence-box">
                        <div class="route-label">Delivery Photo</div>

                        @if ($photoExists)
                        <img src="{{ $photoPath }}" alt="Delivery Photo">
                        @else
                        <div class="empty">
                            No delivery photo available
                        </div>
                        @endif
                    </div>
                </td>

            </tr>
        </table>
        {{--
        <div class="section-title">Tracking Timeline</div>

        <table class="timeline-table">

            <thead>
                <tr>
                    <th>Status</th>
                    <th>Time</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($order->activities as $activity)
                    <tr>
                        <td>
                            {{ \App\Models\Order::STATUS[$activity->status] ?? $activity->status }}
        </td>

        <td>
            {{ $activity->activity_time
                                ? \Carbon\Carbon::parse($activity->activity_time)->format('d M Y, h:i A')
                                : '-' }}
        </td>
        </tr>
        @empty
        <tr>
            <td colspan="2">
                No tracking activity available.
            </td>
        </tr>
        @endforelse
        </tbody>

        </table> --}}

        <div class="footer">
            This proof of delivery is system generated by Medigo logistics and does not require a physical signature.
        </div>

    </div>

</body>

</html>
