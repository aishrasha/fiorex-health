@extends('layout.dashboard_master')
@section('page_title', 'Create New Medical Pickup')
@section('content')
    <style>

        .select2-container--default .select2-selection--single {
    border: 1px solid #ced4da;
}

.is-invalid + .select2-container .select2-selection--single {
    border-color: #dc3545 !important;
}
        .is-invalid {
            border-color: #dc3545 !important;
        }

        .validation-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 4px;
            display: block;
        }

        .phone-wrapper {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .custom-country-dropdown {
            position: relative;
            width: 80px;
            flex-shrink: 0;
        }

        .country-selected {
            height: 42px;
            border: 1px solid #dbe2ea;
            border-radius: 10px;
            padding: 0 12px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            font-weight: 500;
        }

        .country-list {
            position: absolute;
            top: 48px;
            left: 0;
            width: 280px;
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            z-index: 9999;
            overflow: hidden;
        }

        .country-search {
            padding: 12px;
            border-bottom: 1px solid #eef2f7;
        }

        .country-search input {
            width: 100%;
            border: 1px solid #dbe2ea;
            border-radius: 10px;
            height: 40px;
            padding: 0 12px;
            outline: none;
        }

        .country-options {
            max-height: 250px;
            overflow-y: auto;
        }

        .country-option {
            padding: 10px 14px;
            cursor: pointer;
            transition: 0.2s;
            font-size: 14px;
        }

        .country-option:hover {
            background: #f1f5f9;
        }

        .phone-input {
            flex: 1;
        }


        .temp-options {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .temp-radio {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        .temp-radio input {
            accent-color: #0dcaf0;
        }

        /* TOGGLE */
        .switch {
            position: relative;
            width: 40px;
            height: 20px;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            background: #ccc;
            border-radius: 20px;
            width: 100%;
            height: 100%;
            transition: 0.3s;
        }

        .slider::before {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            background: #fff;
            border-radius: 50%;
            top: 2px;
            left: 2px;
            transition: 0.3s;
        }

        .switch input:checked+.slider {
            background: #0dcaf0;
        }

        .switch input:checked+.slider::before {
            transform: translateX(20px);
        }
    </style>
    <!-- Main Content -->
    <div class="sub-content px-2 mt-4 py-4 px-md-4">
        <div class="container-fluid px-0">
            <!-- Top Buttons -->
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


            <form id="createOrderForm" action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="row g-3">
                    <!-- LEFT SIDE: ORIGIN + DESTINATION -->
                    <div class="col-lg-7">

                        <input type="hidden" name="pickup_lat" id="pickup_lat">
                        <input type="hidden" name="pickup_lng" id="pickup_lng">

                        <input type="hidden" name="dropoff_lat" id="dropoff_lat">
                        <input type="hidden" name="dropoff_lng" id="dropoff_lng">


                        <!-- ORIGIN -->
                        <div class="card mb-3">
                            <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 title"><i class="fa-solid fa-location-dot icon-primary fs-5 me-2"></i>
                                    Pick Up Details</h5>

                            </div>
                            <div class="card-body">

                                <div class="row">

                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Facility <span class="text-danger">*</span>
                                        </label>

                                        <select name="pickup_facility_id" id="pickupFacility" class="select2 @error('pickup_facility_id') is-invalid @enderror" required>
                                            <option value="">Select Facility</option>

                                            @foreach ($pickupFacilities as $facilitie)
                                                <option value="{{ $facilitie->id }}"
                                                    {{ old('pickup_facility_id') == $facilitie->id ? 'selected' : '' }}
                                                    data-address="{{ $facilitie->address }}"
                                                    data-name="{{ $facilitie->name }}"
                                                    data-lat="{{ (float) $facilitie->latitude }}"
                                                    data-lng="{{ (float) $facilitie->longitude }}"
                                                    data-departments="{{ $facilitie->departments }}">
                                                    {{ $facilitie->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        @error('pickup_facility_id')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror
                                    </div>

                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Department <span class="text-danger">*</span>
                                        </label>
                                        <select name="pickup_department" id="pickupDepartment" class="select2 @error('pickup_department') is-invalid @enderror" required>
                                            <option value="">Select Department</option>
                                        </select>

                                        @error('pickup_department')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror
                                    </div>

                                </div>


                                <div class="mb-2">
                                    <label class="form-label d-block title fw-semibold">Pickup Address <span
                                            class="text-danger">*</span> </label>
                                    <input id="origin-input" type="text" name="pickup_address" class="form-control @error('pickup_address') is-invalid @enderror"
                                        placeholder="Enter pickup address" autocomplete="off"
                                        value="{{ old('pickup_address') }}" required>

                                        @error('pickup_address')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror
                                </div>

                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">Contact Name</label>
                                        <input type="text" name="contact_name" id="pickupContactName"
                                            class="form-control" placeholder="Enter contact name"
                                            value="{{ old('contact_name') }}">
                                    </div>
                                    {{-- <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold">Contact Phone</label>

                                        <div class="phone-wrapper">
                                            <select name="pickup_country_code" id="pickup_country_code"
                                                class="form-select phone-code select2-country">

                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->code }}"
                                                        data-name="{{ strtolower($country->name) }}"
                                                        data-code="{{ $country->code }}"
                                                        {{ $country->code == '1' ? 'selected' : '' }}>

                                                        {{ $country->code }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="text" name="pickup_phone" id="pickup_phone"
                                                class="form-control phone-input" placeholder="Enter phone number">
                                        </div>

                                        <div id="pickup_phone_error" class="text-danger small mt-1 d-none"></div>
                                    </div> --}}
                                    <div class="col-6 mb-3">

                                        <label class="form-label fw-semibold title fw-semibold">
                                            Contact Phone
                                        </label>

                                        <div class="phone-wrapper">

                                            <!-- COUNTRY DROPDOWN -->
                                            <div class="custom-country-dropdown">

                                                <!-- HIDDEN INPUT -->
                                                <input type="hidden" name="pickup_country_code" id="pickup_country_code"
                                                    value="+1">

                                                <!-- SELECTED -->
                                                <div class="country-selected"
                                                    onclick="toggleCountryDropdown('pickupCountryList')">

                                                    <span id="pickupSelectedCode">
                                                        +1
                                                    </span>

                                                    <i class="fa fa-chevron-down small"></i>

                                                </div>

                                                <!-- DROPDOWN -->
                                                <div class="country-list d-none" id="pickupCountryList">

                                                    <!-- SEARCH -->
                                                    <div class="country-search">

                                                        <input type="text" placeholder="Search country/code"
                                                            onkeyup="filterCountry(this, 'pickupCountryOptions')">

                                                    </div>

                                                    <!-- OPTIONS -->
                                                    <div class="country-options" id="pickupCountryOptions">

                                                        @foreach ($countries as $country)
                                                            <div class="country-option"
                                                                data-search="
                                                                            {{ strtolower($country->name) }}
                                                                            {{ $country->code }}
                                                                        "
                                                                onclick="selectCountry(
                                                                            '{{ $country->code }}',
                                                                            'pickup_country_code',
                                                                            'pickupSelectedCode',
                                                                            'pickupCountryList'
                                                                        )">

                                                                {{ $country->name }}

                                                                ({{ $country->code }})
                                                            </div>
                                                        @endforeach

                                                    </div>

                                                </div>

                                            </div>

                                            <!-- PHONE -->
                                            <input type="text" name="pickup_phone" id="pickup_phone"
                                                class="form-control phone-input @error('pickup_phone') is-invalid @enderror" placeholder="Enter phone number"
                                                value="{{ old('pickup_phone') }}">

                                                @error('pickup_phone')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror

                                        </div>

                                        <!-- ERROR -->
                                        <div id="pickup_phone_error" class="text-danger small mt-1 d-none">
                                        </div>

                                    </div>
                                </div>

                                <label class="form-label d-block title fw-bold">Pickup Time</label>

                                <div class="mb-3">
                                    <!-- Ready Now -->
                                    <input type="radio" class="btn-check pickup-option" name="pickup" id="readyNow"
                                        value="0" checked>
                                    <label class="btn btn-outline-primary" for="readyNow">Ready Now</label>

                                    <!-- Schedule Later -->
                                    <input type="radio" class="btn-check pickup-option" name="pickup"
                                        id="scheduleLater" value="1">
                                    <label class="btn btn-outline-primary ms-2" for="scheduleLater">Schedule Later</label>
                                </div>

                                <!-- Date Time Field -->
                                <div class="col-12 mb-3 d-none" id="pickupDateSection">
                                    <input type="text" name="pickup_datetime" id="pickupDatetime"
                                        class="form-control shadow-none flatpickr-datetime"
                                        placeholder="Select date & time">
                                </div>



                                <label class="form-label d-block title fw-semibold">Industry <span
                                        class="text-danger">*</span></label>


                                <div class="mb-3 d-flex flex-wrap gap-2">
                                    @foreach ($industries as $industry)
                                        <input type="radio" class="btn-check" name="industry_id"
                                            id="industry-{{ $industry->id }}" value="{{ $industry->id }}"
                                            @if ($loop->first) checked @endif>
                                        <label class="btn btn-outline-primary my-1" for="industry-{{ $industry->id }}">
                                            {{ $industry->name }}
                                        </label>
                                    @endforeach
                                </div>
                                <label class="form-label d-block title fw-semibold">Services <span
                                        class="text-danger">*</span></label>


                                <div class="mb-3 d-flex flex-wrap gap-2">
                                    @foreach ($services as $service)
                                        <input type="radio" class="btn-check" name="service_id"
                                            id="service-{{ $service->id }}" value="{{ $service->id }}"
                                            {{ old('service_id', $loop->first ? $service->id : '') == $service->id ? 'checked' : '' }}
                                            @if ($loop->first) checked @endif>
                                        <label class="btn btn-outline-primary my-1" for="service-{{ $service->id }}">
                                            {{ $service->name }}
                                        </label>
                                    @endforeach
                                </div>
                                <!-- ===== PICKUP STEPS ===== -->
                                <div class="col-12 mt-4">
                                    <span class="form-label d-block title fw-semibold">Pick-up Steps</span>
                                    <ul id="instructionList" class="list-group rounded-3 row-gap-2">
                                        <li class="list-group-item d-flex align-items-center justify-content-between">
                                            <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                                            <input type="text" name="pickup_steps[]" class="form-control shadow-none"
                                                placeholder="Instruction">

                                            <button type="button"
                                                class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i
                                                    class="fa fa-trash"></i></button>
                                        </li>
                                        <li class="list-group-item d-flex align-items-center justify-content-between">
                                            <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                                            <input type="text" name="pickup_steps[]" class="form-control shadow-none"
                                                placeholder="Instruction">
                                            <button type="button"
                                                class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i
                                                    class="fa fa-trash"></i></button>
                                        </li>
                                    </ul>
                                    <button type="button" id="addInstruction"
                                        class="btn btn-outline-primary mt-3 add-btn">
                                        <i class="fa fa-plus"></i> Add Step
                                    </button>
                                </div>

                                <!-- Specimen / Item Type -->

                                <div class="col-12 mt-3">
                                    <label class="form-label d-block title fw-semibold">Specimen Details <span
                                            class="text-danger">*</span></label>
                                    <div class="mb-3">
                                        <select id="itemTypeSelect" name="item_type_id" class="select2 @error('item_type_id') is-invalid @enderror">
                                            <option value="">Specimen type</option>
                                            @foreach ($itemTypes as $type)
                                                <option value="{{ $type->id }}"{{ old('item_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                            @endforeach
                                        </select>

                                         @error('item_type_id')
        <small class="validation-error">
            {{ $message }}
        </small>
    @enderror
                                    </div>

                                    <!-- Input shows only if "Other" is selected -->
                                    <input type="text" id="otherItemInput"
                                        class="form-control shadow-none mt-2 d-none"
                                        placeholder="Please specify other item type" />

                                    <!-- Hidden input to store final value -->
                                    <input type="hidden" id="selectedItemType" name="selected_item_type"
                                        value="" />
                                </div>

                                <div class="col-12">
                                    <label class="form-label d-block title fw-semibold">
                                        Temperature Details <span class="text-danger">*</span>
                                    </label>

                                    <!-- RADIO OPTIONS (Dynamic) -->
                                    <div class="temp-options">

                                        @foreach ($temperatureOptions as $temp)
                                            <label class="temp-radio">
                                                <input type="radio" name="temperature_option_id"
                                                    value="{{ $temp->id }}" {{ $loop->first ? 'checked' : '' }}>

                                                <span>{{ $temp->temperature_name }}</span>
                                            </label>
                                        @endforeach

                                    </div>

                                    <!-- TOGGLE -->
                                    <div class="mt-3 d-flex align-items-center gap-2">

                                        <!-- Hidden default -->
                                        <input type="hidden" name="temperature_required" value="0">

                                        <label class="switch">
                                            <input type="checkbox" name="temperature_required" value="1">
                                            <span class="slider"></span>
                                        </label>

                                        <span>Temperature Logger Required</span>

                                    </div>

                                </div>
                                <div class="my-3">
                                    <label for="packageCount" class="form-label d-block title fw-semibold">Package
                                        Count<span class="text-danger">*</span></label>
                                    {{-- <input type="number" name="package_count" class="form-control shadow-none"
                                        id="packageCount" name="packageCount" placeholder="Enter package count"> --}}
                                    <input type="number" name="package_count" id="packageCount"
                                        class="form-control shadow-none" placeholder="Enter package count" min="1"
                                        step="1" inputmode="numeric" min="1" max="1000" maxlength="4"  value="{{ old('package_count') }}"
                                        required>

                                        @error('package_count')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror
                                </div>


                            </div>
                        </div>

                        <!-- DESTINATION -->
                        <div class="card">
                            <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 title"> <i class="fa-solid fa-map-pin me-2 fs-5 icon-primary"></i>
                                    Drop off Details</h5>

                            </div>

                            <div class="card-body">

                                <div class="row">

                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Facility <span class="text-danger">*</span>
                                        </label>

                                        <select name="dropoff_facility_id" id="dropoffFacility" class="select2 @error('dropoff_facility_id') is-invalid @enderror" required>
                                            <option value="">Select Facility</option>

                                            @foreach ($dropoffFacilities as $facilitie)
                                                <option value="{{ $facilitie->id }}"
                                                    {{ old('dropoff_facility_id') == $facilitie->id ? 'selected' : '' }}
                                                    data-address="{{ $facilitie->address }}"
                                                    data-name="{{ $facilitie->name }}"
                                                    data-lat="{{ (float) $facilitie->latitude }}"
                                                    data-lng="{{ (float) $facilitie->longitude }}"
                                                    data-departments="{{ $facilitie->departments }}">
                                                    {{ $facilitie->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                         @error('dropoff_facility_id')
        <small class="validation-error">
            {{ $message }}
        </small>
    @enderror
                                    </div>

                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Department <span class="text-danger">*</span>
                                        </label>

                                        <div class="mb-3">
                                            <select name="dropoff_department" id="dropoffDepartment" class="select2 @error('dropoff_department') is-invalid @enderror"
                                                required>
                                                <option value="">Select Department</option>
                                            </select>

                                             @error('dropoff_department')
            <small class="validation-error">
                {{ $message }}
            </small>
        @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="mb-2">
                                    <label class="form-label d-block title fw-semibold">Drop Address<span
                                            class="text-danger">*</span></label>
                                    {{-- <input id="destination-input" name="dropoff_address" type="text"
                                        class="form-control" placeholder="Enter destination address"> --}}
                                    <input id="destination-input" name="dropoff_address" type="text"
                                        class="form-control @error('dropoff_address') is-invalid @enderror" placeholder="Enter destination address"
                                        value="{{ old('dropoff_address') }}" autocomplete="off">

                                        @error('dropoff_address')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror
                                </div>

                                <div class="row">

                                    {{-- <div class="col-6 mb-3">
                                        <label class="form-label fw-semibold">Contact Number</label>

                                        <div class="phone-wrapper">
                                            <select name="dropoff_country_code" id="dropoff_country_code"
                                                class="form-select phone-code select2-country">

                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->code }}"
                                                        data-name="{{ strtolower($country->name) }}"
                                                        data-code="{{ $country->code }}"
                                                        {{ $country->code == '1' ? 'selected' : '' }}>

                                                        {{ $country->code }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="text" name="dropoff_contact" id="dropoff_phone"
                                                class="form-control phone-input" placeholder="Enter phone number">
                                        </div>

                                        <div id="dropoff_phone_error" class="text-danger small mt-1 d-none"></div>
                                    </div> --}}

                                    <div class="col-6 mb-3">

                                        <label class="form-label fw-semibold title fw-semibold">
                                            Contact Number
                                        </label>

                                        <div class="phone-wrapper">

                                            <!-- COUNTRY DROPDOWN -->
                                            <div class="custom-country-dropdown">

                                                <!-- HIDDEN INPUT -->
                                                <input type="hidden" name="dropoff_country_code"
                                                    id="dropoff_country_code" value="+1">

                                                <!-- SELECTED -->
                                                <div class="country-selected"
                                                    onclick="toggleCountryDropdown('dropCountryList')">

                                                    <span id="dropSelectedCode">
                                                        +1
                                                    </span>

                                                    <i class="fa fa-chevron-down small"></i>

                                                </div>

                                                <!-- DROPDOWN -->
                                                <div class="country-list d-none" id="dropCountryList">

                                                    <!-- SEARCH -->
                                                    <div class="country-search">

                                                        <input type="text" placeholder="Search country/code"
                                                            onkeyup="filterCountry(this, 'dropCountryOptions')">

                                                    </div>

                                                    <!-- OPTIONS -->
                                                    <div class="country-options" id="dropCountryOptions">

                                                        @foreach ($countries as $country)
                                                            <div class="country-option"
                                                                data-search="
                                                                        {{ strtolower($country->name) }}
                                                                        {{ $country->code }}
                                                                    "
                                                                onclick="selectCountry(
                                                                        '{{ $country->code }}',
                                                                        'dropoff_country_code',
                                                                        'dropSelectedCode',
                                                                        'dropCountryList'
                                                                    )">

                                                                {{ $country->name }}

                                                                ({{ $country->code }})
                                                            </div>
                                                        @endforeach

                                                    </div>

                                                </div>

                                            </div>

                                            <!-- PHONE -->
                                            <input type="text" name="dropoff_contact" id="dropoff_phone"
                                                class="form-control phone-input @error('dropoff_contact') is-invalid @enderror" placeholder="Enter phone number"
                                                value="{{ old('dropoff_contact') }}">

                                                @error('dropoff_contact')
    <small class="validation-error">
        {{ $message }}
    </small>
@enderror

                                        </div>

                                        <!-- ERROR -->
                                        <div id="dropoff_phone_error" class="text-danger small mt-1 d-none">
                                        </div>

                                    </div>

                                    <!-- RECIPIENT NAME -->
                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Recipient Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="recipient_name" class="form-control"
                                            placeholder="e.g. John Doe" required value="{{ old('recipient_name') }}">
                                    </div>

                                    <div class="row">

                                        <!-- SIGNATURE REQUIRED -->
                                        <div class="col-md-6 mb-3 d-flex justify-content-between align-items-center">
                                            <label class="form-label mb-0 ">Signature Required</label>

                                            <!-- Hidden default -->
                                            <input type="hidden" name="signature_required" value="0">

                                            <label class="switch">
                                                <input type="checkbox" name="signature_required" value="1">
                                                <span class="slider"></span>
                                            </label>
                                        </div>

                                        <!-- PHOTO REQUIRED -->
                                        <div class="col-md-6 mb-3 d-flex justify-content-between align-items-center">
                                            <label class="form-label mb-0">Photo Required</label>

                                            <!-- Hidden default -->
                                            <input type="hidden" name="photo_required" value="0">

                                            <label class="switch">
                                                <input type="checkbox" name="photo_required" value="1">
                                                <span class="slider"></span>
                                            </label>
                                        </div>

                                    </div>

                                </div>

                                {{-- <div class="mb-3">
                                    <label class="form-label d-block title fw-semibold">
                                        Delivery Options <span class="text-danger">*</span>
                                    </label>

                                    @foreach ($deliveryOptions as $option)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="delivery_option_id"
                                                value="{{ $option->id }}" id="delivery_{{ $option->id }}" required>
                                            <label class="form-check-label" for="delivery_{{ $option->id }}">
                                                {{ $option->delivery_name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div> --}}



                                {{-- <div class="mb-2">

                                    <label class="form-label d-block title fw-semibold">Delivery Date & Time</label>
                                    <input type="text" id="deliveryDatetime" name="delivery_datetime"
                                        class="form-control shadow-none flatpickr-datetime"
                                        placeholder="Select date & time">
                                </div> --}}



                                <!-- ===== PICKUP STEPS ===== -->
                                <div class="col-12 mt-4">
                                    <span class="form-label d-block title fw-semibold">Drop-off Steps</span>
                                    <ul id="dropOffInstructionList" class="list-group rounded-3 row-gap-2">
                                        <li class="list-group-item d-flex align-items-center justify-content-between">
                                            <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                                            <input type="text" name="dropoff_steps[]" class="form-control shadow-none"
                                                placeholder="Instruction">

                                            <button type="button"
                                                class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i
                                                    class="fa fa-trash"></i></button>
                                        </li>
                                        <li class="list-group-item d-flex align-items-center justify-content-between">
                                            <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                                            <input type="text" name="dropoff_steps[]" class="form-control shadow-none"
                                                placeholder="Instruction">
                                            <button type="button"
                                                class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i
                                                    class="fa fa-trash"></i></button>
                                        </li>
                                    </ul>
                                    <button type="button" id="addDropOffInstruction"
                                        class="btn btn-outline-primary mt-3 add-btn">
                                        <i class="fa fa-plus"></i> Add Step
                                    </button>
                                </div>

                                <!-- Notes -->
                                <div class="col-12 my-3">
                                    <label class="form-label d-block title fw-semibold">Additional Notes</label>
                                    <textarea class="form-control shadow-none" name="notes" rows="2"
                                        placeholder="Any special instructions, contact details, etc.">{{ old('notes') }}</textarea>
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- RIGHT SIDE: MAP + ORDER REVIEW -->
                    <div class="col-lg-5">

                        <div class="card mb-3">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Order Review</h5>
                            </div>
                            <div class="card-body">
                                <div id="map" style="height: 300px; width: 100%; border-radius: 4px;"></div>

                                <div class="mt-4">

                                    <div class="card shadow-sm border-0">
                                        <div class="card-body">

                                            <h5 class="fw-bold mb-3">Order Summary</h5>

                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Distance</span><span id="orderDistance">---</span>
                                            </div>

                                            <!-- ESTIMATED TIME -->
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Estimated Time</span>
                                                <span id="estimatedTime">--- </span>
                                            </div>

                                            <!-- SLA TYPE -->

                                            <h6 class="fw-bold mt-3 mb-2">Pricing Breakdown</h6>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Order Charge</span><span id="baseFare">---</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Rate</span><span id="ratePerKm">---</span>
                                            </div>
                                            {{-- <div class="d-flex justify-content-between mb-2">
                                                <span>Fuel Surcharge</span><span id="fuelCharge">---</span>
                                            </div> --}}

                                            <div class="d-flex justify-content-between mb-2">
                                                <span>SLA Type</span>
                                                <span id="slaType">
                                                    ---
                                                </span>
                                            </div>

                                            <div class="border-top pt-2">
                                                <h6 class="fw-bold">Order Total:<span id="orderTotal">---</span></h6>
                                            </div>

                                            <input type="hidden" name="distance" id="distanceField">
                                            <input type="hidden" name="base_fare" id="baseFareField">
                                            <input type="hidden" name="rate_per_km" id="ratePerKmField">
                                            <input type="hidden" name="fuel_surcharge" id="fuelField">
                                            <input type="hidden" name="total_amount" id="totalAmountField">


                                            <label class="form-label fw-bold mt-3">Choose Payment Method</label>

                                            <div class="form-check">
                                                <input class="form-check-input order-type" type="radio"
                                                    name="order_type" value="prepaid" id="prepaid" checked>

                                                <label class="form-check-label" for="prepaid">
                                                    <i class="fa-solid fa-credit-card me-1 icon-primary"></i>
                                                    Prepaid
                                                </label>
                                            </div>

                                            <!-- Cash On Delivery -->
                                            <div class="form-check mt-2">
                                                <input class="form-check-input order-type" type="radio"
                                                    name="order_type" value="cod" id="cod">

                                                <label class="form-check-label" for="cod">
                                                    <i class="fa-solid fa-money-bill-wave me-1 icon-primary"></i>
                                                    Cash on Delivery
                                                </label>
                                            </div>


                                            <input type="hidden" name="cod_amount" id="cod_amount" value="0">

                                            <!-- Buttons -->
                                            <div class="d-flex gap-2 mt-4">
                                                <button class="btn btn-success w-50" type="submit"
                                                    id="submitOrderBtn">Submit Order</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- <div class="card">
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            How to use the platform?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            To use our medical logistics platform, sign up as a hospital or
                                            supplier, log in, and you can start placing or receiving orders
                                            instantly.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                            aria-controls="collapseTwo">
                                            How to place an order?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Select the items you need from the supplier catalog, choose pick-up and
                                            drop-off locations, and confirm your order. You will receive a
                                            confirmation and tracking information immediately.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            How to track an order?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            You can track your order in real-time using the "Track Order" section.
                                            The map will show the current location of the delivery along with
                                            estimated arrival time.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFour">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                            aria-expanded="false" aria-controls="collapseFour">
                                            Can I cancel or modify an order?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse"
                                        aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, you can cancel or modify an order before it is picked up by the
                                            delivery team. Once the order is on the way, modifications may not be
                                            possible.
                                        </div>
                                    </div>
                                </div>

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingFive">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFive"
                                            aria-expanded="false" aria-controls="collapseFive">
                                            How do I receive notifications?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse"
                                        aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Notifications are sent via email and SMS for order confirmations,
                                            updates, and delivery status changes. Ensure your contact details are up
                                            to date in your profile.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div> --}}


                    </div>
            </form>
        </div>

    </div>

    <script>
        $(document).ready(function() {
            $('.select2').select2();

            // initialize flatpickr on elements that use the project's class
            // flatpickr(".flatpickr-datetime", {
            //     enableTime: true,
            //     dateFormat: "Y-m-d H:i",
            //     // minDate: "today"
            //     minDate: new Date().fp_incr(1) // tomorrow
            // });
        })



        // Sortable steps
        new Sortable(document.getElementById('instructionList'), {
            animation: 150,
            onEnd: numberInstructions
        });
        // Sortable drop off steps
        new Sortable(document.getElementById('dropOffInstructionList'), {
            animation: 150,
            onEnd: numberInstructions
        });

        // Add instruction
        $('#addInstruction').click(function() {
            $('#instructionList').append(`
          <li class="list-group-item d-flex align-items-center justify-content-between">
           <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                <input type="text" class="form-control shadow-none" placeholder="Instruction">
            <button type="button" class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i class="fa fa-trash"></i></button>
          </li>
        `);
            numberInstructions();
        });

        // Add drop-off instruction
        $('#addDropOffInstruction').click(function() {
            $('#dropOffInstructionList').append(`
          <li class="list-group-item d-flex align-items-center justify-content-between">
           <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                <input type="text" class="form-control shadow-none" placeholder="Instruction">
            <button type="button" class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i class="fa fa-trash"></i></button>
          </li>
        `);
            numberInstructions();
            dropOffNumberInstructions();
        });

        // Remove instruction
        $(document).on('click', '.remove-instruction', function() {
            $(this).closest('li').remove();
            numberInstructions();
            dropOffNumberInstructions();
        });

        // Numbering steps
        function numberInstructions() {
            $('#instructionList li').each(function(index) {
                $(this).find('.step-number').remove();
                $(this).prepend(`<strong class="step-number me-2">${index + 1}.</strong>`);
            });
        }

        function dropOffNumberInstructions() {
            $('#dropOffInstructionList li').each(function(index) {
                $(this).find('.step-number').remove();
                $(this).prepend(`<strong class="step-number me-2">${index + 1}.</strong>`);
            });
        }
        numberInstructions();
        dropOffNumberInstructions();
    </script>
    <!-- specimen type other -->
    <script>
        $(document).ready(function() {
            const $itemTypeSelect = $("#itemTypeSelect");
            const $otherItemInput = $("#otherItemInput");
            const $selectedItemInput = $("#selectedItemType");

            // On selection change
            $itemTypeSelect.on("change", function() {
                const val = $(this).val();
                if (val === "Other") {
                    $otherItemInput.removeClass("d-none").focus();
                    $selectedItemInput.val(""); // clear hidden until user types
                } else {
                    $otherItemInput.addClass("d-none");
                    $selectedItemInput.val(val);
                }
            });

            // On typing in the "Other" input
            $otherItemInput.on("input", function() {
                $selectedItemInput.val($(this).val().trim());
            });
        });
    </script>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <!-- Routing Machine -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

    {{-- <script>
        let map, routingControl;
        let pickupMarker, dropMarker;

        // ================= ICON =================
        function createLabelIcon(label, color) {
            return L.divIcon({
                className: "custom-marker",
                html: `
                <div style="position:relative; width:36px; height:46px;">
                    <div style="
                        width:36px;
                        height:36px;
                        background:${color};
                        border-radius:50% 50% 50% 0;
                        transform: rotate(-45deg);
                        position:absolute;
                        top:0;
                        left:0;
                        box-shadow:0 3px 8px rgba(0,0,0,0.25);
                    "></div>

                    <div style="
                        width:18px;
                        height:18px;
                        background:white;
                        border-radius:50%;
                        position:absolute;
                        top:9px;
                        left:9px;
                        // transform: rotate(45deg);
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-weight:600;
                        color:${color};
                        font-size:11px;
                    ">
                        ${label}
                    </div>
                </div>
            `,
                iconSize: [36, 46],
                iconAnchor: [18, 42]
            });
        }

        // ================= INIT MAP =================
        function initMap() {

            map = L.map('map').setView([28.6139, 77.2090], 12);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // CLICK MAP
            map.on('click', function(e) {

                if (!pickupMarker) {
                    pickupMarker = L.marker(e.latlng, {
                        draggable: false,
                        icon: createLabelIcon("A", "#1a73e8")
                    }).addTo(map);

                    pickupMarker.on('dragend', updatePickup);

                    updatePickup();

                } else if (!dropMarker) {
                    dropMarker = L.marker(e.latlng, {
                        draggable: false,
                        icon: createLabelIcon("B", "#ea4335")
                    }).addTo(map);

                    dropMarker.on('dragend', updateDrop);

                    updateDrop();
                }

                drawRoute();
                autoFitMap();
            });
        }

        // ================= REVERSE GEOCODE =================
        function getAddress(lat, lng, callback) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    callback(data.display_name || "");
                });
        }

        // ================= UPDATE PICKUP =================
        function updatePickup() {
            let latlng = pickupMarker.getLatLng();

            document.getElementById("pickup_lat").value = latlng.lat;
            document.getElementById("pickup_lng").value = latlng.lng;

            getAddress(latlng.lat, latlng.lng, function(address) {
                document.getElementById("origin-input").value = address;
            });

            drawRoute();
            autoFitMap();
        }

        // ================= UPDATE DROP =================
        function updateDrop() {
            let latlng = dropMarker.getLatLng();

            document.getElementById("dropoff_lat").value = latlng.lat;
            document.getElementById("dropoff_lng").value = latlng.lng;

            getAddress(latlng.lat, latlng.lng, function(address) {
                document.getElementById("destination-input").value = address;
            });

            drawRoute();
            autoFitMap();
        }

        // ================= AUTO FIT =================
        function autoFitMap() {
            if (pickupMarker && dropMarker) {
                let group = new L.featureGroup([pickupMarker, dropMarker]);
                map.fitBounds(group.getBounds().pad(0.3));
            }
        }

        // ================= DRAW ROUTE =================
        function drawRoute() {

            if (!pickupMarker || !dropMarker) return;

            if (routingControl) {
                map.removeControl(routingControl);
            }

            routingControl = L.Routing.control({
                waypoints: [
                    pickupMarker.getLatLng(),
                    dropMarker.getLatLng()
                ],
                routeWhileDragging: false,
                show: false,
                addWaypoints: false,
                draggableWaypoints: false,

                createMarker: function() {
                    return null;
                }
            }).addTo(map);

            routingControl.on('routesfound', function(e) {

                let route = e.routes[0];
                let distanceKm = (route.summary.totalDistance / 1000).toFixed(2);
                let durationMin = Math.round(route.summary.totalTime / 60);

                document.getElementById("orderDistance").innerText =
                    `${distanceKm} km `;

                // ✅ NEW: Estimated Time Display
                document.getElementById("estimatedTime").innerText =
                    durationMin + " mins";

                // PRICE API
                // fetch(`{{ route('price') }}?distance=${distanceKm}`)
                //     .then(res => res.json())
                //     .then(response => {

                //         if (!response.status || !response.data) return;

                //         let s = response.data;

                //         let base = parseFloat(s.base_fare);
                //         let rate = parseFloat(s.price_per_km);
                //         let fuel = parseFloat(s.fuel_surcharge);
                //         let minCharge = parseFloat(s.minimum_charge);

                //         let total = base + (distanceKm * rate) + fuel;

                //         if (total < minCharge) total = minCharge;

                //         total = total.toFixed(2);

                //         document.getElementById("baseFare").innerText = "{{ config('currency.symbol') }}" + base;
                //         document.getElementById("ratePerKm").innerText = "{{ config('currency.symbol') }}" + rate;
                //         document.getElementById("fuelCharge").innerText = "{{ config('currency.symbol') }}" + fuel;
                //         document.getElementById("orderTotal").innerText = "{{ config('currency.symbol') }}" + total;

                //         document.getElementById("distanceField").value = distanceKm;
                //         document.getElementById("totalAmountField").value = total;

                //         autoFitMap();
                //     });

                fetch(`{{ route('price') }}?distance=${distanceKm}`)
                    .then(res => res.json())
                    .then(response => {

                        if (!response.status || !response.data) return;

                        let s = response.data;

                        let total =
                            parseFloat(s.price || 0).toFixed(2);

                        let pricingType =
                            s.pricing_type ?? '-';

                        let commission =
                            parseFloat(
                                s.commission_percent || 0
                            ).toFixed(2);

                        let driver =
                            parseFloat(
                                s.driver_percent || 0
                            ).toFixed(2);


                        // ==================================
                        // SHOW DATA
                        // ==================================
                        document.getElementById(
                                "baseFare"
                            ).innerText =
                            "{{ config('currency.symbol') }}" + total;

                        document.getElementById(
                                "ratePerKm"
                            ).innerText =
                            pricingType;

                        // document.getElementById(
                        //         "fuelCharge"
                        //     ).innerText =
                        //     commission + "%";

                        document.getElementById(
                                "orderTotal"
                            ).innerText =
                            "{{ config('currency.symbol') }}" + total;


                        // ==================================
                        // HIDDEN FIELDS
                        // ==================================
                        document.getElementById(
                                "distanceField"
                            ).value =
                            distanceKm;

                        document.getElementById(
                                "totalAmountField"
                            ).value =
                            total;


                        autoFitMap();

                    });


            });
        }

        // ================= SEARCH =================
        function searchAddress(query, callback) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.length > 0) {
                        let place = data[0];
                        callback({
                            lat: parseFloat(place.lat),
                            lng: parseFloat(place.lon),
                            display_name: place.display_name
                        });
                    } else {
                        alert("Address not found");
                    }
                });
        }

        // PICKUP INPUT
        document.getElementById("origin-input").addEventListener("change", function() {

            let address = this.value;
            if (!address) return;

            searchAddress(address, function(result) {

                let latlng = L.latLng(result.lat, result.lng);

                if (!pickupMarker) {
                    pickupMarker = L.marker(latlng, {
                        draggable: true,
                        icon: createLabelIcon("A", "#1a73e8")
                    }).addTo(map);

                    pickupMarker.on('dragend', updatePickup);
                } else {
                    pickupMarker.setLatLng(latlng);
                }

                updatePickup();
                map.setView(latlng, 13);
            });
        });

        // DROP INPUT
        document.getElementById("destination-input").addEventListener("change", function() {

            let address = this.value;
            if (!address) return;

            searchAddress(address, function(result) {

                let latlng = L.latLng(result.lat, result.lng);

                if (!dropMarker) {
                    dropMarker = L.marker(latlng, {
                        draggable: true,
                        icon: createLabelIcon("B", "#ea4335")
                    }).addTo(map);

                    dropMarker.on('dragend', updateDrop);
                } else {
                    dropMarker.setLatLng(latlng);
                }

                updateDrop();
                map.setView(latlng, 13);
            });
        });

        // INIT
        document.addEventListener("DOMContentLoaded", initMap);
    </script> --}}

    <script>
    let map, routingControl;
    let pickupMarker, dropMarker;

    function createLabelIcon(label, color) {
        return L.divIcon({
            className: "custom-marker",
            html: `
                <div style="position:relative; width:36px; height:46px;">
                    <div style="
                        width:36px;
                        height:36px;
                        background:${color};
                        border-radius:50% 50% 50% 0;
                        transform: rotate(-45deg);
                        position:absolute;
                        top:0;
                        left:0;
                        box-shadow:0 3px 8px rgba(0,0,0,0.25);
                    "></div>

                    <div style="
                        width:18px;
                        height:18px;
                        background:white;
                        border-radius:50%;
                        position:absolute;
                        top:9px;
                        left:9px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-weight:600;
                        color:${color};
                        font-size:11px;
                    ">
                        ${label}
                    </div>
                </div>
            `,
            iconSize: [36, 46],
            iconAnchor: [18, 42]
        });
    }

    function initMap() {
        map = L.map('map', {
            dragging: true,
            doubleClickZoom: false,
            scrollWheelZoom: true,
            touchZoom: true,
            boxZoom: false
        }).setView([28.6139, 77.2090], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // No map click marker creation.
    }

    function autoFitMap() {
        if (pickupMarker && dropMarker) {
            let group = new L.featureGroup([pickupMarker, dropMarker]);
            map.fitBounds(group.getBounds().pad(0.3));
        }
    }

    function drawRoute() {
        if (!pickupMarker || !dropMarker) return;

        if (routingControl) {
            map.removeControl(routingControl);
        }

        routingControl = L.Routing.control({
            waypoints: [
                pickupMarker.getLatLng(),
                dropMarker.getLatLng()
            ],
            routeWhileDragging: false,
            show: false,
            addWaypoints: false,
            draggableWaypoints: false,
            createMarker: function() {
                return null;
            }
        }).addTo(map);

        routingControl.on('routesfound', function(e) {
            let route = e.routes[0];
            let distanceKm = (route.summary.totalDistance / 1000).toFixed(2);
            let durationMin = Math.round(route.summary.totalTime / 60);

            document.getElementById("orderDistance").innerText = `${distanceKm} km`;
            document.getElementById("estimatedTime").innerText = durationMin + " mins";

            fetch(`{{ route('price') }}?distance=${distanceKm}`)
                .then(res => res.json())
                .then(response => {
                    if (!response.status || !response.data) return;

                    let s = response.data;
                    let total = parseFloat(s.price || 0).toFixed(2);
                    let pricingType = s.pricing_type ?? '-';

                    document.getElementById("baseFare").innerText =
                        "{{ config('currency.symbol') }}" + total;

                    document.getElementById("ratePerKm").innerText =
                        pricingType;

                    document.getElementById("orderTotal").innerText =
                        "{{ config('currency.symbol') }}" + total;

                    document.getElementById("distanceField").value = distanceKm;
                    document.getElementById("totalAmountField").value = total;

                    autoFitMap();
                });
        });
    }

    function searchAddress(query, callback) {
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                if (data.length > 0) {
                    let place = data[0];

                    callback({
                        lat: parseFloat(place.lat),
                        lng: parseFloat(place.lon),
                        display_name: place.display_name
                    });
                } else {
                    alert("Address not found");
                }
            });
    }

    document.getElementById("origin-input").addEventListener("change", function() {
        let address = this.value;
        if (!address) return;

        searchAddress(address, function(result) {
            let latlng = L.latLng(result.lat, result.lng);

            document.getElementById("pickup_lat").value = result.lat;
            document.getElementById("pickup_lng").value = result.lng;

            if (!pickupMarker) {
                pickupMarker = L.marker(latlng, {
                    draggable: false,
                    icon: createLabelIcon("A", "#1a73e8")
                }).addTo(map);
            } else {
                pickupMarker.setLatLng(latlng);
            }

            map.setView(latlng, 13);
            drawRoute();
            autoFitMap();
        });
    });

    document.getElementById("destination-input").addEventListener("change", function() {
        let address = this.value;
        if (!address) return;

        searchAddress(address, function(result) {
            let latlng = L.latLng(result.lat, result.lng);

            document.getElementById("dropoff_lat").value = result.lat;
            document.getElementById("dropoff_lng").value = result.lng;

            if (!dropMarker) {
                dropMarker = L.marker(latlng, {
                    draggable: false,
                    icon: createLabelIcon("B", "#ea4335")
                }).addTo(map);
            } else {
                dropMarker.setLatLng(latlng);
            }

            map.setView(latlng, 13);
            drawRoute();
            autoFitMap();
        });
    });

    document.addEventListener("DOMContentLoaded", initMap);
