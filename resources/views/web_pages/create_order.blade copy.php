@extends('layout.dashboard_master')
@section('page_title', 'Create New Medical Pickup')
@section('content')
    <style>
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


            <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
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

                                        <select name="pickup_facility_id" id="pickupFacility" class="select2">
                                            <option value="">Select Facility</option>

                                            @foreach ($pickupFacilities as $facilitie)
                                                <option value="{{ $facilitie->id }}"
                                                    data-address="{{ $facilitie->address }}"
                                                    data-name="{{ $facilitie->name }}"
                                                    data-lat="{{ (float) $facilitie->latitude }}"
                                                    data-lng="{{ (float) $facilitie->longitude }}">
                                                    {{ $facilitie->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Department <span class="text-danger">*</span>
                                        </label>

                                        <div class="mb-3">
                                            <select name="pickup_department" class="select2">
                                                <option value="">Select Department</option>
                                                <option value="Lab">Lab</option>
                                                <option value="ER">ER</option>
                                                <option value="Pharmacy">Pharmacy</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="mb-2">
                                    <label class="form-label d-block title fw-semibold">Pickup Address <span
                                            class="text-danger">*</span> </label>
                                    <input id="origin-input" type="text" name="pickup_address" class="form-control"
                                        placeholder="Enter pickup address" autocomplete="off" required>
                                </div>

                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">Contact Name</label>
                                        <input type="text" name="contact_name" id="pickupContactName"
                                            class="form-control" placeholder="Enter contact name">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">Contact Phone</label>
                                        <input type="text" name="pickup_phone" class="form-control"
                                            placeholder="Enter contact phone number">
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
                                        <select id="itemTypeSelect" name="item_type_id" class="select2">
                                            <option value="">Specimen type</option>
                                            @foreach ($itemTypes as $type)
                                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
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
                                    <input type="number" name="package_count" class="form-control shadow-none"
                                        id="packageCount" name="packageCount" placeholder="Enter package count">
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

                                        <select name="dropoff_facility_id" id="dropoffFacility" class="select2">
                                            <option value="">Select Facility</option>

                                            @foreach ($dropoffFacilities as $facilitie)
                                                <option value="{{ $facilitie->id }}"
                                                    data-address="{{ $facilitie->address }}"
                                                    data-name="{{ $facilitie->name }}"
                                                    data-lat="{{ (float) $facilitie->latitude }}"
                                                    data-lng="{{ (float) $facilitie->longitude }}">
                                                    {{ $facilitie->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-6 mb-3">
                                        <label class="form-label d-block title fw-semibold">
                                            Department <span class="text-danger">*</span>
                                        </label>

                                        <div class="mb-3">
                                            <select name="dropoff_department" class="select2">
                                                <option value="">Select Department</option>
                                                <option value="Lab">Lab</option>
                                                <option value="ER">ER</option>
                                                <option value="Pharmacy">Pharmacy</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label">Drop Address<span class="text-danger">*</span></label>
                                    {{-- <input id="destination-input" name="dropoff_address" type="text"
                                        class="form-control" placeholder="Enter destination address"> --}}
                                    <input id="destination-input" name="dropoff_address" type="text"
                                        class="form-control" placeholder="Enter destination address" autocomplete="off">
                                </div>

                                <div class="row">

                                    <div class="col-6 mb-3">
                                        <label class="form-label">Contact Number</label>
                                        <input type="text" name="dropoff_contact" class="form-control"
                                            placeholder="e.g. +91 9876543210">
                                    </div>

                                    <!-- RECIPIENT NAME -->
                                    <div class="col-6 mb-3">
                                        <label class="form-label">
                                            Recipient Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="recipient_name" class="form-control"
                                            placeholder="e.g. John Doe" required>
                                    </div>

                                    <div class="row">

                                        <!-- SIGNATURE REQUIRED -->
                                        <div class="col-md-6 mb-3 d-flex justify-content-between align-items-center">
                                            <label class="form-label mb-0">Signature Required</label>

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

                                <div class="mb-3">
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
                                </div>



                                <div class="row">

                                    <label class="form-label d-block title fw-semibold">Delivery Date & Time</label>
                                    <input type="text" id="deliveryDatetime" name="delivery_datetime"
                                        class="form-control shadow-none flatpickr-datetime"
                                        placeholder="Select date & time">
                                </div>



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
                                        placeholder="Any special instructions, contact details, etc."></textarea>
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

                                    <!-- Order Summary Card -->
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


                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Order Charge</span><span id="baseFare">---</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Rate</span><span id="ratePerKm">---</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Fuel Surcharge</span><span id="fuelCharge">---</span>
                                            </div>

                                            <div class="d-flex justify-content-between mb-2">
                                                <span>SLA Type</span>
                                                <span id="slaType">--- </span>
                                            </div>

                                            <div class="border-top pt-2">
                                                <h6 class="fw-bold">Order Total:<span id="orderTotal">---</span></h6>
                                            </div>

                                            <input type="hidden" name="distance" id="distanceField">
                                            <input type="hidden" name="base_fare" id="baseFareField">
                                            <input type="hidden" name="rate_per_km" id="ratePerKmField">
                                            <input type="hidden" name="fuel_surcharge" id="fuelField">
                                            <input type="hidden" name="total_amount" id="totalAmountField">


                                            <!-- Payment Options -->
                                            <label class="form-label fw-bold mt-3">Choose Payment Method</label>

                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                    value="card" id="creditCard">
                                                <label class="form-check-label" for="creditCard">
                                                    <i class="fa-solid fa-credit-card me-1 icon-primary"></i> Credit /
                                                    Debit Card
                                                </label>
                                            </div>

                                            <div class="form-check mt-1">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                    value="paypal" id="paypal">
                                                <label class="form-check-label" for="paypal">
                                                    <i class="fa-brands fa-paypal me-1 icon-primary"></i> PayPal
                                                </label>
                                            </div>

                                            <div class="form-check mt-1">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                    value="upi" id="upi">
                                                <label class="form-check-label" for="upi">
                                                    <i class="fa-solid fa-mobile-screen-button me-1 icon-primary"></i>
                                                    UPI
                                                </label>
                                            </div>

                                            <div class="form-check mt-1">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                    value="cod" id="cod">
                                                <label class="form-check-label" for="cod">
                                                    <i class="fa-solid fa-money-bill-wave me-1 icon-primary"></i> Cash
                                                    on Delivery
                                                </label>
                                            </div>

                                            <!-- Buttons -->
                                            <div class="d-flex gap-2 mt-4">
                                                <!-- <button class="btn btn-outline-primary w-50">Add to Cart</button> -->
                                                <button class="btn btn-success w-50" type="submit">Submit Order</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card">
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

                        </div>


                    </div>
            </form>
        </div>

    </div>

    <script>
        $(document).ready(function() {
            $('.select2').select2();

            // initialize flatpickr on elements that use the project's class
            flatpickr(".flatpickr-datetime", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                minDate: "today"
            });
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

        // INIT MAP
        function initMap() {

            map = L.map('map').setView([28.6139, 77.2090], 12);

            // OSM Tile Layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // CLICK TO SET PICKUP
            map.on('click', function(e) {

                if (!pickupMarker) {
                    pickupMarker = L.marker(e.latlng, {
                        draggable: true
                    }).addTo(map);
                    pickupMarker.on('dragend', updatePickup);
                } else if (!dropMarker) {
                    dropMarker = L.marker(e.latlng, {
                        draggable: true
                    }).addTo(map);
                    dropMarker.on('dragend', updateDrop);
                }

                updateFields();
                drawRoute();
                autoFitMap(); // ✅ ADD HERE
            });
        }

        // UPDATE PICKUP
        function updatePickup() {
            updateFields();
            drawRoute();
            autoFitMap();
        }

        // UPDATE DROP
        function updateDrop() {
            updateFields();
            drawRoute();
            autoFitMap();
        }

        // ✅ NEW FUNCTION (ADDED)
        function autoFitMap() {
            if (pickupMarker && dropMarker) {
                let group = new L.featureGroup([pickupMarker, dropMarker]);
                map.fitBounds(group.getBounds().pad(0.3));
            }
        }

        // UPDATE LAT LNG FIELDS
        function updateFields() {

            if (pickupMarker) {
                let latlng = pickupMarker.getLatLng();
                document.getElementById("pickup_lat").value = latlng.lat;
                document.getElementById("pickup_lng").value = latlng.lng;
            }

            if (dropMarker) {
                let latlng = dropMarker.getLatLng();
                document.getElementById("dropoff_lat").value = latlng.lat;
                document.getElementById("dropoff_lng").value = latlng.lng;
            }
        }

        // DRAW ROUTE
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
                routeWhileDragging: true,
                show: false,
                addWaypoints: false,
                draggableWaypoints: false

            }).addTo(map);

            routingControl.on('routesfound', function(e) {

                let route = e.routes[0];
                let distanceKm = (route.summary.totalDistance / 1000).toFixed(2);
                let durationMin = Math.round(route.summary.totalTime / 60);

                document.getElementById("orderDistance").innerText =
                    `${distanceKm} km (${durationMin} mins)`;

                // 🔥 CALL YOUR PRICE API
                fetch(`{{ route('price') }}?distance=${distanceKm}`)
                    .then(res => res.json())
                    .then(response => {

                        if (!response.status || !response.data) {
                            alert("Pricing not available.");
                            return;
                        }

                        let s = response.data;

                        let base = parseFloat(s.base_fare);
                        let rate = parseFloat(s.price_per_km);
                        let fuel = parseFloat(s.fuel_surcharge);
                        let minCharge = parseFloat(s.minimum_charge);

                        let total = base + (distanceKm * rate) + fuel;

                        if (total < minCharge) {
                            total = minCharge;
                        }

                        total = total.toFixed(2);

                        document.getElementById("baseFare").innerText = "{{ config('currency.symbol') }}" + base;
                        document.getElementById("ratePerKm").innerText = "{{ config('currency.symbol') }}" + rate;
                        document.getElementById("fuelCharge").innerText = "{{ config('currency.symbol') }}" + fuel;
                        document.getElementById("orderTotal").innerText = "{{ config('currency.symbol') }}" + total;

                        document.getElementById("distanceField").value = distanceKm;
                        document.getElementById("totalAmountField").value = total;

                        autoFitMap();

                    });
            });
        }

        document.addEventListener("DOMContentLoaded", initMap);
    </script>

    <script>
      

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

        // =============================
        // PICKUP INPUT
        // =============================
        document.getElementById("origin-input").addEventListener("change", function() {

            let address = this.value;
            if (!address) return;

            searchAddress(address, function(result) {

                let latlng = L.latLng(result.lat, result.lng);

                if (!pickupMarker) {
                    pickupMarker = L.marker(latlng, {
                        draggable: true
                    }).addTo(map);
                    pickupMarker.on('dragend', updatePickup);
                } else {
                    pickupMarker.setLatLng(latlng);
                }

                document.getElementById("pickup_lat").value = result.lat;
                document.getElementById("pickup_lng").value = result.lng;

                map.setView(latlng, 13);

                drawRoute();
                autoFitMap();
            });
        });

        // =============================
        // DROP INPUT
        // =============================
        document.getElementById("destination-input").addEventListener("change", function() {

            let address = this.value;
            if (!address) return;

            searchAddress(address, function(result) {

                let latlng = L.latLng(result.lat, result.lng);

                if (!dropMarker) {
                    dropMarker = L.marker(latlng, {
                        draggable: true
                    }).addTo(map);
                    dropMarker.on('dragend', updateDrop);
                } else {
                    dropMarker.setLatLng(latlng);
                }

                document.getElementById("dropoff_lat").value = result.lat;
                document.getElementById("dropoff_lng").value = result.lng;

                map.setView(latlng, 13);

                drawRoute();
                autoFitMap();
            });
        });
    </script> --}}

    <script>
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
                        draggable: true,
                        icon: createLabelIcon("A", "#1a73e8")
                    }).addTo(map);

                    pickupMarker.on('dragend', updatePickup);

                    updatePickup();

                } else if (!dropMarker) {
                    dropMarker = L.marker(e.latlng, {
                        draggable: true,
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
                routeWhileDragging: true,
                show: false,
                addWaypoints: false,
                draggableWaypoints: false,

                   createMarker: function () {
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
                fetch(`{{ route('price') }}?distance=${distanceKm}`)
                    .then(res => res.json())
                    .then(response => {

                        if (!response.status || !response.data) return;

                        let s = response.data;

                        let base = parseFloat(s.base_fare);
                        let rate = parseFloat(s.price_per_km);
                        let fuel = parseFloat(s.fuel_surcharge);
                        let minCharge = parseFloat(s.minimum_charge);

                        let total = base + (distanceKm * rate) + fuel;

                        if (total < minCharge) total = minCharge;

                        total = total.toFixed(2);

                        document.getElementById("baseFare").innerText = "{{ config('currency.symbol') }}" + base;
                        document.getElementById("ratePerKm").innerText = "{{ config('currency.symbol') }}" + rate;
                        document.getElementById("fuelCharge").innerText = "{{ config('currency.symbol') }}" + fuel;
                        document.getElementById("orderTotal").innerText = "{{ config('currency.symbol') }}" + total;

                        document.getElementById("distanceField").value = distanceKm;
                        document.getElementById("totalAmountField").value = total;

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
    </script>


    <script>
        $(document).ready(function() {

            // =============================
            // PICKUP FACILITY SELECT
            // =============================
            $('#pickupFacility').on('change', function() {

                let selected = $(this).find(':selected');

                let address = selected.attr('data-address');
                let name = selected.attr('data-name');

                let lat = parseFloat(selected.attr('data-lat'));
                let lng = parseFloat(selected.attr('data-lng'));

                console.log("Pickup Lat:", lat, "Lng:", lng);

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

                // Marker (Leaflet)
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
                autoFitMap(); // ✅ ADDED
            });

            // =============================
            // DROPOFF FACILITY SELECT
            // =============================
            $('#dropoffFacility').on('change', function() {

                let selected = $(this).find(':selected');

                let address = selected.attr('data-address');
                let name = selected.attr('data-name');

                let lat = parseFloat(selected.attr('data-lat'));
                let lng = parseFloat(selected.attr('data-lng'));

                console.log("Drop Lat:", lat, "Lng:", lng);

                if (isNaN(lat) || isNaN(lng)) {
                    console.error("Invalid Drop Coordinates");
                    return;
                }

                if (name) $('input[name="recipient_name"]').val(name);
                if (address) $('#destination-input').val(address);

                $('#dropoff_lat').val(lat);
                $('#dropoff_lng').val(lng);

                let latlng = L.latLng(lat, lng);

                // Marker (Leaflet)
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
                autoFitMap(); // ✅ ADDED
            });

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const readyNow = document.getElementById('readyNow');
            const scheduleLater = document.getElementById('scheduleLater');
            const section = document.getElementById('pickupDateSection');
            const input = document.getElementById('pickupDatetime');

            function togglePickup() {
                if (scheduleLater.checked) {
                    section.classList.remove('d-none');
                    input.setAttribute('required', true);
                } else {
                    section.classList.add('d-none');
                    input.removeAttribute('required');
                    input.value = ''; // clear value
                }
            }

            // Run on load
            togglePickup();

            // Listen change
            readyNow.addEventListener('change', togglePickup);
            scheduleLater.addEventListener('change', togglePickup);

        });
    </script>

@endsection



@section('jscontent')


@endsection
