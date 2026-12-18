@extends('layout.dashboard_master')
@section('page_title', 'Create Template')

@section('content')
   <style>
        /* Make right column fill height of map */
        .form-right-section {
            height: 100%;
            max-height: 100%;
            overflow-y: auto;
            padding-right: 6px;
        }
    </style>
   <!-- Main Content -->
        <div class="sub-content px-2 mt-4 py-4 px-md-4">
            <div class="card p-3 border-1 shadow-sm">
                <h5 class="fw-semibold mb-4">Create Order Template</h5>

                <div class="row">



                    <!-- RIGHT: FORM -->
                    <div class="col-12 form-right-section mb-4">


                        <form id="orderTemplateForm">
                            <div class="row w-100">
                                <div class="col-12 col-md-6">


                                    <!-- Template Name -->
                                    <div class="mb-3">
                                        <label class="form-label">Template Name</label>
                                        <input type="text" class="form-control" name="templateName"
                                            placeholder="Template Name" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <!-- Customer -->
                                    <div class="mb-3">
                                        <label class="form-label">Customer / Client</label>
                                        <input type="text" class="form-control" name="customer"
                                            placeholder="Hospital / Lab" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">

                                    <!-- Pickup Address -->
                                    <div class="mb-3">
                                        <label class="form-label">Pickup Address</label>
                                        <input type="text" class="form-control" id="pickupAddress"
                                            placeholder="Pickup Address" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">

                                    <!-- Drop Address -->
                                    <div class="mb-3">
                                        <label class="form-label">Drop Address</label>
                                        <input type="text" class="form-control" id="dropAddress"
                                            placeholder="Drop Address" required>
                                    </div>
                                </div>
                                <div>
                                    <!-- Pickup Contact -->
                                    <h6 class="title mt-3 fw-semibold">Pickup Contact</h6>
                                </div>
                                <div class="col-12 col-md-6">



                                    <div class="mb-3">
                                        <label class="form-label">Pickup Contact Name</label>
                                        <input type="text" class="form-control" name="pickupContactName"
                                            placeholder="Pickup Person Name" required>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">

                                    <div class="mb-3">
                                        <label class="form-label d-block">Pickup Contact Number</label>
                                        <input type="tel" class="form-control phone-input" id="pickupPhone" required>
                                        <input type="hidden" name="pickupPhoneFull" id="pickupPhoneFull">
                                    </div>
                                </div>
                                <h6 class="title fw-semibold">Drop Contact</h6>
                                <div class="col-12 col-md-6">

                                    <div class="mb-3">
                                        <label class="form-label">Drop Contact Name</label>
                                        <input type="text" class="form-control" name="dropContactName"
                                            placeholder="Drop Person Name" required>
                                    </div>

                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Drop Contact Number</label>
                                        <input type="tel" class="form-control phone-input" id="dropPhone" required>
                                        <input type="hidden" name="dropPhoneFull" id="dropPhoneFull">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">

                                    <!-- Item Type -->
                                    <div class="mt-3">
                                        <label class="form-label d-block">Specimen / Item Type</label>
                                        <select id="itemTypeSelect" class="select2">
                                            <option value="">Select item type</option>
                                            <option value="Blood Sample">Blood Sample</option>
                                            <option value="Organs">Organs</option>
                                            <option value="Tissue Sample">Tissue Sample</option>
                                            <option value="Critical Medicines">Critical Medicines</option>
                                            <option value="Medical Equipment">Medical Equipment</option>
                                            <option value="Other">Other</option>
                                        </select>

                                        <input type="text" id="otherItemInput"
                                            class="form-control shadow-none mt-2 d-none"
                                            placeholder="Please specify other item type">
                                        <input type="hidden" id="selectedItemType">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <!-- Temperature -->
                                    <div class="mb-3 mt-3">
                                        <label class="form-label">Temperature Requirement</label>

                                        <div class="d-flex flex-wrap gap-2">
                                            <button type="button" class="temp-btn active" data-value="ambient"
                                                data-range="15-25°C">
                                                Ambient (15–25°C)
                                            </button>

                                            <button type="button" class="temp-btn" data-value="refrigerated"
                                                data-range="2-8°C">
                                                Refrigerated (2–8°C)
                                            </button>

                                            <button type="button" class="temp-btn" data-value="frozen"
                                                data-range="-15 to -25°C">
                                                Frozen (-15 to -25°C)
                                            </button>
                                        </div>

                                        <!-- Hidden field to store value -->
                                        <input type="hidden" id="temperatureCondition" value="ambient">
                                        <input type="hidden" id="temperatureRange" value="15-25°C">
                                    </div>


                                </div>
                                <div class="col-12 col-md-6">
                                    <!-- Base Price -->
                                    <div class="mb-3">
                                        <label class="form-label">Base Price ($)</label>
                                        <input type="number" class="form-control" name="basePrice" id="basePrice"
                                            placeholder="Base Price" readonly>
                                    </div>
                                </div>

                                <div class="text-end">

                                    <!-- Submit -->
                                    <button type="submit" class="btn btn-primary mt-2">Save Template</button>
                                </div>

                            </div>
                        </form>
                    </div>
                    <!-- LEFT: Google Map -->
                    <div class="col-12 mb-4">
                        <div id="map" style="height:500px; border-radius:12px; background:#f2f2f2;"></div>
                    </div>
                </div>
            </div>
        </div>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

    <script src="../js/lenis.js"></script>
    <script src="./assets/js/sidebar.js"></script>

    <!-- Bootstrap JS -->
    <script src="./assets/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->

    <!-- Initialize DataTable -->

    <!-- Google Maps JS -->
    <script
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y&libraries=places"></script>



    <script>

        $(document).ready(function () {
            $('.select2').select2();
        })


        let map, directionsService, directionsRenderer;
        let pickupMarker, dropMarker;

        function initMap() {
            const defaultLocation = { lat: 12.9716, lng: 77.5946 }; // Bangalore
            map = new google.maps.Map(document.getElementById('map'), {
                center: defaultLocation,
                zoom: 6
            });

            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({ suppressMarkers: true });
            directionsRenderer.setMap(map);

            // Pickup Marker
            pickupMarker = new google.maps.Marker({
                position: { lat: 12.9716, lng: 77.5946 },
                map: map,
                draggable: true,
                label: "P"
            });

            // Drop Marker
            dropMarker = new google.maps.Marker({
                position: { lat: 13.0827, lng: 80.2707 },
                map: map,
                draggable: true,
                label: "D"
            });

            updateFormAndRoute();

            // Marker drag events
            pickupMarker.addListener('dragend', updateFormAndRoute);
            dropMarker.addListener('dragend', updateFormAndRoute);

            // Optional: autocomplete for pickup & drop addresses
            const pickupInput = document.getElementById('pickupAddress');
            const dropInput = document.getElementById('dropAddress');
            const pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput);
            const dropAutocomplete = new google.maps.places.Autocomplete(dropInput);

            pickupAutocomplete.addListener('place_changed', () => {
                const place = pickupAutocomplete.getPlace();
                if (place.geometry) {
                    pickupMarker.setPosition(place.geometry.location);
                    map.panTo(place.geometry.location);
                    updateFormAndRoute();
                }
            });

            dropAutocomplete.addListener('place_changed', () => {
                const place = dropAutocomplete.getPlace();
                if (place.geometry) {
                    dropMarker.setPosition(place.geometry.location);
                    map.panTo(place.geometry.location);
                    updateFormAndRoute();
                }
            });
        }
        let geocoder = new google.maps.Geocoder();
        function updateFormAndRoute() {
            const pickupPos = pickupMarker.getPosition();
            const dropPos = dropMarker.getPosition();

            // Reverse geocode pickup
            geocoder.geocode({ location: pickupPos }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById('pickupAddress').value = results[0].formatted_address;
                } else {
                    document.getElementById('pickupAddress').value = pickupPos.lat().toFixed(5) + ", " + pickupPos.lng().toFixed(5);
                }
            });

            // Reverse geocode drop
            geocoder.geocode({ location: dropPos }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById('dropAddress').value = results[0].formatted_address;
                } else {
                    document.getElementById('dropAddress').value = dropPos.lat().toFixed(5) + ", " + dropPos.lng().toFixed(5);
                }
            });

            drawRoute(pickupPos, dropPos);
            calculateDummyPrice(pickupPos, dropPos);
        }

        function drawRoute(pickupPos, dropPos) {
            directionsService.route(
                {
                    origin: pickupPos,
                    destination: dropPos,
                    travelMode: google.maps.TravelMode.DRIVING
                },
                (result, status) => {
                    if (status === "OK") {
                        directionsRenderer.setDirections(result);
                    }
                }
            );
        }

        function calculateDummyPrice(pickupPos, dropPos) {
            // Simple distance-based price calculation (1 km = $2)
            const R = 6371; // km
            const dLat = (dropPos.lat() - pickupPos.lat()) * Math.PI / 180;
            const dLng = (dropPos.lng() - pickupPos.lng()) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(pickupPos.lat() * Math.PI / 180) * Math.cos(dropPos.lat() * Math.PI / 180) *
                Math.sin(dLng / 2) * Math.sin(dLng / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const distance = R * c; // in km
            const price = Math.max(10, Math.round(distance * 2)); // Minimum $10
            document.getElementById('basePrice').value = price;
        }



        // Form submit
        $('#orderTemplateForm').on('submit', function (e) {
            e.preventDefault();
            const data = $(this).serializeArray();
            console.log("Template Data:", data);
            alert("Template saved! Check console for data.");
        });

        window.onload = initMap;


        // Initialize Phone Inputs
        const pickupPhoneInput = document.querySelector("#pickupPhone");
        const dropPhoneInput = document.querySelector("#dropPhone");

        const pickupIntl = window.intlTelInput(pickupPhoneInput, {
            initialCountry: "auto",
            geoIpLookup: callback => {
                fetch("https://ipinfo.io?token=YOUR_TOKEN")
                    .then(res => res.json())
                    .then(data => callback(data.country))
                    .catch(() => callback("IN"));
            },
            utilsScript:
                "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
        });

        const dropIntl = window.intlTelInput(dropPhoneInput, {
            initialCountry: "auto",
            geoIpLookup: callback => {
                fetch("https://ipinfo.io?token=YOUR_TOKEN")
                    .then(res => res.json())
                    .then(data => callback(data.country))
                    .catch(() => callback("IN"));
            },
            utilsScript:
                "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
        });

        // Store formatted numbers on submit
        document.getElementById("orderTemplateForm").addEventListener("submit", function (e) {
            e.preventDefault();

            // Validate
            if (!pickupIntl.isValidNumber()) {
                alert("Invalid pickup contact number!");
                return;
            }
            if (!dropIntl.isValidNumber()) {
                alert("Invalid drop contact number!");
                return;
            }

            // Set full numbers
            document.getElementById("pickupPhoneFull").value = pickupIntl.getNumber();
            document.getElementById("dropPhoneFull").value = dropIntl.getNumber();

            this.submit(); // now submit safely
        });

    </script>

    <!-- specimen type other -->
    <script>
        $(document).ready(function () {
            const $itemTypeSelect = $("#itemTypeSelect");
            const $otherItemInput = $("#otherItemInput");
            const $selectedItemInput = $("#selectedItemType");

            // On selection change
            $itemTypeSelect.on("change", function () {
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
            $otherItemInput.on("input", function () {
                $selectedItemInput.val($(this).val().trim());
            });
        });
    </script>

    <!-- Temperature and urgency select -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Elements
            const customTiming = document.getElementById("customTimingFields");
            const tempBtns = document.querySelectorAll(".temp-btn");
            const temperatureInput = document.getElementById("temperatureCondition");


            // Temperature selection
            tempBtns.forEach(btn => {
                btn.addEventListener("click", () => {
                    tempBtns.forEach(b => b.classList.remove("active"));
                    btn.classList.add("active");
                    temperatureInput.value = btn.dataset.value;
                });
            });
            // const urgencySelect = document.getElementById("urgencySelect");
            // // Toggle custom timing
            // urgencySelect.addEventListener("change", () => {
            //     customTiming.classList.toggle("d-none", urgencySelect.value !== "scheduled");
            // });
        });
    </script>

    <!-- tooltip -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });

    </script>

@endsection

@section('jscontent')


@endsection