</script>



    <script>
        $(document).ready(function() {

            // =============================
            // PICKUP FACILITY SELECT
            // =============================
            $('#pickupFacility').on('change', function() {

                let selected = $(this).find(':selected');

                let departments = selected.data('departments');

                console.log("Pickup Departments Raw:", departments);

                let departmentSelect = $('#pickupDepartment');

                // clear old
                departmentSelect.empty();
                departmentSelect.append('<option value="">Select Department</option>');

                if (departments) {

                    let deptArray = departments.split(',');

                    console.log("Pickup Departments Array:", deptArray);

                    deptArray.forEach(function(dept) {
                        let cleanDept = dept.trim();

                        console.log("Adding Pickup Dept:", cleanDept);

                        departmentSelect.append(
                            `<option value="${cleanDept}">${cleanDept}</option>`
                        );
                    });

                } else {
                    console.warn("No departments found for pickup facility");
                }

                // refresh select2 properly
                departmentSelect.val(null).trigger('change');

                // ================= MAP + DATA =================
                let address = selected.data('address');
                let name = selected.data('name');
                let lat = parseFloat(selected.data('lat'));
                let lng = parseFloat(selected.data('lng'));

                console.log("Pickup Data:", {
                    name,
                    address,
                    lat,
                    lng
                });

                if (isNaN(lat) || isNaN(lng)) {
                    console.error("Invalid Pickup Coordinates");
                    return;
                }

                // Fill fields
                if (name) $('#pickupContactName').val(name);
                if (address) $('#origin-input').val(address);

                $('#pickup_lat').val(lat);
                $('#pickup_lng').val(lng);

                let latlng = L.latLng(lat, lng);

                if (!pickupMarker) {
                    pickupMarker = L.marker(latlng, {
                        draggable: true,
                        icon: createLabelIcon("A", "#1a73e8")
                    }).addTo(map);

                    pickupMarker.on('dragend', function() {
                        let pos = pickupMarker.getLatLng();
                        $('#pickup_lat').val(pos.lat);
                        $('#pickup_lng').val(pos.lng);
                        drawRoute();
                    });

                } else {
                    pickupMarker.setLatLng(latlng);
                }

                map.setView(latlng, 13);
                drawRoute();
                autoFitMap();
            });

            // =============================
            // DROPOFF FACILITY SELECT
            // =============================
            $('#dropoffFacility').on('change', function() {

                let selected = $(this).find(':selected');

                let departments = selected.data('departments');

                console.log("Dropoff Departments Raw:", departments);

                let departmentSelect = $('#dropoffDepartment');

                departmentSelect.empty();
                departmentSelect.append('<option value="">Select Department</option>');

                if (departments) {

                    let deptArray = departments.split(',');

                    console.log("Dropoff Departments Array:", deptArray);

                    deptArray.forEach(function(dept) {
                        let cleanDept = dept.trim();

                        console.log("Adding Dropoff Dept:", cleanDept);

                        departmentSelect.append(
                            `<option value="${cleanDept}">${cleanDept}</option>`
                        );
                    });

                } else {
                    console.warn("No departments found for dropoff facility");
                }

                departmentSelect.val(null).trigger('change');

                // ================= MAP + DATA =================
                let address = selected.data('address');
                let name = selected.data('name');
                let lat = parseFloat(selected.data('lat'));
                let lng = parseFloat(selected.data('lng'));

                console.log("Dropoff Data:", {
                    name,
                    address,
                    lat,
                    lng
                });

                if (isNaN(lat) || isNaN(lng)) {
                    console.error("Invalid Drop Coordinates");
                    return;
                }

                if (name) $('input[name="recipient_name"]').val(name);
                if (address) $('#destination-input').val(address);

                $('#dropoff_lat').val(lat);
                $('#dropoff_lng').val(lng);

                let latlng = L.latLng(lat, lng);

                if (!dropMarker) {
                    dropMarker = L.marker(latlng, {
                        draggable: true,
                        icon: createLabelIcon("B", "#ea4335")
                    }).addTo(map);

                    dropMarker.on('dragend', function() {
                        let pos = dropMarker.getLatLng();
                        $('#dropoff_lat').val(pos.lat);
                        $('#dropoff_lng').val(pos.lng);
                        drawRoute();
                    });

                } else {
                    dropMarker.setLatLng(latlng);
                }

                map.setView(latlng, 13);
                drawRoute();
                autoFitMap();
            });

        });
    </script>

    {{-- <script>
        document.addEventListener("DOMContentLoaded", function() {

            const readyNow = document.getElementById('readyNow');
            const scheduleLater = document.getElementById('scheduleLater');
            const section = document.getElementById('pickupDateSection');
            const input = document.getElementById('pickupDatetime');

            let fp;

            function formatDateTime(date) {
                let yyyy = date.getFullYear();
                let mm = String(date.getMonth() + 1).padStart(2, '0');
                let dd = String(date.getDate()).padStart(2, '0');
                let hh = String(date.getHours()).padStart(2, '0');
                let min = String(date.getMinutes()).padStart(2, '0');

                return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
            }

            function initFlatpickr(minDateValue) {

                if (fp) {
                    fp.destroy();
                }

                fp = flatpickr("#pickupDatetime", {
                    enableTime: true,
                    dateFormat: "Y-m-d H:i",
                    minDate: minDateValue
                });
            }

            function togglePickup() {

                if (scheduleLater.checked) {

                    // ✅ SHOW FIELD
                    section.classList.remove('d-none');
                    input.setAttribute('required', true);

                    // 🚫 ONLY FUTURE (tomorrow)
                    // let tomorrow = new Date();
                    // tomorrow.setDate(tomorrow.getDate() + 1);
                    let tomorrow = new Date("{{ now()->addDay()->format('Y-m-d H:i:s') }}");

                    initFlatpickr(tomorrow);

                    console.log("Schedule Later → Select future date");

                } else {

                    // ❌ HIDE FIELD
                    section.classList.add('d-none');
                    input.removeAttribute('required');

                    // ✅ SET CURRENT DATETIME
                    // let now = new Date();
                    // input.value = formatDateTime(now);
                    let now = new Date("{{ now()->format('Y-m-d H:i:s') }}");
                    input.value = formatDateTime(now);

                    console.log("Ready Now → Auto set current time:", input.value);

                    // reset picker (optional)
                    initFlatpickr("today");
                }
            }

            // INIT
            togglePickup();

            // EVENTS
            readyNow.addEventListener('change', togglePickup);
            scheduleLater.addEventListener('change', togglePickup);

        });
    </script> --}}


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const readyNow = document.getElementById('readyNow');
            const scheduleLater = document.getElementById('scheduleLater');

            const section = document.getElementById('pickupDateSection');
            const input = document.getElementById('pickupDatetime');

            let fp;

            // =========================================
            // GET AMERICA CURRENT TIME
            // =========================================
            function getAmericaTime() {

                return new Date(
                    new Date().toLocaleString(
                        "en-US", {
                            timeZone: "America/New_York"
                        }
                    )
                );
            }

            // =========================================
            // FORMAT DATETIME
            // =========================================
            function formatDateTime(date) {

                let yyyy = date.getFullYear();

                let mm = String(
                    date.getMonth() + 1
                ).padStart(2, '0');

                let dd = String(
                    date.getDate()
                ).padStart(2, '0');

                let hh = String(
                    date.getHours()
                ).padStart(2, '0');

                let min = String(
                    date.getMinutes()
                ).padStart(2, '0');

                return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
            }

            // =========================================
            // INIT FLATPICKR
            // =========================================
            function initFlatpickr(defaultDate) {

                if (fp) {
                    fp.destroy();
                }

                fp = flatpickr("#pickupDatetime", {

                    enableTime: true,

                    dateFormat: "Y-m-d H:i",

                    minDate: "today",

                    defaultDate: defaultDate,

                    minuteIncrement: 1,

                    time_24hr: true
                });
            }

            // =========================================
            // READY NOW
            // =========================================
            function setReadyNow() {

                section.classList.add('d-none');

                input.removeAttribute('required');

                let now = getAmericaTime();

                input.value = formatDateTime(now);

                initFlatpickr(now);
            }

            // =========================================
            // SCHEDULE LATER
            // =========================================
            // function setScheduleLater() {

            //     section.classList.remove('d-none');

            //     input.setAttribute('required', true);

            //     // SHOW CURRENT TIME ONLY
            //     let now = getAmericaTime();

            //     input.value = formatDateTime(now);

            //     initFlatpickr(now);
            // }
            function setScheduleLater() {

                section.classList.remove('d-none');

                input.setAttribute('required', true);

                // CURRENT AMERICA TIME
                let now = getAmericaTime();

                // AUTO +5 MINUTES
                now.setMinutes(now.getMinutes() + 5);

                input.value = formatDateTime(now);

                initFlatpickr(now);
            }

            // =========================================
            // TOGGLE
            // =========================================
            function togglePickup() {

                if (scheduleLater.checked) {

                    setScheduleLater();

                } else {

                    setReadyNow();
                }
            }

            // =========================================
            // SERVICE CHANGE
            // =========================================
            document.querySelectorAll(
                'input[name="service_id"]'
            ).forEach(function(service) {

                service.addEventListener(
                    'change',
                    function() {

                        // Scheduled
                        if (this.value == "2") {

                            scheduleLater.checked = true;

                            setScheduleLater();
                        }

                        // Routed
                        else if (this.value == "3") {

                            scheduleLater.checked = true;

                            setScheduleLater();
                        }

                        // Stat
                        else {

                            readyNow.checked = true;

                            setReadyNow();
                        }
                    }
                );
            });

            readyNow.addEventListener(
                'change',
                togglePickup
            );

            scheduleLater.addEventListener(
                'change',
                togglePickup
            );

            togglePickup();

        });
    </script>

