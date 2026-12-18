@extends('layout.dashboard_master')
@section('page_title', 'Add Vehicle')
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

            <div class="card p-4 shadow-sm">
                {{-- <h4 class="mb-3 fw-semibold">Add Vehicle</h4> --}}

                <form id="vehicleForm" action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf


                    <div class="row g-3">

                        <!-- Vehicle Name -->
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Name *</label>
                            <input type="text" name="vehicle_name" class="form-control" required
                                placeholder="e.g., Delivery Van 01">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Registration Number *</label>
                            <input type="text" name="vehicle_number" class="form-control" placeholder="MH-01-AB-1234"
                                pattern="^[A-Z]{2}\d{2}[A-Z]{2}\d{4}$" title="Format must be like MH-01-AB-1234"
                                required>
                        </div>


                        <!-- Vehicle Color (NEW) -->
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Color *</label>
                            <input type="text" name="vehicle_color" class="form-control" placeholder="White, Black, Red"
                                required>
                        </div>

                        <!-- Vehicle Picture Upload (NEW) -->
                        {{-- <div class="col-md-6">
                            <label class="form-label">Vehicle Photo</label>
                            <input type="file" name="vehicle_picture" class="form-control" accept="image/*">
                        </div> --}}

                        <div class="col-md-6">

                            <label class="form-label">
                                Vehicle Photo
                            </label>

                            <input type="file" name="vehicle_picture" id="vehicle_picture" class="form-control"
                                accept="image/*">

                            <!-- IMAGE PREVIEW -->
                            <div class="mt-3">

                                <img id="vehiclePreview" src="https://cdn-icons-png.flaticon.com/512/3202/3202926.png"
                                    width="140" height="100" class="rounded shadow-sm border"
                                    style="object-fit:cover; display:none;">

                            </div>

                        </div>


                        <!-- Vehicle Type -->
                        <div class="col-md-6">
                            <label class="form-label">Vehicle Type *</label>
                            <select class="form-select select2" name="vehicle_type" required>
                                <option value="">Select Type</option>
                                <option value="Bike" {{ old('vehicle_type') == 'Bike' ? 'selected' : '' }}>Bike</option>
                                <option value="Car" {{ old('vehicle_type') == 'Car' ? 'selected' : '' }}>Car</option>
                                <option value="Van" {{ old('vehicle_type') == 'Van' ? 'selected' : '' }}>Van</option>
                                <option value="Truck" {{ old('vehicle_type') == 'Truck' ? 'selected' : '' }}>Truck</option>
                                <option value="Mini Truck" {{ old('vehicle_type') == 'Mini Truck' ? 'selected' : '' }}>Mini
                                    Truck</option>
                                <option value="SUV" {{ old('vehicle_type') == 'SUV' ? 'selected' : '' }}>SUV</option>
                            </select>

                            @error('vehicle_type')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Manufacturer -->
                        <div class="col-md-6">
                            <label class="form-label">Manufacturer *</label>
                            <input type="text" name="manufacturer" class="form-control"
                                placeholder="Tata, Mahindra, Toyota" required>
                        </div>

                        <!-- Model -->
                        <div class="col-md-6">
                            <label class="form-label">Model *</label>
                            <input type="text" name="vehicle_model" class="form-control" placeholder="Ace, Bolero, Omni"
                                required>
                        </div>

                        <!-- Year -->
                        <div class="col-md-6">
                            <label class="form-label">Year *</label>
                            <input type="number" name="year" class="form-control" min="1990" max="2025"
                                placeholder="2023" required>
                        </div>

                        <!-- Current Mileage -->
                        <div class="col-md-6">
                            <label class="form-label">Current Mileage (km)</label>
                            <input type="number" name="current_km" class="form-control" placeholder="e.g., 54000">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label">Status *</label>
                            <select class="form-select select2" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <!-- Notes -->
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="About this vehicle..."></textarea>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="mt-4 text-end">
                        <a href="{{ route('vehicles') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" id="saveVehicleBtn">
                            <i class="fa-solid fa-plus me-1"></i> Save Vehicle
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script>

    document
        .getElementById('vehicle_picture')
        .addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function(event) {

                    const preview =
                        document.getElementById('vehiclePreview');

                    preview.src =
                        event.target.result;

                    preview.style.display = 'block';
                };

                reader.readAsDataURL(file);
            }
        });

</script>

@endsection

@section('jscontent')

@endsection
