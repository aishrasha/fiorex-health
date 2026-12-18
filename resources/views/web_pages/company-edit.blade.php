@extends('layout.dashboard_master')
@section('page_title', 'Edit Company')

@section('content')

    <style>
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
                <h5 class="fw-semibold mb-3">Edit Company</h5>

                <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- First Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company First Name *</label>
                            <input type="text" name="first_name" class="form-control"
                                value="{{ old('first_name', $company->first_name) }}" required>
                        </div>

                        {{-- Last Name --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Last Name</label>
                            <input type="text" name="last_name" class="form-control"
                                value="{{ old('last_name', $company->last_name) }}">
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $company->email) }}" required>
                        </div>

                        {{-- <div class="col-md-6 mb-3">
                            <label class="form-label">Mobile Phone</label>
                            <div class="input-group">

                                <input type="hidden" name="country_code" id="mobile_country_code"
                                    value="{{ old('country_code', $countryCodes->mobile ?? '+91') }}">

                                <div class="custom-dropdown" id="mobileDropdown">
                                    <div class="dropdown-selected" onclick="toggleDropdown('mobileList')">
                                        {{ old('country_code', $countryCodes->mobile ?? '+91') }}
                                    </div>

                                    <div class="dropdown-list d-none" id="mobileList">
                                        <input type="text" class="search-box" placeholder="Search..."
                                            onkeyup="filterDropdown(this, 'mobileOptions')">

                                        <div class="options" id="mobileOptions">
                                            @foreach ($countries as $country)
                                                <div class="option"
                                                    onclick="selectOption('{{ $country->code }}','mobile_country_code','mobileList','mobileDropdown')">
                                                    {{ $country->name }} ({{ $country->code }})
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <input type="text" name="mobile_phone"
                                    value="{{ old('mobile_phone', $company->mobile_phone) }}" class="form-control"
                                    placeholder="Enter mobile phone" maxlength="12">
                            </div>
                        </div> --}}

                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Mobile Phone
                            </label>

                            <div class="input-group">

                                <!-- COUNTRY CODE -->
                                <input type="hidden" name="country_code" id="mobile_country_code"
                                    value="{{ old('country_code', $countryCodes->mobile ?? '+91') }}">

                                <!-- DROPDOWN -->
                                <div class="custom-dropdown" id="mobileDropdown">

                                    <div class="dropdown-selected" onclick="toggleDropdown('mobileList')">

                                        {{ old('country_code', $countryCodes->mobile ?? '+91') }}

                                    </div>

                                    <div class="dropdown-list d-none" id="mobileList">

                                        <input type="text" class="search-box" placeholder="Search..."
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

                                <!-- MOBILE -->
                                <input type="text" name="mobile_phone" id="mobile_phone"
                                    value="{{ old('mobile_phone', $company->mobile_phone) }}" class="form-control"
                                    placeholder="Enter mobile phone" autocomplete="off">

                            </div>

                            <small id="phone_error" class="text-danger"></small>

                        </div>

                        {{-- Business Tax ID --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Business Tax ID</label>
                            <input type="text" name="business_tax_id" class="form-control" maxlength="15"
                                value="{{ old('business_tax_id', $company->business_tax_id) }}"
                                style="text-transform: uppercase" oninput="this.value=this.value.toUpperCase()">
                        </div>

                        {{-- Business Address --}}
                        <div class="col-12 mb-3">
                            <label class="form-label">Business Address</label>
                            <textarea name="business_address" class="form-control" rows="3">{{ old('business_address', $company->business_address) }}</textarea>
                        </div>

                        {{-- Company Logo --}}
                        {{-- <div class="col-12 mb-3">
                            <label class="form-label">Company Logo</label>
                            <input type="file" name="photo" class="form-control">
                            @if ($company->photo)
                                <img src="{{ asset('storage/' . $company->photo) }}" class="mt-2 rounded" width="70">
                            @endif
                        </div> --}}

                        <div class="col-12 mb-3">

                            <label class="form-label">
                                Company Logo
                            </label>

                            <input type="file" name="photo" class="form-control" id="photoInput" accept="image/*">

                            <!-- IMAGE PREVIEW -->
                            <div class="mt-3">

                                <img id="photoPreview"
                                    src="{{ $company->photo
                                        ? asset('storage/' . $company->photo)
                                        : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
                                    class="rounded shadow-sm border" width="120" style="object-fit:cover;">

                            </div>

                        </div>









                        {{-- Password (Optional on Edit) --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password (leave blank to keep same)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary"  id="submitBtn">
                            <i class="fa fa-save me-1"></i> Update Company
                        </button>

                        <a href="{{ route('companies.index') }}" class="btn btn-secondary ms-2">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>

{{-- 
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
    </script> --}}

    <script>

    let currentPhoneLength = 10;

    const phoneInput =
        document.getElementById('mobile_phone');

    const submitBtn =
    document.getElementById('submitBtn');

    // SET OLD COUNTRY LENGTH
    @foreach ($countries as $country)

        if (
            "{{ old('country_code', $countryCodes->mobile ?? '+91') }}"
            ===
            "{{ $country->code }}"
        ) {

            currentPhoneLength =
                parseInt(
                    "{{ $country->mobile_length }}"
                ) || 10;
        }

    @endforeach

    // maxlength
    phoneInput.maxLength =
        currentPhoneLength;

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

        currentPhoneLength =
            parseInt(length) || 10;

        // hidden
        document.getElementById(inputId)
            .value = code;

        // dropdown text
        document.querySelector(
            `#${dropdownId} .dropdown-selected`
        ).innerText = code;

        // maxlength
        phoneInput.maxLength =
            currentPhoneLength;

        // validate existing value
        validatePhone();

        // close
        document.getElementById(listId)
            .classList.add('d-none');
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
                txt.includes(filter)
                ? ""
                : "none";
        }
    }

    // outside click
    document.addEventListener('click', function(e) {

        if (!e.target.closest('.custom-dropdown')) {

            document.querySelectorAll('.dropdown-list')
                .forEach(el =>
                    el.classList.add('d-none')
                );
        }
    });

    // VALIDATION
    function validatePhone() {

        // only numbers
        phoneInput.value =
            phoneInput.value.replace(/\D/g, '');

        // limit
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

        // invalid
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

    // input event
    phoneInput.addEventListener(
        'input',
        validatePhone
    );

    // validate old value on load
    window.addEventListener(
        'load',
        validatePhone
    );

    // submit
    document.querySelector('form')
        .addEventListener('submit', function(e) {

            if (!validatePhone()) {

                e.preventDefault();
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

                        document.getElementById('photoPreview')
                            .src = event.target.result;
                    };

                    reader.readAsDataURL(file);
                }
            });
    </script>



@endsection