@endsection

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const slaType = document.getElementById("slaType");

        const readyNow = document.getElementById("readyNow");
        const scheduleLater = document.getElementById("scheduleLater");

        const pickupDatetime = document.getElementById("pickupDatetime");

        const statService = document.getElementById("service-1");
        const scheduledService = document.getElementById("service-2");
        const routedService = document.getElementById("service-3");

        const serviceInputs = document.querySelectorAll(
            'input[name="service_id"]'
        );

        // ==========================================
        // FORMAT DATE
        // ==========================================
        function formatDateTime(value) {
            if (!value) return "Select Time";

            let d = new Date(value);

            if (isNaN(d)) return value;

            return d.toLocaleString();
        }

        // ==========================================
        // AUTO SET DATE + TIME FOR ROUTED
        // ==========================================
        function setRouteDateTime() {
            let now = new Date();

            // +2 hours example
            now.setHours(now.getHours() + 2);

            let year = now.getFullYear();
            let month = String(now.getMonth() + 1).padStart(2, '0');
            let day = String(now.getDate()).padStart(2, '0');

            let hour = String(now.getHours()).padStart(2, '0');
            let minute = String(now.getMinutes()).padStart(2, '0');

            pickupDatetime.value =
                `${year}-${month}-${day}T${hour}:${minute}`;
        }

        // ==========================================
        // CHANGE SLA TEXT
        // ==========================================
        // function changeSLA() {
        //     const selected =
        //         document.querySelector(
        //             'input[name="service_id"]:checked'
        //         );

        //     if (!selected) {
        //         slaType.innerHTML = "---";
        //         return;
        //     }

        //     let serviceId = selected.value;

        //     // Scheduled
        //     if (serviceId == "2") {

        //         if (pickupDatetime.value) {
        //             slaType.innerHTML =
        //                 "Scheduled - " +
        //                 formatDateTime(pickupDatetime.value);
        //         } else {
        //             slaType.innerHTML =
        //                 "Scheduled - Select Time";
        //         }

        //         return;
        //     }

        //     // Routed
        //     if (serviceId == "3") {

        //         if (!pickupDatetime.value) {
        //             setRouteDateTime();
        //         }

        //         slaType.innerHTML =
        //             "Routed - " +
        //             formatDateTime(pickupDatetime.value);

        //         return;
        //     }

        //     // STAT
        //     if (serviceId == "1") {
        //         slaType.innerHTML =
        //             "Emergency";
        //     } else {
        //         slaType.innerHTML = "---";
        //     }
        // }

        function changeSLA() {

            const selected =
                document.querySelector(
                    'input[name="service_id"]:checked'
                );

            if (!selected) {

                slaType.innerHTML = "---";

                return;
            }

            let serviceId = selected.value;

            // ==========================================
            // AMERICA CURRENT TIME + 5 MIN
            // ==========================================
            let americaNow = new Date(
                new Date().toLocaleString(
                    "en-US", {
                        timeZone: "America/New_York"
                    }
                )
            );

            americaNow.setMinutes(
                americaNow.getMinutes() + 5
            );

            // ==========================================
            // FORMAT DATE
            // ==========================================
            let year = americaNow.getFullYear();

            let month = String(
                americaNow.getMonth() + 1
            ).padStart(2, '0');

            let day = String(
                americaNow.getDate()
            ).padStart(2, '0');

            let hour = String(
                americaNow.getHours()
            ).padStart(2, '0');

            let minute = String(
                americaNow.getMinutes()
            ).padStart(2, '0');

            let defaultTime =
                `${year}-${month}-${day}T${hour}:${minute}`;

            // ==========================================
            // SCHEDULED
            // ==========================================
            if (serviceId == "2") {

                pickupDatetime.value = defaultTime;

                slaType.innerHTML =
                    "Scheduled - " +
                    formatDateTime(defaultTime);

                return;
            }

            // ==========================================
            // ROUTED
            // ==========================================
            if (serviceId == "3") {

                pickupDatetime.value = defaultTime;

                slaType.innerHTML =
                    "Routed - " +
                    formatDateTime(defaultTime);

                return;
            }

            // ==========================================
            // STAT
            // ==========================================
            if (serviceId == "1") {

                slaType.innerHTML = "Emergency";

            } else {

                slaType.innerHTML = "---";
            }
        }

        // ==========================================
        // READY NOW CLICK
        // ==========================================
        readyNow.addEventListener("change", function() {

            const selected =
                document.querySelector(
                    'input[name="service_id"]:checked'
                );

            if (
                selected &&
                (selected.value == "2" || selected.value == "3")
            ) {
                statService.checked = true;
            }

            changeSLA();
        });

        // ==========================================
        // SCHEDULE LATER CLICK
        // ==========================================
        scheduleLater.addEventListener("change", function() {

            scheduledService.checked = true;

            changeSLA();
        });

        // ==========================================
        // SERVICE CLICK
        // ==========================================
        serviceInputs.forEach(function(input) {

            input.addEventListener("change", function() {

                let val = this.value;

                // Scheduled
                if (val == "2") {
                    scheduleLater.checked = true;
                }

                // Routed
                else if (val == "3") {

                    scheduleLater.checked = true;

                    setRouteDateTime();
                }

                // STAT
                else {
                    readyNow.checked = true;
                }

                changeSLA();
            });

        });

        pickupDatetime.addEventListener("change", changeSLA);
        pickupDatetime.addEventListener("input", changeSLA);

        changeSLA();

    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const orderTypes = document.querySelectorAll('.order-type');
        const codInput = document.getElementById('cod_amount');

        orderTypes.forEach(type => {
            type.addEventListener('change', function() {

                if (this.value === 'cod') {
                    codInput.value = 0; // ✅ COD → 0
                } else {
                    codInput.value = 0; // ✅ Prepaid → also 0 (safe)
                }
            });
        });

    });
