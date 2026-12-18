@extends('layout.dashboard_master')

@section('page_title', 'Billing')

@section('content')

    <style>
        .summary-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e5e7eb;
        }

        .summary-title {
            font-size: 13px;
            color: #6b7280;
        }

        .summary-value {
            font-size: 22px;
            font-weight: 700;
        }

        .badge-paid {
            background: #dcfce7;
            color: #166534;
        }

        .badge-due {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        #invoiceTable thead th {
            background: #f1f5f9;
            font-weight: 600;
        }
    </style>

    <div class="sub-content px-3 py-4">

        <!-- ✅ TOP SUMMARY (DYNAMIC) -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-title">Current Balance</div>
                    <div class="summary-value text-success">
                        {{ config('currency.symbol') }}{{ number_format($invoices->where('status', 'Paid')->sum('amount'), 2) }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-title">Invoice Due</div>
                    <div class="summary-value text-warning">
                        {{ config('currency.symbol') }}{{ number_format($due, 2) }}
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-title">Overdue Warning</div>
                    <div class="summary-value text-danger">
                        {{ config('currency.symbol') }}{{ number_format($overdue, 2) }}
                    </div>
                </div>
            </div>
        </div>


        <!-- ✅ INVOICE TABLE (DYNAMIC) -->
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3 fw-semibold">Invoices</h5>

            <table id="invoiceTable" class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-center">Download</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr class="invoice-row" data-id="{{ $invoice->id }}">

                            <td>{{ $invoice->invoice_number }}</td>

                            <td>{{ \Carbon\Carbon::parse($invoice->created_at)->format('d M Y') }}</td>

                            <td>{{ config('currency.symbol') }}{{ number_format($invoice->amount, 2) }}</td>

                            <td>
                                @if ($invoice->status == 'Paid')
                                    <span class="badge badge-paid">Paid</span>
                                @elseif($invoice->status == 'Pending')
                                    <span class="badge badge-due">Due</span>
                                @else
                                    <span class="badge badge-overdue">Overdue</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('invoice.pdf', $invoice->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-download"></i>
                                </a>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


        <!-- ✅ INVOICE DETAILS -->
        <div id="invoiceDetails" class="card mt-4 p-4 shadow-sm d-none">
            <h5 class="fw-semibold mb-3">Invoice Details</h5>
            <div id="detailsContent"></div>
        </div>

    </div>


    <script>
        $(document).ready(function() {

            $('#invoiceTable').DataTable();

            // ✅ CLICK → FETCH REAL DATA
            $(document).on('click', '.invoice-row', function() {

                let id = $(this).data('id');

                $.ajax({
                    url: '/invoice/' + id,
                    type: 'GET',

                    success: function(res) {

                        let html = `
                    <div class="mb-3">
                        <strong>Customer:</strong> ${res.invoice.customer_name}<br>
                        <strong>Parcel:</strong> ${res.invoice.parcel_type}<br>
                        <strong>Route:</strong><br>
                        ${res.invoice.pickup_address} → ${res.invoice.dropoff_address}
                    </div>

                    <ul class="list-group">
                `;

                        res.breakdown.forEach(item => {
                            html += `
                        <li class="list-group-item d-flex justify-content-between">
                            <span>${item.title}</span>
                            <strong>{{ config('currency.symbol') }}${item.amount.toFixed(2)}</strong>
                        </li>
                    `;
                        });

                        html += '</ul>';

                        $('#detailsContent').html(html);
                        $('#invoiceDetails').removeClass('d-none');

                        $('html, body').animate({
                            scrollTop: $("#invoiceDetails").offset().top
                        }, 500);
                    }
                });

            });

        });
    </script>

@endsection
