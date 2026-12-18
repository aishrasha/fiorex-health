@extends('layout.dashboard_master')

@section('page_title', 'Reports')

@section('content')

    {{-- <style>
        .report-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            transition: 0.3s;
        }

        .report-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        }

        .report-title {
            font-size: 13px;
            color: #6b7280;
        }

        .report-value {
            font-size: 22px;
            font-weight: 700;
        }
    </style>

    <div class="sub-content px-3 py-4">

        <!-- ================= REPORT CARDS ================= -->
        <div class="row g-3">

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">On-Time %</div>
                    <div class="report-value text-success">{{ $data['on_time'] }}%</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Avg Delivery Time</div>
                    <div class="report-value text-primary">{{ $data['avg_time'] }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">SLA Compliance %</div>
                    <div class="report-value text-warning">{{ $data['sla'] }}%</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Temperature Compliance %</div>
                    <div class="report-value text-info">{{ $data['temp'] }}%</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Monthly Volume</div>
                    <div class="report-value text-dark">{{ $data['volume'] }}</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Facility Usage</div>
                    <div class="report-value text-danger">{{ $data['facility'] }}%</div>
                </div>
            </div>

        </div>


        <!-- ================= EXPORT SECTION ================= -->
        <div class="card mt-4 p-4 shadow-sm">
            <h6 class="fw-semibold mb-3">Export Reports</h6>

            <div class="d-flex gap-3">
                <a href="{{ route('reports.csv') }}" class="btn btn-outline-success">
                    <i class="fa fa-file-csv me-1"></i> Export CSV
                </a>

                <a href="{{ route('reports.pdf') }}" class="btn btn-outline-danger">
                    <i class="fa fa-file-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>

    </div> --}}

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .report-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #eef0f4;
            transition: 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .report-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(180deg, #4f46e5, #06b6d4);
        }

        .report-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        }

        .report-title {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .report-value {
            font-size: 28px;
            font-weight: 700;
        }

        .chart-card {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            border: 1px solid #eef0f4;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        }

        .chart-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #111827;
        }

         canvas {
            max-height: 350px;
        }

        .export-card {
            background: #fff;
            border-radius: 18px;
            border: 1px solid #eef0f4;
        }

        .btn-custom {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }


    </style>
    <div class="sub-content px-3 py-4">

        <!-- ================= REPORT CARDS ================= -->
        <div class="row g-4">

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">On-Time Delivery</div>
                    <div class="report-value text-success">
                        {{ $data['on_time'] }}%
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Avg Delivery Time</div>
                    <div class="report-value text-primary">
                        {{ $data['avg_time'] }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">SLA Compliance</div>
                    <div class="report-value text-warning">
                        {{ $data['sla'] }}%
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Temperature Compliance</div>
                    <div class="report-value text-info">
                        {{ $data['temp'] }}%
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Monthly Volume</div>
                    <div class="report-value text-dark">
                        {{ $data['volume'] }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="report-card">
                    <div class="report-title">Facility Usage</div>
                    <div class="report-value text-danger">
                        {{ $data['facility'] }}%
                    </div>
                </div>
            </div>

        </div>

        <!-- ================= CHARTS ================= -->
        <div class="row mt-4 g-4">

            <!-- BAR CHART -->
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-title">
                        Monthly Performance Analytics
                    </div>

                    <canvas id="performanceChart"></canvas>
                </div>
            </div>

            <!-- DONUT CHART -->
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-title">
                        Compliance Overview
                    </div>

                    <canvas id="complianceChart"></canvas>
                </div>
            </div>

        </div>

        <!-- ================= LINE CHART ================= -->
        <div class="row mt-4">

            <div class="col-12">
                <div class="chart-card">
                    <div class="chart-title">
                        Delivery Trend
                    </div>

                    <canvas id="trendChart"></canvas>
                </div>
            </div>

        </div>

        <!-- ================= EXPORT SECTION ================= -->
        <div class="export-card mt-4 p-4 shadow-sm">

            <h5 class="fw-bold mb-3">
                Export Reports
            </h5>

            <div class="d-flex gap-3 flex-wrap">

                <a href="{{ route('reports.csv') }}" class="btn btn-outline-success btn-custom">

                    <i class="fa fa-file-csv me-1"></i>
                    Export CSV

                </a>

                <a href="{{ route('reports.pdf') }}" class="btn btn-outline-danger btn-custom">

                    <i class="fa fa-file-pdf me-1"></i>
                    Export PDF

                </a>

            </div>

        </div>

    </div>


    <script>
        // ================= BAR CHART =================

        const performanceCtx = document.getElementById('performanceChart');

        new Chart(performanceCtx, {
            type: 'bar',
            data: {
                labels: [
                    'On-Time',
                    'SLA',
                    'Temperature',
                    'Facility'
                ],
                datasets: [{
                    label: 'Performance %',
                    data: [
                        {{ $data['on_time'] }},
                        {{ $data['sla'] }},
                        {{ $data['temp'] }},
                        {{ $data['facility'] }}
                    ],
                    backgroundColor: [
                        '#22c55e',
                        '#f59e0b',
                        '#06b6d4',
                        '#ef4444'
                    ],
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });



        // ================= DONUT CHART =================

        const complianceCtx = document.getElementById('complianceChart');

        new Chart(complianceCtx, {
            type: 'doughnut',
            data: {
                labels: [
                    'On-Time',
                    'Late',
                    'SLA Met',
                    'Violation'
                ],
                datasets: [{
                    data: [
                        {{ $data['on_time'] }},
                        {{ 100 - $data['on_time'] }},
                        {{ $data['sla'] }},
                        {{ 100 - $data['sla'] }}
                    ],
                    backgroundColor: [
                        '#22c55e',
                        '#ef4444',
                        '#3b82f6',
                        '#f59e0b'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '72%',
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });



        // ================= LINE CHART =================

        const trendCtx = document.getElementById('trendChart');

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: [
                    'Jan',
                    'Feb',
                    'Mar',
                    'Apr',
                    'May',
                    'Jun'
                ],
                datasets: [{
                    label: 'Monthly Deliveries',
                    data: [
                        120,
                        190,
                        300,
                        500,
                        420,
                        {{ $data['volume'] }}
                    ],
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79,70,229,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#4f46e5'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>
@endsection
