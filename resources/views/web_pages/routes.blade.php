@extends('layout.dashboard_master')
@section('page_title', 'Recurring Routes')

@section('content')

<style>
    .osm-autocomplete-wrap {
        position: relative;
    }

    .osm-suggestions {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #dbe2ea;
        border-top: none;
        border-radius: 0 0 10px 10px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        z-index: 10000;
        max-height: 260px;
        overflow-y: auto;
        display: none;
    }

    .osm-suggestion-item {
        padding: 10px 12px;
        cursor: pointer;
        font-size: 14px;
        line-height: 1.35;
        border-bottom: 1px solid #eef2f7;
    }

    .osm-suggestion-item:hover,
    .osm-suggestion-item.active {
        background: #f1f5f9;
    }

    .osm-suggestion-title {
        font-weight: 600;
        color: #263238;
    }

    .osm-suggestion-subtitle {
        font-size: 12px;
        color: #64748b;
        margin-top: 2px;
    }

    .osm-suggestion-empty {
        padding: 10px 12px;
        font-size: 13px;
        color: #64748b;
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


    <div class="card border-1 rounded-3 p-4 shadow-sm">
        <!-- ================= HEADER ================= -->
        <div class="d-flex gap-2 justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0 title">Recurring Routes</h5>
            @can('add-recurring-routes')
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                + Create Recurring Route
            </button>
            @endcan
        </div>

        {{-- <div class="table-responsive"> --}}

        <table id="routesTable" class="table align-middle table-hover">

            <thead>
                <tr>
                    <th style="min-width:220px;">Facility</th>
                    <th style="min-width:120px;">Pickup Time</th>
                    <th style="min-width:140px;">Days</th>
                    <th style="min-width:260px;">Drop Location</th>
                    <th style="min-width:170px;">Temperature</th>
                    <th style="min-width:90px;">SLA</th>
                    <th style="min-width:120px;">Next Run</th>
                    <th style="min-width:100px;">Status</th>
                    @can('manage-route-actions')
                    <th style="min-width:220px;">Action</th>
                    @endcan
                </tr>
            </thead>

            <tbody>
                @foreach ($routes as $route)
                <tr>
                    <td>{{ $route->facility->name ?? '-' }}</td>
                    {{-- <td>{{ $route->pickup_time }}</td> --}}
                    <td>
                        {{ $route->pickup_time
                            ? \Carbon\Carbon::parse($route->pickup_time)->format('h:i A')
                            : '-' }}
                    </td>

                    <td>{{ $route->days }}</td>
                    <td>{{ $route->drop_location }}</td>
                    <td>{{ $route->temperature_type }}</td>
                    <td>{{ $route->sla }} min</td>
                    <td>{{ $route->next_run_date }}</td>

                    <td>
                        @if ($route->status == 'active')
                        <span class="badge bg-success">Active</span>
                        @elseif($route->status == 'paused')
                        <span class="badge bg-warning text-dark">Paused</span>
                        @elseif($route->status == 'cancelled')
                        <span class="badge bg-danger">Cancelled</span>
                        @else
                        <span class="badge bg-secondary">
                            {{ ucfirst($route->status) }}
                        </span>
                        @endif
                    </td>

                    @can('manage-route-actions')
                    <td>

                        <!-- EDIT BUTTON -->
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editRouteModal{{ $route->id }}">
                            Edit
                        </button>

                        <!-- PAUSE -->
                        <form action="{{ route('routes.pause', $route->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button class="btn btn-sm btn-secondary" onclick="return confirm('Pause this route?')">
                                Pause
                            </button>
                        </form>

                        <!-- CANCEL -->
                        <form action="{{ route('routes.cancel', $route->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Cancel this route?')">
                                Cancel
                            </button>
                        </form>

                    </td>
                    @endcan
                </tr>
                @endforeach
            </tbody>

        </table>

        {{-- </div> --}}

    </div>

</div>


<!-- ================= CREATE MODAL ================= -->
<div class="modal fade" id="createRouteModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content p-3">

            <h5>Create Recurring Route</h5>

            <form method="POST" action="{{ route('routes.store') }}" id="createRouteForm">
                @csrf

                <div class="row mt-3">

                    <!-- Facility -->
                    <div class="col-md-6 mb-3">
                        <label>Facility</label>
                        <select name="facility_id" class="form-control">
                            @foreach ($facilities as $f)
                            <option value="{{ $f->id }}">{{ $f->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pickup Time -->
                    <div class="col-md-6 mb-3">
                        <label>Pickup Time</label>
                        {{-- <input type="time" name="pickup_time" class="form-control"> --}}
                        <input type="text" name="pickup_time" id="pickup_time" class="form-control route-pickup-time" value="{{ \Carbon\Carbon::now('America/New_York')->format('h:i A') }}">
                    </div>

                    <!-- Days Toggle -->
                    <div class="col-md-12 mb-3">
                        <label>Days</label><br>

                        @php
                        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                        @endphp

                        @foreach ($days as $day)
                        <label class="me-2">
                            <input type="checkbox" name="days[]" value="{{ $day }}"> {{ $day }}
                        </label>
                        @endforeach
                    </div>

                    <!-- Drop Location -->
                    {{-- <div class="col-md-6 mb-3">
                            <label>Drop Location</label>

                            <input type="text" name="drop_location" id="drop_location" class="form-control"
                                placeholder="Search address">
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                        </div> --}}

                    <div class="col-md-6 mb-3 osm-autocomplete-wrap">
                        <label>Drop Location</label>

                        <input type="text" name="drop_location" id="drop_location" class="form-control osm-address-input" placeholder="Search address" autocomplete="off" data-lat="#latitude" data-lng="#longitude" data-suggestions="#createOsmSuggestions">

                        <div id="createOsmSuggestions" class="osm-suggestions"></div>

                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">
                    </div>


                    <!-- Temperature -->
                    <div class="col-md-6 mb-3">
                        <label>Temperature Type</label>
                        <select name="temperature_type" class="form-control">
                            <option value="">Select Temperature</option>

                            @foreach ($temperatures as $temp)
                            <option value="{{ $temp->temperature_name }}">
                                {{ $temp->temperature_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SLA -->
                    <div class="col-md-6 mb-3">
                        <label>SLA (Minutes)</label>
                        <input type="number" name="sla" class="form-control">
                    </div>

                </div>

                <button class="btn btn-success">Save Route</button>

            </form>

        </div>
    </div>
</div>


@foreach ($routes as $route)
<div class="modal fade" id="editRouteModal{{ $route->id }}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content p-3">

            <h5>Edit Route</h5>

            <form method="POST" action="{{ route('routes.update', $route->id) }}" class="editRouteForm">
                @csrf

                <div class="row">

                    <!-- Facility -->
                    <div class="col-md-6 mb-3">
                        <label>Facility</label>

                        <select name="facility_id" class="form-control">

                            @foreach ($facilities as $f)
                            <option value="{{ $f->id }}" {{ $route->facility_id == $f->id ? 'selected' : '' }}>
                                {{ $f->name }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Pickup Time -->
                    <div class="col-md-6 mb-3">
                        <label>Pickup Time</label>

                        {{-- <input type="time" name="pickup_time" value="{{ $route->pickup_time }}" class="form-control route-pickup-time"> --}}
                        <input type="text" name="pickup_time" value="{{ \Carbon\Carbon::parse($route->pickup_time)->format('h:i A') }}" class="form-control route-pickup-time">

                    </div>

                    <!-- Days -->
                    <div class="col-md-12 mb-3">

                        <label>Days</label><br>

                        @php
                        $selectedDays = explode(',', $route->days);
                        @endphp

                        @foreach ($days as $day)
                        <label class="me-2">
                            <input type="checkbox" name="days[]" value="{{ $day }}" {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                            {{ $day }}
                        </label>
                        @endforeach

                    </div>

                    <!-- Drop -->
                    {{-- <div class="col-md-6 mb-3">
                                <label>Drop Location</label>

                                <input type="text" name="drop_location" class="form-control"
                                    value="{{ $route->drop_location }}">

                    <input type="hidden" name="latitude" value="{{ $route->latitude }}">

                    <input type="hidden" name="longitude" value="{{ $route->longitude }}">
                </div> --}}

                <div class="col-md-6 mb-3 osm-autocomplete-wrap">
                    <label>Drop Location</label>

                    <input type="text" name="drop_location" class="form-control osm-address-input" value="{{ $route->drop_location }}" autocomplete="off" data-lat="#edit_latitude_{{ $route->id }}" data-lng="#edit_longitude_{{ $route->id }}" data-suggestions="#editOsmSuggestions{{ $route->id }}">

                    <div id="editOsmSuggestions{{ $route->id }}" class="osm-suggestions"></div>

                    <input type="hidden" name="latitude" id="edit_latitude_{{ $route->id }}" value="{{ $route->latitude }}">

                    <input type="hidden" name="longitude" id="edit_longitude_{{ $route->id }}" value="{{ $route->longitude }}">
                </div>


                <!-- Temperature -->
                <div class="col-md-6 mb-3">
                    <label>Temperature</label>

                    <select name="temperature_type" class="form-control">

                        @foreach ($temperatures as $temp)
                        <option value="{{ $temp->temperature_name }}" {{ $route->temperature_type == $temp->temperature_name ? 'selected' : '' }}>
                            {{ $temp->temperature_name }}
                        </option>
                        @endforeach

                    </select>
                </div>

                <!-- SLA -->
                <div class="col-md-6 mb-3">
                    <label>SLA</label>

                    <input type="number" name="sla" value="{{ $route->sla }}" class="form-control">
                </div>

        </div>

        <button class="btn btn-success">
            Update Route
        </button>

        </form>

    </div>
</div>
</div>
@endforeach


{{-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y&libraries=places">
    </script>
    <script>
        let routeAutocomplete;

        $('#createRouteModal').on('shown.bs.modal', function() {

            const input = document.getElementById('drop_location');

            if (!input) return;

            if (!routeAutocomplete) {

                routeAutocomplete = new google.maps.places.Autocomplete(input, {
                    types: ['geocode'],
                    componentRestrictions: {
                        country: "in"
                    }
                });

                routeAutocomplete.addListener('place_changed', function() {

                    const place = routeAutocomplete.getPlace();

                    if (!place.geometry) {
                        alert("Please choose address from dropdown");
                        input.value = "";
                        return;
                    }

                    const lat = place.geometry.location.lat();
                    const lng = place.geometry.location.lng();

                    // Save hidden fields
                    $('#latitude').val(lat);
                    $('#longitude').val(lng);

                    console.log("Lat:", lat);
                    console.log("Lng:", lng);
                });
            }

            setTimeout(function() {
                $('.pac-container').css('z-index', '9999');
            }, 300);

        });
    </script> --}}

<script>
    const osmState = new Map();

    function getOsmTitle(item) {
        if (item.name) return item.name;
        if (item.display_name) return item.display_name.split(',')[0];

        return 'Selected location';
    }

    function hideOsmBox(box) {
        box.style.display = 'none';
        box.innerHTML = '';
    }

    function renderOsmBox(input, box, results) {
        const key = input.dataset.suggestions;

        osmState.set(key, {
            results: results
            , activeIndex: -1
        });

        if (!results.length) {
            box.innerHTML = `
                <div class="osm-suggestion-empty">
                    No address found
                </div>
            `;
            box.style.display = 'block';
            return;
        }

        box.innerHTML = results.map((item, index) => {
            return `
                <div class="osm-suggestion-item" data-index="${index}">
                    <div class="osm-suggestion-title">${getOsmTitle(item)}</div>
                    <div class="osm-suggestion-subtitle">${item.display_name || ''}</div>
                </div>
            `;
        }).join('');

        box.style.display = 'block';
    }

    function selectOsmItem(input, box, item) {
        const latInput = document.querySelector(input.dataset.lat);
        const lngInput = document.querySelector(input.dataset.lng);

        input.value = item.display_name || '';

        if (latInput) latInput.value = item.lat || '';
        if (lngInput) lngInput.value = item.lon || '';

        hideOsmBox(box);
    }

    function searchOsm(input, box) {
        const query = input.value.trim();

        if (query.length < 3) {
            hideOsmBox(box);
            return;
        }

        const url =
            `https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&limit=6&q=${encodeURIComponent(query)}`;

        fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => renderOsmBox(input, box, data || []))
            .catch(() => renderOsmBox(input, box, []));
    }

    function markOsmActive(box, activeIndex) {
        box.querySelectorAll('.osm-suggestion-item').forEach((item, index) => {
            item.classList.toggle('active', index === activeIndex);
        });
    }

    function initOsmAutocomplete(input) {
        const box = document.querySelector(input.dataset.suggestions);
        const latInput = document.querySelector(input.dataset.lat);
        const lngInput = document.querySelector(input.dataset.lng);

        if (!box || input.dataset.osmReady === '1') {
            return;
        }

        input.dataset.osmReady = '1';

        let timer = null;

        input.addEventListener('input', function() {
            if (latInput) latInput.value = '';
            if (lngInput) lngInput.value = '';

            clearTimeout(timer);

            timer = setTimeout(function() {
                searchOsm(input, box);
            }, 350);
        });

        input.addEventListener('keydown', function(e) {
            const key = input.dataset.suggestions;
            const state = osmState.get(key);

            if (!state || !state.results.length) {
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();

                state.activeIndex =
                    state.activeIndex < state.results.length - 1 ?
                    state.activeIndex + 1 :
                    0;

                markOsmActive(box, state.activeIndex);
            }

            if (e.key === 'ArrowUp') {
                e.preventDefault();

                state.activeIndex =
                    state.activeIndex > 0 ?
                    state.activeIndex - 1 :
                    state.results.length - 1;

                markOsmActive(box, state.activeIndex);
            }

            if (e.key === 'Enter') {
                if (state.activeIndex >= 0 && state.results[state.activeIndex]) {
                    e.preventDefault();
                    selectOsmItem(input, box, state.results[state.activeIndex]);
                }
            }

            if (e.key === 'Escape') {
                hideOsmBox(box);
            }
        });

        box.addEventListener('click', function(e) {
            const item = e.target.closest('.osm-suggestion-item');

            if (!item) return;

            const state = osmState.get(input.dataset.suggestions);
            const index = Number(item.dataset.index);

            if (state && state.results[index]) {
                selectOsmItem(input, box, state.results[index]);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.osm-address-input').forEach(initOsmAutocomplete);
    });

    document.addEventListener('shown.bs.modal', function() {
        document.querySelectorAll('.osm-address-input').forEach(initOsmAutocomplete);
    });

    document.addEventListener('click', function(e) {
        document.querySelectorAll('.osm-autocomplete-wrap').forEach(wrapper => {
            if (!wrapper.contains(e.target)) {
                const box = wrapper.querySelector('.osm-suggestions');

                if (box) hideOsmBox(box);
            }
        });
    });

    document.querySelectorAll('#createRouteForm, .editRouteForm').forEach(form => {
        form.addEventListener('submit', function(e) {
            const input = form.querySelector('.osm-address-input');
            if (!input) return;

            const latInput = document.querySelector(input.dataset.lat);
            const lngInput = document.querySelector(input.dataset.lng);

            if (input.value.trim() && (!latInput.value || !lngInput.value)) {
                e.preventDefault();
                alert('Please select drop location from the suggestions dropdown.');
            }
        });
    });

</script>


<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>



<script>
    $(document).ready(() => {
        $('#routesTable').DataTable();
    });

</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });

</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        flatpickr(".route-pickup-time", {
            enableTime: true
            , noCalendar: true
            , dateFormat: "h:i K"
            , time_24hr: false
            , minuteIncrement: 1
        });
    });

</script>

<script>
    // prevent ENTER submit for create form
    document.getElementById('createRouteForm') ?
        .addEventListener('keydown', function(e) {

            if (e.key === 'Enter') {

                e.preventDefault();

            }

        });

    // prevent ENTER submit for all edit forms
    document.querySelectorAll('.editRouteForm')
        .forEach(form => {

            form.addEventListener('keydown', function(e) {

                if (e.key === 'Enter') {

                    e.preventDefault();

                }

            });

        });

</script>

@endsection
