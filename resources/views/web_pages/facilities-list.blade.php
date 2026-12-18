@extends('layout.dashboard_master')
@section('page_title', 'Facilities List')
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

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Facilities Management</h3>
        @can('add-facilities')
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#facilityModal">
            + Add Facility
        </button>
        @endcan
    </div>


    <!-- Tabs -->
    <!-- TABS -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pickup">
                Pickup Locations
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#dropoff">
                Drop-off Locations
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- Pickup -->
        <div class="tab-pane fade show active" id="pickup">

            <div class="card shadow-sm p-3">
                <table id="pickupTable" class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Departments</th>
                            <th>Temp</th>
                            <th>Service</th>
                            @can('manage-facility-actions')
                            <th width="120">Action</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pickupFacilities as $f)
                        <tr>
                            <td class="fw-semibold">{{ $f->name }}</td>
                            <td>{{ $f->address }}</td>
                            <td>{{ $f->departments }}</td>

                            <!-- TEMP BADGE -->
                            <td>
                                <span class="badge bg-info">
                                    {{ $f->temp_requirement }}
                                </span>
                            </td>

                            <!-- SERVICE BADGE -->
                            <td>
                                <span class="badge bg-success">
                                    {{ $f->service_type }}
                                </span>
                            </td>

                            @can('manage-facility-actions')
                            <td>
                                <button class="btn btn-sm btn-warning editBtn" data-id="{{ $f->id }}">
                                    ✏️
                                </button>

                                <form action="{{ route('facilities.delete', $f->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">🗑</button>
                                </form>
                            </td>
                            @endcan
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>


        <!-- Dropoff -->
        <!-- DROPOFF TABLE -->
        <div class="tab-pane fade" id="dropoff">

            <div class="card shadow-sm p-3">
                <table id="dropoffTable" class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Address</th>
                            <th>Departments</th>
                            <th>Temp</th>
                            <th>Service</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dropoffFacilities as $f)
                        <tr>
                            <td class="fw-semibold">{{ $f->name }}</td>
                            <td>{{ $f->address }}</td>
                            <td>{{ $f->departments }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $f->temp_requirement }}
                                </span>
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $f->service_type }}
                                </span>
                            </td>

                            <td>
                                <button class="btn btn-sm btn-warning editBtn" data-id="{{ $f->id }}">
                                    ✏️
                                </button>

                                <form action="{{ route('facilities.delete', $f->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">🗑</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </div>

</div>
</div>

<!-- Modal -->
<div class="modal fade" id="facilityModal">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('facilities.store') }}" id="facilityForm">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 id="facilityModalTitle">Add Facility</h5>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="id" id="facility_id">

                    <div class="mb-2">
                        <label>Name</label>
                        <input type="text" placeholder="Enter facility name (e.g. Bombay Hospital) " name="name" id="name" class="form-control">
                    </div>

                    {{-- <div class="mb-2">
                            <label>Address</label>
                            <input type="text" name="address" id="address" class="form-control"
                                placeholder="Enter full address (e.g. Ring Road, Indore)">
                        </div> --}}
                    <div class="mb-2 osm-autocomplete-wrap">
                        <label>Address</label>
                        <input type="text" name="address" id="address" class="form-control" placeholder="Enter full address (e.g. Ring Road, Indore)" autocomplete="off">

                        <div id="osmSuggestions" class="osm-suggestions"></div>
                    </div>


                    <!-- ✅ ADD THESE (HIDDEN FIELDS) -->
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <div class="mb-2">
                        <label>Departments</label>
                        <input type="text" name="departments" id="departments" class="form-control" placeholder="e.g. Emergency, ICU, Pathology">
                    </div>

                    <div class="mb-2">
                        <label>Temp Requirement</label>
                        <input type="text" name="temp_requirement" id="temp_requirement" class="form-control" placeholder="e.g. 2-8°C or Ambient">
                    </div>

                    <div class="mb-2">
                        <label>Service Type</label>
                        <input type="text" name="service_type" id="service_type" class="form-control" placeholder="e.g. Express / Standard">
                    </div>

                    <div class="mb-2">
                        <label>Type</label>
                        <select name="type" id="type" class="form-control">
                            <option value="pickup">Pickup</option>
                            <option value="dropoff">Drop-off</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">

                        Cancel

                    </button>
                    {{-- <button class="btn btn-success">Save</button> --}}
                    <button type="submit" class="btn btn-success">

                        <i class="fa fa-save me-1"></i>

                        Save Facility

                    </button>
                </div>
            </div>

        </form>
    </div>
</div>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y&libraries=places">
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $('.editBtn').click(function() {
        let id = $(this).data('id');

        $.get("{{ route('facilities.edit', ':id') }}".replace(':id', id), function(data) {

            $('#facilityModalTitle')
                .text('Edit Facility');
            $('#facility_id').val(data.id);
            $('#name').val(data.name);
            $('#address').val(data.address);
            $('#latitude').val(data.latitude ?? '');
            $('#longitude').val(data.longitude ?? '');
            $('#departments').val(data.departments);
            $('#temp_requirement').val(data.temp_requirement);
            $('#service_type').val(data.service_type);
            $('#type').val(data.type);

            //$('#facilityForm').attr('action', '/facilities/update/' + id);
            $('#facilityForm').attr(
                'action'
                , "{{ route('facilities.update', ':id') }}".replace(':id', id)
            );

            $('#facilityModal').modal('show');
        });
    });

</script>

