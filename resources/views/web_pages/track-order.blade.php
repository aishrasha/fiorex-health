{{-- @extends('layout.dashboard_master')
@section('page_title', 'Track Order')




@section('content')
<style>
    /* timeline code */
    /* timeline code */

    .timeline {
        position: relative;
        border-left: 2px solid #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
        cursor: pointer;
    }

    .timeline-icon {
        position: absolute;
        left: -1rem;
        top: 0;
        width: 1.8rem;
        height: 1.8rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        border: 2px solid #fff;
        background-color: #f8f9fa;
    }

    .timeline-item.active .timeline-icon {
        background-color: #198754;
        color: #fff;
    }

    .timeline-content {
        margin-left: 1.5rem;
    }


    .nav-link {
        color: var(--brand-light);
    }

    .nav-tabs .nav-item.show .nav-link,
    .nav-tabs .nav-link.active {
        background: var(--brand-light);
        color: #fff;
    }

    .status-step {
        position: relative;
        min-width: 80px;
    }

    .step-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .status-line {
        height: 2px;
        background-color: #dee2e6;
        margin: 0 6px;
        align-self: center;
    }

    .status-step.active .step-icon {
        background-color: var(--brand-light) !important;
        color: white;
    }

    .status-step.active small {
        color: var(--brand-light) !important;
    }

    .dropdown-item.active,
    .dropdown-item:active {
        background-color: var(--brand-light);
    }

    #mapContainer {
        height: 400px;
        width: 100%;
    }

</style>

<div class="sub-content px-2 mt-4 py-4 px-md-4">

    <div class="container-fluid px-0">
        <div class="row g-3">


            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap row-gap-2">
                        <h5 class="mb-0 fw-semibold">Track Orders</h5>
                        <div class="input-group rounded-pill" style="max-width: 240px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fa fa-search"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="Search Order ID">
                        </div>
                    </div>

                    <div class="card-body p-0">

                        <div class="accordion" id="orderAccordion">

                            @foreach($orders as $order)
                            <div class="accordion-item border-0 border-bottom">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#order{{$order->id}}">
                                        <div class="w-100 d-flex justify-content-between">
                                            <div>
                                                <small class="text-muted d-block">Order ID</small>
                                                <h6 class="fw-semibold mb-0">#{{ $order->order_number ?? $order->id }}</h6>
                                            </div>
                                            <div class="me-2">
                                                <span class="badge 
                            @if($order->status=='Delivered') bg-success 
                            @elseif($order->status=='Picked') bg-warning 
                            @elseif($order->status=='In Transit') bg-info 
                            @else bg_violet @endif 
                            rounded-pill px-3">
                                                    {{ $order->status }}
                                                </span>
                                            </div>
                                        </div>
                                    </button>
                                </h2>

                                <div id="order{{$order->id}}" class="accordion-collapse collapse" data-bs-parent="#orderAccordion">
                                    <div class="accordion-body">

                                        <!-- Timeline Dynamic -->
                                        <div class="timeline position-relative">

                                            @foreach($order->activities as $activity)
                                            <div class="timeline-item {{ $loop->last ? 'active' : '' }}">
                                                <div class="timeline-icon {{ $loop->last ? 'bg-success text-white' : 'bg-light border' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content ms-3">
                                                    <p class="fw-semibold mb-0">{{ $activity->status }}</p>
                                                    <small class="text-muted">{{ $activity->activity_time }}</small>
                                                    @if($activity->notes)
                                                    <p class="small mt-1 mb-0">{{ $activity->notes }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            @endforeach

                                        </div>

                                        <!-- Driver Info (Dynamic) -->
                                        @if($order->driver)
                                        <div class="d-flex mt-3 p-2 align-items-center border rounded">
                                            <img src="https://i.pravatar.cc/50" class="rounded-circle me-2" width="40" />
                                            <div class="flex-grow-1">
                                                <small class="text-muted d-block">Driver</small>
                                                <span class="fw-semibold">{{ $order->driver->first_name }} {{ $order->driver->last_name }}</span>
                                            </div>

                                            <a href="tel:{{ $order->driver->primary_phone }}" class="btn btn-sm bg_primary text-white rounded-circle me-2">
                                                <i class="fa fa-phone"></i>
                                            </a>
                                            <a href="mailto:{{ $order->driver->email }}" class="btn btn-sm btn-danger rounded-circle">
                                                <i class="fa fa-envelope"></i>
                                            </a>
                                        </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>


                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <!-- Map Container -->
                <div id="mapContainer" class="position-sticky top-0"></div>
            </div>
        </div>

    </div>

</div>


<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y
 &libraries=places&callback=initMap"></script>
<!-- Initialize DataTable -->

<script>
    let map, directionsService, directionsRenderer;
    let originMarker, destMarker;
    let originAuto, destAuto;

    function initMap() {
        // Initialize map
        map = new google.maps.Map(document.getElementById("mapContainer"), {
            zoom: 12
            , center: {
                lat: 28.6139
                , lng: 77.2090
            }, // Default center
        });

        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer({
            map: map
            , suppressMarkers: true
        , });

        const originIcon = {
            url: "https://maps.google.com/mapfiles/kml/paddle/grn-circle.png"
            , scaledSize: new google.maps.Size(40, 40)
        , };

        const destIcon = {
            url: "https://maps.google.com/mapfiles/kml/paddle/red-circle.png"
            , scaledSize: new google.maps.Size(40, 40)
        , };

        // Autocomplete inputs (ensure these exist in your HTML)
        const originInput = document.getElementById("origin-input");
        const destInput = document.getElementById("destination-input");

        if (originInput && destInput) {
            originAuto = new google.maps.places.Autocomplete(originInput);
            destAuto = new google.maps.places.Autocomplete(destInput);

            originAuto.addListener("place_changed", () => {
                const place = originAuto.getPlace();
                if (!place.geometry) return;

                const loc = place.geometry.location;
                if (!originMarker) {
                    originMarker = new google.maps.Marker({
                        position: loc
                        , map: map
                        , icon: originIcon
                        , draggable: true
                        , title: "Pick-up"
                    , });
                    originMarker.addListener("dragend", drawRoute);
                } else {
                    originMarker.setPosition(loc);
                }
                map.panTo(loc);
                drawRoute();
            });

            destAuto.addListener("place_changed", () => {
                const place = destAuto.getPlace();
                if (!place.geometry) return;

                const loc = place.geometry.location;
                if (!destMarker) {
                    destMarker = new google.maps.Marker({
                        position: loc
                        , map: map
                        , icon: destIcon
                        , draggable: true
                        , title: "Drop-off"
                    , });
                    destMarker.addListener("dragend", drawRoute);
                } else {
                    destMarker.setPosition(loc);
                }
                map.panTo(loc);
                drawRoute();
            });
        }

        // Optional: draw a static route (remove if using only autocomplete)
        setStaticRoute();
    }

    function drawRoute() {
        if (!originMarker || !destMarker) return;

        directionsService.route({
                origin: originMarker.getPosition()
                , destination: destMarker.getPosition()
                , travelMode: google.maps.TravelMode.DRIVING
            , }
            , (response, status) => {
                if (status === "OK") {
                    directionsRenderer.setDirections(response);
                } else {
                    console.error("Directions request failed: " + status);
                }
            }
        );
    }

    function setStaticRoute() {
        const pickupLatLng = {
            lat: 28.6139
            , lng: 77.2090
        }; // Example: New Delhi
        const dropLatLng = {
            lat: 28.7041
            , lng: 77.1025
        }; // Example: Delhi

        originMarker = new google.maps.Marker({
            position: pickupLatLng
            , map: map
            , icon: "./assets/images/svg/location-green.svg",

            title: "Pick-up"
        , });

        destMarker = new google.maps.Marker({
            position: dropLatLng
            , map: map
            , icon: "./assets/images/svg/location.svg"
            , title: "Drop-off"
        , });

        drawRoute();
    }

    window.initMap = initMap;

</script>
@endsection



@section('jscontent')


@endsection --}}


