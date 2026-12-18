@extends('layout.dashboard_master')
@section('page_title', 'All Vehicles')
@section('content')
 
<div class="sub-content px-2 mt-4 py-4 px-md-4">
    <div class="container-fluid px-0">
        <div class="table_card p-4 rounded shadow-sm">
            <div class="d-flex justify-content-between gap-2 mb-3">
                <h5 class="mb-3 fw-semibold title">Vehicles</h5>
                <a href="{{ route('add-vehicle') }}" class="btn btn-primary text-uppercase text-nowrap">
                    <i class="fa fa-plus"></i> Add Vehicle
                </a>
            </div>
 
            <div class="">
                <table id="vehicleTable" class="table card_table align-middle table-hover">
                    <thead>
                        <tr>
                            <th>Vehicle No</th>
                            <th>Driver</th>
                            <th>Type</th>
                            <th>Manufacturer</th>
                            <th>Model</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
 
                        <!-- Example Row 1 -->
                        <tr>
                            <td>MH-01-AB-1234</td>
                            <td>Ravi Kumar</td>
                            <td>Van</td>
                            <td>Tata</td>
                            <td>Winger</td>
                            <td><span class="badge bg-success">Assigned</span></td>
                            <td>Bangalore, Karnataka</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewVehicleModal" onclick="viewVehicle(1)">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
 
                                    <a href="{{ route('add-vehicle', 1) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
 
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" onclick="setDeleteId(1)">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
 
                        <!-- Example Row 2 -->
                        <tr>
                            <td>MH-02-CD-5678</td>
                            <td><span class="text-muted">Not Assigned</span></td>
                            <td>Truck</td>
                            <td>Mahindra</td>
                            <td>Bolero Pickup</td>
                            <td><span class="badge bg-warning">Idle</span></td>
                            <td>Mumbai, Maharashtra</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewVehicleModal" onclick="viewVehicle(2)">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
 
                                    <a href="{{ route('add-vehicle', 2) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
 
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" onclick="setDeleteId(2)">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
 
                    </tbody>
                </table>
 
            </div>
        </div>
    </div>
</div>
 
<!-- View Vehicle Modal -->
<div class="modal fade" id="viewVehicleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
 
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-semibold">
                    <i class="fa-solid fa-truck-front me-2 icon-primary"></i> Vehicle Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
 
            <div class="modal-body">
 
                <div class="row g-3">
 
                    <!-- Vehicle Number -->
                    <div class="col-md-6">
                        <label class="text-muted small">Vehicle Number</label>
                        <div class="fw-bold" id="v_number"></div>
                    </div>
 
                    <!-- Registration -->
                    <div class="col-md-6">
                        <label class="text-muted small">Registration No</label>
                        <div class="fw-bold" id="v_registration"></div>
                    </div>
 
                    <!-- Vehicle Type -->
                    <div class="col-md-6">
                        <label class="text-muted small">Type</label>
                        <div class="fw-bold" id="v_type"></div>
                    </div>
 
                    <!-- Manufacturer -->
                    <div class="col-md-6">
                        <label class="text-muted small">Manufacturer</label>
                        <div class="fw-bold" id="v_make"></div>
                    </div>
 
                    <!-- Model -->
                    <div class="col-md-6">
                        <label class="text-muted small">Model</label>
                        <div class="fw-bold" id="v_model"></div>
                    </div>
 
                    <!-- Year -->
                    <div class="col-md-6">
                        <label class="text-muted small">Year</label>
                        <div class="fw-bold" id="v_year"></div>
                    </div>
 
                    <!-- Mileage -->
                    <div class="col-md-6">
                        <label class="text-muted small">Mileage</label>
                        <div class="fw-bold" id="v_mileage"></div>
                    </div>
 
                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="text-muted small">Status</label>
                        <div class="fw-bold" id="v_status"></div>
                    </div>
 
                    <!-- Assigned Driver -->
                    <div class="col-md-6">
                        <label class="text-muted small">Driver</label>
                        <div class="fw-bold" id="v_driver"></div>
                    </div>
 
                    <!-- Location -->
                    <div class="col-md-6">
                        <label class="text-muted small">Current Location</label>
                        <div class="fw-bold" id="v_location"></div>
                    </div>
 
                    <!-- Assigned Date -->
                    <div class="col-md-6">
                        <label class="text-muted small">Assigned Date</label>
                        <div class="fw-bold" id="v_assigned_date"></div>
                    </div>
 
                    <!-- Notes -->
                    <div class="col-12">
                        <label class="text-muted small">Notes</label>
                        <div class="fw-bold" id="v_notes"></div>
                    </div>
 
                </div>
 
            </div>
 
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
 
        </div>
    </div>
</div>
 
 
<!-- Confirm Delete Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this vehicle?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#vehicleTable').DataTable();
    });
 
    // Set vehicle data for view modal
    function viewVehicle(id) {
 
        const vehicles = {
            1: {
                number: 'MH-01-AB-1234',
                registration: 'MH-01-AB-1234',
                driver: 'Ravi Kumar',
                type: 'Van',
                make: 'Tata',
                model: 'Winger',
                year: '2021',
                mileage: '54,200 km',
                status: 'Assigned',
                location: 'Bangalore, Karnataka',
                assigned_date: '2024-03-15',
                notes: 'Used for medical deliveries.'
            },
            2: {
                number: 'MH-02-CD-5678',
                registration: 'MH-02-CD-5678',
                driver: 'No driver assigned',
                type: 'Truck',
                make: 'Mahindra',
                model: 'Bolero Pickup',
                year: '2020',
                mileage: '89,500 km',
                status: 'Idle',
                location: 'Mumbai, Maharashtra',
                assigned_date: 'Not Assigned',
                notes: 'Awaiting driver assignment.'
            }
        };
 
        const v = vehicles[id];
 
        document.getElementById("v_number").innerText = v.number;
        document.getElementById("v_registration").innerText = v.registration;
        document.getElementById("v_driver").innerText = v.driver;
        document.getElementById("v_type").innerText = v.type;
        document.getElementById("v_make").innerText = v.make;
        document.getElementById("v_model").innerText = v.model;
        document.getElementById("v_year").innerText = v.year;
        document.getElementById("v_mileage").innerText = v.mileage;
        document.getElementById("v_status").innerText = v.status;
        document.getElementById("v_location").innerText = v.location;
        document.getElementById("v_assigned_date").innerText = v.assigned_date;
        document.getElementById("v_notes").innerText = v.notes;
    }
 
 
    // Set delete form action dynamically
    function setDeleteId(id) {
        document.getElementById('deleteForm').action = '/vehicles/' + id;
    }
</script>
 
@endsection