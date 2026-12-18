@extends('layout.dashboard_master')
@section('page_title', 'My profile')


@section('content')


    <style>
        /* COUNTRY DROPDOWN UI */

        .custom-dropdown {
            min-width: 120px;
        }

        .dropdown-selected {
            height: 48px;
            display: flex;
            align-items: center;
            border-radius: 6px 0 0 6px !important;
            font-weight: 500;
            background: #fff;
        }

        #mobile_phone {
            border-radius: 0 6px 6px 0 !important;
        }

        .dropdown-list {
            top: 52px;
            left: 0;
            width: 320px !important;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }

        .dropdown-list input {
            height: 45px;
            border-radius: 0 !important;
            box-shadow: none !important;
            padding-left: 15px;
            font-size: 14px;
        }

        #countryOptions {
            max-height: 220px;
            overflow-y: auto;
        }

        #countryOptions .option {
            padding: 12px 15px;
            font-size: 14px;
            transition: 0.2s;
            border-bottom: 1px solid #f1f1f1;
        }

        #countryOptions .option:hover {
            background: #f5f7ff;
            color: var(--brand-light);
        }

        #countryOptions::-webkit-scrollbar {
            width: 5px;
        }

        #countryOptions::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 20px;
        }

        /* MOBILE */

        @media(max-width:576px) {

            .dropdown-list {
                width: 260px !important;
            }

            .dropdown-selected {
                font-size: 13px;
            }

            #mobile_phone {
                font-size: 14px;
            }
        }

        /* edit profile */
        .nav-tabs {
            border: none;
        }

        .nav-tabs .nav-link {
            border: none;
            /* border-bottom: 2px solid #555; */
            color: #555;
            font-size: 15px;
            padding-bottom: 10px;
        }

        .nav-tabs .nav-link.active {
            color: var(--brand-light) !important;
            border-bottom: 2px solid var(--brand-light);
            background: transparent;
        }

        .upload-area {
            border: 2px dashed #dcdcdc;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            background-color: #fafafa;
            color: #666;
            transition: 0.2s;
        }

        .upload-area:hover {
            background-color: #f0f0f0;
            border-color: var(--brand-light);
        }


        .btn-outline-secondary {
            border-radius: 6px;
            padding: 6px 14px;
        }

        .nav-tabs .nav-link.active {
            /* background-color: var(--brand-light); */
            color: var(--brand-light) !important;
            border: none;
            border-bottom: 2px solid var(--brand-light);
        }

        .nav-tabs .nav-link {
            color: #333;
            border-radius: 0;
        }

        .form-label {
            font-weight: 500;
        }

        .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 10px 0;
        }

        .form-check .form-check-input:checked {
            background-color: var(--brand-light);
            border-color: var(--brand-light);
        }
    </style>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>
            <strong>Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            <strong>Error!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- ERROR MESSAGES -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            <strong>Validation Error!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <!-- Main Content -->
    <div class="sub-content px-2 px-md-4">
        <div class="container-fluid settings-wrapper py-3 py-md-4">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 col-xl-9 px-0">
                    <div class="card rounded-3 p-3">
                        <!-- Header -->
                        {{-- <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-semibold mb-0">Settings</h4>
                            <button class="btn btn-outline-secondary btn-sm">Log out</button>
                        </div> --}}

                        <!-- Tabs -->
                        <ul class="nav nav-tabs border-bottom mb-4" id="settingsTabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active fw-semibold" id="general-tab" data-bs-toggle="tab"
                                    data-bs-target="#general" type="button">General</button>
                            </li>
                            {{-- <li class="nav-item">
                                <button class="nav-link fw-semibold" id="notifications-tab" data-bs-toggle="tab"
                                    data-bs-target="#notifications" type="button">Notifications</button>
                            </li> --}}

                            <li class="nav-item">
                                <button class="nav-link fw-semibold" id="password-tab" data-bs-toggle="tab"
                                    data-bs-target="#password" type="button">Change Password</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- GENERAL TAB -->
                            <div class="tab-pane fade show active" id="general">
                                <div class="card shadow-sm p-4">
                                    <h6 class="fw-bold mb-3">Personal info</h6>

                                    <form action="{{ route('profile.update') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">First name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="first_name" class="form-control shadow-none"
                                                    placeholder="Jane" value="{{ $profile->first_name }}">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Last name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="last_name" class="form-control shadow-none"
                                                    placeholder="Doe" value="{{ $profile->last_name }}">
                                            </div>



                                            {{-- <div class="col-md-12">

                                                <label class="form-label">Mobile Number</label>

                                                <div class="input-group">

                                                    <!-- CUSTOM COUNTRY DROPDOWN -->
                                                    <div class="custom-dropdown position-relative" id="countryDropdown"
                                                        style="width:130px;">

                                                        <!-- Selected -->
                                                        <div class="form-control dropdown-selected bg-white"
                                                            onclick="toggleDropdown('countryList')" style="cursor:pointer;">

                                                            @php
                                                                $selectedCountry = $countries->firstWhere(
                                                                    'code',
                                                                    $profile->country_code,
                                                                );
                                                            @endphp

                                                            {{ $selectedCountry->code ?? '+1' }}
                                                        </div>

                                                        <!-- Hidden Input -->
                                                        <input type="hidden" name="country_id" id="country_id"
                                                            value="{{ $selectedCountry->id ?? '' }}">

                                                        <!-- Hidden Country Code -->
                                                        <input type="hidden" id="country_code"
                                                            value="{{ $selectedCountry->code ?? '+1' }}">

                                                        <!-- Dropdown -->
                                                        <div id="countryList"
                                                            class="dropdown-list border bg-white shadow-sm d-none position-absolute w-100"
                                                            style="z-index:999; max-height:250px; overflow-y:auto;">

                                                            <!-- Search -->
                                                            <input type="text"
                                                                class="form-control border-0 border-bottom"
                                                                placeholder="Search..."
                                                                onkeyup="filterDropdown(this,'countryOptions')">

                                                            <!-- Options -->
                                                            <div id="countryOptions">

                                                                @foreach ($countries as $country)
                                                                    <div class="option p-2" style="cursor:pointer;"
                                                                        data-length="{{ $country->mobile_length ?? 10 }}"
                                                                        onclick="selectCountry(
                                                                            '{{ $country->id }}',
                                                                            '{{ $country->code }}',
                                                                            '{{ $country->mobile_length ?? 10 }}'
                                                                        )">

                                                                        {{ $country->name }} ({{ $country->code }})
                                                                    </div>
                                                                @endforeach

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- MOBILE -->
                                                    <input type="text" name="mobile_phone" id="mobile_phone"
                                                        class="form-control shadow-none" placeholder="Enter Mobile Number"
                                                        value="{{ $profile->mobile_phone }}" inputmode="numeric"
                                                        oninput="validateMobileLength(this)">
                                                </div>

                                                <small class="text-muted" id="mobileHelpText">
                                                    Enter valid mobile number
                                                </small>

                                            </div> --}}

                                            <div class="col-md-12">

                                                <label class="form-label">
                                                    Mobile Number
                                                </label>

                                                <div class="input-group">

                                                    <!-- CUSTOM COUNTRY DROPDOWN -->
                                                    <div class="custom-dropdown position-relative" id="countryDropdown"
                                                        style="width:130px;">

                                                        <!-- Selected -->
                                                        <div class="form-control dropdown-selected bg-white"
                                                            onclick="toggleDropdown('countryList')" style="cursor:pointer;">

                                                            @php
                                                                $selectedCountry = $countries->firstWhere(
                                                                    'code',
                                                                    $profile->country_code,
                                                                );
                                                            @endphp

                                                            {{ $selectedCountry->code ?? '+1' }}
                                                        </div>

                                                        <!-- Hidden Input -->
                                                        <input type="hidden" name="country_id" id="country_id"
                                                            value="{{ $selectedCountry->id ?? '' }}">

                                                        <!-- Hidden Country Code -->
                                                        <input type="hidden" id="country_code"
                                                            value="{{ $selectedCountry->code ?? '+1' }}">

                                                        <!-- Dropdown -->
                                                        <div id="countryList"
                                                            class="dropdown-list border bg-white shadow-sm d-none position-absolute w-100"
                                                            style="z-index:999;
                                                            max-height:250px;
                                                            overflow-y:auto;">

                                                            <!-- Search -->
                                                            <input type="text"
                                                                class="form-control border-0 border-bottom"
                                                                placeholder="Search..."
                                                                onkeyup="filterDropdown(this,'countryOptions')">

                                                            <!-- OPTIONS -->
                                                            <div id="countryOptions">

                                                                @foreach ($countries as $country)
                                                                
                                                                    <div class="option p-2" style="cursor:pointer;"
                                                                        data-length="{{$country->mobile_length}}"
                                                                        onclick="selectCountry(
                                                                                '{{ $country->id }}',
                                                                                '{{ $country->code }}',
                                                                                '{{ $country->mobile_length}}'
                                                                            )">

                                                                        {{ $country->name }}
                                                                        ({{ $country->code }})
                                                                    </div>
                                                                @endforeach

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- MOBILE -->
                                                    <input type="text" name="mobile_phone" id="mobile_phone"
                                                        class="form-control shadow-none" placeholder="Enter Mobile Number"
                                                        value="{{ $profile->mobile_phone }}" inputmode="numeric"
                                                        oninput="validateMobileLength(this)" required>

                                                </div>

                                                <!-- HELP TEXT -->
                                                <small class="text-muted" id="mobileHelpText">

                                                    Enter valid mobile number

                                                </small>

                                                <!-- ERROR -->
                                                <div id="mobileError" class="text-danger small mt-1"></div>

                                            </div>


                                            <div class="col-md-12">
                                                <label class="form-label">{{ __('Profile Image') }}</label>

                                                <img id="profilePreview"
                                                    src="{{ $profile->photo && file_exists(public_path('storage/profile/' . $profile->photo))
                                                        ? asset('storage/profile/' . $profile->photo)
                                                        : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' }}"
                                                    onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135715.png'"
                                                    class="profile-pic mb-2" width="120">

                                                <input type="file" name="photo" class="form-control"
                                                    accept="image/*" onchange="previewProfile(event)">
                                            </div>


                                            <!-- Business Address -->
                                            <div class="col-md-12">
                                                <label class="form-label">Address <span
                                                        class="text-muted">(optional)</span></label>
                                                <input type="text" name="business_address" class="form-control"
                                                    placeholder="Enter Business Address"
                                                    value="{{ $profile->business_address }}">
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Bio</label>
                                                <textarea class="form-control" name="bio" placeholder="Bio" rows="4"> {{ $profile->bio }}</textarea>
                                            </div>

                                            <div class="text-start">
                                                <button class="btn btn-outliine btn-outline-primary mt-3 px-3"
                                                    name="action" value="profile">Save</button>
                                            </div>
                                        </div>

                                        <hr class="my-4">
                                        {{-- <h6 class="fw-bold mb-3">Change email</h6> --}}

                                        <div class="mb-3">
                                            <label class="form-label">Email address</label>
                                            <input type="email" name="email" value="{{ $profile->email }}"
                                                class="form-control shadow-none" placeholder="jane.doe@abcmedicalab.com"
                                                readonly>
                                        </div>

                                        {{-- <button class="btn btn-outline-primary px-3" name="action" value="email">Change
                                            email</button> --}}
                                    </form>
                                </div>
                            </div>

                            <!-- NOTIFICATIONS TAB -->
                            <div class="tab-pane fade" id="notifications">
                                <div class="card shadow-sm p-4">
                                    <h6 class="fw-bold mb-3">Preferred notifications</h6>

                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Notification methods</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" checked>
                                                <label class="form-check-label">Email</label>
                                            </div>
                                        </div>
                                        {{-- 
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Order statuses</label>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" checked>
                                            <label class="form-check-label">Placed</label>
                                        </div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox">
                                            <label class="form-check-label">Picked up</label>
                                        </div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox">
                                            <label class="form-check-label">Nothing to pick up</label>
                                        </div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" checked>
                                            <label class="form-check-label">Delivered</label>
                                        </div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox">
                                            <label class="form-check-label">Cancelled</label>
                                        </div>
                                    </div> --}}

                                        <button class="btn btn-primary">Save</button>
                                    </form>
                                </div>
                            </div>

                            <!-- CHANGE PASSWORD TAB -->
                            <div class="tab-pane fade" id="password">
                                <div class="card shadow-sm p-4">
                                    <h6 class="fw-bold mb-3">Change Password</h6>

                                    <form action="{{ route('change.password') }}" method="POST">
                                        @csrf

                                        <div class="mb-3">
                                            <label class="form-label">Current Password</label>
                                            <input type="password" name="current_password" id="current_password"
                                                class="form-control shadow-none @error('current_password') is-invalid @enderror"
                                                placeholder="Enter current password" required>

                                            @error('current_password')
                                                <div class="invalid-feedback d-block">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">New Password</label>
                                                <input type="password" name="new_password" id="new_password"
                                                    minlength="8" maxlength="15"
                                                    class="form-control shadow-none @error('new_password') is-invalid @enderror"
                                                    placeholder="Enter new password" required>

                                                <small class="text-muted">
                                                    Password must be 8 to 15 characters
                                                </small>

                                                <div id="passwordError" class="text-danger small mt-1"></div>


                                                @error('new_password')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Confirm New Password</label>
                                                <input type="password" name="new_password_confirmation"
                                                    id="confirm_password" class="form-control shadow-none"
                                                    placeholder="Re-enter new password" required>

                                                <div class="invalid-feedback" id="confirmError">
                                                    Password does not match.
                                                </div>
                                            </div>
                                        </div>

                                        <button class="btn btn-outline-primary mt-3 px-3" name="action"
                                            value="password">Update Password</button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const uploadArea = document.getElementById("uploadArea");
            const fileInput = document.getElementById("photoUpload");
            const previewImage = document.getElementById("previewImage");

            // Click trigger
            uploadArea.addEventListener("click", () => fileInput.click());

            // Handle file upload
            fileInput.addEventListener("change", (e) => {
                const file = e.target.files[0];
                if (!file) return;

                // Validate file type
                const allowed = ["image/jpeg", "image/png", "image/jpg"];
                if (!allowed.includes(file.type)) {
                    alert("Only PNG or JPG images allowed!");
                    fileInput.value = "";
                    return;
                }

                // Validate size (< 1 MB)
                if (file.size > 1024 * 1024) {
                    alert("Image must be less than 1 MB!");
                    fileInput.value = "";
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImage.src = event.target.result;
                    previewImage.classList.remove("d-none");
                    uploadArea.classList.add("d-none");
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {

            const form = document.querySelector('#password form');

            if (form) {

                form.addEventListener("submit", function(e) {

                    let current = document.getElementById("current_password");
                    let newPass = document.getElementById("new_password");
                    let confirm = document.getElementById("confirm_password");

                    let valid = true;

                    // Reset Errors
                    current.classList.remove("is-invalid");
                    newPass.classList.remove("is-invalid");
                    confirm.classList.remove("is-invalid");

                    // Current Password Required
                    if (current.value.trim() === "") {
                        current.classList.add("is-invalid");
                        valid = false;
                    }

                    // New Password Length (8 to 20 only)
                    if (newPass.value.length < 8 || newPass.value.length > 20) {
                        newPass.classList.add("is-invalid");
                        valid = false;
                    }

                    // Confirm Password Match
                    if (newPass.value !== confirm.value) {
                        confirm.classList.add("is-invalid");
                        valid = false;
                    }

                    // Stop Submit
                    if (!valid) {
                        e.preventDefault();
                    }

                });

            }

        });
    </script> --}}

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const form = document.querySelector('#password form');

            if (form) {

                form.addEventListener("submit", function(e) {

                    let current =
                        document.getElementById("current_password");

                    let newPass =
                        document.getElementById("new_password");

                    let confirm =
                        document.getElementById("confirm_password");

                    let valid = true;

                    // RESET
                    current.classList.remove("is-invalid");
                    newPass.classList.remove("is-invalid");
                    confirm.classList.remove("is-invalid");

                    // CURRENT PASSWORD REQUIRED
                    if (current.value.trim() === "") {

                        current.classList.add("is-invalid");

                        valid = false;
                    }

                    // PASSWORD LENGTH 8 TO 15
                    if (
                        newPass.value.length < 8 ||
                        newPass.value.length > 15
                    ) {

                        newPass.classList.add("is-invalid");

                        valid = false;
                    }

                    // CONFIRM PASSWORD MATCH
                    if (
                        newPass.value !== confirm.value
                    ) {

                        confirm.classList.add("is-invalid");

                        valid = false;
                    }

                    // STOP SUBMIT
                    if (!valid) {

                        e.preventDefault();
                    }

                });

            }

        });
    </script>
    {{-- <script>
        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('d-none');
        }

        function selectCountry(id, code) {

            document.getElementById('country_id').value = id;

            document.querySelector('#countryDropdown .dropdown-selected')
                .innerText = code;

            document.getElementById('countryList')
                .classList.add('d-none');
        }

        function filterDropdown(input, listId) {

            let filter = input.value.toLowerCase();

            let options = document.getElementById(listId)
                .getElementsByClassName('option');

            for (let i = 0; i < options.length; i++) {

                let txt = options[i].innerText.toLowerCase();

                options[i].style.display =
                    txt.includes(filter) ? "" : "none";
            }
        }

        // Close dropdown outside click
        document.addEventListener('click', function(e) {

            let dropdown = document.getElementById('countryDropdown');

            if (!dropdown.contains(e.target)) {
                document.getElementById('countryList')
                    .classList.add('d-none');
            }
        });
    </script> --}}

    <script>
        function previewProfile(event) {
            const input = event.target;
            const preview = document.getElementById('profilePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src =
                    "https://cdn-icons-png.flaticon.com/512/3135/3135715.png";
            }
        }
    </script>


    {{-- <script>
        // Country wise mobile lengths
        const countryLengths = {
            '+91': 10,
            '+1': 10,
            '+44': 10,
            '+971': 9,
            '+61': 9,
            '+966': 9,
            '+92': 10
        };

        // Set default length on page load
        document.addEventListener("DOMContentLoaded", function() {

            let code = document.getElementById('country_code').value;

            setMobileValidation(code);
        });

        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('d-none');
        }

        function selectCountry(id, code, length) {

            document.getElementById('country_id').value = id;

            document.getElementById('country_code').value = code;

            document.querySelector('#countryDropdown .dropdown-selected')
                .innerText = code;

            document.getElementById('countryList')
                .classList.add('d-none');

            setMobileValidation(code, length);
        }

        function setMobileValidation(code, length = null) {

            const mobileInput = document.getElementById('mobile_phone');

            const helpText = document.getElementById('mobileHelpText');

            let maxLength = length || countryLengths[code] || 10;

            mobileInput.maxLength = maxLength;

            helpText.innerText =
                `Mobile number must be ${maxLength} digits`;

            // Remove extra digits if already typed
            if (mobileInput.value.length > maxLength) {

                mobileInput.value =
                    mobileInput.value.slice(0, maxLength);
            }
        }

        function validateMobileLength(input) {

            input.value = input.value.replace(/[^0-9]/g, '');

            const code = document.getElementById('country_code').value;

            const maxLength = countryLengths[code] || 10;

            if (input.value.length > maxLength) {

                input.value =
                    input.value.slice(0, maxLength);
            }
        }

        function filterDropdown(input, listId) {

            let filter = input.value.toLowerCase();

            let options = document.getElementById(listId)
                .getElementsByClassName('option');

            for (let i = 0; i < options.length; i++) {

                let txt = options[i].innerText.toLowerCase();

                options[i].style.display =
                    txt.includes(filter) ? "" : "none";
            }
        }

        // Close dropdown
        document.addEventListener('click', function(e) {

            let dropdown = document.getElementById('countryDropdown');

            if (!dropdown.contains(e.target)) {

                document.getElementById('countryList')
                    .classList.add('d-none');
            }
        });
    </script> --}}

    <script>
        // PAGE LOAD
        document.addEventListener(
            "DOMContentLoaded",
            function() {

                // DEFAULT COUNTRY LENGTH
                // GET CURRENT SELECTED COUNTRY CODE
                let currentCode =
                    document.getElementById('country_code').value;

                // FIND MATCHING COUNTRY OPTION
                let matchedOption = [...document.querySelectorAll('#countryOptions .option')]
                    .find(option =>
                        option.innerText.includes(`(${currentCode})`)
                    );

                // GET MOBILE LENGTH
                let defaultLength =
                    matchedOption?.dataset.length || 10;

                // APPLY VALIDATION
                setMobileValidation(defaultLength);

                // FORM SUBMIT
                const profileForm =
                    document.querySelector('#general form');

                if (profileForm) {

                    profileForm.addEventListener(
                        'submit',
                        function(e) {

                            const mobileInput =
                                document.getElementById('mobile_phone');

                            const maxLength =
                                parseInt(
                                    mobileInput.getAttribute('maxlength')
                                ) || 10;

                            const errorBox =
                                document.getElementById('mobileError');

                            // NUMBERS ONLY
                            mobileInput.value =
                                mobileInput.value.replace(/[^0-9]/g, '');

                            // VALIDATION
                            if (
                                mobileInput.value.length !== maxLength
                            ) {

                                e.preventDefault();

                                mobileInput.classList.add('is-invalid');

                                errorBox.innerText =
                                    `Please enter proper mobile number. Must be ${maxLength} digits.`;

                                mobileInput.focus();

                                return false;
                            }

                        }
                    );
                }

            }
        );

        // DROPDOWN
        function toggleDropdown(id) {

            document.getElementById(id)
                .classList.toggle('d-none');
        }

        // SELECT COUNTRY
        function selectCountry(id, code, length) {

            // COUNTRY ID
            document.getElementById('country_id').value = id;

            // COUNTRY CODE
            document.getElementById('country_code').value = code;

            // SHOW CODE
            document.querySelector(
                '#countryDropdown .dropdown-selected'
            ).innerText = code;

            // CLOSE
            document.getElementById('countryList')
                .classList.add('d-none');

            // SET MOBILE LENGTH
            setMobileValidation(length);
        }

        // SET MOBILE VALIDATION
        function setMobileValidation(length = 10) {

            const mobileInput =
                document.getElementById('mobile_phone');

            const helpText =
                document.getElementById('mobileHelpText');

            mobileInput.maxLength = length;

            // helpText.innerText =
            helpText.innerText =
    `Mobile number must be ${length} digits`;

            // REMOVE EXTRA DIGITS
            if (mobileInput.value.length > length) {

                mobileInput.value =
                    mobileInput.value.slice(0, length);
            }
        }

        // MOBILE VALIDATION
        function validateMobileLength(input) {

            // ONLY NUMBERS
            input.value =
                input.value.replace(/[^0-9]/g, '');

            const maxLength =
                parseInt(input.getAttribute('maxlength')) || 10;

            const errorBox =
                document.getElementById('mobileError');

            // REMOVE EXTRA DIGITS
            if (input.value.length > maxLength) {

                input.value =
                    input.value.slice(0, maxLength);
            }

            // VALIDATION
            if (
                input.value.length === maxLength
            ) {

                input.classList.remove('is-invalid');

                input.classList.add('is-valid');

                errorBox.innerText = '';

            } else {

                input.classList.remove('is-valid');

                input.classList.add('is-invalid');

                errorBox.innerText =
                    `Please enter proper mobile number. Must be ${maxLength} digits.`;
            }
        }

        // FILTER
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

        // CLOSE DROPDOWN
        document.addEventListener(
            'click',
            function(e) {

                let dropdown =
                    document.getElementById('countryDropdown');

                if (!dropdown.contains(e.target)) {

                    document.getElementById('countryList')
                        .classList.add('d-none');
                }
            }
        );
    </script>

@endsection



@section('jscontent')


@endsection