</script>


{{-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        const submitBtn =
            document.getElementById("submitOrderBtn");

        const countryLengths = {

            @foreach ($countries as $country)

                "{{ $country->code }}": {{ $country->mobile_length ?? 10 }},
            @endforeach

        };

        console.log(
            "Country Lengths:",
            countryLengths
        );

    
        function getMaxLength(code) {

            return countryLengths[code] || 10;
        }

       
        function toggleSubmitButton() {

            const pickupValid =
                validatePickup();

            const dropoffValid =
                validateDropoff();

            if (
                pickupValid &&
                dropoffValid
            ) {

                submitBtn.disabled = false;

                submitBtn.classList.remove(
                    'btn-secondary'
                );

                submitBtn.classList.add(
                    'btn-success'
                );

            } else {

                submitBtn.disabled = true;

                submitBtn.classList.remove(
                    'btn-success'
                );

                submitBtn.classList.add(
                    'btn-secondary'
                );
            }
        }

        function setupPhoneValidation(
            phoneId,
            codeId,
            errorId
        ) {

            const phoneInput =
                document.getElementById(phoneId);

            const countryCodeInput =
                document.getElementById(codeId);

            const errorMsg =
                document.getElementById(errorId);

           
            function validate(showErrors = false) {

                let countryCode =
                    countryCodeInput.value;

                let maxLength =
                    getMaxLength(countryCode);

                let digits =
                    phoneInput.value.replace(/\D/g, "");

                // limit length
                phoneInput.value =
                    digits.slice(0, maxLength);

               
                if (digits.length === 0) {

                    phoneInput.classList.remove(
                        "is-valid",
                        "is-invalid"
                    );

                    if (showErrors) {

                        errorMsg.innerText =
                            "Phone number required";

                        errorMsg.classList.remove(
                            "d-none"
                        );

                        phoneInput.classList.add(
                            "is-invalid"
                        );

                    } else {

                        errorMsg.classList.add(
                            "d-none"
                        );
                    }

                    return false;
                }

              
                if (digits.length !== maxLength) {

                    if (showErrors) {

                        errorMsg.innerText =
                            `Enter valid ${maxLength}-digit mobile number`;

                        errorMsg.classList.remove(
                            "d-none"
                        );

                        phoneInput.classList.add(
                            "is-invalid"
                        );

                    }

                    phoneInput.classList.remove(
                        "is-valid"
                    );

                    return false;
                }

                
                errorMsg.classList.add(
                    "d-none"
                );

                phoneInput.classList.remove(
                    "is-invalid"
                );

                phoneInput.classList.add(
                    "is-valid"
                );

                return true;
            }

           
            phoneInput.addEventListener(
                "input",
                function() {

                    let maxLength =
                        getMaxLength(
                            countryCodeInput.value
                        );

                    // only numbers
                    this.value =
                        this.value
                        .replace(/\D/g, '')
                        .slice(0, maxLength);

                    validate(true);

                    toggleSubmitButton();
                }
            );

          
            phoneInput.addEventListener(
                "keydown",
                function(e) {

                    const allowedKeys = [

                        "Backspace",
                        "Delete",
                        "ArrowLeft",
                        "ArrowRight",
                        "Tab"

                    ];

                    if (
                        allowedKeys.includes(e.key) ||
                        e.ctrlKey ||
                        e.metaKey
                    ) {

                        return;
                    }

                    if (!/^[0-9]$/.test(e.key)) {

                        e.preventDefault();
                    }
                }
            );

            
            phoneInput.addEventListener(
                "paste",
                function(e) {

                    e.preventDefault();

                    let paste =
                        (
                            e.clipboardData ||
                            window.clipboardData
                        )
                        .getData("text")
                        .replace(/\D/g, "");

                    let maxLength =
                        getMaxLength(
                            countryCodeInput.value
                        );

                    this.value =
                        paste.slice(0, maxLength);

                    validate();

                    toggleSubmitButton();
                }
            );

           
            countryCodeInput.addEventListener(
                "change",
                function() {

                    phoneInput.value = "";

                    phoneInput.classList.remove(
                        "is-valid",
                        "is-invalid"
                    );

                    errorMsg.classList.add(
                        "d-none"
                    );

                    toggleSubmitButton();
                }
            );

            return validate;
        }

        
        const validatePickup =
            setupPhoneValidation(
                "pickup_phone",
                "pickup_country_code",
                "pickup_phone_error"
            );

        const validateDropoff =
            setupPhoneValidation(
                "dropoff_phone",
                "dropoff_country_code",
                "dropoff_phone_error"
            );

       
        toggleSubmitButton();

     
        const createOrderForm = document.getElementById("createOrderForm");

        if (createOrderForm) {
            createOrderForm.addEventListener(
                "submit",
                function(e) {

                    const pickupValid =
                        validatePickup(true);

                    const dropoffValid =
                        validateDropoff(true);

                    if (
                        !pickupValid ||
                        !dropoffValid
                    ) {

                        e.preventDefault();

                        toggleSubmitButton();
                    }
                }
            );
        }

    });
