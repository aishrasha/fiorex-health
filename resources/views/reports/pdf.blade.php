<!DOCTYPE html>
<html>

<head>
    <title>Reports Summary</title>

    <style>
        @page {
            size: A4;
            margin: 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            color: #1f2937;
        }

        /* HEADER */
        .header {
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 20px;
        }

        .date {
            font-size: 12px;
            color: #6b7280;
        }

        /* GRID */
        .grid {
            width: 100%;
        }

        .row {
            width: 100%;
            margin-bottom: 15px;
        }

        .card {
            width: 48%;
            display: inline-block;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px;
            margin-right: 2%;
        }

        .card:last-child {
            margin-right: 0;
        }

        .label {
            font-size: 11px;
            color: #6b7280;
        }

        .value {
            font-size: 18px;
            font-weight: bold;
            margin-top: 4px;
        }

        /* COLORS */
        .green {
            color: #16a34a;
        }

        .blue {
            color: #2563eb;
        }

        .orange {
            color: #ea580c;
        }

        .purple {
            color: #7c3aed;
        }

        .dark {
            color: #111827;
        }

        .red {
            color: #dc2626;
        }

        /* FOOTER */
        .footer {
            margin-top: 25px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <h2>Reports Summary</h2>
        <div class="date">Generated on {{ now()->format('d M Y, h:i A') }}</div>
    </div>

    <!-- GRID ROW 1 -->
    <div class="row">
        <div class="card">
            <div class="label">On-Time %</div>
            <div class="value green">{{ $data['on_time'] }}%</div>
        </div>

        <div class="card">
            <div class="label">Avg Delivery Time</div>
            <div class="value blue">{{ $data['avg_time'] }}</div>
        </div>
    </div>

    <!-- GRID ROW 2 -->
    <div class="row">
        <div class="card">
            <div class="label">SLA Compliance</div>
            <div class="value orange">{{ $data['sla'] }}%</div>
        </div>

        <div class="card">
            <div class="label">Temperature Compliance</div>
            <div class="value purple">{{ $data['temp'] }}%</div>
        </div>
    </div>

    <!-- GRID ROW 3 -->
    <div class="row">
        <div class="card">
            <div class="label">Monthly Volume</div>
            <div class="value dark">{{ $data['volume'] }}</div>
        </div>

        <div class="card">
            <div class="label">Facility Usage</div>
            <div class="value red">{{ $data['facility'] }}%</div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        This report is system generated.
    </div>

</body>

</html>
