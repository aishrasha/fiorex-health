@extends('layout.dashboard_master')

@section('page_title', 'Invoices')


@section('content')
<style>
    #invoiceTable thead th {
        background: #f0f3ff;
        color: #333;
        font-size: 14px;
        font-weight: 600;
        padding: 14px;
        border-bottom: 2px solid #e4e4e4;
        white-space: nowrap;
    }

    #invoiceTable tbody td {
        font-size: 14px;
        color: #444;
        padding: 12px 10px;
    }

    /* Datatable Fixes */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 15px;
    }

    .dataTables_wrapper .dataTables_filter input {
        border-radius: 8px;
        padding: 6px 10px;
        border: 1px solid #ddd;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: 6px !important;
        padding: 3px 10px !important;
        border: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--brand-dark) !important;
        color: white !important;
        border-radius: 6px !important;
    }

    .active>.page-link,
    .page-link.active {
        background: var(--brand-dark) !important;
        border: var(--brand-dark);
    }

</style>

<style>
    .status-select {
        padding: 4px 10px;
        border-radius: 20px;
        border: 1px solid #6c63ff;
        font-size: 13px;
        background: #fff;
        color: #333;
        cursor: pointer;
        outline: none;
    }

    /* Make dropdown wider */
    .status-select option {
        padding: 10px;
    }

    /* Status style colors */
    .status-badge,
    .status-select {
        font-weight: 600;
        text-transform: capitalize;
    }

    /* Colors */
    .status-badge.paid,
    .status-select option[value="paid"] {
        background: #28a745 !important;
        color: white !important;
    }

    .status-badge.unpaid,
    .status-select option[value="unpaid"] {
        background: #ffc107 !important;
        color: black !important;
    }

    .status-badge.cancelled,
    .status-select option[value="cancelled"] {
        background: #dc3545 !important;
        color: white !important;
    }

</style>



<div class="sub-content px-2 mt-4 py-4 px-md-4">
    <div class="card border-1 rounded-3 p-4 shadow-sm">
        <h5 class="fw-semibold mb-3 title">Invoice List</h5>

        <table id="invoiceTable" class="table align-middle table-hover">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Pickup</th>
                    <th>Drop</th>
                    <th>Parcel</th>
                    <th>Date & Time</th>
                    <th>Total Amount</th>
                    <th class="text-center">status</th>

                    <th class="text-center">Actions</th>
                    @if(auth()->user()->role === 'admin')
                    <th class="text-center">Change status</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>@if($invoice->order) #{{ $invoice->order->order_number ?? $invoice->order->id }} @else N/A @endif</td>
                    <td>{{ $invoice->customer_name }}</td>
                    <td>{{ Str::limit($invoice->pickup_address, 40) }}</td>
                    <td>{{ Str::limit($invoice->dropoff_address, 40) }}</td>
                    <td>{{ $invoice->parcel_type }}</td>
                    <td>{{ $invoice->invoice_datetime?->format('Y-m-d H:i') ?? $invoice->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ config('currency.symbol') }}{{ number_format($invoice->amount, 2) }}</td>
                    <td>{{ $invoice->status }}</td>
                    <td class="text-center">
                        <div class="d-flex gap-2">
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm view-btn" data-bs-toggle="tooltip" title="View Invoice">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            {{-- <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-sm download-btn" data-bs-toggle="tooltip" title="Download PDF">
                                <i class="fa-solid fa-file-arrow-down"></i>
                            </a> --}}
                            <!-- Email Invoice -->
                            {{-- <button class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="tooltip" title="Email Invoice">
                                <i class="fa-solid fa-envelope"></i>
                            </button> --}}

                        </div>
                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td class="text-center">

                        <button class="btn btn-sm btn-outline-primary" onclick="openStatusModal('{{ $invoice->id }}', '{{ $invoice->status }}')">
                            Change Status
                        </button>
                        {{-- @else
                        <span class="status-badge {{ $invoice->status }}">{{ ucfirst($invoice->status) }}</span> --}}

                    </td>
                    @endif



                </tr>
                @endforeach

            </tbody>
        </table>
        <!-- </div> -->
    </div>
</div>


<!-- STATUS UPDATE MODAL -->
<div class="modal fade" id="invoiceStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="{{ route('invoices.updateStatus') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Update Invoice Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="invoice_id_modal" name="invoice_id">

                    <label class="form-label">Select Status</label>
                    {{-- <select name="status" id="invoice_status_modal" class="form-select" required>
                        <option value="unpaid">Unpaid</option>
                        <option value="paid">Paid</option>
                        <option value="cancelled">Cancelled</option>
                    </select> --}}
                    <select name="status" id="invoice_status_modal" class="form-select" required>
                        <option value="unpaid" {{ $invoice->status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="cancelled" {{ $invoice->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>


                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>

            </form>

        </div>
    </div>
</div>


<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<!-- Initialize DataTable -->

<script>
    $(document).ready(() => {
        $('#invoiceTable').DataTable();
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

</script>


<script>
    function openStatusModal(id, status) {
        document.getElementById("invoice_id_modal").value = id;
        document.getElementById("invoice_status_modal").value = status;

        let modal = new bootstrap.Modal(document.getElementById('invoiceStatusModal'));
        modal.show();
    }

</script>






@endsection



@section('jscontent')


@endsection