</script> --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const submitBtn = document.getElementById("submitOrderBtn");

        const countryLengths = {
            @foreach ($countries as $country)
                "{{ $country->code }}": {{ $country->mobile_length ?? 10 }},
            @endforeach
        };

        function getMaxLength(code) {
            return countryLengths[code] || 10;
        }

        function isFakeRepeatedNumber(digits) {
            return /^(\d)\1+$/.test(digits);
        }

        function toggleSubmitButton() {
            const pickupValid = validatePickup();
            const dropoffValid = validateDropoff();

            if (pickupValid && dropoffValid) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-success');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.remove('btn-success');
                submitBtn.classList.add('btn-secondary');
            }
        }

        function setupPhoneValidation(phoneId, codeId, errorId) {
            const phoneInput = document.getElementById(phoneId);
            const countryCodeInput = document.getElementById(codeId);
            const errorMsg = document.getElementById(errorId);

            function showError(message) {
                errorMsg.innerText = message;
                errorMsg.classList.remove("d-none");

                phoneInput.classList.add("is-invalid");
                phoneInput.classList.remove("is-valid");
            }

            function validate(showErrors = false) {
                let countryCode = countryCodeInput.value;
                let maxLength = getMaxLength(countryCode);
                let digits = phoneInput.value.replace(/\D/g, "");

                digits = digits.slice(0, maxLength);
                phoneInput.value = digits;

                if (digits.length === 0) {
                    phoneInput.classList.remove("is-valid", "is-invalid");

                    if (showErrors) {
                        showError("Phone number required");
                    } else {
                        errorMsg.classList.add("d-none");
                    }

                    return false;
                }

                if (digits.length !== maxLength) {
                    if (showErrors) {
                        showError(`Enter valid ${maxLength}-digit mobile number`);
                    }

                    phoneInput.classList.remove("is-valid");
                    return false;
                }

                if (isFakeRepeatedNumber(digits)) {
                    showError("Enter a valid phone number");
                    return false;
                }

                errorMsg.classList.add("d-none");
                phoneInput.classList.remove("is-invalid");
                phoneInput.classList.add("is-valid");

                return true;
            }

            phoneInput.addEventListener("input", function() {
                let maxLength = getMaxLength(countryCodeInput.value);

                this.value = this.value
                    .replace(/\D/g, '')
                    .slice(0, maxLength);

                validate(true);
                toggleSubmitButton();
            });

            phoneInput.addEventListener("keydown", function(e) {
                const allowedKeys = [
                    "Backspace",
                    "Delete",
                    "ArrowLeft",
                    "ArrowRight",
                    "Tab"
                ];

                if (allowedKeys.includes(e.key) || e.ctrlKey || e.metaKey) {
                    return;
                }

                if (!/^[0-9]$/.test(e.key)) {
                    e.preventDefault();
                }
            });

            phoneInput.addEventListener("paste", function(e) {
                e.preventDefault();

                let paste = (
                    e.clipboardData ||
                    window.clipboardData
                ).getData("text").replace(/\D/g, "");

                let maxLength = getMaxLength(countryCodeInput.value);

                this.value = paste.slice(0, maxLength);

                validate(true);
                toggleSubmitButton();
            });

            countryCodeInput.addEventListener("change", function() {
                phoneInput.value = "";
                phoneInput.classList.remove("is-valid", "is-invalid");
                errorMsg.classList.add("d-none");

                toggleSubmitButton();
            });

            return validate;
        }

        const validatePickup = setupPhoneValidation(
            "pickup_phone",
            "pickup_country_code",
            "pickup_phone_error"
        );

        const validateDropoff = setupPhoneValidation(
            "dropoff_phone",
            "dropoff_country_code",
            "dropoff_phone_error"
        );

        toggleSubmitButton();

        const createOrderForm = document.getElementById("createOrderForm");

        if (createOrderForm) {
            createOrderForm.addEventListener("submit", function(e) {
                const pickupValid = validatePickup(true);
                const dropoffValid = validateDropoff(true);

                if (!pickupValid || !dropoffValid) {
                    e.preventDefault();
                    toggleSubmitButton();
                }
            });
        }
    });
