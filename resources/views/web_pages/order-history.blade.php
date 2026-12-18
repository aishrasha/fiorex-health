@extends('layout.dashboard_master')
@section('page_title', 'Orders History')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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

        .timeline li {
            list-style: none;
            margin-bottom: 12px;
            padding-left: 20px;
            position: relative;
        }

        .timeline li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 5px;
            width: 10px;
            height: 10px;
            background: #ccc;
            border-radius: 50%;
        }

        .timeline li.active::before {
            background: green;
        }

        .timeline li.active {
            font-weight: bold;
        }
    </style>


    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="row mb-3">

            <!-- DATE RANGE -->
            <div class="col-md-3">
                <input type="text" id="dateRange" class="form-control" placeholder="Select Date Range">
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

            <div class="col-md-3">
                <select id="filterStatus" class="form-control">
                    <option value="">All Status</option>

                    {{-- <option value="0">Pending</option>
                    <option value="9">Scheduled</option>
                    <option value="1">Assigned</option>
                    <option value="2">Arrived Pickup</option>
                    <option value="3">Picked Up</option>
                    <option value="4">In Transit</option>
                    <option value="5">Arrived Drop</option>
                    <option value="6">Delivered</option>
                    <option value="7">Completed</option>
                    <option value="8">Temperature Log</option>
                    <option value="10">Cancelled</option> --}}

                    <option value="0">Pending</option>
                    <option value="2">Assigned</option>
                    <option value="11">Arrived Pickup</option>
                    <option value="4">Picked Up</option>
                    <option value="5">In Transit</option>
                    <option value="12">Arrived Drop</option>
                    <option value="6">Delivered</option>
                    {{-- <option value="7">Cancelled</option> --}}
                    <option value="8">Completed</option>
                    <option value="9">Scheduled</option>
                </select>
            </div>

            <!-- TEMP COMPLIANCE -->
            {{-- <div class="col-md-3">
                <select id="filterTemp" class="form-control">
                    <option value="">Temp Compliance</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div> --}}

            <div class="col-md-3">
                <select id="filterTemp" class="form-control">

                    <option value="">All Temp Compliance</option>

                    <option value="Normal">Normal</option>

                    @foreach ($temperatures as $temp)
                        <option value="{{ $temp->temperature_name }}">
                            {{ $temp->temperature_name }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

        <div class="card border-1 rounded-3 p-4 shadow-sm">
            <div class="d-flex gap-2 justify-content-between align-items-center mb-3">

                <h5 class="fw-semibold mb-0 title">Orders History List</h5>

            </div>

            <!-- <div class="table-responsive"> -->
            <table id="orderTemplatesTable" class="table align-middle table-hover">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Pickup</th>
                        <th>Drop</th>
                        <th>Delivered Time</th>
                        <th>Recipient</th>
                        <th>Status</th>
                        <th>SLA Met</th>
                        <th>Temp Compliance</th>
                        <th>POD</th>
                    </tr>
                </thead>


                <tbody>
                    @foreach ($orders as $order)
                        <tr>

                            <td>#{{ $order->order_number }}</td>

                            <td> <b>{{ $order->pickupFacility->name ?? 'N/A' }}</b><br>
                                <small class="text-muted">{{ $order->pickup_address }}</small>
                            </td>

                            <td> <b>{{ $order->dropoffFacility->name ?? 'N/A' }}</b><br>
                                <small class="text-muted">{{ $order->dropoff_address }}</small>
                            </td>

                            <!-- Delivered Time -->
                            <td>
                                {{ $order->delivered_at ?? '---' }}
                            </td>

                            <!-- Recipient -->
                            <td>
                                {{ $order->recipient_name ?? '---' }}
                            </td>


                            {{-- <td data-order="{{ $order->status }}">

                                <span class="d-none raw-status">{{ $order->status }}</span>

                                @if ($order->status == 0)
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($order->status == 9)
                                    <span class="badge bg-secondary">Scheduled</span>
                                @elseif($order->status == 1)
                                    <span class="badge bg-info text-dark">Driver Assigned</span>
                                @elseif($order->status == 2)
                                    <span class="badge bg-primary">Arrived Pickup</span>
                                @elseif($order->status == 3)
                                    <span class="badge bg-primary">Picked Up</span>
                                @elseif($order->status == 4)
                                    <span class="badge bg-dark">In Transit</span>
                                @elseif($order->status == 5)
                                    <span class="badge bg-dark">Arrived Drop</span>
                                @elseif($order->status == 6)
                                    <span class="badge bg-success">Delivered</span>
                                @elseif($order->status == 7)
                                    <span class="badge bg-success">Completed</span>
                                @elseif($order->status == 8)
                                    <span class="badge bg-warning text-dark">Temperature Log</span>
                                @elseif($order->status == 10)
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary">Unknown</span>
                                @endif

                            </td> --}}

                            <td data-order="{{ $order->status }}">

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
                                        0 => 'bg-warning text-dark',
                                        2 => 'bg-info text-dark',
                                        11 => 'bg-primary',
                                        4 => 'bg-primary',
                                        5 => 'bg-dark',
                                        12 => 'bg-secondary',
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


                            <td>
                                @php
                                    $serviceBadges = [
                                        1 => ['Emergency', 'danger'], // STAT / urgent
                                        2 => ['Scheduled', 'primary'],
                                        3 => ['Routed', 'info'],
                                    ];

                                    $service = $serviceBadges[$order->service_id] ?? ['Standard', 'secondary'];
                                @endphp

                                <span class="badge bg-{{ $service[1] }}">
                                    {{ $service[0] }}
                                </span>
                            </td>

                            <!-- Temp Compliance -->
                            {{-- <td>
                                @if ($order->temp_compliance)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-danger">No</span>
                                @endif
                            </td> --}}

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

                            <!-- POD -->
                            {{-- <td>
                                <a href="{{ route('order-detail', ['id' => $order->id, 'tab' => 'track-log']) }}"
                                            class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="View Order">
                                            <i class="fa-solid fa-eye"></i>
                                </a>
                                @if ($order->status == 8)

                                <button class="btn btn-sm btn-success pod-btn" data-id="{{ $order->id }}"
                                    data-signature="{{ $order->signature_image ? asset('storage/' . str_replace('storage/app/public/', '', $order->signature_image)) : '' }}"
                                    data-photo="{{ $order->recipient_image ? asset('storage/' . str_replace('storage/app/public/', '', $order->recipient_image)) : '' }}"
                                    data-temp="{{ $order->delivery_temperature }}" data-lat="{{ $order->gps_lat }}"
                                    data-lng="{{ $order->gps_lng }}"
                                    data-driver="{{ $order->driver->first_name ?? 'N/A' }}">

                                    View
                                </button>
                                @endif
                            </td> --}}

                            <td>

                                <div class="d-flex align-items-center gap-2">

                                    <!-- View Order -->
                                    <a href="{{ route('order-detail', ['id' => $order->id, 'tab' => 'track-log']) }}"
                                        class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="View Order">

                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    <!-- POD Button -->
                                    @if ($order->status == 8)
                                        <button type="button" class="btn btn-sm btn-success pod-btn"
                                            data-id="{{ $order->id }}"
                                            data-signature="{{ $order->signature_image
                                                ? asset('storage/' . str_replace('storage/app/public/', '', $order->signature_image))
                                                : '' }}"
                                            data-photo="{{ $order->recipient_image
                                                ? asset('storage/' . str_replace('storage/app/public/', '', $order->recipient_image))
                                                : '' }}"
                                            data-temp="{{ $order->delivery_temperature }}"
                                            data-lat="{{ $order->gps_lat }}" data-lng="{{ $order->gps_lng }}"
                                            data-driver-lat="{{ $order->driver_latitude }}"
                                            data-driver-lng="{{ $order->driver_longitude }}"
                                            data-driver="{{ $order->driver->first_name ?? 'N/A' }}" title="View POD">

                                            POD

                                        </button>
                                    @endif

                                </div>

                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>
            <!-- </div> -->
        </div>
    </div>

    <!-- ================= CHANGE START (POD MODAL ADDED) ================= -->
    <div class="modal fade" id="podModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content p-3">

                <h5 class="mb-3">Proof of Delivery</h5>

                <div class="row">

                    <!-- LEFT -->
                    <div class="col-md-6">
                        <p><b>Driver:</b> <span id="podDriver"></span></p>
                        <p><b>Temperature:</b> <span id="podTemp"></span> °C</p>
                        <!-- MAP -->
                        <div id="podMap" style="height:250px; width:100%; border-radius:10px;">
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-md-6">
                        <p><b>Signature:</b></p>

                        <img id="podSignature" class="img-fluid rounded mb-2 d-none"
                            style="max-height:100px; width:100px; object-fit:contain;">

                        <p id="noSignatureText" class="text-muted">
                            No Image
                        </p>


                        <p><b>Delivery Photo:</b></p>

                        <img id="podPhoto" class="img-fluid rounded d-none"
                            style="max-height:100px; width:100px; object-fit:contain;">

                        <p id="noPhotoText" class="text-muted">
                            No Image
                        </p>
                    </div>

                </div>

                <!-- DOWNLOAD -->
                <a id="downloadPdf" class="btn btn-primary mt-3">Download Full PDF</a>

            </div>
        </div>
    </div>
    <!-- ================= CHANGE END ================= -->

    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>


    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>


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
            $('#filterTemp').on('change', function() {
                table.column(7).search(this.value).draw();
            });

            // Status filter
            // $('#filterStatus').on('change', function() {
            //     table.column(5).search(this.value).draw();
            // });

            $('#filterStatus').on('change', function() {

                let statusText = $('#filterStatus option:selected').text();

                if (this.value == '') {
                    table.column(5).search('').draw();
                } else {
                    table.column(5).search(statusText).draw();
                }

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

    <script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $(function() {

            $('#dateRange').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });

            $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(
                    picker.startDate.format('YYYY-MM-DD') + ' to ' +
                    picker.endDate.format('YYYY-MM-DD')
                );
            });

            $('#dateRange').on('cancel.daterangepicker', function() {
                $(this).val('');
            });

        });
    </script>

    <script>
        $(document).on('click', '.pod-btn', function() {

            let signature = $(this).data('signature');
            let photo = $(this).data('photo');
            let temp = $(this).data('temp');
            let lat = $(this).data('lat');
            let lng = $(this).data('lng');
            let driverLat = parseFloat($(this).data('driver-lat'));
            let driverLng = parseFloat($(this).data('driver-lng'));
            let driver = $(this).data('driver');
            let id = $(this).data('id');

            // ===============================
            // DRIVER / TEMP / GPS
            // ===============================
            $('#podDriver').text(driver ?? '--');

            $('#podTemp').text(temp ?? '--');

            $('#podGps').text(
                (lat ?? '--') + ',' + (lng ?? '--')
            );

            if (signature && signature !== 'null') {

                $('#podSignature')
                    .attr('src', signature)
                    .removeClass('d-none');

                $('#noSignatureText').addClass('d-none');

            } else {

                $('#podSignature').addClass('d-none');

                $('#noSignatureText').removeClass('d-none');
            }


            if (photo && photo !== 'null') {

                $('#podPhoto')
                    .attr('src', photo)
                    .removeClass('d-none');

                $('#noPhotoText').addClass('d-none');

            } else {

                $('#podPhoto').addClass('d-none');

                $('#noPhotoText').removeClass('d-none');
            }

            $('#podMap').html('');

           setTimeout(() => {

    // CHECK DRIVER LOCATION EXISTS
    if (!isNaN(driverLat) && !isNaN(driverLng)) {

        let map = L.map('podMap').setView(
            [driverLat, driverLng],
            15
        );

        // OSM TILE
        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);

        // DRIVER MARKER ONLY
        L.marker([driverLat, driverLng])
            .addTo(map)
            .bindPopup(`
                <b>${driver}</b><br>
            `)
            .openPopup();

    } else {

        $('#podMap').html(`
            <div class="text-center p-5">
                Driver location not available
            </div>
        `);
    }

}, 300);


            // ===============================
            // DOWNLOAD PDF
            // ===============================
            $('#downloadPdf').attr(
                'href',
                "{{ url('/pod/download') }}/" + id
            );

            // ===============================
            // OPEN MODAL
            // ===============================
            new bootstrap.Modal(
                document.getElementById('podModal')
            ).show();
        });
    </script>

@endsection



@section('jscontent')


@endsection