{{-- <script>
    let autocomplete;

    $('#facilityModal').on('shown.bs.modal', function() {

        console.log("Modal opened ✅");

        const input = document.getElementById('address');

        // ✅ SAFETY CHECK
        if (!input) {
            console.error("Address input not found ❌");
            return;
        }

        // ✅ INIT ONLY ONCE (VERY IMPORTANT)
        if (!autocomplete) {

            console.log("Initializing Autocomplete...");

            autocomplete = new google.maps.places.Autocomplete(input, {
                types: ['geocode'], // only address
                // componentRestrictions: {
                //     country: "in"
                // } // India only
            });

            autocomplete.addListener("place_changed", function() {

                console.log("Place selected ✅");

                const place = autocomplete.getPlace();

                // ❌ if user types manually
                if (!place.geometry) {
                    alert("Please select address from dropdown");
                    input.value = "";
                    return;
                }

                const lat = place.geometry.location.lat();
                const lng = place.geometry.location.lng();

                console.log("Lat:", lat, "Lng:", lng);

                // ✅ SET VALUES
                $('#latitude').val(lat);
                $('#longitude').val(lng);
            });
        }

        // ✅ FIX DROPDOWN BEHIND MODAL
        setTimeout(function() {
            $('.pac-container').css('z-index', '9999');
        }, 300);

    });

</script> --}}

<script>
    let osmTimer = null;
    let selectedOsmIndex = -1;
    let osmResults = [];

    function formatOsmTitle(item) {
        if (item.name) {
            return item.name;
        }

        if (item.display_name) {
            return item.display_name.split(',')[0];
        }

        return 'Selected location';
    }

    function renderOsmSuggestions(results) {
        const box = document.getElementById('osmSuggestions');

        osmResults = results;
        selectedOsmIndex = -1;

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
            const title = formatOsmTitle(item);
            const subtitle = item.display_name || '';

            return `
                <div class="osm-suggestion-item" data-index="${index}">
                    <div class="osm-suggestion-title">${title}</div>
                    <div class="osm-suggestion-subtitle">${subtitle}</div>
                </div>
            `;
        }).join('');

        box.style.display = 'block';
    }

    function hideOsmSuggestions() {
        const box = document.getElementById('osmSuggestions');

        box.style.display = 'none';
        box.innerHTML = '';
        selectedOsmIndex = -1;
    }

    function selectOsmAddress(item) {
        document.getElementById('address').value = item.display_name || '';

        document.getElementById('latitude').value = item.lat || '';
        document.getElementById('longitude').value = item.lon || '';

        hideOsmSuggestions();
    }

    function searchOsmAddress(query) {
        if (!query || query.length < 3) {
            hideOsmSuggestions();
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
            .then(data => {
                renderOsmSuggestions(data || []);
            })
            .catch(() => {
                renderOsmSuggestions([]);
            });
    }

    function markActiveSuggestion() {
        const items = document.querySelectorAll('.osm-suggestion-item');

        items.forEach((item, index) => {
            item.classList.toggle('active', index === selectedOsmIndex);
        });
    }

    $('#facilityModal').on('shown.bs.modal', function() {
        const input = document.getElementById('address');
        const box = document.getElementById('osmSuggestions');

        if (!input || !box) {
            return;
        }

        box.style.zIndex = '10000';

        input.oninput = function() {
            document.getElementById('latitude').value = '';
            document.getElementById('longitude').value = '';

            clearTimeout(osmTimer);

            osmTimer = setTimeout(function() {
                searchOsmAddress(input.value.trim());
            }, 350);
        };

        input.onkeydown = function(e) {
            const items = document.querySelectorAll('.osm-suggestion-item');

            if (!items.length) {
                return;
            }

            if (e.key === 'ArrowDown') {
                e.preventDefault();

                selectedOsmIndex =
                    selectedOsmIndex < items.length - 1
                        ? selectedOsmIndex + 1
                        : 0;

                markActiveSuggestion();
            }

            if (e.key === 'ArrowUp') {
                e.preventDefault();

                selectedOsmIndex =
                    selectedOsmIndex > 0
                        ? selectedOsmIndex - 1
                        : items.length - 1;

                markActiveSuggestion();
            }

            if (e.key === 'Enter') {
                if (selectedOsmIndex >= 0 && osmResults[selectedOsmIndex]) {
                    e.preventDefault();
                    selectOsmAddress(osmResults[selectedOsmIndex]);
                }
            }

            if (e.key === 'Escape') {
                hideOsmSuggestions();
            }
        };
    });

    $(document).on('click', '.osm-suggestion-item', function() {
        const index = Number($(this).data('index'));

        if (osmResults[index]) {
            selectOsmAddress(osmResults[index]);
        }
    });

    document.addEventListener('click', function(e) {
        const wrapper = document.querySelector('.osm-autocomplete-wrap');

        if (wrapper && !wrapper.contains(e.target)) {
            hideOsmSuggestions();
        }
    });

    document.getElementById('facilityForm')
        .addEventListener('submit', function(e) {
            const address = document.getElementById('address').value.trim();
            const lat = document.getElementById('latitude').value;
            const lng = document.getElementById('longitude').value;

            if (address && (!lat || !lng)) {
                e.preventDefault();
                alert('Please select address from the suggestions dropdown.');
            }
        });
</script>


<script>
    document.getElementById('facilityForm')
        .addEventListener('keydown', function(e) {

            if (e.key === 'Enter') {

                e.preventDefault();

            }

        });

</script>

@endsection
