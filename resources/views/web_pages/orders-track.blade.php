@extends('layout.dashboard_master')
@section('page_title','Track Order')

@section('content')

<style>
.timeline li {
    list-style: none;
    margin-bottom: 12px;
    padding-left: 25px;
    position: relative;
}

.timeline li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 6px;
    width: 10px;
    height: 10px;
    background: #ccc;
    border-radius: 50%;
}

.timeline li.active::before {
    background: #0d6efd;
}

.timeline li.active {
    font-weight: 600;
    color: #000;
}
</style>

<div class="container-fluid mt-4">
    <div class="row">

        <!-- LEFT: MAP -->
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5>Live Tracking</h5>

                    <div id="map" style="height:400px;"></div>

                    <div class="mt-3">
                        <b>Driver:</b> {{ $order->driver->first_name ?? 'Not Assigned' }} <br>
                        <b>ETA:</b> <span id="eta">--</span>
                    </div>

                </div>
            </div>
        </div>

        <!-- RIGHT: TIMELINE -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5>Order Timeline</h5>

                    <ul class="timeline">

                        <li class="active">Created</li>

                        <li class="{{ $order->assigned_at ? 'active' : '' }}">
                            Assigned
                        </li>

                        <li class="{{ $order->arrived_pickup_at ? 'active' : '' }}">
                            Arrived Pickup
                        </li>

                        <li class="{{ $order->picked_at ? 'active' : '' }}">
                            Picked Up
                        </li>

                        <li class="{{ $order->in_transit_at ? 'active' : '' }}">
                            In Transit
                        </li>

                        <li class="{{ $order->arrived_drop_at ? 'active' : '' }}">
                            Arrived Drop
                        </li>

                        <li class="{{ $order->delivered_at ? 'active' : '' }}">
                            Delivered
                        </li>

                    </ul>

                </div>
            </div>
        </div>

    </div>
</div>

<script>
let map, driverMarker;

function initMap() {

    let pickup = {
        lat: {{ $order->pickup_lat }},
        lng: {{ $order->pickup_lng }}
    };

    let drop = {
        lat: {{ $order->dropoff_lat }},
        lng: {{ $order->dropoff_lng }}
    };

    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 10,
        center: pickup
    });

    new google.maps.Marker({
        position: pickup,
        map: map,
        label: "P"
    });

    new google.maps.Marker({
        position: drop,
        map: map,
        label: "D"
    });

    driverMarker = new google.maps.Marker({
        position: pickup,
        map: map,
        icon: "https://maps.google.com/mapfiles/kml/shapes/cabs.png"
    });

    updateDriver();
}

function updateDriver() {

    fetch("/driver-location/{{ $order->id }}")
    .then(res => res.json())
    .then(data => {

        let pos = {
            lat: parseFloat(data.lat),
            lng: parseFloat(data.lng)
        };

        driverMarker.setPosition(pos);

        document.getElementById("eta").innerText = data.eta + " mins";

        setTimeout(updateDriver, 5000);
    });
}

window.initMap = initMap;
</script>

<script async defer
src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y&callback=initMap">
</script>

@endsection