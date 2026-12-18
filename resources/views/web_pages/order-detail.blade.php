@extends('layout.dashboard_master')
@section('page_title', 'Order-details')

@section('content')

    <style>
        /* timeline code */

        .timeline {
            position: relative;
            border-left: 2px solid #dee2e6;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
            cursor: pointer;
        }

        .timeline-icon {
            position: absolute;
            left: -1rem;
            top: 0;
            width: 1.8rem;
            height: 1.8rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            border: 2px solid #fff;
            background-color: #f8f9fa;
        }

        .timeline-item.active .timeline-icon {
            background-color: #198754;
            color: #fff;
        }

        .timeline-content {
            margin-left: 1.5rem;
        }


        .nav-link {
            color: var(--brand-light);
        }

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            background: var(--brand-light);
            color: #fff;
        }

        .status-step {
            position: relative;
            min-width: 80px;
        }

        .step-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .status-line {
            height: 2px;
            background-color: #dee2e6;
            margin: 0 6px;
            align-self: center;
        }

        .status-step.active .step-icon {
            background-color: var(--brand-light) !important;
            color: white;
        }

        .status-step.active small {
            color: var(--brand-light) !important;
        }

        .dropdown-item.active,
        .dropdown-item:active {
            background-color: var(--brand-light);
        }

        #mapContainer {
            height: 400px;
            width: 100%;
        }
    </style>

    @php

        // $statusConfig = [
        //     0 => ['text' => 'Pending', 'badge' => 'bg-warning text-dark', 'icon' => 'fa-clock'],
        //     1 => ['text' => 'Driver Assigned', 'badge' => 'bg-primary text-white', 'icon' => 'fa-user-check'],
        //     2 => ['text' => 'Arrived Pickup', 'badge' => 'bg-info text-dark', 'icon' => 'fa-location-dot'],
        //     3 => ['text' => 'Picked Up', 'badge' => 'bg-warning text-dark', 'icon' => 'fa-box'],
        //     4 => ['text' => 'In Transit', 'badge' => 'bg-secondary text-white', 'icon' => 'fa-truck'],
        //     5 => ['text' => 'Arrived Drop', 'badge' => 'bg-dark text-white', 'icon' => 'fa-location-arrow'],
        //     6 => ['text' => 'Delivered', 'badge' => 'bg-success text-white', 'icon' => 'fa-box-open'],
        //     7 => ['text' => 'Completed', 'badge' => 'bg-success text-white', 'icon' => 'fa-check-double'],
        //     8 => ['text' => 'Temperature Log', 'badge' => 'bg-warning text-dark', 'icon' => 'fa-temperature-half'],
        //     9 => ['text' => 'Scheduled', 'badge' => 'bg-secondary text-white', 'icon' => 'fa-calendar'],
        //     10 => ['text' => 'Cancelled', 'badge' => 'bg-danger text-white', 'icon' => 'fa-xmark'],
        // ];

        $statusConfig = [
            0 => [
                'text' => 'Pending',
                'badge' => 'bg-warning text-dark',
                'icon' => 'fa-clock',
            ],

            2 => [
                'text' => 'Assigned',
                'badge' => 'bg-primary text-white',
                'icon' => 'fa-user-check',
            ],

            11 => [
                'text' => 'Arrived Pickup',
                'badge' => 'bg-info text-dark',
                'icon' => 'fa-location-dot',
            ],

            4 => [
                'text' => 'Picked Up',
                'badge' => 'bg-warning text-dark',
                'icon' => 'fa-box',
            ],

            5 => [
                'text' => 'In Transit',
                'badge' => 'bg-secondary text-white',
                'icon' => 'fa-truck',
            ],

            12 => [
                'text' => 'Arrived Drop',
                'badge' => 'bg-dark text-white',
                'icon' => 'fa-location-arrow',
            ],

            6 => [
                'text' => 'Delivered',
                'badge' => 'bg-success text-white',
                'icon' => 'fa-box-open',
            ],

            8 => [
                'text' => 'Completed',
                'badge' => 'bg-success text-white',
                'icon' => 'fa-check-double',
            ],

            7 => [
                'text' => 'Cancelled',
                'badge' => 'bg-danger text-white',
                'icon' => 'fa-xmark',
            ],

            9 => [
                'text' => 'Scheduled',
                'badge' => 'bg-secondary text-white',
                'icon' => 'fa-calendar',
            ],
        ];

        $currentStatus = $order->status;

    @endphp


    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="container-fluid px-0">
            <div class="row">
                <div class="col-md-6">
                    <div class="">
                        <div class="card border-0 shadow-sm">

                            <!-- HEADER -->
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-0 fw-semibold">
                                        Order #{{ $order->order_number }}

                                        <span
                                            class="badge {{ $statusConfig[$currentStatus]['badge'] ?? 'bg-secondary' }} ms-2">
                                            {{ $statusConfig[$currentStatus]['text'] ?? 'Unknown' }}
                                        </span>
                                    </h5>
                                    <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
                                </div>
                            </div>

                            <!-- BODY -->
                            <div class="card-body">
                                <div class="d-flex gap-2 justify-content-between align-items-center">
                                    <ul class="nav nav-tabs mb-3" id="orderTabs">
                                        {{-- <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab"
                                                data-bs-target="#activity">Order activity</button></li> --}}
                                        {{-- <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab"
                                                data-bs-target="#info">Order information</button></li>
                                        <li class="nav-item">
                                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#track-log">
                                                Track Log
                                            </button>
                                        </li> --}}

                                        <li class="nav-item">
                                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#info">
                                                Order information
                                            </button>
                                        </li>

                                        <li class="nav-item">
                                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#track-log">
                                                Track Log
                                            </button>
                                        </li>

                                    </ul>

                                    <div class="btn-group">
                                        <i class="bi bi-three-dots-vertical" type="button" data-bs-toggle="dropdown"></i>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="#" id="downloadInvoiceBtn">
                                                    <i class="bi bi-download me-2"></i> Download Invoice
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="tab-content ps-3">


                                    <!-- INFO TAB -->
                                    {{-- <div class="tab-pane fade show " id="info">
                                        <p><strong>Pickup:</strong> <i
                                                class="fa-solid fa-location-dot text-primary me-1"></i>
                                            {{ $order->pickup_address }}</p>
                                        <p><strong>Drop:</strong> <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                            {{ $order->dropoff_address }}</p>
                                        @if (trim($order->delivery_note ?? '') !== '')
                                            <p>
                                                <strong>Delivery Note:</strong>
                                                {{ $order->delivery_note }}
                                            </p>
                                        @endif

                                        <p>
                                            <strong>Payment Method:</strong>
                                            @if ($order->order_type === 'cod')
                                                <span class="badge bg-warning text-dark">Cash on Delivery</span>
                                            @elseif($order->order_type === 'prepaid')
                                                <span class="badge bg-success">Prepaid</span>
                                            @else
                                                —
                                            @endif
                                        </p>

                                        <p>
                                            <strong>Amount:</strong>
                                            {{ config('currency.symbol') }} {{ number_format($order->total_amount, 2) }}
                                        </p>

                                        <p>
                                            <strong>Status:</strong>
                                            {{ $statusConfig[$currentStatus]['text'] ?? 'Unknown' }}
                                        </p>

                                    </div> --}}

                                    {{-- <div class="tab-pane fade show" id="info">

                                        <div class="row">

                                            <div class="col-md-6">

                                                <div class="card border-0 shadow-sm mb-3">
                                                    <div class="card-body">

                                                        <h6 class="fw-bold text-primary mb-3">
                                                            <i class="fa-solid fa-location-dot me-2"></i>
                                                            Pickup Details
                                                        </h6>

                                                        <p class="mb-2">
                                                            <strong>Facility:</strong><br>
                                                            {{ $order->pickupFacility->name ?? 'N/A' }}
                                                        </p>

                                                        <p class="mb-2">
                                                            <strong>Department:</strong><br>
                                                            {{ $order->pickup_department ?? 'N/A' }}
                                                        </p>

                                                        <p class="mb-2">
                                                            <strong>Address:</strong><br>
                                                            {{ $order->pickup_address }}
                                                        </p>

                                                        <p class="mb-2">
                                                            <strong>Contact Name:</strong><br>
                                                            {{ $order->contact_name ?? 'N/A' }}
                                                        </p>

                                                        <p class="mb-0">
                                                            <strong>Phone:</strong><br>
                                                            {{ $order->pickup_country_code ?? '' }}
                                                            {{ $order->pickup_phone ?? 'N/A' }}
                                                        </p>

                                                    </div>
                                                </div>

                                            </div>

                                            <div class="col-md-6">

                                                <div class="card border-0 shadow-sm mb-3">
                                                    <div class="card-body">

                                                        <h6 class="fw-bold text-danger mb-3">
                                                            <i class="fa-solid fa-map-pin me-2"></i>
                                                            Dropoff Details
                                                        </h6>

                                                        <p class="mb-2">
                                                            <strong>Facility:</strong><br>
                                                            {{ $order->dropoffFacility->name ?? 'N/A' }}
                                                        </p>

                                                        <p class="mb-2">
                                                            <strong>Department:</strong><br>
                                                            {{ $order->dropoff_department ?? 'N/A' }}
                                                        </p>

                                                        <p class="mb-2">
                                                            <strong>Address:</strong><br>
                                                            {{ $order->dropoff_address }}
                                                        </p>

                                                        <p class="mb-2">
                                                            <strong>Recipient:</strong><br>
                                                            {{ $order->recipient_name ?? 'N/A' }}
                                                        </p>

                                                        <p class="mb-0">
                                                            <strong>Phone:</strong><br>
                                                            {{ $order->dropoff_country_code ?? '' }}
                                                            {{ $order->dropoff_contact ?? 'N/A' }}
                                                        </p>

                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="card border-0 shadow-sm">
                                            <div class="card-body">

                                                <h6 class="fw-bold mb-3">
                                                    <i class="fa fa-box me-2"></i>
                                                    Order Details
                                                </h6>

                                                <div class="row">

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Payment Method</strong><br>

                                                        @if ($order->order_type === 'cod')
                                                            <span class="badge bg-warning text-dark">
                                                                Cash on Delivery
                                                            </span>
                                                        @elseif($order->order_type === 'prepaid')
                                                            <span class="badge bg-success">
                                                                Prepaid
                                                            </span>
                                                        @else
                                                            —
                                                        @endif
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Total Amount</strong><br>
                                                        {{ config('currency.symbol') }}
                                                        {{ number_format($order->total_amount, 2) }}
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Status</strong><br>
                                                        {{ $statusConfig[$currentStatus]['text'] ?? 'Unknown' }}
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Package Count</strong><br>
                                                        {{ $order->package_count ?? '0' }}
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Distance</strong><br>
                                                        {{ $order->distance ?? '0' }} KM
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Specimen Type</strong><br>
                                                        {{ $order->selected_item_type ?? 'N/A' }}
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Temperature</strong><br>
                                                        {{ $order->temperatureOption->temperature_name ?? 'N/A' }}
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Signature Required</strong><br>

                                                        @if ($order->signature_required)
                                                            <span class="badge bg-success">Yes</span>
                                                        @else
                                                            <span class="badge bg-secondary">No</span>
                                                        @endif
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <strong>Photo Required</strong><br>

                                                        @if ($order->photo_required)
                                                            <span class="badge bg-success">Yes</span>
                                                        @else
                                                            <span class="badge bg-secondary">No</span>
                                                        @endif
                                                    </div>

                                                </div>

                                                @if (trim($order->delivery_note ?? '') !== '')
                                                    <hr>

                                                    <p class="mb-0">
                                                        <strong>Delivery Note:</strong><br>
                                                        {{ $order->delivery_note }}
                                                    </p>
                                                @endif

                                            </div>
                                        </div>

                                    </div> --}}

                                    <div class="tab-pane fade show" id="info">

                                        <p>
                                            <strong>Pickup Facility:</strong>
                                            {{ $order->pickupFacility->name ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Pickup Department:</strong>
                                            {{ $order->pickup_department ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Pickup:</strong>
                                            <i class="fa-solid fa-location-dot text-primary me-1"></i>
                                            {{ $order->pickup_address }}
                                        </p>

                                        <p>
                                            <strong>Contact Name:</strong>
                                            {{ $order->contact_name ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Pickup Phone:</strong>
                                            {{ $order->pickup_country_code ?? '' }}
                                            {{ $order->pickup_phone ?? 'N/A' }}
                                        </p>

                                        <hr>

                                        <p>
                                            <strong>Dropoff Facility:</strong>
                                            {{ $order->dropoffFacility->name ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Dropoff Department:</strong>
                                            {{ $order->dropoff_department ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Drop:</strong>
                                            <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                            {{ $order->dropoff_address }}
                                        </p>

                                        <p>
                                            <strong>Recipient Name:</strong>
                                            {{ $order->recipient_name ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Dropoff Phone:</strong>
                                            {{ $order->dropoff_country_code ?? '' }}
                                            {{ $order->dropoff_contact ?? 'N/A' }}
                                        </p>

                                        <hr>

                                        @if (trim($order->delivery_note ?? '') !== '')
                                            <p>
                                                <strong>Delivery Note:</strong>
                                                {{ $order->delivery_note }}
                                            </p>
                                        @endif

                                        <p>
                                            <strong>Package Count:</strong>
                                            {{ $order->package_count ?? '0' }}
                                        </p>

                                        <p>
                                            <strong>Specimen Type:</strong>
                                            {{ $order->itemType->name ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Temperature:</strong>
                                            {{ $order->temperature->temperature_name ?? 'N/A' }}
                                        </p>

                                        <p>
                                            <strong>Payment Method:</strong>

                                            @if ($order->order_type === 'cod')
                                                <span class="badge bg-warning text-dark">
                                                    Cash on Delivery
                                                </span>
                                            @elseif($order->order_type === 'prepaid')
                                                <span class="badge bg-success">
                                                    Prepaid
                                                </span>
                                            @else
                                                —
                                            @endif
                                        </p>

                                        <p>
                                            <strong>Amount:</strong>
                                            {{ config('currency.symbol') }}
                                            {{ number_format($order->total_amount, 2) }}
                                        </p>

                                        <p>
                                            <strong>Status:</strong>
                                            {{ $statusConfig[$currentStatus]['text'] ?? 'Unknown' }}
                                        </p>

                                        <p>
                                            <strong>Signature Required:</strong>

                                            @if ($order->signature_required)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </p>

                                        <p>
                                            <strong>Photo Required:</strong>

                                            @if ($order->photo_required)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </p>

                                    </div>


                                    <div class="tab-pane fade" id="track-log">
                                        <div class="timeline mt-3">

                                            @php

                                                // $hasDriverAssigned = !empty($order->driver_id);
                                                // $pickedUpActivity = $order->activities
                                                //     ->where('status', 'Picked')
                                                //     ->last();
                                                // $inTransitActivity = $order->activities
                                                //     ->where('status', 'Transit')
                                                //     ->last();
                                                // $deliveredActivity = $order->activities
                                                //     ->where('status', 'Delivered')
                                                //     ->last();
                                                // $cancelActivity = $order->activities
                                                //     ->where('status', 'Cancelled')
                                                //     ->last();
                                                // $completedActivity = $order->activities
                                                //     ->where('status', 'Completed')
                                                //     ->last();

                                                $hasDriverAssigned = !empty($order->driver_id);

                                                // $pickedUpActivity = $order->activities->where('status', 3)->last();
                                                // $inTransitActivity = $order->activities->where('status', 4)->last();
                                                // $deliveredActivity = $order->activities->where('status', 6)->last();
                                                // $cancelActivity = $order->activities->where('status', 10)->last();
                                                // $completedActivity = $order->activities->where('status', 7)->last();
                                                $pickedUpActivity = $order->activities->where('status', 4)->last();
                                                $inTransitActivity = $order->activities->where('status', 5)->last();
                                                $deliveredActivity = $order->activities->where('status', 6)->last();
                                                $cancelActivity = $order->activities->where('status', 7)->last();
                                                $completedActivity = $order->activities->where('status', 8)->last();
                                            @endphp

                                            {{-- ORDER CREATED (ALWAYS TRUE) --}}
                                            <div class="timeline-item active">
                                                <div class="timeline-icon completed">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <strong>Order Created</strong>
                                                    <div class="small text-muted mt-1">
                                                        Order placed successfully
                                                    </div>
                                                    <div class="small text-muted">
                                                        <i class="fa fa-clock"></i>
                                                        {{ $order->created_at->format('d M Y, h:i A') }}
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- DRIVER ASSIGNED --}}
                                            {{-- <div class="timeline-item {{ $hasDriverAssigned ? 'active' : '' }}">
                                                <div
                                                    class="timeline-icon {{ $hasDriverAssigned ? 'completed' : 'pending' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <strong>Driver Assigned</strong>

                                                    @if ($hasDriverAssigned)
                                                        <div class="small text-muted mt-1">
                                                            Driver assigned to this order
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ \Carbon\Carbon::parse($order->driverRequest->responded_at)->format('d M Y, h:i A') }}
                                                        </div>
                                                    @else
                                                        <div class="small text-muted mt-1">
                                                            Waiting for driver assignment
                                                        </div>
                                                    @endif
                                                </div>
                                            </div> --}}

                                            <div class="timeline-item {{ $hasDriverAssigned ? 'active' : '' }}">
                                                <div
                                                    class="timeline-icon {{ $hasDriverAssigned ? 'completed' : 'pending' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>

                                                <div class="timeline-content">
                                                    <strong>Driver Assigned</strong>

                                                    @if ($hasDriverAssigned)
                                                        <div class="small text-muted mt-1">
                                                            Driver assigned successfully
                                                        </div>

                                                        <div class="small text-muted">
                                                            <i class="fa fa-user"></i>
                                                            {{ $order->driver->first_name ?? '' }}
                                                            {{ $order->driver->last_name ?? '' }}
                                                        </div>

                                                        {{-- <div class="small text-muted">
                                                            <i class="fa fa-phone"></i>
                                                            {{ $order->driver->primary_phone ?? 'N/A' }}
                                                        </div> --}}

                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ optional($order->updated_at)->format('d M Y, h:i A') }}
                                                        </div>
                                                    @else
                                                        <div class="small text-muted mt-1">
                                                            Waiting for driver assignment
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- PICKED UP --}}
                                            <div class="timeline-item {{ $pickedUpActivity ? 'active' : '' }}">
                                                <div
                                                    class="timeline-icon {{ $pickedUpActivity ? 'completed' : 'pending' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <strong>Picked Up</strong>

                                                    @if ($pickedUpActivity)
                                                        <div class="small text-muted mt-1">
                                                            Order picked up from pickup location
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ \Carbon\Carbon::parse($pickedUpActivity->activity_time)->format('d M Y, h:i A') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- IN TRANSIT --}}
                                            <div class="timeline-item {{ $inTransitActivity ? 'active' : '' }}">
                                                <div
                                                    class="timeline-icon {{ $inTransitActivity ? 'completed' : 'pending' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <strong>In Transit</strong>

                                                    @if ($inTransitActivity)
                                                        <div class="small text-muted mt-1">
                                                            Driver is on the way
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ \Carbon\Carbon::parse($inTransitActivity->activity_time)->format('d M Y, h:i A') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- DELIVERED --}}
                                            <div class="timeline-item {{ $deliveredActivity ? 'active' : '' }}">
                                                <div
                                                    class="timeline-icon {{ $deliveredActivity ? 'completed' : 'pending' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content">
                                                    <strong>Delivered</strong>

                                                    @if ($deliveredActivity)
                                                        <div class="small text-muted mt-1">
                                                            Order delivered successfully
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ \Carbon\Carbon::parse($deliveredActivity->activity_time)->format('d M Y, h:i A') }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            {{-- CANCELLED OR COMPLETED (NEVER BOTH) --}}
                                            @if ($cancelActivity)
                                                <div class="timeline-item active">
                                                    <div class="timeline-icon completed">
                                                        <i class="fa fa-check"></i>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <strong>Cancelled</strong>
                                                        <div class="small text-danger mt-1">
                                                            Order was cancelled
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ \Carbon\Carbon::parse($cancelActivity->activity_time)->format('d M Y, h:i A') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif ($completedActivity)
                                                <div class="timeline-item active">
                                                    <div class="timeline-icon completed">
                                                        <i class="fa fa-check"></i>
                                                    </div>
                                                    <div class="timeline-content">
                                                        <strong>Completed</strong>
                                                        <div class="small text-success mt-1">
                                                            Order completed successfully
                                                        </div>
                                                        <div class="small text-muted">
                                                            <i class="fa fa-clock"></i>
                                                            {{ \Carbon\Carbon::parse($completedActivity->activity_time)->format('d M Y, h:i A') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif

                                        </div>

                                        {{-- DRIVER INFO --}}
                                        @if ($order->driver)
                                            <div class="d-flex mt-3 p-2 align-items-center border rounded">
                                                {{-- <img src="https://i.pravatar.cc/50" class="rounded-circle me-2"
                                                    width="40" /> --}}
                                                <img src="{{ $order->driver && $order->driver->profile_picture
                                                    ? asset('storage/' . $order->driver->profile_picture)
                                                    : 'https://i.pravatar.cc/50' }}"
                                                    class="rounded-circle me-2" width="40" height="50" />
                                                <div class="flex-grow-1">
                                                    <small class="text-muted d-block">Driver</small>
                                                    <span class="fw-semibold">
                                                        {{ $order->driver->first_name }} {{ $order->driver->last_name }}
                                                    </span>
                                                </div>

                                                {{-- <a href="tel:{{ $order->driver->primary_phone }}"
                                                    class="btn btn-sm bg_primary text-white rounded-circle me-2">
                                                    <i class="fa fa-phone"></i>
                                                </a> --}}

                                                <a href="mailto:{{ $order->driver->email }}"
                                                    class="btn btn-sm btn-danger rounded-circle">
                                                    <i class="fa fa-envelope"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>





                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <!-- Map Container -->
                    <div id="mapContainer"></div>
                </div>
            </div>

        </div>

    </div>


    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    {{-- <script>
        const pickupAddress = @json($order->pickup_address);
        const dropoffAddress = @json($order->dropoff_address);
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y
                                                                                                                 &libraries=places&callback=initMap">
    </script>
    <script>
        let map, directionsService, directionsRenderer;
        let geocoder;

        function initMap() {
            map = new google.maps.Map(document.getElementById("mapContainer"), {
                zoom: 13,
                center: {
                    lat: 22.7196,
                    lng: 75.8577
                } // Indore default
            });

            geocoder = new google.maps.Geocoder();

            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                suppressMarkers: false
            });

            // Geocode pickup & drop
            geocodeAddresses(pickupAddress, dropoffAddress);
        }

        function geocodeAddresses(pickup, dropoff) {
            if (!pickup || !dropoff) {
                console.error("Pickup or Drop address missing");
                return;
            }

            geocoder.geocode({
                address: pickup
            }, (pickupResults, pickupStatus) => {
                if (pickupStatus !== "OK") {
                    console.error("Pickup geocode failed:", pickupStatus);
                    return;
                }

                const pickupLocation = pickupResults[0].geometry.location;

                geocoder.geocode({
                    address: dropoff
                }, (dropResults, dropStatus) => {
                    if (dropStatus !== "OK") {
                        console.error("Drop geocode failed:", dropStatus);
                        return;
                    }

                    const dropLocation = dropResults[0].geometry.location;

                    drawRoute(pickupLocation, dropLocation);
                });
            });
        }

        function drawRoute(origin, destination) {
            directionsService.route({
                    origin: origin,
                    destination: destination,
                    travelMode: google.maps.TravelMode.DRIVING
                },
                (response, status) => {
                    if (status === "OK") {
                        directionsRenderer.setDirections(response);
                    } else {
                        console.error("Route failed:", status);
                    }
                }
            );
        }

        window.initMap = initMap;
    </script> --}}

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>


