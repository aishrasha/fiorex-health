


@extends('layout.dashboard_master')
@section('page_title', __('Price Settings'))

@section('content')

    <style>
        .setting-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e8e8e8;
        }

        #settingsTable thead th {
            background: #f5f7ff;
            font-size: 14px;
            font-weight: 600;
        }

        #settingsTable tbody td {
            font-size: 14px;
            vertical-align: middle;
        }

        .badge-type {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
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

            <div class="setting-card p-4 shadow-sm">

                <div class="d-flex justify-content-between mb-3">
                    <h5 class="mb-0 fw-semibold">
                        Price Settings
                    </h5>

                    @can('add-settings')
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">

                        Add Setting
                    </button>
                    @endcan
                </div>

                <table class="table table-hover" id="settingsTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pricing Type</th>
                            <th>Pricing Details</th>
                            {{-- <th>Commission %</th> --}}
                            <th>Driver %</th>
                            @can('manage-setting-actions')
                            <th class="text-center">Action</th>
                            @endcan
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($settings as $setting)
                            @php
                                $config = is_array($setting->pricing_config)
                                    ? $setting->pricing_config
                                    : json_decode($setting->pricing_config, true);
                            @endphp

                            <tr>

                                <td>{{ $setting->id }}</td>

                                <td>
                                    <span class="badge bg-primary badge-type">
                                        {{ $setting->pricing_type }}
                                    </span>
                                </td>

                                <td>

                                    @if ($setting->pricing_type == 'FIXED')
                                        {{ config('currency.symbol') }} {{ $config['rate'] ?? 0 }}
                                    @endif


                                    @if ($setting->pricing_type == 'DISTANCE')
                                        @foreach ($config['slabs'] ?? [] as $slab)
                                            <div>
                                                {{ $slab['from_distance'] }}
                                                -
                                                {{ $slab['to_distance'] }} KM :

                                                {{ config('currency.symbol') }} {{ $slab['rate'] }}
                                            </div>
                                        @endforeach
                                    @endif


                                    @if ($setting->pricing_type == 'INCREMENTAL')
                                        <div>
                                            Base:
                                            {{ $config['base_distance'] }} KM
                                            =
                                            {{ config('currency.symbol') }} {{ $config['base_rate'] }}
                                        </div>

                                        <div>
                                            Extra / KM =
                                            {{ config('currency.symbol') }} {{ $config['extra_rate_per_km'] }}
                                        </div>
                                    @endif

                                </td>

                                {{-- <td>
                                    {{ $setting->commission_percent }}%
                                </td> --}}

                                <td>
                                    {{ $setting->driver_percent }}%
                                </td>

                                @can('manage-setting-actions')
                                <td class="text-center">

                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $setting->id }}">
                                        Edit
                                    </button>

                                    <a href="{{ route('settings.delete', $setting->id) }}" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this setting?')">
                                        Delete
                                    </a>

                                </td>
                                @endcan

                            </tr>


                            {{-- EDIT MODAL --}}
                            <div class="modal fade" id="editModal{{ $setting->id }}" tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">

                                        <form method="POST" action="{{ route('settings.update', $setting->id) }}">

                                            @csrf

                                            <div class="modal-header " style="background-color: #0dcaf0;">
                                                <h5 class="mb-0">
                                                    Edit Price Setting
                                                </h5>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">

                                                @php
                                                    $config = is_array($setting->pricing_config)
                                                        ? $setting->pricing_config
                                                        : json_decode($setting->pricing_config, true);
                                                @endphp


                                                {{-- Pricing Type --}}
                                                <div class="mb-3">

                                                    <label class="fw-semibold mb-1">
                                                        Pricing Type
                                                    </label>

                                                    <select name="pricing_type" class="form-select pricingTypeEdit"
                                                        data-id="{{ $setting->id }}">

                                                        <option value="FIXED"
                                                            {{ $setting->pricing_type == 'FIXED' ? 'selected' : '' }}>
                                                            FIXED
                                                        </option>

                                                        <option value="DISTANCE"
                                                            {{ $setting->pricing_type == 'DISTANCE' ? 'selected' : '' }}>
                                                            DISTANCE
                                                        </option>

                                                        <option value="INCREMENTAL"
                                                            {{ $setting->pricing_type == 'INCREMENTAL' ? 'selected' : '' }}>
                                                            INCREMENTAL
                                                        </option>

                                                    </select>

                                                </div>


                                                {{-- FIXED --}}
                                                <div id="FIXEDEdit{{ $setting->id }}"
                                                    class="{{ $setting->pricing_type != 'FIXED' ? 'd-none' : '' }} border rounded p-3 bg-light mb-3">

                                                    <label class="fw-semibold mb-2">
                                                        Fixed Price
                                                    </label>

                                                    <input type="number" step="0.01" name="rate" class="form-control"
                                                        value="{{ $config['rate'] ?? '' }}"
                                                        placeholder="Enter Fixed Price">

                                                </div>


                                                {{-- DISTANCE --}}
                                                <div id="DISTANCEEdit{{ $setting->id }}"
                                                    class="{{ $setting->pricing_type != 'DISTANCE' ? 'd-none' : '' }} border rounded p-3 bg-light mb-3">

                                                    <label class="fw-semibold mb-2">
                                                        Distance Slabs
                                                    </label>

                                                    <div class="slabWrapperEdit">

                                                        @foreach ($config['slabs'] ?? [] as $i => $slab)
                                                            <div class="row g-2 mb-2 slab-row">

                                                                <div class="col-md-4">
                                                                    <input type="number"
                                                                        name="slabs[{{ $i }}][from_distance]"
                                                                        class="form-control"
                                                                        value="{{ $slab['from_distance'] }}"
                                                                        placeholder="From KM">
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <input type="number"
                                                                        name="slabs[{{ $i }}][to_distance]"
                                                                        class="form-control"
                                                                        value="{{ $slab['to_distance'] }}"
                                                                        placeholder="To KM">
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <input type="number" step="0.01"
                                                                        name="slabs[{{ $i }}][rate]"
                                                                        class="form-control" value="{{ $slab['rate'] }}"
                                                                        placeholder="Rate">
                                                                </div>

                                                            </div>
                                                        @endforeach

                                                    </div>

                                                    <div class="d-flex gap-2">

                                                        <button type="button" class="btn btn-sm btn-outline-primary"
                                                            onclick="addEditSlab({{ $setting->id }})">

                                                            + Add Slab
                                                        </button>

                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                            onclick="removeEditSlab({{ $setting->id }})">

                                                            Remove
                                                        </button>

                                                    </div>

                                                </div>


                                                {{-- INCREMENTAL --}}
                                                <div id="INCREMENTALEdit{{ $setting->id }}"
                                                    class="{{ $setting->pricing_type != 'INCREMENTAL' ? 'd-none' : '' }} border rounded p-3 bg-light mb-3">

                                                    <label class="fw-semibold mb-2">
                                                        Incremental Pricing
                                                    </label>

                                                    <div class="row g-2">

                                                        <div class="col-md-4">
                                                            <input type="number" name="base_distance" class="form-control"
                                                                value="{{ $config['base_distance'] ?? '' }}"
                                                                placeholder="Base KM">
                                                        </div>

                                                        <div class="col-md-4">
                                                            <input type="number" step="0.01" name="base_rate"
                                                                class="form-control"
                                                                value="{{ $config['base_rate'] ?? '' }}"
                                                                placeholder="Base Rate">
                                                        </div>

                                                        <div class="col-md-4">
                                                            <input type="number" step="0.01" name="extra_rate_per_km"
                                                                class="form-control"
                                                                value="{{ $config['extra_rate_per_km'] ?? '' }}"
                                                                placeholder="Extra / KM">
                                                        </div>

                                                    </div>

                                                </div>


                                                {{-- Percentage --}}
                                                <div class="row g-3">

                                                    {{-- <div class="col-md-6">
                                                        <label class="fw-semibold mb-1">
                                                            Commission %
                                                        </label>

                                                        <input type="number" step="0.01" name="commission_percent"
                                                            class="form-control"
                                                            value="{{ $setting->commission_percent }}">
                                                    </div> --}}

                                                    <div class="col-md-6">
                                                        <label class="fw-semibold mb-1">
                                                            Driver %
                                                        </label>

                                                        <input type="number" step="0.01" name="driver_percent"
                                                            class="form-control" value="{{ $setting->driver_percent }}">
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button" class="btn btn-light border"
                                                    data-bs-dismiss="modal">

                                                    Cancel
                                                </button>

                                                <button class="btn px-4" style="background-color: #0dcaf0;">
                                                    Update
                                                </button>

                                            </div>

                                        </form>

                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>
    </div>


    {{-- ADD MODAL --}}
    <div class="modal fade" id="addModal" tabindex="-1">

        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">

                <form method="POST" action="{{ route('settings.store') }}">

                    @csrf

                    <div class="modal-header text-white" style="background-color: #0dcaf0;">
                        <h5 class="mb-0">
                            Add Price Setting
                        </h5>

                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        {{-- Pricing Type --}}
                        <div class="mb-3">

                            <label class="fw-semibold mb-1">
                                Pricing Type
                            </label>

                            <select name="pricing_type" id="pricing_type" class="form-select">

                                <option value="">
                                    Select Pricing Type
                                </option>

                                <option value="FIXED">
                                    FIXED
                                </option>

                                <option value="DISTANCE">
                                    DISTANCE
                                </option>

                                <option value="INCREMENTAL">
                                    INCREMENTAL
                                </option>

                            </select>

                        </div>


                        {{-- FIXED --}}
                        <div id="fixedFields" class="d-none border rounded p-3 bg-light mb-3">

                            <label class="fw-semibold mb-2">
                                Fixed Price
                            </label>

                            <input type="number" step="0.01" name="rate" class="form-control"
                                placeholder="Enter Fixed Price">

                        </div>


                        {{-- DISTANCE --}}
                        <div id="distanceFields" class="d-none border rounded p-3 bg-light mb-3">

                            <label class="fw-semibold mb-2">
                                Distance Slabs
                            </label>

                            <div id="slabWrapper">

                                <div class="row g-2 mb-2 slab-row">

                                    <div class="col-md-4">
                                        <input type="number" name="slabs[0][from_distance]" class="form-control"
                                            placeholder="From KM">
                                    </div>

                                    <div class="col-md-4">
                                        <input type="number" name="slabs[0][to_distance]" class="form-control"
                                            placeholder="To KM">
                                    </div>

                                    <div class="col-md-4">
                                        <input type="number" step="0.01" name="slabs[0][rate]" class="form-control"
                                            placeholder="Rate">
                                    </div>

                                </div>

                            </div>

                            <div class="d-flex gap-2">

                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addSlab()">

                                    + Add Slab
                                </button>

                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeSlab()">

                                    Remove
                                </button>

                            </div>

                        </div>


                        {{-- INCREMENTAL --}}
                        <div id="incrementalFields" class="d-none border rounded p-3 bg-light mb-3">

                            <label class="fw-semibold mb-2">
                                Incremental Pricing
                            </label>

                            <div class="row g-2">

                                <div class="col-md-4">
                                    <input type="number" name="base_distance" class="form-control"
                                        placeholder="Base KM">
                                </div>

                                <div class="col-md-4">
                                    <input type="number" step="0.01" name="base_rate" class="form-control"
                                        placeholder="Base Rate">
                                </div>

                                <div class="col-md-4">
                                    <input type="number" step="0.01" name="extra_rate_per_km" class="form-control"
                                        placeholder="Extra / KM">
                                </div>

                            </div>

                        </div>


                        {{-- Percentage --}}
                        <div class="row g-3">

                            {{-- <div class="col-md-6">
                                <label class="fw-semibold mb-1">
                                    Commission %
                                </label>

                                <input type="number" step="0.01" name="commission_percent" class="form-control"
                                    placeholder="Enter Commission %">
                            </div> --}}

                            <div class="col-md-6">
                                <label class="fw-semibold mb-1">
                                    Driver %
                                </label>

                                <input type="number" step="0.01" name="driver_percent" class="form-control"
                                    placeholder="Enter Driver %">
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">

                            Cancel
                        </button>

                        <button class="btn btn-success px-4">
                            Save
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>


    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const pricingType =
                    document.getElementById(
                        'pricing_type'
                    );

                const fixedFields =
                    document.getElementById(
                        'fixedFields'
                    );

                const distanceFields =
                    document.getElementById(
                        'distanceFields'
                    );

                const incrementalFields =
                    document.getElementById(
                        'incrementalFields'
                    );

                pricingType.addEventListener(
                    'change',
                    function() {

                        fixedFields.classList.add(
                            'd-none'
                        );

                        distanceFields.classList.add(
                            'd-none'
                        );

                        incrementalFields.classList.add(
                            'd-none'
                        );

                        if (this.value == 'FIXED') {
                            fixedFields.classList.remove(
                                'd-none'
                            );
                        }

                        if (this.value == 'DISTANCE') {
                            distanceFields.classList.remove(
                                'd-none'
                            );
                        }

                        if (
                            this.value ==
                            'INCREMENTAL'
                        ) {
                            incrementalFields.classList.remove(
                                'd-none'
                            );
                        }

                    }
                );

            });

        let slabIndex = 1;

        function addSlab() {

            document
                .getElementById(
                    'slabWrapper'
                )
                .insertAdjacentHTML(
                    'beforeend',

                    `<div class="row g-2 mb-2 slab-row">

<div class="col-md-4">
<input type="number"
name="slabs[${slabIndex}][from_distance]"
class="form-control"
placeholder="From KM">
</div>

<div class="col-md-4">
<input type="number"
name="slabs[${slabIndex}][to_distance]"
class="form-control"
placeholder="To KM">
</div>

<div class="col-md-4">
<input type="number"
step="0.01"
name="slabs[${slabIndex}][rate]"
class="form-control"
placeholder="Rate">
</div>

</div>`
                );

            slabIndex++;
        }

        function removeSlab() {

            const rows =
                document.querySelectorAll(
                    '#slabWrapper .slab-row'
                );

            if (rows.length > 1) {
                rows[
                    rows.length - 1
                ].remove();
            }

        }
    </script>

    <script>
        $(document).ready(function() {

            $('#settingsTable').DataTable({
                lengthChange: false
            });

        });
    </script>

@endsection
