@extends('layout.dashboard_master')

@section('page_title', 'Analytics')
@section('content')
 <style>
        #recentDeliveriesTable thead th {
            background: #f0f3ff;
            font-size: 14px;
            font-weight: 600;
        }

        #recentDeliveriesTable tbody td {
            font-size: 14px;
        }

        .pickup {
            color: var(--brand-dark) !important;
            font-weight: 500;
        }

        .drop {
            color: #ff4d4d !important;
            font-weight: 500;
        }

        .btn-view,
        .btn-download {
            background: #eef2ff;
            color: var(--brand-dark);
            margin-right: 4px;
        }

        .btn-view:hover,
        .btn-download:hover {
            background: var(--brand-dark);
            color: #fff;
        }
    </style>



     <!-- Main Content -->
<div class="sub-content px-2 mt-4 py-4 px-md-4">
            <div class="container-fluid px-0">

                <!-- KPI CARDS -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="card p-3 shadow-sm">
                            <h6 class="text-muted small mb-1">Total Deliveries</h6>
                            <h4 class="fw-bold">1,245</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card p-3 shadow-sm">
                            <h6 class="text-muted small mb-1">Completed</h6>
                            <h4 class="fw-bold text-success">1,180</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card p-3 shadow-sm">
                            <h6 class="text-muted small mb-1">Pending</h6>
                            <h4 class="fw-bold text-warning">42</h4>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card p-3 shadow-sm">
                            <h6 class="text-muted small mb-1">Revenue</h6>
                            <h4 class="fw-bold text-primary">$4,350</h4>
                        </div>
                    </div>
                </div>

                <!-- CHART ROW -->
                <div class="row g-4">
                    <!-- Delivery Chart -->
                    <div class="col-lg-8">
                        <div class="card p-4 shadow-sm h-100">
                            <h6 class="mb-3 fw-semibold">Deliveries (Last 7 Days)</h6>
                            <canvas id="deliveriesChart"></canvas>
                        </div>
                    </div>

                    <!-- Delivery Types Chart -->
                    <div class="col-lg-4">
                        <div class="card h-100 p-4 shadow-sm">
                            <h6 class="mb-3 fw-semibold">Delivery Types</h6>
                            <canvas id="revenuePieChart"></canvas>
                        </div>
                    </div>

                </div>

                <!-- RECENT TABLE -->
                <div class="col-12 my-3">
                    <div class="card p-4 shadow-sm">
                        <h5 class="mb-3 fw-semibold">Recent Deliveries</h5>

                        <!-- <div class="table-responsive"> -->
                            <table id="recentDeliveriesTable" class="table align-middle table-hover">
                                <thead>
                                    <tr>
                                        <th>Delivery ID</th>
                                        <th>Hospital / Clinic</th>
                                        <th>Pickup</th>
                                        <th>Drop</th>
                                        <th>Type</th>
                                        <th>Delivered At</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>#DLV-5012</td>
                                        <td>Apollo Hospital</td>
                                        <td class="pickup">Pharmacy Block A</td>
                                        <td class="drop">ICU Dept</td>
                                        <td>Medicine</td>
                                        <td>2025-02-10 11:45 AM</td>
                                        <td>
                                            <span class="badge bg-success px-3 py-2 rounded-pill">Delivered</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="align-items-center d-flex gap-2">
                                                <a href="#" class="btn btn-sm btn-view" data-bs-toggle="tooltip"
                                                    title="View Delivery">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-download" data-bs-toggle="tooltip"
                                                    title="Download Invoice">
                                                    <i class="fa-solid fa-file-arrow-down"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>#DLV-5015</td>
                                        <td>Fortis Clinic</td>
                                        <td class="pickup">Lab Dept</td>
                                        <td class="drop">Main Building</td>
                                        <td>Lab Sample</td>
                                        <td>2025-02-10 10:20 AM</td>
                                        <td>
                                            <span class="badge bg-primary px-3 py-2 rounded-pill">In Transit</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 align-items-center">
                                                <a href="#" class="btn btn-sm btn-view" data-bs-toggle="tooltip"
                                                    title="View Delivery">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="#" class="btn btn-sm btn-download" data-bs-toggle="tooltip"
                                                    title="Download Invoice">
                                                    <i class="fa-solid fa-file-arrow-down"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>#DLV-5020</td>
                                        <td>City Medical Centre</td>
                                        <td class="pickup">Equipment Storage</td>
                                        <td class="drop">Operation Theatre</td>
                                        <td>Equipment</td>
                                        <td>2025-02-09 06:40 PM</td>
                                        <td>
                                            <span class="badge bg-warning px-3 py-2 rounded-pill">Pending</span>
                                        </td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-view" data-bs-toggle="tooltip"
                                                title="View Delivery">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-download" data-bs-toggle="tooltip"
                                                title="Download Invoice">
                                                <i class="fa-solid fa-file-arrow-down"></i>
                                            </a>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        <!-- </div> -->
                    </div>
                </div>
            </div>

        </div>





        
      <script>
            $(document).ready(function () {
                $('#recentDeliveriesTable').DataTable();
            });

            // Deliveries Weekly Chart
            const ctx1 = document.getElementById("deliveriesChart");
            new Chart(ctx1, {
                type: "line",
                data: {
                    labels: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
                    datasets: [{
                        label: "Deliveries",
                        data: [45, 52, 38, 60, 72, 55, 48],
                        borderColor: "#3738c0",
                        backgroundColor: "rgba(47,112,255,0.2)",
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3
                    }]
                }
            });

            // Medical Delivery Type Pie Chart
            const ctx2 = document.getElementById("revenuePieChart");

            new Chart(ctx2, {
                type: "doughnut",
                data: {
                    labels: [
                        "Medicines",
                        "Lab Samples",
                        "Medical Equipment",
                        "Emergency Delivery"
                    ],
                    datasets: [{
                        data: [45, 25, 20, 10], // You can adjust real data later
                        backgroundColor: [
                            "#3738c0", // Medicines
                            "#ff6b6b", // Lab Samples
                            "#ffa726", // Equipment
                            "#66bb6a"  // Emergency
                        ]
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: "bottom"
                        }
                    }
                }
            });
        </script>





@endsection



@section('jscontent')


@endsection
