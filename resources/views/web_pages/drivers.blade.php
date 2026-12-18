@extends('layout.dashboard_master')
@section('page_title', 'All Drivers')
@section('content')
<style>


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

        <div class="table_card p-4 rounded shadow-sm">
            <div class="d-flex justify-content-between gap-2 mb-3">
                <h5 class="mb-3 fw-semibold title">Drivers</h5>
                <a href="{{route('add-driver')}}" class="btn btn-primary text-uppercase text-nowrap"> 
                    <i class="fa fa-add"></i> Add Driver</a>
            </div>





            <div class="">
                <table id="driverTable" class="table card_table align-middle table-hover">
                    <thead class="">
                        <tr>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Vehicle Type</th>
                            <th>Status</th>
                            <th>Current Location</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Dummy Data Row 1 -->
                        <tr>
                            <td><img class='driver_avatar rounded-pill' src="{{asset('web/assets/images/drivers/driver.jpg')}}" alt="Driver Profile" class="driver-img"></td>
                            <td>Ravi Kumar</td>
                            <td>ravi.kumar@example.com</td>
                            <td>+91-9876543210</td>
                            <td>Van</td>
                            <td><span class="badge bg-info px-3 py-2 rounded-pill">Assigned</span></td>
                            <td>Bangalore, Karnataka</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 align-items-center">
                                    <a href="{{route('driver-details')}}" class="btn btn-sm btn-view" data-bs-toggle="tooltip" data-bs-placement="top" title="View Details" onclick="viewDriverDetails(1)">
                                        <i class="fa-solid fa-eye icon-primary"></i>
                                    </a>
                                    <button class="btn" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>

                                    <button class="btn btn-sm btn-primary text-uppercase text-nowrap" data-bs-toggle="modal" data-bs-target="#assignOrderModal" onclick="setDriverForAssignment(1)">
                                        Assign Order
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Dummy Data Row 2 -->
                        <tr>
                            <td><img class='driver_avatar rounded-pill' src="{{asset('web/assets/images/drivers/driver.jpg')}}" alt="Driver Profile" class="driver-img"></td>
                            <td>Priya Sharma</td>
                            <td>priya.sharma@example.com</td>
                            <td>+91-8765432109</td>
                            <td>Truck</td>
                            <td><span class="badge bg-warning px-3 py-2 rounded-pill">Idle</span></td>
                            <td>Mumbai, Maharashtra</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 align-items-center">
                                    <a href="{{route('driver-details')}}" class="btn btn-sm btn-view" data-bs-toggle="tooltip" data-bs-placement="top" title="View Details" onclick="viewDriverDetails(2)">
                                        <i class="fa-solid fa-eye icon-primary"></i>
                                    </a>
                                    <button class="btn" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>

                                    <button class="btn btn-sm btn-primary text-uppercase text-nowrap" data-bs-toggle="modal" data-bs-target="#assignOrderModal" onclick="setDriverForAssignment(2)">
                                        Assign Order
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Dummy Data Row 3 -->
                        <tr>
                            <td><img class='driver_avatar rounded-pill' src="{{asset('web/assets/images/drivers/driver.jpg')}}" alt="Driver Profile" class="driver-img"></td>
                            <td>Amit Singh</td>
                            <td>amit.singh@example.com</td>
                            <td>+91-7654321098</td>
                            <td>Bike</td>
                            <td><span class="badge bg-warning px-3 py-2 rounded-pill">Idle</span></td>
                            <td>Delhi, NCR</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 align-items-center">
                                    <a href="{{route('driver-details')}}" class="btn btn-sm btn-view" data-bs-toggle="tooltip" data-bs-placement="top" title="View Details" onclick="viewDriverDetails(3)">
                                        <i class="fa-solid fa-eye icon-primary"></i>
                                    </a>
                                    <button class="btn" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>

                                    <button class="btn btn-sm btn-primary text-uppercase text-nowrap" data-bs-toggle="modal" data-bs-target="#assignOrderModal" onclick="setDriverForAssignment(3)">
                                        Assign Order
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Dummy Data Row 4 -->
                        <tr>
                            <td><img class='driver_avatar rounded-pill' src="{{asset('web/assets/images/drivers/driver.jpg')}}" alt="Driver Profile" class="driver-img"></td>
                            <td>Sneha Patel</td>
                            <td>sneha.patel@example.com</td>
                            <td>+91-6543210987</td>
                            <td>Van</td>
                            <td><span class="badge bg-info px-3 py-2 rounded-pill">Assigned</span></td>
                            <td>Chennai, Tamil Nadu</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 align-items-center">
                                    <a href="{{route('driver-details')}}" class="btn btn-sm btn-view" data-bs-toggle="tooltip" data-bs-placement="top" title="View Details" onclick="viewDriverDetails(4)">
                                        <i class="fa-solid fa-eye icon-primary"></i>
                                    </a>
                                    <button class="btn" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>

                                    <button class="btn btn-sm btn-primary text-uppercase text-nowrap" data-bs-toggle="modal" data-bs-target="#assignOrderModal" onclick="setDriverForAssignment(4)">
                                        Edit Assignment
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <!-- Dummy Data Row 5 -->
                        <tr>
                            <td><img class='driver_avatar rounded-pill' src="{{asset('web/assets/images/drivers/driver.jpg')}}" alt="Driver Profile" class="driver-img"></td>
                            <td>Vikram Rao</td>
                            <td>vikram.rao@example.com</td>
                            <td>+91-5432109876</td>
                            <td>Truck</td>
                            <td><span class="badge bg-info px-3 py-2 rounded-pill">Assigned</span></td>
                            <td>Pune, Maharashtra</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1 align-items-center">
                                    <a href="{{route('driver-details')}}" class="btn btn-sm btn-view" data-bs-toggle="tooltip" data-bs-placement="top" title="View Details" onclick="viewDriverDetails(5)">
                                        <i class="fa-solid fa-eye icon-primary"></i>
                                    </a>
                                    <button class="btn" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                                        <i class="fa-solid fa-trash text-danger"></i>
                                    </button>

                                    <button class="btn btn-sm btn-primary text-uppercase text-nowrap" data-bs-toggle="modal" data-bs-target="#assignOrderModal" onclick="setDriverForAssignment(5)">
                                        Assign Order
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
<!-- modal code Start -->
<!-- Modal for Viewing Driver Details -->
<div class="modal fade" id="viewDriverModal" tabindex="-1" aria-labelledby="viewDriverModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewDriverModalLabel">Driver Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img id="driverProfileImg" src="" alt="Driver Profile">
                </div>
                <p><strong>Name:</strong> <span id="driverName"></span></p>
                <p><strong>Email:</strong> <span id="driverEmail"></span></p>
                <p><strong>Contact:</strong> <span id="driverContact"></span></p>
                <p><strong>Vehicle Type:</strong> <span id="driverVehicle"></span></p>
                <p><strong>Status:</strong> <span id="driverStatus"></span></p>
                <p><strong>Location:</strong> <span id="driverLocation"></span></p>
                <p><strong>License Number:</strong> DL-123456789 (Dummy)</p>
                <p><strong>Joining Date:</strong> 2023-05-15 (Dummy)</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete driver modal -->