@extends('layout.dashboard_master')
@section('page_title', 'Track Order')




@section('content')
<style>
    /* timeline code */
    /* timeline code */

    .timeline {
        position: relative;
        border-left: 2px solid #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
        cursor: pointer;
    }

    .timeline-icon {
        position: absolute;
        left: -1rem;
        top: 0;
        width: 1.8rem;
        height: 1.8rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        border: 2px solid #fff;
        background-color: #f8f9fa;
    }

    .timeline-item.active .timeline-icon {
        background-color: #198754;
        color: #fff;
    }

    .timeline-content {
        margin-left: 1.5rem;
    }


    .nav-link {
        color: var(--brand-light);
    }

    .nav-tabs .nav-item.show .nav-link,
    .nav-tabs .nav-link.active {
        background: var(--brand-light);
        color: #fff;
    }

    .status-step {
        position: relative;
        min-width: 80px;
    }

    .step-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .status-line {
        height: 2px;
        background-color: #dee2e6;
        margin: 0 6px;
        align-self: center;
    }

    .status-step.active .step-icon {
        background-color: var(--brand-light) !important;
        color: white;
    }

    .status-step.active small {
        color: var(--brand-light) !important;
    }

    .dropdown-item.active,
    .dropdown-item:active {
        background-color: var(--brand-light);
    }

    #mapContainer {
        height: 400px;
        width: 100%;
    }

