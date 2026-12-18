@extends('layout.dashboard_master')
@section('page_title', 'All Vehicles')
@section('content')

    <style>
        .vehicle-modal .modal-content {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(13, 110, 253, .15);
        }

        .vehicle-modal .modal-header {
            background: linear-gradient(135deg, #0d6efd, #3d8bfd);
            padding: 18px 24px;
            border: none;
        }

        .vehicle-modal .modal-title {
            color: #fff;
            font-size: 20px;
            font-weight: 700;
        }

        .vehicle-modal .btn-close {
            filter: brightness(0) invert(1);
            opacity: 1;
        }

        .vehicle-image {
            width: 100%;
            max-width: 240px;
            height: 190px;
            object-fit: cover;
            border-radius: 18px;
            border: 4px solid #eaf2ff;
            box-shadow: 0 6px 20px rgba(13, 110, 253, .12);
        }

        .vehicle-info-card {
            background: #fff;
            border: 1px solid #edf2ff;
            border-radius: 16px;
            padding: 14px;
            transition: .2s;
            height: 100%;
        }

        .vehicle-info-card:hover {
            border-color: #0d6efd40;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(13, 110, 253, .08);
        }

        .vehicle-info-card small {
            color: #6c757d;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .vehicle-info-card div {
            color: #111827;
            font-size: 15px;
            font-weight: 600;
            margin-top: 4px;
        }

        .driver-box {
            border: 1px solid #edf2ff;
            border-radius: 18px;
            padding: 16px;
            background: #f8fbff;
        }

        .driver-box img {
            width: 52px;
            height: 52px;
            object-fit: cover;
            border: 3px solid #dbe9ff;
        }

        .notes-box {
            background: #f8fbff;
            border: 1px solid #edf2ff;
            border-radius: 18px;
            padding: 16px;
        }

        .vehicle-status {
            border-radius: 30px;
            font-size: 13px;
            padding: 8px 18px;
            font-weight: 600;
            background: #0d6efd;
        }

        .vehicle-name {
            color: #0f172a;
            font-size: 24px;
            font-weight: 700;
        }

        .vehicle-number {
            color: #0d6efd;
            font-weight: 600;
            font-size: 14px;
        }
    </style>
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
                    <h5 class="mb-3 fw-semibold title">Vehicles</h5>
                    @can('add-vehicles')
                        <a href="{{ route('add-vehicle') }}" class="btn btn-primary text-uppercase text-nowrap">
                            <i class="fa fa-plus"></i> Add Vehicle
                        </a>
                    @endcan
                </div>

                <table id="vehicleTable" class="table card_table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Vehicle No</th>
                            <th>Driver</th>
                            <th>Type</th>
                            <th>Manufacturer</th>
                            <th>Model</th>
                            <th>Status</th>
                            <th>Picture</th>
                            @can('manage-vehicle-actions')
                                <th class="text-center">Actions</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->vehicle_number }}</td>

                                <td>
                                    {{ $vehicle->assignedDriver?->first_name
                                        ? $vehicle->assignedDriver->first_name . ' ' . $vehicle->assignedDriver->last_name
                                        : 'Not Assigned' }}
                                </td>


                                <td>{{ $vehicle->vehicle_type ?? 'N/A' }}</td>
                                <td>{{ $vehicle->manufacturer ?? 'N/A' }}</td>
                                <td>{{ $vehicle->vehicle_model ?? 'N/A' }}</td>

                                <td>
                                    <span class="badge {{ $vehicle->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                        {{ ucfirst($vehicle->status) }}
                                    </span>
                                </td>

                                {{-- <td>
                                    @if ($vehicle->vehicle_picture)
                                        <img src="{{ asset('storage/' . $vehicle->vehicle_picture) }}" width="45"
                                            height="35" class="rounded" style="object-fit:cover;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td> --}}

                                <td>
                                    <img src="{{ $vehicle->vehicle_picture ? asset('storage/' . $vehicle->vehicle_picture) : 'https://cdn-icons-png.flaticon.com/512/854/854894.png' }}"
                                        width="45" height="35" class="rounded" style="object-fit:cover;"
                                        onerror="this.src='https://cdn-icons-png.flaticon.com/512/744/744465.png'">
                                </td>

                                @can('manage-vehicle-actions')
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">

                                            <!-- VIEW -->
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#viewVehicleModal" onclick="viewVehicle({{ $vehicle->id }})">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>

                                            <!-- EDIT -->
                                            <a href="{{ route('vehicles.edit', $vehicle->id) }}"
                                                class="btn btn-sm btn-outline-warning">
                                                <i class="fa-solid fa-pen"></i>
                                            </a>

                                            <!-- DELETE -->
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#confirmDeleteModal"
                                                onclick="setDeleteId({{ $vehicle->id }})">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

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


    <!-- --------------------- VIEW MODAL --------------------- -->
    {{-- <div class="modal fade" id="viewVehicleModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-semibold"><i class="fa-solid fa-truck-front me-2"></i>
                        {{ __('Vehicle Details') }}</h5>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6"><b>{{ __('Vehicle Number') }}:</b>
                            <div id="v_number"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Vehicle Name') }}:</b>
                            <div id="v_name"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Type') }}:</b>
                            <div id="v_type"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Manufacturer') }}:</b>
                            <div id="v_make"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Model') }}:</b>
                            <div id="v_model"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Year') }}:</b>
                            <div id="v_year"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Mileage') }}:</b>
                            <div id="v_km"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Status') }}:</b>
                            <div id="v_status"></div>
                        </div>
                        <div class="col-md-6"><b>{{ __('Assigned Driver') }}:</b>
                            <div id="v_driver"></div>
                        </div>
                        <div class="col-12"><b>{{ __('Notes') }}:</b>
                            <div id="v_notes"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="modal fade vehicle-modal" id="viewVehicleModal" tabindex="-1">

        <div class="modal-dialog modal-lg modal-dialog-centered">

            <div class="modal-content">

                <!-- HEADER -->
                <div class="modal-header">

                    <h5 class="modal-title">
                        <i class="fa-solid fa-truck-front me-2"></i>
                        Vehicle Details
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                </div>

                <!-- BODY -->
                <div class="modal-body p-4">

                    <div class="row g-4">

                        <!-- LEFT -->
                        <div class="col-md-4 text-center">

                            <img id="v_image" src="https://cdn-icons-png.flaticon.com/512/741/741407.png"
                                class="vehicle-image">

                            <div class="mt-3">

                                {{-- <span id="v_status" class="badge vehicle-status bg-success">
                                </span> --}}

                            </div>

                        </div>

                        <!-- RIGHT -->
                        <div class="col-md-8">

                            <!-- TITLE -->
                            <div class="mb-4">

                                <h3 class="vehicle-name mb-1" id="v_name"></h3>

                                <div class="vehicle-number" id="v_number"></div>

                                <span id="v_status" class="badge vehicle-status bg-success">
                                </span>

                            </div>

                            <!-- INFO GRID -->
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="vehicle-info-card">
                                        <small>Vehicle Type</small>
                                        <div id="v_type"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="vehicle-info-card">
                                        <small>Manufacturer</small>
                                        <div id="v_make"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="vehicle-info-card">
                                        <small>Model</small>
                                        <div id="v_model"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="vehicle-info-card">
                                        <small>Year</small>
                                        <div id="v_year"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="vehicle-info-card">
                                        <small>Mileage</small>
                                        <div>
                                            <span id="v_km"></span> km
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="vehicle-info-card">
                                        <small>Vehicle Color</small>
                                        <div id="v_color"></div>
                                    </div>
                                </div>

                            </div>

                            <!-- DRIVER -->
                            {{-- <div class="driver-box mt-4">

                                <small class="text-muted d-block mb-3">
                                    Assigned Driver
                                </small>

                                <div class="d-flex align-items-center">

                                    <img id="v_driver_image" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                        class="rounded-circle me-3">

                                    <div>

                                        <div id="v_driver" class="fw-semibold text-dark">
                                        </div>

                                        <small class="text-muted">
                                            Active Driver
                                        </small>

                                    </div>

                                </div>

                            </div> --}}
                            <div class="driver-box mt-4">

                                <small class="text-muted d-block mb-3">
                                    Assigned Driver
                                </small>

                                <div class="d-flex align-items-center">

                                    <img id="v_driver_image" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                                        class="rounded-circle me-3">

                                    <div>

                                        <div id="v_driver" class="fw-semibold text-dark"></div>

                                        <small id="v_driver_status" class="text-muted"></small>

                                    </div>

                                </div>

                            </div>

                            <!-- NOTES -->
                            <div class="notes-box mt-4">

                                <small class="text-muted d-block mb-2">
                                    Notes
                                </small>

                                <div id="v_notes" class="notes-content">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- --------------------- DELETE MODAL --------------------- -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>{{ __('Delete Confirmation') }}</h5>
                </div>
                <div class="modal-body">{{ __('Are you sure you want to delete this vehicle?') }}</div>
                <div class="modal-footer">
                    <form id="deleteForm" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">{{ __('Delete') }}</button>
                    </form>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    {{-- <script>
        let vehicleData = @json($vehicles);

        function viewVehicle(id) {
            let v = vehicleData.find(item => item.id == id);
            if (!v) return;

            document.getElementById("v_number").innerText = v.vehicle_number ?? "N/A";
            document.getElementById("v_name").innerText = v.vehicle_name ?? "N/A";
            document.getElementById("v_type").innerText = v.vehicle_type ?? "N/A";
            document.getElementById("v_make").innerText = v.manufacturer ?? "N/A";
            document.getElementById("v_model").innerText = v.vehicle_model ?? "N/A";
            document.getElementById("v_year").innerText = v.year ?? "N/A";
            document.getElementById("v_km").innerText = v.current_km ?
                v.current_km + " km" :
                "N/A";
            document.getElementById("v_status").innerText = v.status ?? "N/A";
            document.getElementById("v_notes").innerText = v.notes ?? "N/A";

            document.getElementById("v_driver").innerText =
                v.assigned_driver ?
                `${v.assigned_driver.first_name} ${v.assigned_driver.last_name}` :
                "Not Assigned";
        }

        function setDeleteId(id) {
            document.getElementById('deleteForm').action =
                "{{ route('vehicles.delete', ':id') }}".replace(':id', id);
        }

        $(document).ready(function() {
            $('#vehicleTable').DataTable({
                order: [], // 🔥 Important – disable default sorting
                lengthChange: false, // hide "Show entries"
                dom: '<"d-flex justify-content-start"f>rtip' // float search box to right


            });
        });
    </script> --}}
    <script>
        let vehicleData = @json($vehicles);

        function viewVehicle(id) {

            let v =
                vehicleData.find(item => item.id == id);

            if (!v) return;

            $('#v_number').text(
                v.vehicle_number || 'N/A'
            );

            $('#v_name').text(
                v.vehicle_name || 'N/A'
            );

            $('#v_type').text(
                v.vehicle_type || 'N/A'
            );

            $('#v_make').text(
                v.manufacturer || 'N/A'
            );

            $('#v_model').text(
                v.vehicle_model || 'N/A'
            );

            $('#v_year').text(
                v.year || 'N/A'
            );

            $('#v_km').text(
                v.current_km || '0'
            );

            $('#v_color').text(
                v.vehicle_color || 'N/A'
            );

            $('#v_notes').text(
                v.notes || 'No notes available'
            );

            $('#v_status')
                .text(v.status || 'inactive')
                .removeClass(
                    'bg-success bg-danger bg-secondary'
                )
                .addClass(

                    v.status === 'active' ?
                    'bg-success' :
                    'bg-danger'
                );


            let vehicleImage =

                v.vehicle_picture

                ?
                `/storage/${v.vehicle_picture}`

                :
                'https://cdn-icons-png.flaticon.com/512/741/741407.png';

            $('#v_image').attr(
                'src',
                vehicleImage
            );

            // if (v.assigned_driver) {

            //     $('#v_driver').text(

            //         `${v.assigned_driver.first_name ?? ''}

        //      ${v.assigned_driver.last_name ?? ''}`
            //     );

            //     let driverImage =

            //         v.assigned_driver.profile_picture

            //         ?
            //         `/storage/${v.assigned_driver.profile_picture}`

            //         :
            //         'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

            //     $('#v_driver_image').attr(
            //         'src',
            //         driverImage
            //     );

            // } else {

            //     $('#v_driver').text(
            //         'Not Assigned'
            //     );

            //     $('#v_driver_image').attr(
            //         'src',
            //         'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'
            //     );
            // }

            if (v.assigned_driver) {

                $('#v_driver').text(
                    `${v.assigned_driver.first_name ?? ''} 
                     ${v.assigned_driver.last_name ?? ''}`
                );

                let driverImage = v.assigned_driver.profile_picture ?
                    `/storage/${v.assigned_driver.profile_picture}` :
                    'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

                $('#v_driver_image').attr('src', driverImage);

                // Driver Status
                if (
                    v.assigned_driver.status?.toLowerCase() === 'available' &&
                    v.assigned_driver.available_status == 1
                ) {

                    $('#v_driver_status')
                        .text('Active Driver')
                        .removeClass('text-danger')
                        .addClass('text-success');

                } else {

                    $('#v_driver_status')
                        .text('Inactive Driver')
                        .removeClass('text-success')
                        .addClass('text-danger');
                }

            } else {

                $('#v_driver').text('No Driver Assigned');

                $('#v_driver_status').text('');

                $('#v_driver_image').attr(
                    'src',
                    'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'
                );
            }


            $('#viewVehicleModal').modal('show');
        }

        function setDeleteId(id) {

            document.getElementById('deleteForm').action =

                "{{ route('vehicles.delete', ':id') }}"
                .replace(':id', id);
        }

        $(document).ready(function() {

            $('#vehicleTable').DataTable({

                order: [],

                lengthChange: false,

                responsive: true,

                autoWidth: false,

                pageLength: 10,

                language: {

                    search: "",

                    searchPlaceholder: "Search vehicles..."
                },

                dom: '<"d-flex justify-content-between align-items-center mb-3"f>rtip'
            });

        });
    </script>

@endsection