<!-- CONFIRMATION MODAL -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete this item?</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>

        </div>
    </div>
</div>
<!-- modal end -->

<!-- Modal for Assigning/Editing Order -->
<div class="modal fade" id="assignOrderModal" tabindex="-1" aria-labelledby="assignOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignOrderModalLabel">Assign/Edit Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="assignOrderForm">
                    <div class="mb-3">
                        <label for="driverId" class="form-label">Driver ID</label>
                        <input type="text" class="form-control" id="driverId" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="orderSelect" class="form-label d-block">Select Order</label>

                        <select class="form-select select2 w-100" id="orderSelect" required>
                            <option value="">Choose an order...</option>
                            <option value="ORD-1001">ORD-1001 - Medical Equipment to Bangalore</option>
                            <option value="ORD-1002">ORD-1002 - Blood Package to Mumbai</option>
                            <option value="ORD-1003">ORD-1003 - Vaccine Shipment to Delhi</option>
                            <option value="ORD-1004">ORD-1004 - Surgical Tools to Chennai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="assignmentNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="assignmentNotes" rows="3" placeholder="Any special instructions..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitAssignment()">Assign Order</button>
            </div>
        </div>
    </div>
</div>
<!-- modal code End-->

</div>







<script src="./assets/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<!-- Initialize DataTable -->

<script>
    $(document).ready(function() {
        $('#driverTable').DataTable();
        // $('.select2').select2();
        $('#orderSelect').select2({
            placeholder: "Choose an order...",
            allowClear: true,
            width: '100%'
        });
    });
</script>
<!-- tooltip -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });

    document.getElementById("confirmDeleteBtn").addEventListener("click", function() {
        // Your delete action here
        console.log("Item deleted!");

        // Close modal after delete
        const modal = bootstrap.Modal.getInstance(document.getElementById("confirmDeleteModal"));
        modal.hide();
    });
</script>

@endsection



@section('jscontent')


@endsection