</style>

<div class="sub-content px-2 mt-4 py-4 px-md-4">

    <div class="container-fluid px-0">
        <div class="row g-3">


            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap row-gap-2">
                        <h5 class="mb-0 fw-semibold">Track Orders</h5>
                        <div class="input-group rounded-pill" style="max-width: 240px;">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fa fa-search"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" placeholder="Search Order ID">
                        </div>
                    </div>

                    <div class="card-body p-0">

                        
                        <div class="accordion" id="orderAccordion">

                            @foreach($orders as $order)
                            <div class="accordion-item border-0 border-bottom">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#order{{$order->id}}"  onclick="showOrderOnMap({{ $order->id }})">
                                        <div class="w-100 d-flex justify-content-between">
                                            <div>
                                                <small class="text-muted d-block">Order ID</small>
                                                <h6 class="fw-semibold mb-0">#{{ $order->order_number ?? $order->id }}</h6>
                                            </div>
                                            

                                  @php
$statusColors = [
    'Pending' => 'bg-secondary',
    'Driver Assigned' => 'bg-primary',
    'Accepted' => 'bg-info',
    'Picked' => 'bg-warning',
    'Transit' => 'bg-info',
    'Delivered' => 'bg-success',
    'Completed' => 'bg-success',
    'Cancelled' => 'bg-danger',
    'Rejected' => 'bg-dark',
];

$badgeClass = $statusColors[$order->status] ?? 'bg-dark';
@endphp

<div class="me-2">
    <span class="badge {{ $badgeClass }} rounded-pill px-3">
        {{ $order->status }}
    </span>
</div>

                                        </div>
                                    </button>
                                </h2>

                                <div id="order{{$order->id}}" class="accordion-collapse collapse" data-bs-parent="#orderAccordion">
                                    <div class="accordion-body">

                                        <!-- Timeline Dynamic -->
                                        <div class="timeline position-relative">

                                            @foreach($order->activities as $activity)
                                            <div class="timeline-item {{ $loop->last ? 'active' : '' }}">
                                                <div class="timeline-icon {{ $loop->last ? 'bg-success text-white' : 'bg-light border' }}">
                                                    <i class="fa fa-check"></i>
                                                </div>
                                                <div class="timeline-content ms-3">
                                                    {{-- <p class="fw-semibold mb-0">{{ $activity->status }}</p> --}}
                                                   @php
$activityLabels = [
    'Pending' => 'Pending',
    'Driver Assigned' => 'Driver Assigned',
    'Accepted' => 'Accepted',
    'Picked' => 'Picked Up',
    'Transit' => 'In Transit',
    'Delivered' => 'Delivered',
    'Completed' => 'Completed',
    'Cancelled' => 'Cancelled',
    'Rejected' => 'Rejected',
];
@endphp

<p class="fw-semibold mb-0">
    {{ $activityLabels[$activity->status] ?? $activity->status }}
