@extends('layout.dashboard_master')
@section('page_title', 'All Drivers')
@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            <strong>{{ __('Please fix the following errors:') }}</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="sub-content px-2 mt-4 py-4 px-md-4">

        <div class="container-fluid px-0">

            <div class="table_card p-4 rounded shadow-sm">
                <div class="d-flex justify-content-between gap-2 mb-3">
                    <h5 class="mb-3 fw-semibold title">Drivers</h5>
                    @can('add-drivers')
                    <a href="{{ route('add-driver') }}" class="btn btn-primary text-uppercase text-nowrap">
                        <i class="fa fa-add"></i> Add Driver</a>
                    @endcan
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">

                    <!-- LEFT SIDE (FILTER BUTTONS) -->
                    <div class="d-flex gap-2">
                        {{-- <button id="showAll" class="btn btn-sm btn-secondary active">{{ __('All') }}</button>
                        <button id="showFlagged" class="btn btn-sm btn-danger">🚩 {{ __('Flagged') }}</button> --}}
                        <input type="text" id="driverSearch" class="form-control ms-auto border border-secondary"
                            placeholder="{{ __('Search Driver ...') }}" style="width: 250px;">
                    </div>


                </div>
                <div class="table-responsive">
                    <table id="driverTable" class="table card_table align-middle table-hover">
                        <thead class="">
                            <tr>
                                <th>Driver ID</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact Number</th>
                                <th>Vehicle Type</th>
                                {{-- <th>threshold</th> --}}
                                <th>Status</th>

                                {{-- <th>Current Location</th> --}}
                                @can('manage-driver-actions')
                                <th class="text-center">Actions</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dummy Data Row 1 -->
                            @foreach ($drivers as $index => $driver)
                                @php
                                    $collected = $driver->cod_collected ?? 0;
                                    $limit = $driver->cod_limit ?? 0;
                                    $isFlagged = $limit > 0 && $collected >= $limit;
                                @endphp
                                <tr data-flag="{{ $isFlagged ? '1' : '0' }}" class="{{ $isFlagged ? 'table-danger' : '' }}">
                                    <td>{{ $driver->driver_code ?? 'N/A' }}</td>
                                    <td>
                                        {{-- <img class="driver_avatar rounded-pill"
                                            src="{{ $driver->profile_picture && file_exists(public_path('storage/' . $driver->profile_picture)) ? asset('storage/' . $driver->profile_picture) : asset('web/default.jpg') }}"
                                            width="50" height="50" /> --}}
                                        <img class="driver_avatar rounded-pill"
                                            src="{{ $driver->profile_picture
                                                ? asset('storage/' . $driver->profile_picture)
                                                : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' }}"
                                            onerror="this.onerror=null;this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png';"
                                            width="50" height="50" />

                                    </td>
                                    <td>{{ $driver->first_name }} {{ $driver->last_name }}</td>
                                    <td>{{ $driver->email }}</td>
                                    <td>{{ $driver->country_code }} {{ $driver->primary_phone }}</td>
                                    <td>{{ $driver->vehicle?->vehicle_number ?? 'Not Assigned' }}</td>

                                    {{-- <td>
                                        @if ($isFlagged)
                                            <span class="badge bg-danger">
                                                <i class="fa-solid fa-flag"></i>
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fa-solid fa-flag"></i>
                                            </span>
                                        @endif

                                        <div class="small text-muted">
                                            {{ config('currency.symbol') }}&nbsp;{{ $collected }} /
                                            {{ config('currency.symbol') }}&nbsp;{{ $limit }}
                                        </div>
                                    </td> --}}


                                    <td>
                                        @if ($driver->status === 'Activation Required')
                                            <span class="badge bg-warning px-3 py-2 rounded-pill">
                                                {{ __('Activation Required') }}
                                            </span>
                                        @elseif ($driver->status === 'Available')
                                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                                {{ __('Active') }}
                                            </span>
                                        @elseif ($driver->status === 'Unavailable')
                                            <span class="badge bg-danger px-3 py-2 rounded-pill">
                                                {{ __('Inactive') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                                {{ $driver->status }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- <td>{{ $driver->current_location ?? 'N/A' }}</td> --}}
                                    @can('manage-driver-actions')
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1 align-items-center">

                                            <a href="{{ route('driver-details', $driver->id) }}"
                                                class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip"
                                                title="View Details">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <a href="{{ route('edit-driver', $driver->id) }}"
                                                class="btn btn-sm btn-outline-warning"><i class="fa-solid fa-pen"></i></a>

                                            <form action="{{ route('drivers.delete', $driver->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this driver?')"
                                                style="display:inline-block">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">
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
                </div>
            </div>
        </div>

    </div>
    <!-- modal code Start -->
    <!-- Modal for Viewing Driver Details -->
    <div class="modal fade" id="viewDriverModal" tabindex="-1" aria-labelledby="viewDriverModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewDriverModalLabel">Driver Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="driverProfileImg" src="" alt="Driver Profile">
                    </div>
                    <p><strong>Name:</strong> <span id="driverName"></span></p>
                    <p><strong>Email:</strong> <span id="driverEmail"></span></p>
                    <p><strong>Contact:</strong> <span id="driverContact"></span></p>
                    <p><strong>Vehicle Type:</strong> <span id="driverVehicle"></span></p>
                    <p><strong>Status:</strong> <span id="driverStatus"></span></p>
                    <p><strong>Location:</strong> <span id="driverLocation"></span></p>
                    <p><strong>License Number:</strong> DL-123456789 (Dummy)</p>
                    <p><strong>Joining Date:</strong> 2023-05-15 (Dummy)</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete driver modal -->

    <!-- CONFIRMATION MODAL -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">Are you sure you want to delete this item?</p>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="assignOrderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Assign/Edit Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="assignOrderForm" action="{{ route('orders.assign') }}" method="POST">
                        @csrf


                        <input type="hidden" id="driver_id" name="driver_id">

                        <div class="mb-3">
                            <label class="form-label">Driver</label>
                            <input type="text" class="form-control" id="first_name" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Select Order</label>
                            <select class="form-select select2 w-100" name="order_id" id="orderSelect" required>
                                <option value="">Select Order</option>
                                @foreach ($orders as $order)
                                    <option value="{{ $order->id }}"
                                        {{ isset($driver) && $order->driver_id == $driver->id ? 'selected' : '' }}>
                                        {{ $order->order_number ?? 'Order #' . $order->id }}
                                        ({{ $order->status ?? 'Pending' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="assignmentNotes" rows="3"></textarea>
                        </div>


                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="assignOrderBtn">Assign Order</button>
                </div>

                </form>

            </div>
        </div>
    </div>


    </div>

    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {

            // ✅ INIT TABLE
            let table = $('#driverTable').DataTable({
                responsive: true,
                autoWidth: false,
                lengthChange: false,
                dom: 'rtip' // remove default search
            });

            // ✅ CUSTOM SEARCH INPUT
            $('#driverSearch').on('keyup', function() {
                table.search(this.value).draw();
            });

            // ✅ FLAG FILTER
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {

                let showFlagged = $('#showFlagged').hasClass('active');
                if (!showFlagged) return true;

                let row = table.row(dataIndex).node();
                let flag = $(row).attr('data-flag');

                return flag === '1';
            });

            // ✅ BUTTON EVENTS
            $('#showFlagged').click(function() {
                $(this).addClass('active');
                $('#showAll').removeClass('active');
                table.draw();
            });

            $('#showAll').click(function() {
                $(this).addClass('active');
                $('#showFlagged').removeClass('active');
                table.draw();
            });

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

        document.getElementById("confirmDeleteBtn").addEventListener("click", function() {
            // Your delete action here
            console.log("Item deleted!");

            // Close modal after delete
            const modal = bootstrap.Modal.getInstance(document.getElementById("confirmDeleteModal"));
            modal.hide();
        });
    </script>


    <script>
        function setDriver(id, name) {
            document.getElementById("driver_id").value = id;
            document.getElementById("first_name").value = name;
        }
    </script>

@endsection



@section('jscontent')


@endsection
