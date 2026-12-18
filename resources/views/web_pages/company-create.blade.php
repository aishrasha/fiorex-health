@extends('layout.dashboard_master')
@section('page_title', 'Create Company')

@section('content')

    <style>
        select.form-select option {
            white-space: pre-line;
        }

        .custom-dropdown {
            position: relative;
            width: 80px;
            /* 🔥 SMALL WIDTH */
            flex-shrink: 0;
        }

        .dropdown-selected {
            border: 1px solid #ced4da;
            padding: 6px 8px;
            border-radius: 6px 0 0 6px;
            background: #f8f9fa;
            font-size: 16px;
            text-align: center;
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

            <div class="card p-4 shadow-sm">

                <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}"
                                placeholder="Enter company first name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" placeholder="Enter company last name"
                                class="form-control" value="{{ old('last_name') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                placeholder="Enter company email address" required>
                        </div>


                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Phone</label>

                            <div class="input-group">

                                <!-- Hidden -->
                                <input type="hidden" name="country_code" id="mobile_country_code">

                                <!-- SMALL DROPDOWN -->
                                <div class="custom-dropdown" id="mobileDropdown">
                                    <div class="dropdown-selected" onclick="toggleDropdown('mobileList')">
                                        +1
                                    </div>

                                    <div class="dropdown-list d-none" id="mobileList">
                                        <input type="text" class="search-box" placeholder="Search..."
                                            onkeyup="filterDropdown(this, 'mobileOptions')">

                                        <div class="options" id="mobileOptions">
                                            @foreach ($countries as $country)
                                                <div class="option"
                                                    onclick="selectOption(
                                                        '{{ $country->code }}',
                                                        '{{ $country->phone_length }}',
                                                        'mobile_country_code',
                                                        'mobileList',
                                                        'mobileDropdown'
                                                    )">

                                                    {{ $country->name }} ({{ $country->code }})
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <!-- PHONE INPUT -->
                                <input type="text" id="mobile_phone" name="mobile_phone" class="form-control"
                                    placeholder="Enter mobile phone">


                            </div>

                            <small id="phone_length_text" class="text-muted"></small>
                            <br>
                            <small id="phone_error" class="text-danger"></small>
                        </div> --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Mobile Phone
                            </label>

                            <div class="input-group">

                                <!-- Hidden Country Code -->
                                <input type="hidden" name="country_code" id="mobile_country_code" value="+1">

                                <!-- COUNTRY DROPDOWN -->
                                <div class="custom-dropdown" id="mobileDropdown">

                                    <div class="dropdown-selected" onclick="toggleDropdown('mobileList')">

                                        +1

                                    </div>

                                    <div class="dropdown-list d-none" id="mobileList">

                                        <input type="text" class="search-box" placeholder="Search country..."
                                            onkeyup="filterDropdown(this, 'mobileOptions')">

                                        <div class="options" id="mobileOptions">

                                            @foreach ($countries as $country)
                                                <div class="option"
                                                    onclick="selectOption(
                                                        '{{ $country->code }}',
                                                        '{{ $country->mobile_length }}',
                                                        'mobile_country_code',
                                                        'mobileList',
                                                        'mobileDropdown'
                                                    )">

                                                    {{ $country->name }}
                                                    ({{ $country->code }})
                                                </div>
                                            @endforeach

                                        </div>

                                    </div>

                                </div>

                                <!-- MOBILE INPUT -->
                                <input type="text" id="mobile_phone" name="mobile_phone" class="form-control"
                                    placeholder="Enter mobile number" autocomplete="off" value="{{ old('mobile_phone') }}">

                            </div>
                            {{-- 
                            <small id="phone_length_text" class="text-muted">
                                Required length: 10 digits
                            </small> --}}

                            <br>

                            <small id="phone_error" class="text-danger"></small>

                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Business Tax ID</label>
                            <input type="text" name="business_tax_id" class="form-control" maxlength="15"
                                value="{{ old('business_tax_id') }}" style="text-transform: uppercase"
                                placeholder="Enter GST / Tax ID" oninput="this.value=this.value.toUpperCase()">
                        </div>

                        {{-- <div class="col-12 mb-3">
                            <label class="form-label">Business Address</label>
                            <textarea name="business_address" placeholder="Enter complete business address" class="form-control" rows="3">{{ old('business_address') }}</textarea>
                        </div> --}}

                        <div class="col-12 mb-3">

                            <label class="form-label">
                                Business Address
                            </label>

                            <textarea name="business_address" id="business_address" class="form-control" rows="3"
                                placeholder="Enter complete business address" value="{{ old('business_address') }}"></textarea>

                            <small id="address_error" class="text-danger"></small>

                        </div>

                        {{-- <div class="col-12 mb-3">
                            <label class="form-label">Company Logo</label>
                            <input type="file" name="photo" class="form-control">
                        </div> --}}

                        <div class="col-12 mb-3">

                            <label class="form-label">
                                Company Logo
                            </label>

                            <input type="file" name="photo" class="form-control" id="photoInput" accept="image/*">

                            <!-- IMAGE PREVIEW -->
                            <div class="mt-3">

                                <img id="photoPreview" src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                                    width="120" class="rounded shadow-sm border"
                                    style="object-fit:cover; display:none;">

                            </div>

                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" id="password" placeholder="Enter password" class="form-control" minlength="8" maxlength="15">
                            <small class="text-danger" id="password_error"></small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" name="password_confirmation" id="confirm_password"
                                class="form-control" minlength="8" maxlength="15" placeholder="Enter confirm password" required>
                            <small class="text-danger" id="confirm_password_error"></small>
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary" id="submitBtn">
                            <i class="fa fa-save me-1"></i> Create Company
                        </button>

                        <a href="{{ route('companies.index') }}" class="btn btn-secondary ms-2">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const form = document.querySelector("form");
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("confirm_password");

            const passwordError = document.getElementById("password_error");
            const confirmPasswordError = document.getElementById("confirm_password_error");

            form.addEventListener("submit", function(e) {

                let isValid = true;

                // Reset errors
                passwordError.innerText = "";
                confirmPasswordError.innerText = "";

                // ✅ Password length check
                if (password.value.length < 8) {
                    passwordError.innerText = "Password must be at least 8 characters";
                    isValid = false;
                }

                // ✅ Confirm password match check
                if (password.value !== confirmPassword.value) {
                    confirmPasswordError.innerText = "Passwords do not match";
                    isValid = false;
                }

                // ❌ Stop form submit
                if (!isValid) {
                    e.preventDefault();
                }

            });

        });
    </script>

    {{-- <script>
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

        // close when click outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.custom-dropdown')) {
                document.querySelectorAll('.dropdown-list').forEach(el => el.classList.add('d-none'));
            }
        });
    </script> --}}

    {{-- <script>
        let currentPhoneLength = 10;

        function toggleDropdown(id) {

            document.getElementById(id)
                .classList.toggle('d-none');
        }

        function selectOption(
            code,
            length,
            inputId,
            listId,
            dropdownId
        ) {

            currentPhoneLength = parseInt(length);

            // set hidden code
            document.getElementById(inputId).value = code;

            // dropdown text
            document.querySelector(
                `#${dropdownId} .dropdown-selected`
            ).innerText = code;

            // phone input
            const phoneInput =
                document.getElementById('mobile_phone');

            phoneInput.value = '';

            phoneInput.maxLength = currentPhoneLength;

            // helper text
            document.getElementById('phone_length_text')
                .innerText =
                `Required length: ${currentPhoneLength} digits`;

            // close dropdown
            document.getElementById(listId)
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

        // close dropdown outside click
        document.addEventListener('click', function(e) {

            if (!e.target.closest('.custom-dropdown')) {

                document.querySelectorAll('.dropdown-list')
                    .forEach(el => el.classList.add('d-none'));
            }
        });

        // PHONE VALIDATION
        document.getElementById('mobile_phone')
            .addEventListener('input', function() {

                // allow only numbers
                this.value = this.value.replace(/\D/g, '');

                // stop typing after limit
                if (this.value.length > currentPhoneLength) {

                    this.value =
                        this.value.slice(0, currentPhoneLength);
                }

                const error =
                    document.getElementById('phone_error');

                if (
                    this.value.length > 0 &&
                    this.value.length < currentPhoneLength
                ) {

                    error.innerText =
                        `Mobile number must be ${currentPhoneLength} digits`;

                } else {

                    error.innerText = '';
                }
            });

        // ADDRESS VALIDATION
        document.getElementById('business_address')
            .addEventListener('input', function() {

                const value = this.value;

                const emailPattern =
                    /[a-zA-Z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i;

                const error =
                    document.getElementById('address_error');

                if (emailPattern.test(value)) {

                    error.innerText =
                        'Email addresses are not allowed in business address';

                } else {

                    error.innerText = '';
                }
            });
    </script> --}}

    {{-- <script>
        let currentPhoneLength = 10;

        function toggleDropdown(id) {

            document.getElementById(id)
                .classList.toggle('d-none');
        }

        function selectOption(
            code,
            length,
            inputId,
            listId,
            dropdownId
        ) {

            currentPhoneLength = parseInt(length) || 10;

            // hidden country code
            document.getElementById(inputId).value = code;

            // dropdown selected text
            document.querySelector(
                `#${dropdownId} .dropdown-selected`
            ).innerText = code;

            // mobile input
            const phoneInput =
                document.getElementById('mobile_phone');

            phoneInput.value = '';

            // set maxlength
            phoneInput.maxLength =
                currentPhoneLength;

            // helper text
            const helper =
                document.getElementById('phone_length_text');

            if (helper) {

                helper.innerText =
                    `Required length: ${currentPhoneLength} digits`;
            }

            // remove old error
            document.getElementById('phone_error')
                .innerText = '';

            // close dropdown
            document.getElementById(listId)
                .classList.add('d-none');
        }

        function filterDropdown(input, listId) {

            let filter = input.value.toLowerCase();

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

        // close dropdown outside
        document.addEventListener('click', function(e) {

            if (!e.target.closest('.custom-dropdown')) {

                document.querySelectorAll('.dropdown-list')
                    .forEach(el =>
                        el.classList.add('d-none')
                    );
            }
        });

        // MOBILE VALIDATION
        const phoneInput =
            document.getElementById('mobile_phone');

        phoneInput.addEventListener('input', function() {

            // only numbers
            this.value =
                this.value.replace(/\D/g, '');

            // stop after limit
            if (
                this.value.length >
                currentPhoneLength
            ) {

                this.value =
                    this.value.slice(
                        0,
                        currentPhoneLength
                    );
            }

            const error =
                document.getElementById('phone_error');

            // validation
            if (
                this.value.length > 0 &&
                this.value.length != currentPhoneLength
            ) {

                error.innerText =
                    `Mobile number must be exactly ${currentPhoneLength} digits`;

            } else {

                error.innerText = '';
            }
        });

        // FORM SUBMIT VALIDATION
        document.querySelector('form')
            .addEventListener('submit', function(e) {

                const phone =
                    phoneInput.value.trim();

                const error =
                    document.getElementById('phone_error');

                // empty
                if (phone === '') {

                    error.innerText =
                        'Mobile number is required';

                    e.preventDefault();

                    return;
                }

                // wrong length
                if (
                    phone.length != currentPhoneLength
                ) {

                    error.innerText =
                        `Please enter proper ${currentPhoneLength} digit mobile number`;

                    e.preventDefault();

                    return;
                }

            });
    </script> --}}

    <script>

    let currentPhoneLength = 10;

    const submitBtn =
        document.getElementById('submitBtn');

    function toggleDropdown(id) {

        document.getElementById(id)
            .classList.toggle('d-none');
    }

    function selectOption(
        code,
        length,
        inputId,
        listId,
        dropdownId
    ) {

        currentPhoneLength = parseInt(length) || 10;

        // hidden country code
        document.getElementById(inputId).value = code;

        // dropdown selected text
        document.querySelector(
            `#${dropdownId} .dropdown-selected`
        ).innerText = code;

        // mobile input
        const phoneInput =
            document.getElementById('mobile_phone');

        // REMOVE THIS IF YOU DO NOT WANT CLEAR
        // phoneInput.value = '';

        // set maxlength
        phoneInput.maxLength =
            currentPhoneLength;

        // helper text
        const helper =
            document.getElementById('phone_length_text');

        if (helper) {

            helper.innerText =
                `Required length: ${currentPhoneLength} digits`;
        }

        // remove old error
        document.getElementById('phone_error')
            .innerText = '';

        // validate again
        validatePhone();

        // close dropdown
        document.getElementById(listId)
            .classList.add('d-none');
    }

    function filterDropdown(input, listId) {

        let filter = input.value.toLowerCase();

        let options =
            document.getElementById(listId)
            .getElementsByClassName('option');

        for (let i = 0; i < options.length; i++) {

            let txt =
                options[i].innerText.toLowerCase();

            options[i].style.display =
                txt.includes(filter)
                ? ""
                : "none";
        }
    }

    // close dropdown outside
    document.addEventListener('click', function(e) {

        if (!e.target.closest('.custom-dropdown')) {

            document.querySelectorAll('.dropdown-list')
                .forEach(el =>
                    el.classList.add('d-none')
                );
        }
    });

    // MOBILE INPUT
    const phoneInput =
        document.getElementById('mobile_phone');

    // VALIDATION FUNCTION
    function validatePhone() {

        // only numbers
        phoneInput.value =
            phoneInput.value.replace(/\D/g, '');

        // stop after limit
        if (
            phoneInput.value.length >
            currentPhoneLength
        ) {

            phoneInput.value =
                phoneInput.value.slice(
                    0,
                    currentPhoneLength
                );
        }

        const error =
            document.getElementById('phone_error');

        // empty
        if (phoneInput.value.length === 0) {

            error.innerText =
                'Mobile number is required';

            submitBtn.disabled = true;

            return false;
        }

        // wrong length
        if (
            phoneInput.value.length !=
            currentPhoneLength
        ) {

            error.innerText =
                `Mobile number must be exactly ${currentPhoneLength} digits`;

            submitBtn.disabled = true;

            return false;
        }

        // valid
        error.innerText = '';

        submitBtn.disabled = false;

        return true;
    }

    // INPUT EVENT
    phoneInput.addEventListener(
        'input',
        validatePhone
    );

    // FORM SUBMIT VALIDATION
    document.querySelector('form')
        .addEventListener('submit', function(e) {

            if (!validatePhone()) {

                e.preventDefault();

                return;
            }

        });

</script>

    <script>
        document.getElementById('photoInput')
            .addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (file) {

                    const reader = new FileReader();

                    reader.onload = function(event) {

                        const preview =
                            document.getElementById('photoPreview');

                        preview.src = event.target.result;

                        preview.style.display = 'block';
                    };

                    reader.readAsDataURL(file);
                }
            });
    </script>

@endsection
