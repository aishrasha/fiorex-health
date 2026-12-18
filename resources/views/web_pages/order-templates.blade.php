@extends('layout.dashboard_master')
@section('page_title', 'Active Orders')
@section('content')

    <style>
        #orderTemplatesTable thead th {
            background: #f0f3ff;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            padding: 14px;
            border-bottom: 2px solid #e4e4e4;
            white-space: nowrap;
        }

        #orderTemplatesTable tbody td {
            font-size: 14px;
            color: #444;
            padding: 12px 10px;
        }

        .download-btn {
            background: #0d6efd;
            color: #fff;
        }

        .view-btn {
            background: #6f42c1;
            color: #fff;
        }

        .download-btn:hover,
        .view-btn:hover {
            opacity: 0.8;
        }


        /* Datatable Fixes */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            padding: 6px 10px;
            border: 1px solid #ddd;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 6px !important;
            padding: 3px 10px !important;
            border: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--brand-dark) !important;
            color: white !important;
            border-radius: 6px !important;
        }

        .active>.page-link,
        .page-link.active {
            background: var(--brand-dark) !important;
            border: var(--brand-dark);
        }

        .timeline-modern {
            list-style: none;
            padding-left: 0;
            position: relative;
        }

        .timeline-modern li {
            position: relative;
            padding-left: 35px;
            margin-bottom: 25px;
            color: #999;
            font-size: 14px;
        }

        /* vertical line */
        .timeline-modern li::before {
            content: "";
            position: absolute;
            left: 10px;
            top: 0;
            width: 2px;
            height: 100%;
            background: #e0e0e0;
        }

        /* circle */
        .timeline-modern li::after {
            content: "";
            position: absolute;
            left: 4px;
            top: 4px;
            width: 14px;
            height: 14px;
            background: #ccc;
            border-radius: 50%;
        }

        /* ACTIVE STEP */
        .timeline-modern li.active {
            color: #000;
            font-weight: 600;
        }

        .timeline-modern li.active::after {
            background: #28a745;
        }

        /* CONNECTED LINE GREEN */
        .timeline-modern li.active::before {
            background: #28a745;
        }

        .timeline-modern li:last-child::before {
            display: none;
        }

        .timeline-title {
            display: block;
        }

        .timeline-time {
            display: block;
            color: #6c757d;
            font-size: 12px;
            font-weight: 400;
            margin-top: 3px;
        }

        .timeline-modern li.active .timeline-time {
            color: #495057;
        }

        #liveTrackingMap {
            height: 320px;
            width: 100%;
        }
    </style>


    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="row mb-2">

            <!-- SERVICE TYPE -->
            <div class="col-md-3">
                <select id="filterService" class="form-control">
                    <option value="">All Service</option>
                    <option value="STAT">STAT</option>
                    <option value="Scheduled">Scheduled</option>
                    <option value="Routed">Routed</option>
                </select>
            </div>

            <!-- STATUS -->
            {{-- <div class="col-md-3">
                <select id="filterStatus" class="form-control">
                    <option value="">All Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Assigned">Assigned</option>
                    <option value="In Transit">In Transit</option>
                </select>
            </div> --}}

            <div class="col-md-3">
                <select id="filterStatus" class="form-control">
                    <option value="">All Status</option>

                    {{-- <option value="1">Assigned</option>
                    <option value="2">Arrived Pickup</option>
                    <option value="3">Picked Up</option>
                    <option value="4">In Transit</option>
                    <option value="5">Arrived Drop</option> --}}

                    <option value="2">Assigned</option>
                    <option value="11">Arrived Pickup</option>
                    <option value="4">Picked Up</option>
                    <option value="5">In Transit</option>
                    <option value="12">Arrived Drop</option>
                    {{-- <option value="6">Delivered</option>
                    <option value="7">Cancelled</option>
                    <option value="8">Completed</option>
                    <option value="9">Scheduled</option> --}}

                </select>
            </div>

            <!-- FACILITY -->
            <div class="col-md-3">
                <select id="filterFacility" class="form-control">
                    <option value="">All Facility</option>
                    @foreach ($facilities as $f)
                        <option value="{{ $f->name }}">{{ $f->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- DATE -->
            <div class="col-md-3">
                <input type="date" id="filterDate" class="form-control">
            </div>

        </div>

        <div class="card border-1 rounded-3 p-4 shadow-sm">
            <div class="d-flex gap-2 justify-content-between align-items-center mb-3">

                <h5 class="fw-semibold mb-0 title">Active Order List</h5>
                {{-- <a href="{{ route('create-template') }}" class="btn btn-primary"> <i class="fa fa-add me-1"></i> Create
                    Template</a> --}}
            </div>

            <table id="orderTemplatesTable" class="table align-middle table-hover">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Pickup → Drop</th>
                        <th>Driver Assigned</th>
                        <th>Status</th>
                        <th>ETA</th>
                        <th>Temperature Status </th>
                        <th>Priority</th>
                        <th>Track Button</th>
                    </tr>
                </thead>


                <tbody>
                    @foreach ($orders as $order)
                        @php
                            $trackingSteps = [
                                ['code' => 0, 'step' => 'created', 'label' => 'Created'],
                                ['code' => 2, 'step' => 'assigned', 'label' => 'Assigned'],
                                ['code' => 11, 'step' => 'arrived_pickup', 'label' => 'Arrived Pickup'],
                                ['code' => 4, 'step' => 'picked_up', 'label' => 'Picked Up'],
                                ['code' => 5, 'step' => 'in_transit', 'label' => 'In Transit'],
                                ['code' => 12, 'step' => 'arrived_drop', 'label' => 'Arrived Drop'],
                                ['code' => 6, 'step' => 'delivered', 'label' => 'Delivered'],
                                ['code' => 8, 'step' => 'completed', 'label' => 'Completed'],
                            ];

                            $flowCodes = collect($trackingSteps)->pluck('code')->values()->all();
                            $currentIndex = array_search((int) $order->status, $flowCodes);
                            $currentIndex = $currentIndex === false ? 0 : $currentIndex;
                            $activitiesByStatus = $order->activities->keyBy(fn($activity) => (int) $activity->status);
                            $latestActivityWithLocation = $order->activities
                                ->filter(fn($activity) => !empty($activity->location))
                                ->last();
                            $latestActivityLocation = $latestActivityWithLocation
                                ? json_decode($latestActivityWithLocation->location, true)
                                : [];

                            $trackingLat =
                                $order->driver_location->latitude ??
                                ($latestActivityLocation['lat'] ?? null) ??
                                $order->pickup_lat ??
                                ($order->pickupFacility->latitude ?? null) ??
                                22.9734;
                            $trackingLng =
                                $order->driver_location->longitude ??
                                ($latestActivityLocation['lng'] ?? null) ??
                                $order->pickup_lng ??
                                ($order->pickupFacility->longitude ?? null) ??
                                78.6569;

                            $timeline = collect($trackingSteps)
                                ->map(function ($step, $index) use ($order, $activitiesByStatus, $currentIndex) {
                                    $activity = $step['code'] === 0 ? null : $activitiesByStatus->get($step['code']);
                                    $dateTime = $step['code'] === 0
                                        ? optional($order->created_at)->format('d M Y, h:i A')
                                        : optional($activity?->activity_time)->format('d M Y, h:i A');

                                    return [
                                        'step' => $step['step'],
                                        'label' => $step['label'],
                                        'date_time' => $dateTime ?: 'Not yet updated',
                                        'active' => $index <= $currentIndex,
                                    ];
                                })
                                ->values();
                        @endphp
                        <tr>
                            <td>#{{ $order->order_number }}</td>

                            <td>
                                <b>{{ $order->pickupFacility->name ?? 'N/A' }}</b><br>
                                <small class="text-muted">{{ $order->pickup_address }}</small>

                                <div class="my-1 text-center">→</div>

                                <b>{{ $order->dropoffFacility->name ?? 'N/A' }}</b><br>
                                <small class="text-muted">{{ $order->dropoff_address }}</small>
                            </td>

                            <td>{{ $order->driver->first_name ?? 'Not Assigned' }}</td>

                            <td data-order="{{ $order->status }}">

                                <span class="d-none">
                                    {{ $order->status }}
                                </span>

                                @php

                                    $statusLabels = [
                                        0 => 'Pending',
                                        2 => 'Assigned',
                                        11 => 'Arrived Pickup',
                                        4 => 'Picked Up',
                                        5 => 'In Transit',
                                        12 => 'Arrived Drop',
                                        6 => 'Delivered',
                                        7 => 'Cancelled',
                                        8 => 'Completed',
                                        9 => 'Scheduled',
                                    ];

                                    $statusClasses = [
                                        0 => 'bg-warning',
                                        2 => 'bg-info',
                                        11 => 'bg-primary',
                                        4 => 'bg-primary',
                                        5 => 'bg-dark',
                                        12 => 'bg-info',
                                        6 => 'bg-success',
                                        7 => 'bg-danger',
                                        8 => 'bg-success',
                                        9 => 'bg-secondary',
                                    ];

                                @endphp

                                <span class="badge {{ $statusClasses[$order->status] ?? 'bg-secondary' }}">

                                    {{ $statusLabels[$order->status] ?? 'Unknown' }}

                                </span>

                            </td>

                            <td>{{ $order->eta ?? '---' }}</td>


                            <td>

                                @if ($order->temperature)
                                    @if ($order->temperature_required)
                                        <span class="badge bg-warning">
                                            {{ $order->temperature->temperature_name }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            {{ $order->temperature->temperature_name }}
                                        </span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">
                                        Normal
                                    </span>
                                @endif

                            </td>


                            <td>

                                @php
                                    $serviceName = $order->service->name ?? 'Normal';
                                @endphp

                                @if ($serviceName == 'STAT')
                                    <span class="badge rounded-pill bg-danger px-3 py-2">
                                        <i class="fa fa-bolt me-1"></i> {{ $serviceName }}
                                    </span>
                                @elseif($serviceName == 'Scheduled')
                                    <span class="badge rounded-pill bg-primary px-3 py-2">
                                        <i class="fa fa-calendar me-1"></i> {{ $serviceName }}
                                    </span>
                                @elseif($serviceName == 'Routed')
                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        <i class="fa fa-route me-1"></i> {{ $serviceName }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary px-3 py-2">
                                        <i class="fa fa-box me-1"></i> {{ $serviceName }}
                                    </span>
                                @endif

                            </td>

                            <td>
                                {{-- <a href="{{ route('order-detail', $order->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fa fa-map-marker-alt"></i> Track
                                </a> --}}
                                <button class="btn btn-sm btn-primary track-btn" data-id="{{ $order->id }}"
                                    data-driver="{{ $order->driver->first_name ?? 'Not Assigned' }}"
                                    data-eta="{{ $order->eta }}" data-status="{{ $order->status }}"
                                    data-lat="{{ $trackingLat }}" data-lng="{{ $trackingLng }}"
                                    data-location-label="Order #{{ $order->order_number }}"
                                    data-timeline='@json($timeline)'>

                                    <i class="fa fa-map-marker-alt"></i> Track
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- TRACK ORDER MODAL -->
            <div class="modal fade" id="trackOrderModal" tabindex="-1">
                <div class="modal-dialog modal-xl modal-dialog-centered">
                    <div class="modal-content">

                        <!-- HEADER -->
                        <div class="modal-header">
                            <h5 class="modal-title">Order Tracking</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <!-- BODY -->
                        <div class="modal-body p-4">

                            <div class="row g-4">

                                <!-- LEFT -->
                                <div class="col-md-7">

                                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                                        <div class="p-3 border-bottom fw-semibold">
                                            📍 Live Tracking
                                        </div>

                                        <div id="liveTrackingMap"></div>
                                    </div>

                                    <div class="card border-0 shadow-sm rounded-4 mt-3 p-3">
                                        <div class="d-flex justify-content-between">

                                            <div>
                                                <div class="fw-semibold">Driver</div>
                                                <div id="modalDriver">--</div>
                                            </div>

                                            <div class="text-end">
                                                <div class="fw-semibold">ETA</div>
                                                <div id="modalEta">--</div>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                                <!-- RIGHT -->
                                <div class="col-md-5">

                                    <div class="card border-0 shadow-sm rounded-4 p-4">

                                        <h6 class="fw-semibold mb-4">Order Timeline</h6>

                                        <ul class="timeline-modern" id="modalTimeline"></ul>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        $(document).ready(() => {
            $('#orderTemplatesTable').DataTable();
        });
    </script>
    <!-- tooltip -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>

    <script>
        $(document).ready(function() {

            let table = $('#orderTemplatesTable').DataTable();

            // Service filter
            $('#filterService').on('change', function() {
                table.column(6).search(this.value).draw();
            });

            // Status filter
            // $('#filterStatus').on('change', function() {
            //     table.column(3).search(this.value).draw();
            // });

            $('#filterStatus').on('change', function() {

                let status = $(this).val();

                console.log("Selected Status:", status);

                if (status == '') {

                    console.log("Reset Filter");

                    table.column(3).search('').draw();

                } else {

                    console.log("Searching:", status);

                    table.column(3).search(status).draw();

                }

                // DEBUG ROW DATA
                table.rows().every(function() {

                    let data = this.data();

                    console.log("Row Column 3:", data[3]);

                });

            });

            // Facility filter
            $('#filterFacility').on('change', function() {
                table.column(1).search(this.value).draw();
            });

            // Date filter (custom)
            $('#filterDate').on('change', function() {
                let selectedDate = this.value;

                $.fn.dataTable.ext.search.push(function(settings, data) {
                    let rowDate = data[0]; // adjust if needed
                    return rowDate.includes(selectedDate);
                });

                table.draw();
            });

        });
    </script>

    {{-- <script>
        $(document).on('click', '.track-btn', function() {

            let driver = $(this).data('driver');
            let eta = $(this).data('eta');
            let status = $(this).data('status');
            let lat = $(this).data('lat');
            let lng = $(this).data('lng');
            let timeline = $(this).data('timeline') || [];
            let locationLabel = $(this).data('location-label');

            // Set Driver & ETA
            $('#modalDriver').text(driver ?? '--');
            $('#modalEta').text(eta ?? '--');

            renderTimeline(timeline);
            renderOpenStreetMap(lat, lng, locationLabel);

            // Reset timeline
            $('#modalTimeline li').removeClass('active');

            // ✅ STEP FLOW (must match HTML data-step)
            let flow = [
                'created',
                'assigned',
                'arrived_pickup',
                'picked_up',
                'in_transit',
                'arrived_drop',
                'delivered',
                'temperature_logged'
            ];

            // ✅ STATUS → STEP INDEX MAPPING (FIXED)
            let statusMap = {
                'Pending': 0,
                'Searching Driver': 0,
                'Driver Assigned': 1,
                'Assigned': 1,
                'In Progress': 2,
                'Picked': 3,
                'Transit': 4,
                'In Transit': 4,
                'Delivered': 6,
                'Completed': 7
            };

            let index = statusMap[status] ?? 0;

            // Activate steps
            for (let i = 0; i <= index; i++) {
                $('#modalTimeline li[data-step="' + flow[i] + '"]').addClass('active');
            }

            // Extra safety for completed
            if (status === 'Completed') {
                $('#modalTimeline li').addClass('active');
            }

            // Open modal
            new bootstrap.Modal(document.getElementById('trackOrderModal')).show();
        });
    </script> --}}

    <script>
        let liveTrackingMap = null;
        let liveTrackingMarker = null;

        function renderTimeline(timeline) {
            const timelineItems = timeline.map((item) => `
                <li data-step="${item.step}" class="${item.active ? 'active' : ''}">
                    <span class="timeline-title">${item.label}</span>
                    <span class="timeline-time">${item.date_time}</span>
                </li>
            `).join('');

            $('#modalTimeline').html(timelineItems);
        }

        function renderOpenStreetMap(lat, lng, label) {
            const fallbackLat = 22.9734;
            const fallbackLng = 78.6569;
            const markerLat = Number(lat) || fallbackLat;
            const markerLng = Number(lng) || fallbackLng;

            if (!window.L) {
                $('#liveTrackingMap').html(
                    `<div class="p-3 text-muted">Map could not load. Latest location: ${markerLat}, ${markerLng}</div>`
                );
                return;
            }

            if (!liveTrackingMap) {
                liveTrackingMap = L.map('liveTrackingMap');

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(liveTrackingMap);
            }

            liveTrackingMap.setView([markerLat, markerLng], 15);

            if (liveTrackingMarker) {
                liveTrackingMarker.setLatLng([markerLat, markerLng]);
            } else {
                liveTrackingMarker = L.marker([markerLat, markerLng]).addTo(liveTrackingMap);
            }

            liveTrackingMarker.bindPopup(label || 'Current Location').openPopup();

            setTimeout(() => {
                liveTrackingMap.invalidateSize();
            }, 250);
        }

        $(document).on('click', '.track-btn', function() {

            let driver = $(this).data('driver');
            let eta = $(this).data('eta');
            let status = $(this).data('status');
            let lat = $(this).data('lat');
            let lng = $(this).data('lng');
            let timeline = $(this).data('timeline') || [];
            let locationLabel = $(this).data('location-label');

            // Set Driver & ETA
            $('#modalDriver').text(driver ?? '--');
            $('#modalEta').text(eta ?? '--');

            renderTimeline(timeline);
            renderOpenStreetMap(lat, lng, locationLabel);

            // Reset timeline
            $('#modalTimeline li').removeClass('active');

            // STEP FLOW
            let flow = [
                'created',
                'assigned',
                'arrived_pickup',
                'picked_up',
                'in_transit',
                'arrived_drop',
                'delivered',
                'completed'
            ];

            // STATUS → STEP INDEX
            let statusMap = {

                0: 0, // Pending / Created

                2: 1, // Assigned

                11: 2, // Arrived Pickup

                4: 3, // Picked Up

                5: 4, // In Transit

                12: 5, // Arrived Drop

                6: 6, // Delivered

                8: 7 // Completed
            };

            let index = statusMap[status] ?? 0;

            // Activate timeline
            for (let i = 0; i <= index; i++) {

                $('#modalTimeline li[data-step="' + flow[i] + '"]')
                    .addClass('active');
            }

            // Completed = all active
            if (status == 8) {
                $('#modalTimeline li').addClass('active');
            }

            // Open modal
            new bootstrap.Modal(
                document.getElementById('trackOrderModal')
            ).show();

        });
    </script>

@endsection



@section('jscontent')


@endsection