</p>


                                                    <small class="text-muted">{{ $activity->activity_time }}</small>
                                                    @if($activity->notes)
                                                    <p class="small mt-1 mb-0">{{ $activity->notes }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                            @endforeach

                                        </div>

                                        <!-- Driver Info (Dynamic) -->
                                        @if($order->driver)
                                        <div class="d-flex mt-3 p-2 align-items-center border rounded">
                                            <img src="https://i.pravatar.cc/50" class="rounded-circle me-2" width="40" />
                                            <div class="flex-grow-1">
                                                <small class="text-muted d-block">Driver</small>
                                                <span class="fw-semibold">{{ $order->driver->first_name }} {{ $order->driver->last_name }}</span>
                                            </div>

                                            <a href="tel:{{ $order->driver->primary_phone }}" class="btn btn-sm bg_primary text-white rounded-circle me-2">
                                                <i class="fa fa-phone"></i>
                                            </a>
                                            <a href="mailto:{{ $order->driver->email }}" class="btn btn-sm btn-danger rounded-circle">
                                                <i class="fa fa-envelope"></i>
                                            </a>
                                        </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                            @endforeach

                        </div>


                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <!-- Map Container -->
                <div id="mapContainer" class="position-sticky top-0"></div>
            </div>
        </div>

    </div>

</div>


<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>



<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y
 &libraries=places&callback=initMap"></script>
<!-- Initialize DataTable -->

{{-- <script>
    let map, directionsService, directionsRenderer;
    let originMarker, destMarker;
    let originAuto, destAuto;

    function initMap() {
        // Initialize map
        map = new google.maps.Map(document.getElementById("mapContainer"), {
            zoom: 12
            , center: {
                lat: 28.6139
                , lng: 77.2090
            }, // Default center
        });

        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer({
            map: map
            , suppressMarkers: true
        , });

        const originIcon = {
            url: "https://maps.google.com/mapfiles/kml/paddle/grn-circle.png"
            , scaledSize: new google.maps.Size(40, 40)
        , };

        const destIcon = {
            url: "https://maps.google.com/mapfiles/kml/paddle/red-circle.png"
            , scaledSize: new google.maps.Size(40, 40)
        , };

        // Autocomplete inputs (ensure these exist in your HTML)
        const originInput = document.getElementById("origin-input");
        const destInput = document.getElementById("destination-input");

        if (originInput && destInput) {
            originAuto = new google.maps.places.Autocomplete(originInput);
            destAuto = new google.maps.places.Autocomplete(destInput);

            originAuto.addListener("place_changed", () => {
                const place = originAuto.getPlace();
                if (!place.geometry) return;

                const loc = place.geometry.location;
                if (!originMarker) {
                    originMarker = new google.maps.Marker({
                        position: loc
                        , map: map
                        , icon: originIcon
                        , draggable: true
                        , title: "Pick-up"
                    , });
                    originMarker.addListener("dragend", drawRoute);
                } else {
                    originMarker.setPosition(loc);
                }
                map.panTo(loc);
                drawRoute();
            });

            destAuto.addListener("place_changed", () => {
                const place = destAuto.getPlace();
                if (!place.geometry) return;

                const loc = place.geometry.location;
                if (!destMarker) {
                    destMarker = new google.maps.Marker({
                        position: loc
                        , map: map
                        , icon: destIcon
                        , draggable: true
                        , title: "Drop-off"
                    , });
                    destMarker.addListener("dragend", drawRoute);
                } else {
                    destMarker.setPosition(loc);
                }
                map.panTo(loc);
                drawRoute();
            });
        }

        // Optional: draw a static route (remove if using only autocomplete)
        setStaticRoute();
    }

    function drawRoute() {
        if (!originMarker || !destMarker) return;

        directionsService.route({
                origin: originMarker.getPosition()
                , destination: destMarker.getPosition()
                , travelMode: google.maps.TravelMode.DRIVING
            , }
            , (response, status) => {
                if (status === "OK") {
                    directionsRenderer.setDirections(response);
                } else {
                    console.error("Directions request failed: " + status);
                }
            }
        );
    }

    function setStaticRoute() {
        const pickupLatLng = {
            lat: 28.6139
            , lng: 77.2090
        }; // Example: New Delhi
        const dropLatLng = {
            lat: 28.7041
            , lng: 77.1025
        }; // Example: Delhi

        originMarker = new google.maps.Marker({
            position: pickupLatLng
            , map: map
            , icon: "./assets/images/svg/location-green.svg",

            title: "Pick-up"
        , });

        destMarker = new google.maps.Marker({
            position: dropLatLng
            , map: map
            , icon: "./assets/images/svg/location.svg"
            , title: "Drop-off"
        , });

        drawRoute();
    }

    window.initMap = initMap;

</script> --}}



<script>
    window.orderMapData = @json(
        $orders->mapWithKeys(function ($order) {
            return [
                $order->id => [
                    'pickup' => $order->pickup_address,
                    'drop'   => $order->dropoff_address,
                ]
            ];
        })
    );
</script>

<script>
    let map, directionsService, directionsRenderer, geocoder;

    function initMap() {
        map = new google.maps.Map(document.getElementById("mapContainer"), {
            zoom: 13,
            center: { lat: 22.7196, lng: 75.8577 } // Indore default
        });

        geocoder = new google.maps.Geocoder();

        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer({
            map: map,
            suppressMarkers: false
        });
    }

    function showOrderOnMap(orderId) {
        const order = window.orderMapData[orderId];
        if (!order) return;

        geocodeAndDraw(order.pickup, order.drop);
    }

    function geocodeAndDraw(pickup, drop) {
        geocoder.geocode({ address: pickup }, (pRes, pStatus) => {
            if (pStatus !== "OK") return console.error("Pickup error:", pStatus);

            const pickupLoc = pRes[0].geometry.location;

            geocoder.geocode({ address: drop }, (dRes, dStatus) => {
                if (dStatus !== "OK") return console.error("Drop error:", dStatus);

                const dropLoc = dRes[0].geometry.location;

                drawRoute(pickupLoc, dropLoc);
            });
        });
    }

    function drawRoute(origin, destination) {
        directionsService.route({
            origin: origin,
            destination: destination,
            travelMode: google.maps.TravelMode.DRIVING
        }, (response, status) => {
            if (status === "OK") {
                directionsRenderer.setDirections(response);
            } else {
                console.error("Route error:", status);
            }
        });
    }

    window.initMap = initMap;
</script>







@endsection



@section('jscontent')


@endsection
