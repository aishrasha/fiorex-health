{{-- @extends('layout.dashboard_master')
@section('page_title', 'Invoice Details')

@section('content')

    <style>
        .invoice-card {
            background: #fff;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .invoice-heading {
            font-weight: 700;
            color: #0dcaf0;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .info-block p {
            margin-bottom: 6px;
            font-size: 15px;
        }

        .value {
            font-weight: 600;
            color: #000;
        }

        .pdf-btn {
            background: #0dcaf0;
            color: #fff;
            border-radius: 10px;
            padding: 12px;
            /* width: 100%; */
            transition: 0.2s;
        }

        .pdf-btn:hover {
            background: #0dcaf0;
        }
    </style>

    <div class="sub-content px-2 mt-4 py-4 px-md-4">

        <div class="invoice-card">

            <h3 class="invoice-heading mb-3">
                Invoice Details (#{{ $invoice->invoice_number }})
            </h3>

            <div class="row mt-4">

                <!-- LEFT SIDE -->
                <div class="col-md-6">
                    <h5 class="section-title">Order Information</h5>

                    <div class="info-block">
                        <p><strong>Order ID:</strong> <span class="value">{{ $invoice->order->order_number }}</span></p>
                        <p><strong>Customer:</strong> <span class="value">{{ $invoice->customer_name }}</span></p>
                        <p><strong>Date:</strong> <span
                                class="value">{{ $invoice->created_at->format('d M Y, h:i A') }}</span></p>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-md-6">
                    <h5 class="section-title">Delivery Details</h5>

                    <div class="info-block">
                        <p><strong>Pickup:</strong> <span class="value">{{ $invoice->pickup_address }}</span></p>
                        <p><strong>Dropoff:</strong> <span class="value">{{ $invoice->dropoff_address }}</span></p>
                        <p><strong>Parcel:</strong> <span class="value">{{ $invoice->parcel_type ?? '-' }}</span></p>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <!-- Charges -->
            <h5 class="section-title">Charges</h5>

            <div class="info-block mb-4">
                <p><strong>Total Amount:</strong>
                    <span class="value"
                        style="font-size: 18px;">{{ config('currency.symbol') }}{{ number_format($invoice->amount, 2) }}</span>
                </p>
            </div>          

        </div>

    </div>

@endsection --}}


@extends('layout.dashboard_master')

@section('page_title', 'Invoice Details')

@section('content')

    <style>
        body {
            background: #f4f7fb;
        }

        .invoice-wrapper {
            max-width: 1200px;
            margin: auto;
        }

        .invoice-card {
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #edf2f7;
        }

        /* HEADER */
        .invoice-header {
            background: linear-gradient(135deg, #0dcaf0, #0dcaf0);
            padding: 40px;
            color: #fff;
            position: relative;
        }

        .invoice-title {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .invoice-subtitle {
            opacity: 0.95;
            font-size: 14px;
            font-weight: 400;
        }

        .invoice-status {
            padding: 10px 18px;
            border-radius: 40px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .status-paid {
            background: rgba(16, 185, 129, 0.15);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-pending {
            background: rgba(239, 68, 68, 0.15);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* BODY */
        .invoice-body {
            padding: 35px;
        }

        .section-card {
            background: #fff;
            border: 1px solid #f1f5f9;
            border-radius: 18px;
            padding: 26px;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .section-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }

        .info-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        .info-value {
            font-weight: 600;
            color: #0f172a;
            text-align: right;
            font-size: 14px;
            max-width: 60%;
            line-height: 1.5;
        }

        /* ROUTE */
        .route-box {
            background: #f8fafc;
            border-radius: 18px;
            padding: 25px;
            border: 1px solid #e2e8f0;
        }

        .route-line {
            width: 2px;
            height: 50px;
            background: #cbd5e1;
            margin-left: 11px;
        }

        .route-dot {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .pickup-dot {
            background: #10b981;
        }

        .dropoff-dot {
            background: #ef4444;
        }

        .route-address {
            background: #fff;
            border-radius: 14px;
            padding: 16px;
            border: 1px solid #edf2f7;
            width: 100%;
        }

        .route-address .fw-bold {
            font-size: 15px;
            font-weight: 600 !important;
            color: #0f172a;
        }

        .route-address .text-muted {
            font-size: 14px;
            line-height: 1.6;
        }

        /* PAYMENT */
        .payment-summary {
            background: linear-gradient(135deg, #f8fafc, #eff6ff);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid #dbeafe;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 18px;
            font-size: 15px;
        }

        .summary-row.total {
            border-top: 2px dashed #cbd5e1;
            padding-top: 18px;
            margin-top: 18px;
            font-size: 22px;
            font-weight: 800;
        }

        .download-btn {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #fff;
            border: none;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .download-btn:hover {
            transform: translateY(-2px);
            color: #fff;
        }

        @media(max-width:768px) {

            .invoice-header {
                padding: 25px;
            }

            .invoice-title {
                font-size: 24px;
            }

            .invoice-body {
                padding: 20px;
            }
        }
    </style>

    <div class="sub-content px-2 py-4">

        <div class="invoice-wrapper">

            <div class="invoice-card">

                <!-- HEADER -->
                <div class="invoice-header">

                    <div class="d-flex justify-content-between align-items-start flex-wrap">

                        <div>
                            <div class="invoice-title">
                                Invoice
                            </div>

                            <div class="invoice-subtitle">
                                #{{ $invoice->invoice_number }}
                            </div>

                            <div class="invoice-subtitle mt-2">
                                Generated on
                                {{ $invoice->created_at->format('d M Y • h:i A') }}
                            </div>
                        </div>

                        <div class="mt-3 mt-md-0">

                            <span
                                class="invoice-status
                            {{ strtolower($invoice->status) == 'paid' ? 'status-paid' : 'status-pending' }}">

                                {{ $invoice->status }}

                            </span>

                        </div>

                    </div>

                </div>


                <div class="invoice-body">

                    <!-- TOP INFO -->
                    <div class="row g-4">

                        <!-- CUSTOMER -->
                        <div class="col-lg-4">

                            <div class="section-card">

                                <div class="section-title">
                                    <i class="fa-solid fa-user"></i>
                                    Customer Details
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Customer</div>

                                    <div class="info-value">
                                        {{ $invoice->customer_name }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Order Number</div>

                                    <div class="info-value">
                                        {{ $invoice->order->order_number }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Order Type</div>

                                    <div class="info-value text-uppercase">
                                        {{ $invoice->order->order_type }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Parcel Type</div>

                                    <div class="info-value">
                                        {{ $invoice->parcel_type ?? '-' }}
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- FACILITY -->
                        <div class="col-lg-4">

                            <div class="section-card">

                                <div class="section-title">
                                    <i class="fa-solid fa-building"></i>
                                    Facility Details
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Pickup Facility</div>

                                    <div class="info-value">
                                        {{ optional($invoice->order->pickupFacility)->name ?? '-' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Dropoff Facility</div>

                                    <div class="info-value">
                                        {{ optional($invoice->order->dropoffFacility)->name ?? '-' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Pickup Department</div>

                                    <div class="info-value">
                                        {{ $invoice->order->pickup_department ?? '-' }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Dropoff Department</div>

                                    <div class="info-value">
                                        {{ $invoice->order->dropoff_department ?? '-' }}
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- DELIVERY -->
                        <div class="col-lg-4">

                            <div class="section-card">

                                <div class="section-title">
                                    <i class="fa-solid fa-truck"></i>
                                    Delivery Info
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Pickup Date</div>

                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($invoice->order->pickup_datetime)->format('d M Y h:i A') }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Delivery Date</div>

                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($invoice->delivery_datetime)->format('d M Y h:i A') }}
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Distance</div>

                                    <div class="info-value">
                                        {{ $invoice->order->distance }} KM
                                    </div>
                                </div>

                                <div class="info-item">
                                    <div class="info-label">Packages</div>

                                    <div class="info-value">
                                        {{ $invoice->order->package_count }}
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- ROUTE -->
                    <div class="route-box mt-4">

                        <div class="section-title mb-4">
                            <i class="fa-solid fa-route"></i>
                            Route Information
                        </div>

                        <!-- PICKUP -->
                        <div class="d-flex gap-3">

                            <div>
                                <div class="route-dot pickup-dot"></div>
                                <div class="route-line"></div>
                            </div>

                            <div class="route-address">

                                <div class="fw-bold mb-1">
                                    Pickup Address
                                </div>

                                <div class="text-muted">
                                    {{ $invoice->pickup_address }}
                                </div>

                                {{-- <small class="text-primary d-block mt-2">
                                {{ $invoice->order->pickup_contact }}
                                •
                                {{ $invoice->order->pickup_country_code }}
                                {{ $invoice->order->pickup_phone }}
                            </small> --}}

                            </div>

                        </div>

                        <!-- DROPOFF -->
                        <div class="d-flex gap-3 mt-3">

                            <div>
                                <div class="route-dot dropoff-dot"></div>
                            </div>

                            <div class="route-address">

                                <div class="fw-bold mb-1">
                                    Dropoff Address
                                </div>

                                <div class="text-muted">
                                    {{ $invoice->dropoff_address }}
                                </div>

                                {{-- <small class="text-danger d-block mt-2">
                                {{ $invoice->order->recipient_name }}
                                •
                                {{ $invoice->order->dropoff_country_code }}
                                {{ $invoice->order->dropoff_contact }}
                            </small> --}}

                            </div>

                        </div>

                    </div>

                    <!-- PAYMENT -->
                    {{-- <div class="payment-summary mt-4">

                        <div class="section-title mb-4">
                            <i class="fa-solid fa-wallet"></i>
                            Payment Summary
                        </div>

                        <div class="summary-row">
                            <span>Base Fare</span>

                            <strong>
                                {{ config('currency.symbol') }}
                                {{ number_format($invoice->order->base_fare, 2) }}
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>Fuel Surcharge</span>

                            <strong>
                                {{ config('currency.symbol') }}
                                {{ number_format($invoice->order->fuel_surcharge, 2) }}
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>Distance Charge</span>

                            <strong>
                                {{ config('currency.symbol') }}
                                {{ number_format($invoice->order->distance * $invoice->order->rate_per_km, 2) }}
                            </strong>
                        </div>

                        @if (strtolower($invoice->order->order_type) == 'cod')
                            <div class="summary-row">
                                <span>COD Amount</span>

                                <strong class="text-danger">
                                    {{ config('currency.symbol') }}
                                    {{ number_format($invoice->order->cod_amount, 2) }}
                                </strong>
                            </div>
                        @endif

                        <div class="summary-row total">

                            <span>Total Amount</span>

                            <span class="text-primary">
                                {{ config('currency.symbol') }}
                                {{ number_format($invoice->amount, 2) }}
                            </span>

                        </div>

                    </div> --}}

                    <div class="payment-summary mt-4">

                        <div class="section-title mb-4">
                            <i class="fa-solid fa-wallet"></i>
                            Payment Summary
                        </div>

                        <!-- PAYMENT TYPE -->
                        <div class="summary-row">

                            <span>Payment Type</span>

                            <strong class="text-uppercase">

                                {{ $invoice->order->order_type }}

                            </strong>

                        </div>

                        <!-- PAYMENT STATUS -->
                        <div class="summary-row">

                            <span>Payment Status</span>

                            <strong
                                class="
            {{ strtolower($invoice->status) == 'paid' ? 'text-success' : 'text-warning' }}
        ">

                                {{ $invoice->status }}

                            </strong>

                        </div>

                        <!-- COD ONLY -->
                        @if (strtolower($invoice->order->order_type) == 'cod')
                            <div class="summary-row">

                                <span>COD Amount</span>

                                <strong class="text-danger">

                                    {{ config('currency.symbol') }}

                                    {{ number_format($invoice->order->cod_amount, 2) }}

                                </strong>

                            </div>
                        @endif

                        <!-- TOTAL -->
                        <div class="summary-row total">

                            <span>Total Amount</span>

                            <span class="text-primary">

                                {{ config('currency.symbol') }}

                                {{ number_format($invoice->amount, 2) }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