<script>
    const pickupAddress = @json($order->pickup_address);
    const dropoffAddress = @json($order->dropoff_address);

    let map;

    // Initialize map
    map = L.map('mapContainer').setView([22.7196, 75.8577], 13);

    // OSM Tile Layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Function to get coordinates from address
    async function geocodeAddress(address) {
        try {
            const response = await fetch(
                `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}`
            );

            const data = await response.json();

            if (data.length > 0) {
                return {
                    lat: parseFloat(data[0].lat),
                    lng: parseFloat(data[0].lon)
                };
            } else {
                console.error("Address not found:", address);
                return null;
            }

        } catch (error) {
            console.error("Geocoding error:", error);
            return null;
        }
    }

    // Draw route line
    async function loadRoute() {

        if (!pickupAddress || !dropoffAddress) {
            console.error("Pickup or Drop address missing");
            return;
        }

        const pickup = await geocodeAddress(pickupAddress);
        const dropoff = await geocodeAddress(dropoffAddress);

        if (!pickup || !dropoff) {
            console.error("Unable to get coordinates");
            return;
        }

        // Pickup Marker
        L.marker([pickup.lat, pickup.lng])
            .addTo(map)
              .bindPopup(`
        <b>Pickup Address</b><br>
        ${pickupAddress}
    `)
            .openPopup();

        // Dropoff Marker
        L.marker([dropoff.lat, dropoff.lng])
            .addTo(map)
           .bindPopup(`
        <b>Dropoff Address</b><br>
        ${dropoffAddress}
    `);

        // Draw simple route line
        const routeLine = L.polyline([
            [pickup.lat, pickup.lng],
            [dropoff.lat, dropoff.lng]
        ], {
            color: 'blue',
            weight: 4
        }).addTo(map);

        // Fit map bounds
        map.fitBounds(routeLine.getBounds());
    }

    loadRoute();
</script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');

            if (tab) {
                const triggerEl = document.querySelector('[data-bs-target="#' + tab + '"]');
                if (triggerEl) {
                    new bootstrap.Tab(triggerEl).show();
                }
            }
        });
    </script>

@endsection



@section('jscontent')


@endsection
