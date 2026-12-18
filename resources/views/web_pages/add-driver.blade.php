@extends('layout.dashboard_master')
@section('page_title', 'Add New Driver')
@section('content')

    <style>
        .custom-dropdown {
            position: relative;
            width: 80px;
            flex-shrink: 0;
        }

        .field-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 4px;
        }

        .dropdown-selected {
            border: 1px solid #ced4da;
            padding: 6px 8px;
            border-radius: 6px 0 0 6px;
            background: #f8f9fa;
            font-size: 16px;
            text-align: center;
        }

        .dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            width: 220px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            z-index: 999;
        }

        /* dropdown */
        .dropdown-list {
            position: absolute;
            top: 100%;
            left: 0;
            width: 220px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            z-index: 999;
        }

        /* search */
        .search-box {
            width: 100%;
            padding: 5px;
            border: none;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        /* scroll */
        .options {
            max-height: 180px;
            overflow-y: auto;
        }

        /* item */
        .option {
            padding: 6px 8px;
            font-size: 13px;
            cursor: pointer;
        }

        .option:hover {
            background: #f1f1f1;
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
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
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



    <div class="sub-content px-2 mt-4 py-4 px-md-4">

        <div class="container-fluid px-0">
            <div class="card shadow-sm border-0">

                <div class="card-header bg_primary text-white py-3 position-relative d-flex align-items-center">

                    <i class="fa-solid fa-user-plus fs-3 me-2"></i>
                    <h4 class="mb-0">Add New Driver</h4>

                    {{-- Back Button Right Side Without Affecting UI --}}
                    <a href="{{ route('drivers') }}" class="btn btn-light btn-sm position-absolute end-0 me-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> {{ __('Back') }}
                    </a>

                </div>

                <div class="card-body p-4">

                    <ul class="nav nav-pills mb-4 admin-step-tabs" id="stepTabs">
                        <li class="nav-item me-2">
                            <button type="button" class="nav-link active">1. General</button>
                        </li>

                        <li class="nav-item me-2">
                            <button type="button" class="nav-link">2. Eligibility</button>
                        </li>
                    </ul>

                    <form id="driverForm" class="admin-driver-form" action="{{ route('drivers.store') }}" method="POST"
                        enctype="multipart/form-data" novalidate>
                        @csrf
                        <!-- STEP 1 -->
                        <div class="step">
                            <h5 class="mb-3">General Information</h5>
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">First name *</label>
                                    <input type="text" class="form-control" placeholder="Enter first name"
                                        value="{{ old('first_name') }}" name="first_name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Last name *</label>
                                    <input type="text" class="form-control" placeholder="Enter last name"
                                        value="{{ old('last_name') }}" name="last_name" required>
                                </div>



                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Contact Number
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">

                                        <!-- COUNTRY CODE -->
                                        <input type="hidden" name="country_code" id="driver_country_code"
                                            value="{{ old('country_code', '+1') }}">

                                        <!-- MOBILE LENGTH -->
                                        <input type="hidden" id="mobile_length" value="10">

                                        <!-- DROPDOWN -->
                                        <div class="custom-dropdown" id="driverDropdown">

                                            <div class="dropdown-selected" id="selectedCountryCode"
                                                onclick="toggleDropdown('driverList')">

                                                {{ old('country_code', '+1') }}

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
                                        <input type="text" name="primary_phone" id="primary_phone"
                                            value="{{ old('primary_phone') }}"
                                            class="form-control @error('primary_phone') is-invalid @enderror"
                                            placeholder="9876543210" required style="width:84%">

                                    </div>

                                    <div id="phoneError" class="text-danger mt-1 small"></div>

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
                                    <input type="email" class="form-control" name="email" id="email"
                                        placeholder="example@email.com" value="{{ old('email') }}" required>

                                    {{-- <div class="invalid-feedback">
                                        Please enter a valid email address
                                    </div> --}}
                                    <div id="emailError" class="field-error"></div>
                                </div>



                                <div class="col-md-6">

                                    <label class="form-label">Profile Picture</label>

                                    <!-- IMAGE PREVIEW -->
                                    <div class="mb-2 d-none" id="previewBox">
                                        <img id="profilePreview" src=""
                                            style="width:100px;
                                                height:100px;
                                                object-fit:cover;
                                                border-radius:50%;
                                                border:2px solid #e5e5e5;
                                                padding:2px;">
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
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address_line1"
                                        value="{{ old('address_line1') }}">
                                </div>


                                <div class="col-md-4">
                                    <label class="form-label">Country *</label>
                                    <select class="form-select select2" name="country_id" id="country" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">State *</label>
                                    <select class="form-select select2" name="state_id" id="state" required>
                                        <option value="">Select State</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">City *</label>
                                    <select class="form-select select2" name="city_id" id="city" required>
                                        <option value="">Select City</option>
                                    </select>
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label">Password *</label>
                                    <input type="password" class="form-control" name="password" required minlength="8">
                                    <small class="text-muted">Minimum 8 characters</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password *</label>
                                    <input type="password" class="form-control" name="password_confirmation" required>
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
                                        <input class="form-check-input" type="checkbox" id="codCheck"
                                            name="order_type[]" value="cod">
                                        <label class="form-check-label">Cash on Delivery (COD)</label>
                                    </div>

                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="order_type[]"
                                            value="prepaid">
                                        <label class="form-check-label">Prepaid</label>
                                    </div>
                                </div>



                                <div class="col-md-6">
                                    <label class="form-label d-block">Valid Driver's License? *</label>
                                    <select class="form-select select2 w-100" id="hasLicense" name="valid_license">
                                        <option value="">Select</option>
                                        <option value="yes">Yes</option>
                                        <option value="no">No</option>
                                    </select>
                                </div>


                                {{-- <div class="col-md-6 license-details d-none">
                                    <label class="form-label">License Number *</label>
                                    <input type="text" class="form-control" name="license_number"
                                        placeholder="DL-0420110149646" required>
                                </div> --}}
                                <div class="col-md-6 license-details d-none">
                                    <label class="form-label">License Number *</label>

                                    <input type="text" class="form-control" name="license_number" id="license_number"
                                        placeholder="Example: DL0420110149646" required>

                                    <div id="licenseError" class="text-danger small mt-1"></div>
                                </div>



                                <div class="col-md-6 license-details d-none">
                                    <label class="form-label">License Expiration *</label>
                                    <input type="text" class="form-control datepicker" name="license_expiration"
                                        placeholder="YYYY-MM-DD" required>
                                </div>




                                <div class="col-md-6 license-details d-none">
                                    <label class="form-label">Upload Driver's license</label>
                                    <input type="file" class="form-control" name="license_picture"
                                        accept="image/*,.pdf" required>
                                </div>


                                <div class="col-md-6">
                                    <label class="form-label d-block">Salary Type *</label>
                                    <select class="form-select select2 w-100" id="salary_type" name="salary_type"
                                        required>
                                        <option value="">Select</option>
                                        <option value="per_order">Per Order</option>
                                        <option value="monthly">Monthly</option>
                                    </select>
                                </div>

                                <div class="col-md-6 d-none" id="monthly_salary_box">
                                    <label class="form-label">Fixed Monthly Salary</label>
                                    <input type="number" class="form-control" name="monthly_salary" id="monthly_salary"
                                        value="25000" readonly>
                                </div>




                                <div class="col-md-6">
                                    {{-- <h5 class="mb-3">Vehicle</h5> --}}
                                    <label class="form-label d-block">Vehicle</label>
                                    <select class="form-select select2" name="vehicle_id" required>
                                        <option value="">Select vehicle</option>

                                        @foreach ($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}">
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
                                    Next <i class="fa-solid fa-arrow-right ms-1"></i>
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

        /* ================= BUTTON ACTIONS ================= */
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

        // function validateStep() {

        //     let valid = true;
        //     const current = steps[currentStep];

        //     console.log("👉 Checking Step:", currentStep);

        //     current.querySelectorAll("[required]").forEach(input => {

        //         // ❗ Skip hidden fields (MOST IMPORTANT FIX)
        //         if (input.offsetParent === null) return;

        //         // ❗ Skip license fields if "No"
        //         if (
        //             (input.name === "license_number" || input.name === "license_expiration") &&
        //             $("#hasLicense").val() !== "yes"
        //         ) {
        //             return;
        //         }

        //         input.classList.remove("is-invalid");

        //         console.log("Checking field:", input.name, "Value:", input.value);

        //         if (!input.value || !input.value.trim()) {
        //             console.log("❌ Empty field:", input.name);
        //             input.classList.add("is-invalid");
        //             valid = false;
        //         }

        //         if (input.type === "email") {
        //             const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        //             if (!emailRegex.test(input.value.trim())) {
        //                 console.log("❌ Invalid email:", input.value);
        //                 input.classList.add("is-invalid");
        //                 valid = false;
        //             }
        //         }
        //     });

        //     const password = current.querySelector("input[name='password']");
        //     const confirm = current.querySelector("input[name='password_confirmation']");

        //     if (password && confirm && password.value !== confirm.value) {
        //         console.log("❌ Password mismatch");
        //         confirm.classList.add("is-invalid");
        //         valid = false;
        //     }

        //     console.log("✅ Validation Result:", valid);

        //     return valid;
        // }

        let emailExists = false;

        function validateStep() {

            let valid = true;

            const current = steps[currentStep];

            // REMOVE OLD ERRORS
            current.querySelectorAll('.field-error').forEach(el => el.remove());

            current.querySelectorAll("[required]").forEach(input => {

                // Skip hidden fields
                if (input.offsetParent === null) return;

                // Skip hidden license fields
                if (
                    (input.name === "license_number" ||
                        input.name === "license_expiration") &&
                    $("#hasLicense").val() !== "yes"
                ) {
                    return;
                }

                input.classList.remove("is-invalid");

                let value = input.value;

                // EMPTY VALIDATION
                if (!value || value.toString().trim() === '') {

                    showFieldError(input, 'This field is required');

                    valid = false;

                    return;
                }

                // EMAIL VALIDATION
                if (input.type === "email") {

                    const emailRegex =
                        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if (!emailRegex.test(value.trim())) {

                        showFieldError(
                            input,
                            'Please enter a valid email address'
                        );

                        valid = false;
                    }
                }
            });

            // PASSWORD MATCH
            const password =
                current.querySelector("input[name='password']");

            const confirm =
                current.querySelector("input[name='password_confirmation']");

            if (
                password &&
                confirm &&
                password.value !== confirm.value
            ) {

                showFieldError(
                    confirm,
                    'Password and confirm password do not match'
                );

                valid = false;
            }

            // PHONE VALIDATION
            //     const phoneInput =
            //         document.getElementById('primary_phone');

            //     const maxLength =
            //         parseInt(
            //             document.getElementById('mobile_length').value
            //         ) || 10;

            //     const countryCode =
            //         document.getElementById('driver_country_code').value;

            //     if (phoneInput.value.length !== maxLength) {

            //         showFieldError(
            //             phoneInput,
            //             `${countryCode} mobile number must be ${maxLength} digits`
            //         );

            //         valid = false;
            //     }

            //     return valid;
            // }

            // PHONE VALIDATION
            const phoneInput =
                document.getElementById('primary_phone');

            const maxLength =
                parseInt(
                    document.getElementById('mobile_length').value
                ) || 10;

            const countryCode =
                document.getElementById('driver_country_code').value;

            if (phoneInput.value.length !== maxLength) {

                showFieldError(
                    phoneInput,
                    `${countryCode} mobile number must be ${maxLength} digits`
                );

                valid = false;
            }

            /* ================= EMAIL EXISTS CHECK ================= */

            if (emailExists) {

                const emailInput =
                    document.getElementById('email');

                showFieldError(
                    emailInput,
                    'Email already exists'
                );

                valid = false;
            }

            return valid;
        }

        /* ================= SHOW FIELD ERROR ================= */

        // function showFieldError(input, message) {

        //     input.classList.add('is-invalid');

        //     // REMOVE OLD ERROR
        //     const oldError =
        //         input.parentNode.querySelector('.field-error');

        //     if (oldError) {
        //         oldError.remove();
        //     }

        //     // CREATE ERROR
        //     const error =
        //         document.createElement('div');

        //     error.className = 'field-error';

        //     error.innerText = message;

        //     // APPEND ERROR
        //     input.parentNode.appendChild(error);
        // }
        function showFieldError(input, message) {

            input.classList.add('is-invalid');

            // REMOVE EXISTING ERROR OF CURRENT FIELD ONLY
            let nextError =
                input.parentElement.querySelector('.field-error');

            if (nextError) {
                nextError.remove();
            }

            // CREATE ERROR
            const error =
                document.createElement('div');

            error.className = 'field-error';

            error.innerText = message;

            // APPEND AFTER INPUT
            input.parentElement.appendChild(error);
        }


        $("#hasLicense").on("change", function() {

            const hasLicense = this.value === "yes";

            $(".license-details").toggleClass("d-none", !hasLicense);

            if (!hasLicense) {
                $("input[name='license_number'], input[name='license_expiration']").val('');
            }
        });

        const licenseInput =
            document.querySelector("input[name='license_number']");

        if (
            $("#hasLicense").val() === "yes" &&
            licenseInput
        ) {

            const licenseRegex =
                /^[A-Z]{2}-?\d{13,16}$/;

            if (!licenseRegex.test(licenseInput.value.trim())) {

                showFieldError(
                    licenseInput,
                    'Please enter correct license number. Example: DL0420110149646'
                );

                valid = false;
            }
        }

        /* ================= LICENSE EXPIRY VALIDATION ================= */

        const expiryInput =
            document.querySelector("input[name='license_expiration']");

        if (
            $("#hasLicense").val() === "yes" &&
            expiryInput &&
            expiryInput.value
        ) {

            const selectedDate =
                new Date(expiryInput.value);

            const today =
                new Date();

            today.setHours(0, 0, 0, 0);

            if (selectedDate <= today) {

                showFieldError(
                    expiryInput,
                    'License expiration must be a future date'
                );

                valid = false;
            }
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.querySelector('input[name="license_expiration"]');

            input.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();

                // remove time part
                today.setHours(0, 0, 0, 0);

                if (selectedDate <= today) {
                    alert('License expiration must be a future date');
                    this.value = '';
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#country').on('change', function() {
                let countryId = $(this).val();

                $('#state').html('<option value="">Loading...</option>');
                $('#city').html('<option value="">Select City</option>');

                if (!countryId) return;

                $.get("{{ route('location.states', ':id') }}".replace(':id', countryId), function(data) {
                    let options = '<option value="">Select State</option>';
                    data.forEach(state => {
                        options += `<option value="${state.id}">${state.name}</option>`;
                    });
                    $('#state').html(options);
                });
            });

            $('#state').on('change', function() {
                let stateId = $(this).val();

                $('#city').html('<option value="">Loading...</option>');

                if (!stateId) return;

                $.get("{{ route('location.cities', ':id') }}".replace(':id', stateId), function(data) {
                    let options = '<option value="">Select City</option>';
                    data.forEach(city => {
                        options += `<option value="${city.id}">${city.name}</option>`;
                    });
                    $('#city').html(options);
                });
            });

        });
    </script>

    <script>
        $(document).ready(function() {

            $('#salary_type').on('change', function() {

                let salaryType = $(this).val();

                if (salaryType === 'monthly') {

                    // Show monthly salary box
                    $('#monthly_salary_box').removeClass('d-none');

                    // Disable pricing selection (optional but recommended)
                    $('#pricing_type').prop('disabled', true);
                    $('#price_id').prop('disabled', true);

                } else if (salaryType === 'per_order') {

                    // Hide monthly salary
                    $('#monthly_salary_box').addClass('d-none');

                    // Enable pricing again
                    $('#pricing_type').prop('disabled', false);
                    $('#price_id').prop('disabled', false);

                } else {

                    $('#monthly_salary_box').addClass('d-none');
                    $('#pricing_type').prop('disabled', false);
                    $('#price_id').prop('disabled', false);
                }

            });

        });
    </script>

    <script>
        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('d-none');
        }

        function selectOption(value, inputId, listId, dropdownId) {
            document.getElementById(inputId).value = value;
            document.querySelector(`#${dropdownId} .dropdown-selected`).innerText = value;
            document.getElementById(listId).classList.add('d-none');
        }

        function filterDropdown(input, listId) {
            let filter = input.value.toLowerCase();
            let options = document.getElementById(listId).getElementsByClassName('option');

            for (let i = 0; i < options.length; i++) {
                let txt = options[i].innerText.toLowerCase();
                options[i].style.display = txt.includes(filter) ? "" : "none";
            }
        }
    </script>
    <script>
        document.getElementById('profile_picture')
            .addEventListener('change', function(e) {

                const file = e.target.files[0];

                const preview =
                    document.getElementById('profilePreview');

                const previewBox =
                    document.getElementById('previewBox');

                if (!file) {

                    previewBox.classList.add('d-none');

                    return;
                }

                // Allowed Types
                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/jpg',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {

                    alert('Only JPG, PNG, WEBP images allowed');

                    this.value = '';

                    previewBox.classList.add('d-none');

                    return;
                }

                // Max 2MB
                if (file.size > 2 * 1024 * 1024) {

                    alert('Image must be less than 2MB');

                    this.value = '';

                    previewBox.classList.add('d-none');

                    return;
                }

                // Show Preview
                const reader = new FileReader();

                reader.onload = function(event) {

                    preview.src = event.target.result;

                    previewBox.classList.remove('d-none');
                };

                reader.readAsDataURL(file);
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

            // reset input
            const phoneInput =
                document.getElementById('primary_phone');

            phoneInput.value = '';

            phoneInput.classList.remove(
                'is-valid',
                'is-invalid'
            );

            // apply validation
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

        function setPhoneValidation(length = 10) {

            const input =
                document.getElementById('primary_phone');

            const help =
                document.getElementById('phoneHelpText');

            input.maxLength = length;

            input.setAttribute(
                'maxlength',
                length
            );

            help.innerHTML =
                `Mobile number must be exactly <b>${length}</b> digits`;
        }

        document.getElementById('primary_phone')
            .addEventListener('input', function() {

                // only numbers
                this.value =
                    this.value.replace(/\D/g, '');

                const maxLength =
                    parseInt(
                        document.getElementById('mobile_length').value
                    ) || 10;

                // trim extra
                if (this.value.length > maxLength) {

                    this.value =
                        this.value.slice(0, maxLength);
                }

                // validation
                if (
                    this.value.length === maxLength
                ) {

                    this.classList.remove('is-invalid');

                    this.classList.add('is-valid');

                } else {

                    this.classList.remove('is-valid');

                    this.classList.add('is-invalid');
                }
            });

        document.getElementById('driverForm')
            .addEventListener('submit', function(e) {

                const input =
                    document.getElementById('primary_phone');

                const maxLength =
                    parseInt(
                        document.getElementById('mobile_length').value
                    ) || 10;

                if (
                    input.value.length !== maxLength
                ) {

                    e.preventDefault();

                    input.classList.add('is-invalid');

                    alert(
                        `Mobile number must be exactly ${maxLength} digits`
                    );

                    return false;
                }
            });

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

                    // MATCH COUNTRY CODE
                    if (
                        onclickText.includes(`'${defaultCode}'`)
                    ) {

                        defaultLength =
                            parseInt(
                                option.dataset.length
                            ) || 10;
                    }
                });

                // SET LENGTH
                document.getElementById(
                    'mobile_length'
                ).value = defaultLength;

                // APPLY VALIDATION
                setPhoneValidation(defaultLength);

                // SHOW DEFAULT CODE
                document.getElementById(
                    'selectedCountryCode'
                ).innerText = defaultCode;
            }
        );
        document.addEventListener('click', function(e) {

            let dropdown =
                document.getElementById('driverDropdown');

            if (!dropdown.contains(e.target)) {

                document.getElementById('driverList')
                    .classList.add('d-none');
            }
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

            // reset phone
            const phoneInput =
                document.getElementById('primary_phone');

            phoneInput.value = '';

            phoneInput.classList.remove(
                'is-valid',
                'is-invalid'
            );

            // clear error
            document.getElementById('phoneError').innerText = '';

            // apply validation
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

        document.getElementById('primary_phone')
            .addEventListener('input', function() {

                // numbers only
                this.value =
                    this.value.replace(/\D/g, '');

                const maxLength =
                    parseInt(
                        document.getElementById('mobile_length').value
                    ) || 10;

                const countryCode =
                    document.getElementById('driver_country_code').value;

                const errorBox =
                    document.getElementById('phoneError');

                // trim extra
                if (this.value.length > maxLength) {

                    this.value =
                        this.value.slice(0, maxLength);
                }

                // validation
                if (
                    this.value.length === maxLength
                ) {

                    this.classList.remove('is-invalid');

                    this.classList.add('is-valid');

                    errorBox.innerText = '';

                } else {

                    this.classList.remove('is-valid');

                    this.classList.add('is-invalid');

                    errorBox.innerText =
                        `Please enter correct mobile length. ${countryCode} requires ${maxLength} digits.`;
                }
            });

        document.getElementById('driverForm')
            .addEventListener('submit', function(e) {

                const input =
                    document.getElementById('primary_phone');

                const maxLength =
                    parseInt(
                        document.getElementById('mobile_length').value
                    ) || 10;

                const countryCode =
                    document.getElementById('driver_country_code').value;

                const errorBox =
                    document.getElementById('phoneError');

                if (
                    input.value.length !== maxLength
                ) {

                    e.preventDefault();

                    input.classList.add('is-invalid');

                    errorBox.innerText =
                        `Please enter correct mobile length. ${countryCode} requires ${maxLength} digits.`;

                    return false;
                }
            });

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

                document.getElementById(
                    'mobile_length'
                ).value = defaultLength;

                setPhoneValidation(defaultLength);

                document.getElementById(
                    'selectedCountryCode'
                ).innerText = defaultCode;
            }
        );

        // close dropdown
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

    <script>
        document.getElementById('email')
            .addEventListener('keyup', function() {

                let email = this.value;

                const errorBox =
                    document.getElementById('emailError');

                // CLEAR
                errorBox.innerText = '';

                this.classList.remove(
                    'is-invalid',
                    'is-valid'
                );

                // EMAIL FORMAT CHECK
                const emailRegex =
                    /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (!emailRegex.test(email)) {
                    return;
                }

                // AJAX CHECK
                fetch(`{{ route('check.email') }}?email=${email}`)

                    .then(res => res.json())

                    .then(data => {

                        if (data.exists) {

                            this.classList.add('is-invalid');

                            errorBox.innerText =
                                'Email already exists';

                        } else {

                            this.classList.add('is-valid');

                            errorBox.innerText = '';
                        }
                    });
            });
    </script>

@endsection



@section('jscontent')


@endsection
