@extends('layout.dashboard_master')
@section('page_title', 'Edit Vehicle')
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
            <strong>Please fix the following errors:</strong>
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

            <div class="card shadow-sm border-0">
                {{-- <div class="card-header bg_primary text-white py-3">
                    <h5 class="mb-0"><i class="fa-solid fa-pen-to-square me-2"></i> Edit Vehicle</h5>
                </div> --}}

                <div class="card-body p-4">

                    <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Vehicle Name *</label>
                                <input type="text" class="form-control" name="vehicle_name"
                                    value="{{ old('vehicle_name', $vehicle->vehicle_name ?? '') }}"
                                    placeholder="e.g., Delivery Van 01" required>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label">Vehicle Number *</label>
                                <input type="text" class="form-control" name="vehicle_number"
                                    value="{{ old('vehicle_number', $vehicle->vehicle_number) }}"
                                    placeholder="e.g., MH-01-AB-1234" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Vehicle Type *</label>
                                <input type="text" class="form-control" name="vehicle_type"
                                    placeholder="e.g., Van, Truck, Pickup"
                                    value="{{ old('vehicle_type', $vehicle->vehicle_type) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Manufacturer *</label>
                                <input type="text" class="form-control" name="manufacturer"
                                    value="{{ old('manufacturer', $vehicle->manufacturer) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Model *</label>
                                <input type="text" class="form-control" name="vehicle_model"
                                    placeholder="e.g., Tata, Mahindra, Toyota"
                                    value="{{ old('vehicle_model', $vehicle->vehicle_model) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Vehicle Color</label>
                                <input type="text" class="form-control" name="vehicle_color"
                                    value="{{ old('vehicle_color', $vehicle->vehicle_color) }}"
                                    placeholder="e.g., White, Black, Blue">
                            </div>

                            <!-- 🚀 Vehicle Image -->
                            {{-- <div class="col-md-6">
                                <label class="form-label d-block">Vehicle Image</label>

                                @if ($vehicle->vehicle_picture)
                                    <img src="{{ asset('storage/' . $vehicle->vehicle_picture) }}" width="100"
                                        class="rounded mb-2 border">
                                @endif

                                <input type="file" class="form-control" name="vehicle_picture" accept="image/*">
                            </div> --}}

                            <!--Vehicle Image -->
                            <div class="col-md-6">

                                <label class="form-label d-block">
                                    Vehicle Image
                                </label>

                                {{-- Current Image Preview --}}
                                <div class="mb-2">

                                    @if ($vehicle->vehicle_picture)
                                        <img id="vehiclePreview" src="{{ asset('storage/' . $vehicle->vehicle_picture) }}"
                                            alt="Vehicle Image" class="rounded border shadow-sm"
                                            style="width: 120px; height: 120px; object-fit: cover;">
                                    @else
                                        <img id="vehiclePreview" src="{{ asset('images/no-image.png') }}" alt="No Image"
                                            class="rounded border shadow-sm"
                                            style="width: 120px; height: 120px; object-fit: cover;">
                                    @endif

                                </div>

                                {{-- Upload Input --}}
                                <input type="file" class="form-control" name="vehicle_picture" id="vehicle_picture"
                                    accept="image/*">

                                <small class="text-muted">
                                    Upload JPG, JPEG or PNG image
                                </small>

                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Year *</label>
                                <input type="number" class="form-control" name="year"
                                    value="{{ old('year', $vehicle->year) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Current KM</label>
                                <input type="number" class="form-control" name="current_km"
                                    value="{{ old('current_km', $vehicle->current_km) }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status *</label>
                                <select class="form-select" name="status" required>
                                    <option value="active"
                                        {{ old('status', $vehicle->status) == 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive"
                                        {{ old('status', $vehicle->status) == 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>


                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea class="form-control" rows="4" name="notes">{{ old('notes', $vehicle->notes) }}</textarea>
                            </div>

                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="{{ route('vehicles') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left me-1"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-check me-1"></i> Update Vehicle
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
    document.getElementById('vehicle_picture')
        .addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function(event) {

                    document.getElementById('vehiclePreview')
                        .src = event.target.result;
                };

                reader.readAsDataURL(file);
            }

        });
</script>

@endsection
