@extends('layout.dashboard_master')
@section('page_title', 'Edit Driver')
@section('content')

    <style>
        .custom-dropdown {
            position: relative;
            width: 90px;
            flex-shrink: 0;
        }

        .dropdown-selected {
            border: 1px solid #ced4da;
            padding: 6px 8px;
            border-radius: 6px 0 0 6px;
            background: #f8f9fa;
            font-size: 15px;
            text-align: center;
            cursor: pointer;
        }

        .dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            width: 240px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            z-index: 9999;
        }

        .search-box {
            width: 100%;
            padding: 8px;
            border: none;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        .options {
            max-height: 220px;
            overflow-y: auto;
        }

        .option {
            padding: 8px 10px;
            font-size: 13px;
            cursor: pointer;
        }

        .option:hover {
            background: #f1f1f1;
        }
    </style>
    <style>
        .admin-step-tabs {
            row-gap: 8px;
        }

        .admin-step-tabs .nav-link {
            background: #f3f4f6;
            color: #444;
            border-radius: 30px;
            padding: 6px 16px;
            font-weight: 500;
        }

        .admin-step-tabs .nav-link.active {
            background: var(--brand-dark);
            color: #fff;
        }

        .step {
            min-height: 350px;
        }

        /* Keeps consistent layout */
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

                <div class="card-header bg_primary text-white py-3 position-relative d-flex align-items-center">

                    <i class="fa-solid fa-user-plus fs-3 me-2"></i>
                    <h4 class="mb-0">{{ __('Edit Driver') }}</h4>

                    <a href="{{ route('drivers') }}" class="btn btn-light btn-sm position-absolute end-0 me-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> {{ __('Back') }}
                    </a>

                </div>

                <div class="card-body p-4">

                    <!-- STEP TABS -->
                    <ul class="nav nav-pills mb-4 admin-step-tabs" id="stepTabs">
                        <li class="nav-item me-2">
                            <button type="button" class="nav-link active">1. General</button>
                        </li>

                        <li class="nav-item me-2">
                            <button type="button" class="nav-link">2. Eligibility</button>
                        </li>
                    </ul>

                    <form id="driverForm" class="admin-driver-form" action="{{ route('drivers.update', $driver->id) }}"
                        method="POST" enctype="multipart/form-data" novalidate>

                        @csrf
                        @method('PUT')

                        <!-- STEP 1 -->
                        <div class="step">
                            <h5 class="mb-3">General Information</h5>
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">First name *</label>
                                    <input type="text" class="form-control" name="first_name"
                                        value="{{ old('first_name', $driver->first_name) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Last name *</label>
                                    <input type="text" class="form-control" name="last_name"
                                        value="{{ old('last_name', $driver->last_name) }}" required>
                                </div>


                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Contact Number
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">

                                        <!-- COUNTRY CODE -->
                                        <input type="hidden" name="country_code" id="driver_country_code"
                                            value="{{ old('country_code', $driver->country_code) }}">

                                        <!-- MOBILE LENGTH -->
                                        <input type="hidden" id="mobile_length" value="10">

                                        <!-- CUSTOM DROPDOWN -->
                                        <div class="custom-dropdown" id="driverDropdown">

                                            <div class="dropdown-selected" onclick="toggleDropdown('driverList')">

                                                {{ old('country_code', $driver->country_code) }}

                                            </div>

                                            <div class="dropdown-list d-none" id="driverList">

                                                <!-- SEARCH -->
                                                <input type="text" class="search-box" placeholder="Search country..."
                                                    onkeyup="filterDropdown(this, 'driverOptions')">

                                                <!-- OPTIONS -->
                                                <div class="options" id="driverOptions">

                                                    @foreach ($countries as $country)
                                                        <div class="option"
                                                            data-length="{{ $country->mobile_length ?? 10 }}"
                                                            onclick="selectOption(
                                                                '{{ $country->code }}',
                                                                '{{ $country->mobile_length ?? 10 }}',
                                                                'driver_country_code',
                                                                'driverList',
                                                                'driverDropdown'
                                                            )">

                                                            {{ $country->name }}
                                                            ({{ $country->code }})
                                                        </div>
                                                    @endforeach

                                                </div>

                                            </div>

                                        </div>

                                        <!-- PHONE -->
                                        <input type="text" id="primary_phone" name="primary_phone"
                                            value="{{ old('primary_phone', $driver->primary_phone) }}"
                                            class="form-control @error('primary_phone') is-invalid @enderror"
                                            placeholder="9876543210" required style="width: 80%">

                                    </div>


                                    <!-- HELP TEXT -->
                                    <small class="text-muted" id="phoneHelpText">
                                    </small>

                                    @error('country_code')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    @error('primary_phone')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email"
                                        value="{{ old('email', $driver->email) }}" required>
                                </div>


                                {{-- <div class="col-md-6">
                                    <label class="form-label">Profile Picture</label>
                                    <input type="file" class="form-control" name="profile_picture" accept="image/*">
                                    <small class="text-muted">Allowed: JPG, PNG, Max 2MB</small>
                                </div> --}}

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Profile Picture
                                    </label>

                                    <!-- IMAGE PREVIEW -->
                                    <div class="mb-2" id="previewBox">

                                        <img id="profilePreview"
                                            src="{{ $driver->profile_picture
                                                ? asset('storage/' . $driver->profile_picture)
                                                : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' }}"
                                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'"
                                            style="
                                                    width:100px;
                                                    height:100px;
                                                    object-fit:cover;
                                                    border-radius:50%;
                                                    border:2px solid #e5e5e5;
                                                    padding:2px;
                                                ">
                                    </div>

                                    <!-- FILE INPUT -->
                                    <input type="file" class="form-control" name="profile_picture"
                                        id="profile_picture" accept="image/*">

                                    <small class="text-muted">
                                        Allowed: JPG, PNG, WEBP, Max 2MB
                                    </small>

                                </div>

                                <div class="col-12">
                                    <hr>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">Address *</label>
                                    <input type="text" class="form-control" name="address_line1"
                                        value="{{ old('address_line1', $driver->address_line1) }}" required>
                                </div>


                                <div class="col-md-4">
                                    <label class="form-label">Country *</label>
                                    <select class="form-select select2" name="country_id" id="country" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ old('country_id', $driver->country_id) == $country->id ? 'selected' : '' }}>
                                                {{ $country->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">State*</label>
                                    <select class="form-select select2" name="state_id" id="state" required>
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ old('state_id', $driver->state_id) == $state->id ? 'selected' : '' }}>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">City*</label>
                                    <select class="form-select select2" name="city_id" id="city" required>
                                        <option value="">Select City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}"
                                                {{ old('city_id', $driver->city_id) == $city->id ? 'selected' : '' }}>
                                                {{ $city->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Password
                                    </label>

                                    <div class="input-group">

                                        <input type="password" class="form-control" name="password" id="password"
                                            minlength="8" placeholder="Minimum 8 characters">

                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('password', this)">

                                            <i class="fa fa-eye"></i>

                                        </button>

                                    </div>

                                    <small class="text-muted">
                                        Leave blank if you don't want to change password.
                                    </small>

                                </div>



                                <div class="col-md-6">

                                    <label class="form-label">
                                        Confirm Password
                                    </label>

                                    <div class="input-group">

                                        <input type="password" class="form-control" name="password_confirmation"
                                            id="password_confirmation" minlength="8" placeholder="Confirm password">

                                        <button type="button" class="btn btn-outline-secondary"
                                            onclick="togglePassword('password_confirmation', this)">

                                            <i class="fa fa-eye"></i>

                                        </button>

                                    </div>

                                </div>

                            </div>
                        </div>

                        <!-- STEP 2 -->

                        <div class="step d-none">
                            <h5 class="mb-3">Eligibility & Requirements</h5>

                            <div class="row g-3">


                                <div class="col-md-6">
                                    <label class="form-label">Order Type *</label>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="order_type[]"
                                            value="cod" id="codCheck"
                                            {{ in_array('cod', $orderTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label">Cash on Delivery (COD)</label>
                                    </div>

                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="order_type[]"
                                            value="prepaid" {{ in_array('prepaid', $orderTypes) ? 'checked' : '' }}>
                                        <label class="form-check-label">Prepaid</label>
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label d-block">Valid Driver's License? *</label>
                                    <select class="form-select select2 w-100" id="hasLicense" name="valid_license">
                                        <option value="">Select</option>
                                        <option value="yes" {{ $driver->valid_license == 'yes' ? 'selected' : '' }}>Yes
                                        </option>
                                        <option value="no" {{ $driver->valid_license == 'no' ? 'selected' : '' }}>No
                                        </option>
                                    </select>
                                </div>



                                <div
                                    class="col-md-6 license-details {{ $driver->valid_license == 'yes' ? '' : 'd-none' }}">
                                    <label class="form-label">License Number *</label>
                                    <input type="text" class="form-control" name="license_number"
                                        value="{{ old('license_number', $driver->license_number) }}">
                                </div>

                                <div
                                    class="col-md-6 license-details {{ $driver->valid_license == 'yes' ? '' : 'd-none' }}">
                                    <label class="form-label">License Expiration *</label>
                                    <input type="text" class="form-control datepicker" name="license_expiration"
                                        value="{{ old('license_expiration', $driver->license_expiration) }}">
                                </div>

                                <div
                                    class="col-md-6 license-details {{ $driver->valid_license == 'yes' ? '' : 'd-none' }}">
                                    <label class="form-label">Upload Driver's license</label>

                                    {{-- Show existing image if available --}}
                                    @if ($driver->license_picture)
                                        <p class="text-success small">File uploaded ✔
                                            <a href="{{ asset('storage/' . $driver->license_picture) }}"
                                                target="_blank">View</a>
                                        </p>
                                    @endif

                                    <input type="file" class="form-control" name="license_picture"
                                        accept="image/*,.pdf">
                                </div>



                                <div class="col-md-6">
                                    <label class="form-label d-block">Salary Type *</label>

                                    <select class="form-select select2 w-100" name="salary_type" required>
                                        <option value="">Select</option>

                                        <option value="per_order"
                                            {{ old('salary_type', $driver->salary_type) == 'per_order' ? 'selected' : '' }}>
                                            Per Order
                                        </option>

                                        <option value="monthly"
                                            {{ old('salary_type', $driver->salary_type) == 'monthly' ? 'selected' : '' }}>
                                            Monthly
                                        </option>
                                    </select>
                                </div>


                                <div class="col-md-6 {{ $driver->salary_type == 'monthly' ? '' : 'd-none' }}"
                                    id="monthly_salary_box">

                                    <label class="form-label">Fixed Monthly Salary</label>

                                    <input type="number" class="form-control" name="monthly_salary" id="monthly_salary"
                                        value="{{ old('monthly_salary', $driver->monthly_salary ?? 25000) }}" readonly>
                                </div>








                                <div class="col-md-6">
                                    <label class="form-label d-block">Vehicle</label>
                                    <select class="form-select select2" name="vehicle_id" id="vehicleSelect">
                                        <option value="">Select vehicle</option>
                                        @foreach ($vehicles as $vehicle)
                                            {{-- <option value="{{ $vehicle->id }}"
                                                {{ $driver->vehicle_id == $vehicle->id ? 'selected' : '' }}> --}}
                                            <option value="{{ $vehicle->id }}"
                                                {{ old('vehicle_id', $driver->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                                {{ $vehicle->vehicle_type }} - {{ $vehicle->vehicle_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>



                            </div>
                        </div>






                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="button" class="btn btn-outline-secondary" id="prevBtn"
                                style="display:none">
                                <i class="fa-solid fa-arrow-left me-1"></i> Previous
                            </button>

                            <div>
                                <small class="text-muted me-3" id="stepIndicator">Step 1 of 2</small>
                                <button type="button" class="btn btn-primary" id="nextBtn">
                                    Update <i class="fa-solid fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>



    <script>
        /* ================= INIT ================= */
        $(document).ready(function() {

            $(".select2").select2({
                width: "100%",
                dropdownParent: $("body")
            });

            $(".datepicker").flatpickr({
                dateFormat: "Y-m-d",
                allowInput: true,
                minDate: "today"
            });
        });

        /* ================= STEP LOGIC (2 STEPS) ================= */
        let currentStep = 0;
        const steps = document.querySelectorAll(".step");
        const nextBtn = document.getElementById("nextBtn");
        const prevBtn = document.getElementById("prevBtn");
        const stepIndicator = document.getElementById("stepIndicator");
        const tabButtons = document.querySelectorAll("#stepTabs .nav-link");

        function showStep(index) {

            // Show form step
            steps.forEach((step, i) => {
                step.classList.toggle("d-none", i !== index);
            });

            // Active tab change
            tabButtons.forEach((tab, i) => {
                tab.classList.toggle("active", i === index);
            });

            // Prev button
            prevBtn.style.display = index === 0 ? "none" : "inline-block";

            // Next button
            nextBtn.innerHTML =
                index === steps.length - 1 ?
                `Submit <i class="fa-solid fa-check ms-1"></i>` :
                `Next <i class="fa-solid fa-arrow-right ms-1"></i>`;

            stepIndicator.textContent = `Step ${index + 1} of ${steps.length}`;
        }

        showStep(currentStep);

        /* ================= BUTTON HANDLERS ================= */
        nextBtn.addEventListener("click", () => {
            if (!validateStep()) return;

            if (currentStep < steps.length - 1) {
                currentStep++;
                showStep(currentStep);
            } else {
                document.getElementById("driverForm").submit();
            }
        });

        prevBtn.addEventListener("click", () => {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
            }
        });

        /* ================= VALIDATION ================= */
        // function validateStep() {
        //     let valid = true;
        //     const current = steps[currentStep];

        //     current.querySelectorAll("[required]").forEach(input => {
        //         input.classList.remove("is-invalid");

        //         if (!input.value || !input.value.trim()) {
        //             input.classList.add("is-invalid");
        //             valid = false;
        //         }

        //         if (input.type === "email") {
        //             const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        //             if (!emailRegex.test(input.value.trim())) {
        //                 input.classList.add("is-invalid");
        //                 valid = false;
        //             }
        //         }
        //     });

        //     return valid;
        // }

        function validateStep() {

    let valid = true;

    const current = steps[currentStep];

    current.querySelectorAll("[required]").forEach(input => {

        input.classList.remove("is-invalid");

        // skip hidden fields
        if (input.offsetParent === null) return;

        if (!input.value || !input.value.trim()) {

            input.classList.add("is-invalid");

            valid = false;
        }

        // email validation
        if (input.type === "email") {

            const emailRegex =
                /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailRegex.test(input.value.trim())) {

                input.classList.add("is-invalid");

                valid = false;
            }
        }
    });

    // PHONE VALIDATION
    if (!validatePhone()) {

        valid = false;
    }

    return valid;
}

        /* ================= LICENSE TOGGLE ================= */
        function toggleLicenseFields(value) {
            const isYes = value === "yes";

            $(".license-details").toggleClass("d-none", !isYes);

            $("input[name='license_number'], input[name='license_expiration']")
                .prop("required", isYes)
                .each(function() {
                    if (!isYes) {
                        this.value = "";
                        this.classList.remove("is-invalid");
                    }
                });
        }

        $("#hasLicense").on("change", function() {
            toggleLicenseFields(this.value);
        });

        $(document).ready(function() {
            toggleLicenseFields($("#hasLicense").val());
        });
    </script>





    <script>
        // $('#vehicleSelect').select2();

        // $('#vehicleSelect').val("{{ $driver->vehicle_id }}").trigger('change')
        $(document).ready(function() {

            $('#vehicleSelect').select2({
                width: '100%'
            });

            // SET SELECTED VEHICLE
            let vehicleId = "{{ old('vehicle_id', $driver->vehicle_id) }}";

            if (vehicleId) {

                $('#vehicleSelect')
                    .val(vehicleId.toString())
                    .trigger('change');
            }

        });
    </script>


    {{-- <script>
        $(document).ready(function() {

            /* ===============================
               LOAD STATES
            =============================== */
            function loadStates(countryId, selectedState = null, selectedCity = null) {
                if (!countryId) return;

                $('#state').html('<option value="">Loading...</option>');
                $('#city').html('<option value="">Select City</option>');

                $.get("{{ route('location.states', ':id') }}".replace(':id', countryId), function(states) {

                    let options = '<option value="">Select State</option>';

                    states.forEach(state => {
                        options += `
                    <option value="${state.id}">
                        ${state.name}
                    </option>`;
                    });

                    $('#state')
                        .html(options)
                        .val(selectedState) // ✅ FIX: set selected state
                        .trigger('change.select2'); // ✅ FIX: update select2

                    // 🔥 VERY IMPORTANT: load cities AFTER state is set
                    if (selectedState) {
                        loadCities(selectedState, selectedCity);
                    }
                });
            }

            /* ===============================
               LOAD CITIES
            =============================== */
            function loadCities(stateId, selectedCity = null) {
                if (!stateId) return;

                $('#city').html('<option value="">Loading...</option>');

                $.get("{{ route('location.cities', ':id') }}".replace(':id', stateId), function(cities) {

                    let options = '<option value="">Select City</option>';

                    cities.forEach(city => {
                        options += `
                    <option value="${city.id}">
                        ${city.name}
                    </option>`;
                    });

                    $('#city')
                        .html(options)
                        .val(selectedCity) // ✅ FIX: set selected city
                        .trigger('change.select2'); // ✅ FIX: update select2
                });
            }

            /* ===============================
               CHANGE EVENTS
            =============================== */

            $('#country').on('change', function() {
                loadStates($(this).val());
            });

            $('#state').on('change', function() {
                loadCities($(this).val());
            });

            /* ===============================
               EDIT PAGE AUTO LOAD (🔥 KEY FIX)
            =============================== */

            const selectedCountry = "{{ old('country_id', $driver->country_id) }}";
            const selectedState = "{{ old('state_id', $driver->state_id) }}";
            const selectedCity = "{{ old('city_id', $driver->city_id) }}";

            if (selectedCountry) {
                loadStates(selectedCountry, selectedState, selectedCity);
            }
        });
    </script> --}}

    <script>
        $(document).ready(function() {

            /* ===============================
               LOAD STATES
            =============================== */
            function loadStates(countryId, selectedState = null, selectedCity = null) {
                if (!countryId) return;

                $('#state').html('<option value="">Loading...</option>');
                $('#city').html('<option value="">Select City</option>');

                $.get("{{ route('location.states', ':id') }}".replace(':id', countryId), function(states) {

                    let options = '<option value="">Select State</option>';

                    states.forEach(state => {
                        options += `
                    <option value="${state.id}">
                        ${state.name}
                    </option>`;
                    });

                    $('#state')
                        .html(options)
                        .val(selectedState) // ✅ FIX: set selected state
                        .trigger('change.select2'); // ✅ FIX: update select2

                    // 🔥 VERY IMPORTANT: load cities AFTER state is set
                    if (selectedState) {
                        loadCities(selectedState, selectedCity);
                    }
                });
            }

            /* ===============================
               LOAD CITIES
            =============================== */
            function loadCities(stateId, selectedCity = null) {
                if (!stateId) return;

                $('#city').html('<option value="">Loading...</option>');

                $.get("{{ route('location.cities', ':id') }}".replace(':id', stateId), function(cities) {

                    let options = '<option value="">Select City</option>';

                    cities.forEach(city => {
                        options += `
                    <option value="${city.id}">
                        ${city.name}
                    </option>`;
                    });

                    $('#city')
                        .html(options)
                        .val(selectedCity) // ✅ FIX: set selected city
                        .trigger('change.select2'); // ✅ FIX: update select2
                });
            }

            /* ===============================
               CHANGE EVENTS
            =============================== */

            $('#country').on('change', function() {
                loadStates($(this).val());
            });

            $('#state').on('change', function() {
                loadCities($(this).val());
            });

            /* ===============================
               EDIT PAGE AUTO LOAD (🔥 KEY FIX)
            =============================== */

            const selectedCountry = "{{ old('country_id', $driver->country_id) }}";
            const selectedState = "{{ old('state_id', $driver->state_id) }}";
            const selectedCity = "{{ old('city_id', $driver->city_id) }}";

            if (selectedCountry) {
                loadStates(selectedCountry, selectedState, selectedCity);
            }
        });
    </script>


    <script>
        function toggleCodLimit() {
            if ($('#codCheck').is(':checked')) {
                $('#codLimitBox').removeClass('d-none');
            } else {
                $('#codLimitBox').addClass('d-none');
                $('input[name="cod_limit"]').val('');
            }
        }

        $('#codCheck').on('change', toggleCodLimit);

        // EDIT PAGE LOAD
        $(document).ready(function() {
            toggleCodLimit();
        });
    </script>


    <script>
        $(document).ready(function() {

            function toggleSalaryFields(type) {

                if (type === 'monthly') {

                    // Show monthly salary
                    $('#monthly_salary_box').removeClass('d-none');

                    // Disable pricing
                    $('#pricing_type').prop('disabled', true).prop('required', false);
                    $('#price_id').prop('disabled', true).prop('required', false);

                } else if (type === 'per_order') {

                    // Hide monthly salary
                    $('#monthly_salary_box').addClass('d-none');

                    // Enable pricing
                    $('#pricing_type').prop('disabled', false).prop('required', true);
                    $('#price_id').prop('disabled', false).prop('required', true);
                }
            }

            $('#salary_type').on('change', function() {
                toggleSalaryFields($(this).val());
            });

            // EDIT PAGE LOAD
            toggleSalaryFields($('#salary_type').val());

        });
    </script>

    <script>
        function togglePassword(inputId, btn) {

            let input = document.getElementById(inputId);

            let icon = btn.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';

                icon.classList.remove('fa-eye');

                icon.classList.add('fa-eye-slash');

            } else {

                input.type = 'password';

                icon.classList.remove('fa-eye-slash');

                icon.classList.add('fa-eye');
            }
        }


        /* ===============================
           PASSWORD VALIDATION
        =============================== */

        $('#driverForm').on('submit', function(e) {

            let password =
                $('#password').val();

            let confirmPassword =
                $('#password_confirmation').val();

            // IF PASSWORD ENTERED
            if (password.length > 0) {

                // MINIMUM 8 CHARACTERS
                if (password.length < 8) {

                    alert(
                        'Password must be at least 8 characters.'
                    );

                    e.preventDefault();

                    return false;
                }

                // PASSWORD MATCH
                if (password !== confirmPassword) {

                    alert(
                        'Password and Confirm Password do not match.'
                    );

                    e.preventDefault();

                    return false;
                }
            }

        });
    </script>


    {{-- <script>
        function toggleDropdown(id) {

            document.getElementById(id)
                .classList.toggle('d-none');
        }

        function selectOption(
            value,
            length,
            inputId,
            listId,
            dropdownId
        ) {

            document.getElementById(inputId).value = value;

            document.getElementById('mobile_length').value = length;

            document.querySelector(
                `#${dropdownId} .dropdown-selected`
            ).innerText = value;

            document.getElementById(listId)
                .classList.add('d-none');

            setPhoneValidation(parseInt(length));
        }

        function filterDropdown(input, listId) {

            let filter =
                input.value.toLowerCase();

            let options =
                document.getElementById(listId)
                .getElementsByClassName('option');

            for (let i = 0; i < options.length; i++) {

                let txt =
                    options[i].innerText.toLowerCase();

                options[i].style.display =
                    txt.includes(filter) ?
                    "" :
                    "none";
            }
        }

        // DYNAMIC PHONE VALIDATION
        function setPhoneValidation(length = 10) {

            const input =
                document.getElementById('primary_phone');

            const help =
                document.getElementById('phoneHelpText');

            input.maxLength = length;

            help.innerText =
                `Mobile number must be ${length} digits`;

            if (input.value.length > length) {

                input.value =
                    input.value.slice(0, length);
            }
        }

        // ONLY NUMBERS
        document.getElementById('primary_phone')
            .addEventListener('input', function() {

                this.value =
                    this.value.replace(/[^0-9]/g, '');

                const maxLength =
                    parseInt(
                        document.getElementById('mobile_length').value
                    ) || 10;

                if (this.value.length > maxLength) {

                    this.value =
                        this.value.slice(0, maxLength);
                }
            });

        // PAGE LOAD
        document.addEventListener('DOMContentLoaded', function() {

            const selectedOption = [...document.querySelectorAll('#driverOptions .option')]
                .find(option =>
                    option.innerText.includes(
                        document.getElementById('driver_country_code').value
                    )
                );

            const length =
                selectedOption?.dataset.length || 10;

            document.getElementById('mobile_length').value = length;

            setPhoneValidation(parseInt(length));
        });

        // CLOSE DROPDOWN
        document.addEventListener('click', function(e) {

            let dropdown =
                document.getElementById('driverDropdown');

            if (!dropdown.contains(e.target)) {

                document.getElementById('driverList')
                    .classList.add('d-none');
            }
        });

        // IMAGE PREVIEW
        document.getElementById('profile_picture')
            .addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (!file) return;

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/jpg',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {

                    alert('Only JPG, PNG, WEBP images allowed');

                    this.value = '';

                    return;
                }

                if (file.size > 2 * 1024 * 1024) {

                    alert('Image must be less than 2MB');

                    this.value = '';

                    return;
                }

                const reader = new FileReader();

                reader.onload = function(event) {

                    document.getElementById('profilePreview')
                        .src = event.target.result;
                };

                reader.readAsDataURL(file);
            });
    </script> --}}

    <script>
    function toggleDropdown(id) {

        document.getElementById(id)
            .classList.toggle('d-none');
    }

    function selectOption(
        value,
        length,
        inputId,
        listId,
        dropdownId
    ) {

        // country code
        document.getElementById(inputId).value = value;

        // mobile length
        document.getElementById('mobile_length').value = length;

        // selected text
        document.querySelector(
            `#${dropdownId} .dropdown-selected`
        ).innerText = value;

        // close dropdown
        document.getElementById(listId)
            .classList.add('d-none');

        // clear old validation
        const phoneInput =
            document.getElementById('primary_phone');

        phoneInput.classList.remove(
            'is-valid',
            'is-invalid'
        );

        // apply validation
        setPhoneValidation(parseInt(length));

        // validate current value instantly
        validatePhone();
    }

    function filterDropdown(input, listId) {

        let filter =
            input.value.toLowerCase();

        let options =
            document.getElementById(listId)
            .getElementsByClassName('option');

        for (let i = 0; i < options.length; i++) {

            let txt =
                options[i].innerText.toLowerCase();

            options[i].style.display =
                txt.includes(filter) ?
                "" :
                "none";
        }
    }

    // SET VALIDATION
    function setPhoneValidation(length = 10) {

        const input =
            document.getElementById('primary_phone');

        const help =
            document.getElementById('phoneHelpText');

        const countryCode =
            document.getElementById('driver_country_code').value;

        input.maxLength = length;

        input.setAttribute(
            'maxlength',
            length
        );

        help.innerHTML =
            `${countryCode} mobile number must be exactly <b>${length}</b> digits`;
    }

    // SHOW ERROR
    function showPhoneError(message) {

        let errorBox =
            document.getElementById('phoneError');

        if (!errorBox) {

            errorBox =
                document.createElement('div');

            errorBox.id = 'phoneError';

            errorBox.className =
                'text-danger mt-1 small';

            document.getElementById('primary_phone')
                .parentNode
                .appendChild(errorBox);
        }

        errorBox.innerText = message;
    }

    // REMOVE ERROR
    function clearPhoneError() {

        const errorBox =
            document.getElementById('phoneError');

        if (errorBox) {
            errorBox.innerText = '';
        }
    }

    // VALIDATE PHONE
    function validatePhone() {

        const input =
            document.getElementById('primary_phone');

        const maxLength =
            parseInt(
                document.getElementById('mobile_length').value
            ) || 10;

        const countryCode =
            document.getElementById('driver_country_code').value;

        // numbers only
        input.value =
            input.value.replace(/\D/g, '');

        // trim extra
        if (input.value.length > maxLength) {

            input.value =
                input.value.slice(0, maxLength);
        }

        if (
            input.value.length === maxLength
        ) {

            input.classList.remove('is-invalid');

            input.classList.add('is-valid');

            clearPhoneError();

            return true;

        } else {

            input.classList.remove('is-valid');

            input.classList.add('is-invalid');

            showPhoneError(
                `Please enter correct mobile length. ${countryCode} requires ${maxLength} digits.`
            );

            return false;
        }
    }

    // LIVE VALIDATION
    document.getElementById('primary_phone')
        .addEventListener('input', validatePhone);

    // FORM SUBMIT VALIDATION
    document.getElementById('driverForm')
        .addEventListener('submit', function(e) {

            if (!validatePhone()) {

                e.preventDefault();

                return false;
            }
        });

    // PAGE LOAD
    document.addEventListener(
        'DOMContentLoaded',
        function() {

            const defaultCode =
                document.getElementById(
                    'driver_country_code'
                ).value;

            let defaultLength = 10;

            document.querySelectorAll(
                '#driverOptions .option'
            ).forEach(option => {

                const onclickText =
                    option.getAttribute('onclick');

                if (
                    onclickText.includes(`'${defaultCode}'`)
                ) {

                    defaultLength =
                        parseInt(
                            option.dataset.length
                        ) || 10;
                }
            });

            // set default length
            document.getElementById(
                'mobile_length'
            ).value = defaultLength;

            // apply validation
            setPhoneValidation(defaultLength);

            // validate existing number on edit load
            validatePhone();
        }
    );

    // CLOSE DROPDOWN
    document.addEventListener('click', function(e) {

        let dropdown =
            document.getElementById('driverDropdown');

        if (!dropdown.contains(e.target)) {

            document.getElementById('driverList')
                .classList.add('d-none');
        }
    });
</script>

    <script>
        // TAB CLICK WORKING
        tabButtons.forEach((tab, index) => {

            tab.addEventListener('click', function() {

                // Optional validation before next tab
                if (index > currentStep) {

                    if (!validateStep()) {
                        return;
                    }
                }

                currentStep = index;

                showStep(currentStep);
            });

        });
    </script>



@endsection



@section('jscontent')


@endsection
