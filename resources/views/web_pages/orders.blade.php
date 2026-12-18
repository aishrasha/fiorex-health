@extends('layout.dashboard_master')
@section('page_title', 'Order')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

@section('content')
    <style>
        /* Card */
        .order-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e6e6e6;
        }

        /* Table Header */
        #pastOrdersTable thead th {
            background: #f0f3ff;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            padding: 14px;
            border-bottom: 2px solid #e4e4e4;
            white-space: nowrap;
        }

        /* Table Body */
        #pastOrdersTable tbody td {
            font-size: 14px;
            color: #444;
            padding: 12px 10px;
        }

        /* Pickup/Drop Colors */
        .pickup {
            color: #2f70ff;
            font-weight: 500;
        }

        .drop {
            color: #ff4d4d;
            font-weight: 500;
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert">
            </button>

        </div>
    @endif
    <div class="sub-content px-2 mt-4 py-4 px-md-4">

        <div class="container-fluid px-0">

            <div class="order-card p-4 rounded shadow-sm">
                <h5 class="mb-3 fw-semibold title">My Orders</h5>

                <!-- <div class="table-responsive custom-scrollbar"> -->
                <table id="pastOrdersTable" class="table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Pickup</th>
                            <th>Drop</th>
                            <th>Parcel</th>
                            {{-- <th>Delivery Date & Time</th> --}}
                            <th>Order Type</th>
                            <th>Status</th>
                            <th>Amount</th>
                            @can('manage-order-actions')
                            <th class="text-center">Actions</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>#{{ $order->order_number }}</td>
                                <td>{{ $order->user->first_name ?? 'N/A' }}</td>
                                <td class="pickup">{{ $order->pickup_address }}</td>
                                <td class="drop">{{ $order->dropoff_address }}</td>
                                <td>{{ $order->package_count }} Package(s)</td>
                                <td>{{ $order->order_type }}</td>
                                {{-- <td>{{ $order->delivery_datetime ?? 'N/A' }}</td> --}}

                                {{-- <td>

                                    @php
                                        $statusClass = match ($order->status) {
                                            0 => 'bg-warning text-dark', // Pending
                                            1 => 'bg-primary', // Assigned
                                            2 => 'bg-info text-dark', // Arrived Pickup
                                            3 => 'bg-warning text-dark', // Picked Up
                                            4 => 'bg-secondary', // In Transit
                                            5 => 'bg-dark', // Arrived Drop
                                            6 => 'bg-success', // Delivered
                                            7 => 'bg-success', // Completed
                                            8 => 'bg-warning text-dark', // Temperature Log
                                            9 => 'bg-secondary', // Scheduled
                                            10 => 'bg-danger', // Cancelled
                                            default => 'bg-secondary',
                                        };

                                        $statusText = match ($order->status) {
                                            0 => 'Pending',
                                            1 => 'Driver Assigned',
                                            2 => 'Arrived Pickup',
                                            3 => 'Picked Up',
                                            4 => 'In Transit',
                                            5 => 'Arrived Drop',
                                            6 => 'Delivered',
                                            7 => 'Completed',
                                            8 => 'Temperature Log',
                                            9 => 'Scheduled',
                                            10 => 'Cancelled',
                                            default => 'Unknown',
                                        };
                                    @endphp

                                    <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill">
                                        {{ $statusText }}
                                    </span>

                                </td> --}}

                                <td>

                                    @php

                                        $statusClass = match ($order->status) {
                                            0 => 'bg-warning text-dark', // Pending
                                            2 => 'bg-primary', // Assigned
                                            11 => 'bg-info text-dark', // Arrived Pickup
                                            4 => 'bg-warning text-dark', // Picked Up
                                            5 => 'bg-secondary', // In Transit
                                            12 => 'bg-dark', // Arrived Drop
                                            6 => 'bg-success', // Delivered
                                            7 => 'bg-danger', // Cancelled
                                            8 => 'bg-success', // Completed
                                            9 => 'bg-secondary', // Scheduled

                                            default => 'bg-secondary',
                                        };

                                        $statusText = match ($order->status) {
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

                                            default => 'Unknown',
                                        };

                                    @endphp

                                    <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill">
                                        {{ $statusText }}
                                    </span>

                                </td>
                                <td>{{ config('currency.symbol') }}{{ $order->total_amount }}</td>

                                @can('manage-order-actions')

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('order-detail', ['id' => $order->id, 'tab' => 'track-log']) }}"
                                            class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="View Order">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>


                                        @if (Auth::user()->role === 'admin')
                                            {{-- CASE 1: Driver NOT assigned --}}
                                            @if (!$order->driver_id && $order->status !== 'Driver Assigned')
                                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#assignOrderModal" {{-- onclick="setOrder('{{ $order->id }}', '{{ $order->order_number }}'),'{{ $order->order_type }}'"> --}}
                                                    onclick="setOrder('{{ $order->id }}', '{{ $order->order_number }}', '{{ strtolower(trim($order->order_type)) }}')">
                                                    <i class="bi bi-person-plus"></i>

                                                </button>

                                                {{-- CASE 2: Driver already assigned --}}
                                            @else
                                                <button class="btn btn-outline-success btn-sm" disabled
                                                    style="pointer-events: none;">

                                                    <i class="bi bi-truck"></i>

                                                </button>
                                            @endif
                                        @endif




                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this order?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endcan

                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <!-- </div> -->
            </div>

        </div>

    </div>


    <!-- ASSIGN DRIVER MODAL -->
    <div class="modal fade" id="assignOrderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Assign Driver to Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="assignOrderForm" method="POST">
                        @csrf

                        <input type="hidden" id="modalOrderId" name="order_id">

                        <div class="mb-3">
                            <label class="form-label">Order</label>
                            <input type="text" class="form-control" id="modalOrderName" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Driver</label>

                            {{-- <select class="form-select select2" name="driver_id" id="driverSelect" required>
                                <option value="">Choose Driver</option>

                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}" data-order-type='@json($driver->order_type)'>

                                        {{ $driver->first_name }} {{ $driver->last_name }}
                                        ({{ ucfirst($driver->status) }})
                                        -
                                        {{ implode(', ', $driver->order_type ?? []) }}

                                    </option>
                                @endforeach
                            </select> --}}
                            <select class="form-select select2" name="driver_id" id="driverSelect" required>
                                <option value="">Choose Driver</option>
                            </select>

                        </div>

                        {{-- <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3"></textarea>
                        </div> --}}

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Driver</button>
                </div>

                </form>

            </div>
        </div>
    </div>





    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <!-- Initialize DataTable -->

    <script>
        $(document).ready(function() {
            $('#pastOrdersTable').DataTable();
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
        // function setOrder(orderId, orderNumber, orderType) {

        //     document.getElementById("modalOrderId").value = orderId;
        //     document.getElementById("modalOrderName").value = orderNumber;

        //     let url =
        //         "{{ route('drivers.assign', ':orderNumber') }}"
        //         .replace(':orderNumber', orderNumber);

        //     document.getElementById("assignOrderForm").action = url;

        //     let driverSelect = document.getElementById("driverSelect");
        //     let options = driverSelect.querySelectorAll("option");

        //     orderType = orderType.toLowerCase().trim();

        //     options.forEach(option => {

        //         if (option.value === "") {
        //             option.hidden = false;
        //             return;
        //         }

        //         let driverTypes = JSON.parse(option.dataset.orderType || "[]");

        //         driverTypes = driverTypes.map(type =>
        //             type.toLowerCase().trim()
        //         );

        //         option.hidden = !driverTypes.includes(orderType);
        //     });

        //     driverSelect.value = "";
        // }

        let allDrivers = @json($drivers);

        function setOrder(orderId, orderNumber, orderType) {

            document.getElementById("modalOrderId").value = orderId;
            document.getElementById("modalOrderName").value = orderNumber;

            let url =
                "{{ route('drivers.assign', ':orderNumber') }}"
                .replace(':orderNumber', orderNumber);

            document.getElementById("assignOrderForm").action = url;

            let driverSelect = document.getElementById("driverSelect");

            // RESET
            driverSelect.innerHTML =
                `<option value="">Choose Driver</option>`;

            orderType = orderType.toLowerCase().trim();

            allDrivers.forEach(driver => {

                let driverTypes = driver.order_type || [];

                driverTypes = driverTypes.map(type =>
                    type.toLowerCase().trim()
                );

                // MATCH ORDER TYPE
                if (driverTypes.includes(orderType)) {

                    let option = document.createElement("option");

                    option.value = driver.id;

                    option.text =
                        `${driver.first_name} ${driver.last_name} (${driver.status}) - ${driverTypes.join(', ')}`;

                    driverSelect.appendChild(option);
                }
            });
        }
    </script>

@endsection



@section('jscontent')


@endsection