</script>


<script>
    // ==========================================
    // TOGGLE COUNTRY DROPDOWN
    // ==========================================
    function toggleCountryDropdown(id) {

        // close other dropdowns first
        document.querySelectorAll('.country-list')
            .forEach(drop => {

                if (drop.id !== id) {
                    drop.classList.add('d-none');
                }
            });

        document
            .getElementById(id)
            .classList
            .toggle('d-none');
    }

    // ==========================================
    // SELECT COUNTRY
    // ==========================================
    function selectCountry(
        code,
        inputId,
        textId,
        dropdownId
    ) {

        // set hidden input
        document.getElementById(inputId).value = code;

        // set visible text
        document.getElementById(textId).innerText = code;

        // close dropdown
        document
            .getElementById(dropdownId)
            .classList
            .add('d-none');

        // reset phone field
        let phoneInput;

        if (inputId === 'pickup_country_code') {

            phoneInput =
                document.getElementById('pickup_phone');

        } else {

            phoneInput =
                document.getElementById('dropoff_phone');
        }

        if (phoneInput) {

            phoneInput.value = '';

            phoneInput.classList.remove(
                'is-valid',
                'is-invalid'
            );
        }

        // clear errors
        // document.querySelectorAll('.text-danger.small')
        document.querySelectorAll('#pickup_phone_error, #dropoff_phone_error')

            .forEach(el => {
                el.classList.add('d-none');
            });

        // trigger validation update
        const event = new Event('change');

        document
            .getElementById(inputId)
            .dispatchEvent(event);
    }

    // ==========================================
    // FILTER COUNTRIES
    // ==========================================
    function filterCountry(input, containerId) {

        const filter =
            input.value.toLowerCase().trim();

        const options =
            document
            .getElementById(containerId)
            .getElementsByClassName('country-option');

        for (let i = 0; i < options.length; i++) {

            const item = options[i];

            const search =
                item
                .getAttribute('data-search')
                .toLowerCase();

            item.style.display =
                search.includes(filter) ?
                '' :
                'none';
        }
    }

    // ==========================================
    // CLOSE ON OUTSIDE CLICK
    // ==========================================
    document.addEventListener('click', function(e) {

        document.querySelectorAll('.country-list')
            .forEach(dropdown => {

                if (
                    !dropdown.parentElement.contains(e.target)
                ) {

                    dropdown.classList.add('d-none');
                }
            });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const input = document.getElementById("packageCount");

        input.addEventListener("input", function() {

            // remove non digits
            let value = this.value.replace(/\D/g, "");

            // limit to 3 digits
            if (value.length > 3) {
                value = value.slice(0, 3);
            }

            // max 1000 check
            if (parseInt(value) > 1000) {
                value = 1000;
            }

            this.value = value;
        });

        input.addEventListener("keydown", function(e) {

            let allowed = ["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Tab"];

            if (allowed.includes(e.key) || e.ctrlKey || e.metaKey) return;

            if (!/^[0-9]$/.test(e.key)) {
                e.preventDefault();
            }
        });

        input.addEventListener("paste", function(e) {
            e.preventDefault();

            let paste = (e.clipboardData || window.clipboardData)
                .getData("text")
                .replace(/\D/g, "");

            if (paste.length > 3) {
                paste = paste.slice(0, 3);
            }

            if (parseInt(paste) > 1000) {
                paste = 1000;
            }

            this.value = paste;
        });

    });

    
</script>

@section('jscontent')


@endsection
