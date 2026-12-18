{{-- @extends('layout.dashboard_master')
@section('page_title', 'Driver Details')

@section('content')

    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="container-fluid px-0">
            <div class="card p-4 rounded shadow-sm">

                <h5 class="mb-3 fw-semibold title">Driver Details</h5>

                <div class="d-flex align-items-center mb-4">
                    <img src="{{ $driver->profile_picture ? asset('storage/' . $driver->profile_picture) : asset('web/default.jpg') }}"
                        class="rounded-2 driver-photo me-3" width="90" height="90" alt="Driver Photo">

                    <div>
                        <h3 class="m-0">{{ $driver->first_name }} {{ $driver->last_name }}</h3>
                        <small class="text-muted">Driver ID: {{ $driver->driver_code }}</small>
                    </div>
                </div>

                <h5 class="mb-3">Driver Information</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><span class="label">Phone:</span> {{ $driver->country_code }}{{ $driver->primary_phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><span class="label">Email:</span> {{ $driver->email }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><span class="label">License Number:</span> {{ $driver->license_number ?? 'N/A' }}</p>
                    </div>
                </div>


                <h5 class="mb-3">Vehicle Information</h5>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p>
                            <span class="label">Vehicle Type:</span>
                            {{ $driver->assignedVehicle?->vehicle_type ?? 'Not Assigned' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p>
                            <span class="label">Vehicle Model:</span>
                            {{ $driver->assignedVehicle?->vehicle_model ?? 'N/A' }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p>
                            <span class="label">Plate Number:</span>
                            {{ $driver->assignedVehicle?->vehicle_number ?? 'N/A' }}
                        </p>
                    </div>
                </div>




                <h5 class="mb-3">Status</h5>

                <p>
                    <span class="label">{{ __('Current Status') }}:</span>

                    @if ($driver->status === 'Available')
                        <span class="badge bg-success px-3 py-2 rounded-pill">
                            {{ __('Active') }}
                        </span>
                    @elseif ($driver->status === 'Unavailable')
                        <span class="badge bg-danger px-3 py-2 rounded-pill">
                            {{ __('Inactive') }}
                        </span>
                    @elseif ($driver->status === 'Driver Assigned')
                        <span class="badge bg-info px-3 py-2 rounded-pill">
                            {{ __('On Trip') }}
                        </span>
                    @elseif ($driver->status === 'Activation Required')
                        <span class="badge bg-warning px-3 py-2 rounded-pill">
                            {{ __('Activation Required') }}
                        </span>
                    @endif
                </p>



                <div class="d-flex gap-2">

                    @php
                        $isActive = $driver->status === 'Available';
                        $statusRoute = $isActive
                            ? route('drivers.inactive', $driver->id)
                            : route('drivers.active', $driver->id);
                    @endphp

                    <form method="POST" action="{{ $statusRoute }}"
                        id="status-form-{{ $driver->id }}" class="d-inline">

                        @csrf

                        <button type="button"
                            class="btn mt-3 {{ $isActive ? 'btn-outline-danger' : 'btn-outline-success' }}"
                            onclick="confirmStatusChange({{ $driver->id }}, '{{ $driver->status }}')">

                            {{ $isActive ? 'Deactivated ' : 'Activated' }}
                        </button>

                        <small class="d-block text-muted mt-2">
                            {{ $isActive
                                ? 'Note: Click to deactivate driver. Driver will become offline and unavailable for new orders.'
                                : 'Note: Click to activate driver. Driver will become online and available for new orders.' }}
                        </small>
                    </form>


                </div>

            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmStatusChange(driverId, status) {

            const isActive = status === 'Available';

            Swal.fire({
                title: isActive ? 'Mark driver as Deactivated?' : 'Mark driver as Activated?',
                text: isActive ?
                    'Driver will stop receiving orders.' : 'Driver will start receiving orders.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: isActive ? '#d33' : '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: isActive ? 'Yes, Deactivated' : 'Yes, Activated'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`status-form-${driverId}`).submit();
                }
            });
        }
    </script>

@endsection

@section('jscontent')
@endsection --}}


@extends('layout.dashboard_master')
@section('page_title', 'Driver Details')

@section('content')

<style>

    .detail-card{
        border:1px solid #ececec;
        border-radius:16px;
        padding:22px;
        height:100%;
        background:#fff;
        transition:.3s;
    }

    .detail-card:hover{
        transform:translateY(-3px);
        box-shadow:0 5px 20px rgba(0,0,0,0.06);
    }

    .detail-label{
        color:#8c8c8c;
        font-size:13px;
        margin-bottom:3px;
    }

    .detail-value{
        font-weight:600;
        font-size:15px;
        color:#222;
        word-break:break-word;
    }

    .profile-img{
        width:110px;
        height:110px;
        object-fit:cover;
        border-radius:50%;
        border:4px solid #fff;
        box-shadow:0 4px 15px rgba(0,0,0,0.12);
    }

    .section-title{
        font-size:18px;
        font-weight:700;
        margin-bottom:20px;
    }

    .status-badge{
        padding:8px 16px;
        border-radius:30px;
        font-size:13px;
        font-weight:600;
    }

</style>

<div class="sub-content px-2 mt-4 py-4 px-md-4">

    <div class="container-fluid px-0">

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

            <!-- HEADER -->
            <div class="card-header bg_primary text-white py-3 px-4 d-flex justify-content-between align-items-center flex-wrap">

                <div class="d-flex align-items-center">
                    <i class="fa-solid fa-id-card fs-3 me-2"></i>
                    <h4 class="mb-0">Driver Details</h4>
                </div>

                <a href="javascript:void(0);"
                    onclick="window.history.back();"
                    class="btn btn-light btn-sm">

                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Back
                </a>

            </div>

            <!-- BODY -->
            <div class="card-body p-4">

                <!-- PROFILE -->
                <div class="row align-items-center mb-5">

                    <div class="col-lg-8">

                        <div class="d-flex flex-column flex-md-row align-items-md-center">

                            <img src="{{ $driver->profile_picture && file_exists(public_path('storage/' . $driver->profile_picture))
                                ? asset('storage/' . $driver->profile_picture)
                                : asset('web/default.jpg') }}"
                                onerror="this.src='{{ asset('web/default.jpg') }}'"
                                class="profile-img me-md-4 mb-3 mb-md-0">

                            <div>

                                <h2 class="fw-bold mb-1">
                                    {{ $driver->first_name }}
                                    {{ $driver->last_name }}
                                </h2>

                                <div class="text-muted mb-2">
                                    Driver ID :
                                    {{ $driver->driver_code }}
                                </div>

                                <!-- STATUS -->
                                @if ($driver->status === 'Available')

                                    <span class="badge bg-success status-badge">
                                        Active
                                    </span>

                                @elseif($driver->status === 'Unavailable')

                                    <span class="badge bg-danger status-badge">
                                        Inactive
                                    </span>

                                @elseif($driver->status === 'Driver Assigned')

                                    <span class="badge bg-info status-badge">
                                        On Trip
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark status-badge">
                                        Activation Required
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                        @php
                            $isActive = $driver->status === 'Available';

                            $statusRoute = $isActive
                                ? route('drivers.inactive', $driver->id)
                                : route('drivers.active', $driver->id);
                        @endphp

                        <form method="POST"
                            action="{{ $statusRoute }}"
                            id="status-form-{{ $driver->id }}">

                            @csrf

                            <button type="button"
                                class="btn {{ $isActive ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                onclick="confirmStatusChange({{ $driver->id }}, '{{ $driver->status }}')">

                                <i class="fa-solid {{ $isActive ? 'fa-user-slash' : 'fa-user-check' }} me-1"></i>

                                {{ $isActive ? 'Inactivate Driver' : 'Activate Driver' }}

                            </button>

                        </form>

                    </div>

                </div>

                <!-- DETAILS -->
                <div class="row g-4">

                    <!-- GENERAL -->
                    <div class="col-md-6">

                        <div class="detail-card">

                            <h5 class="section-title">
                                General Information
                            </h5>

                            <div class="mb-3">
                                <div class="detail-label">Phone</div>
                                <div class="detail-value">
                                    {{ $driver->country_code }}
                                    {{ $driver->primary_phone }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">Email</div>
                                <div class="detail-value">
                                    {{ $driver->email }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">Address</div>
                                <div class="detail-value">
                                    {{ $driver->address_line1 ?? 'N/A' }}
                                </div>
                            </div>

                            {{-- <div class="mb-3">
                                <div class="detail-label">Country</div>
                                <div class="detail-value">
                                    {{ $driver->country?->name ?? 'N/A' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">State</div>
                                <div class="detail-value">
                                    {{ $driver->state?->name ?? 'N/A' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">City</div>
                                <div class="detail-value">
                                    {{ $driver->city?->name ?? 'N/A' }}
                                </div>
                            </div> --}}

                        </div>

                    </div>

                    <!-- LICENSE -->
                    <div class="col-md-6">

                        <div class="detail-card">

                            <h5 class="section-title">
                                License Information
                            </h5>

                            <div class="mb-3">
                                <div class="detail-label">
                                    Valid License
                                </div>

                                <div>

                                    @if ($driver->valid_license === 'yes')

                                        <span class="badge bg-success">
                                            Yes
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            No
                                        </span>

                                    @endif

                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">
                                    License Number
                                </div>

                                <div class="detail-value">
                                    {{ $driver->license_number ?? 'N/A' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">
                                    Expiration Date
                                </div>

                                <div class="detail-value">
                                    {{ $driver->license_expiration ?? 'N/A' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">
                                    License File
                                </div>

                                @if ($driver->license_picture)

                                    <a href="{{ asset('storage/' . $driver->license_picture) }}"
                                        target="_blank"
                                        class="btn btn-outline-primary btn-sm mt-2">

                                        <i class="fa-solid fa-eye me-1"></i>
                                        View License
                                    </a>

                                @else

                                    <div class="detail-value">
                                        N/A
                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                    <!-- VEHICLE -->
                    <div class="col-md-6">

                        <div class="detail-card">

                            <h5 class="section-title">
                                Vehicle Information
                            </h5>

                            <div class="mb-3">
                                <div class="detail-label">
                                    Vehicle Type
                                </div>

                                <div class="detail-value">
                                    {{ $driver->assignedVehicle?->vehicle_type ?? 'Not Assigned' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="detail-label">
                                    Vehicle Model
                                </div>

                                <div class="detail-value">
                                    {{ $driver->assignedVehicle?->vehicle_model ?? 'N/A' }}
                                </div>
                            </div>

                            <div>
                                <div class="detail-label">
                                    Vehicle Number
                                </div>

                                <div class="detail-value">
                                    {{ $driver->assignedVehicle?->vehicle_number ?? 'N/A' }}
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- WORK -->
                    <div class="col-md-6">

                        <div class="detail-card">

                            <h5 class="section-title">
                                Work Information
                            </h5>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Salary Type
                                </div>

                                <div class="detail-value">

                                    {{ $driver->salary_type === 'monthly'
                                        ? 'Monthly'
                                        : 'Per Order' }}

                                </div>

                            </div>

                            @if($driver->salary_type === 'monthly')

                            <div class="mb-3">

                                <div class="detail-label">
                                    Monthly Salary
                                </div>

                                <div class="detail-value">

                                    {{ $driver->monthly_salary
                                        ? config('currency.symbol') . $driver->monthly_salary
                                        : 'N/A' }}

                                </div>

                            </div>

                            @endif

                            <div class="mb-3">

                                <div class="detail-label">
                                    Order Types
                                </div>

                                <div>

                                    @if ($driver->order_type)

                                        @foreach ($driver->order_type as $type)

                                            <span class="badge bg-dark me-1">
                                                {{ strtoupper($type) }}
                                            </span>

                                        @endforeach

                                    @else

                                        <div class="detail-value">
                                            N/A
                                        </div>

                                    @endif

                                </div>

                            </div>

                            <div>

                                <div class="detail-label">
                                    Created At
                                </div>

                                <div class="detail-value">

                                    {{ $driver->created_at->format('d M Y h:i A') }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    function confirmStatusChange(driverId, status) {

        const isActive =
            status === 'Available';

        Swal.fire({

            title: isActive
                ? 'Inactivated Driver?'
                : 'Activate Driver?',

            text: isActive
                ? 'Driver will become unavailable for new orders.'
                : 'Driver will become available for new orders.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor:
                isActive ? '#dc3545' : '#198754',

            cancelButtonColor: '#6c757d',

            confirmButtonText:
                isActive
                ? 'Yes, Deactivate'
                : 'Yes, Activate'

        }).then((result) => {

            if (result.isConfirmed) {

                document.getElementById(
                    `status-form-${driverId}`
                ).submit();
            }

        });

    }

</script>

@endsection

@section('jscontent')
@endsection