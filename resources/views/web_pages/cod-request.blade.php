
@extends('layout.dashboard_master')

@section('page_title', __('Driver COD'))

@section('content')

    @php
        
        $bulkApproveRoute = route('bulk-approve');
        $bulkRejectRoute = route('bulk-reject');
        $totalAmount = $driverRequests->sum('amount');
        $clearedAmount = $driverRequests->where('status', 1)->sum('amount');
        $pendingAmount = $driverRequests
            ->whereIn('status', [2, 3]) // Rejected + Requested
            ->sum('amount');

        $orderStatusConfig = [
            0 => ['text' => 'Pending', 'badge' => 'bg-warning text-dark'],
            2 => ['text' => 'Assigned', 'badge' => 'bg-primary text-white'],
            11 => ['text' => 'Arrived Pickup', 'badge' => 'bg-info text-dark'],
            4 => ['text' => 'Picked Up', 'badge' => 'bg-warning text-dark'],
            5 => ['text' => 'In Transit', 'badge' => 'bg-secondary text-white'],
            12 => ['text' => 'Arrived Drop', 'badge' => 'bg-dark text-white'],
            6 => ['text' => 'Delivered', 'badge' => 'bg-success text-white'],
            8 => ['text' => 'Completed', 'badge' => 'bg-success text-white'],
            7 => ['text' => 'Cancelled', 'badge' => 'bg-danger text-white'],
            9 => ['text' => 'Scheduled', 'badge' => 'bg-secondary text-white'],
        ];
    @endphp

    <style>
        .summary-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10);
        }

        .summary-title {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }

        .summary-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Soft Colors */
        .bg-primary-soft {
            background: rgba(13, 110, 253, 0.10);
            color: #04669f;
        }

        .bg-success-soft {
            background: rgba(25, 135, 84, 0.10);
            color: #198754;
        }

        .bg-warning-soft {
            background: rgba(255, 193, 7, 0.15);
            color: #d39e00;
        }
    </style>

    <div class="container-fluid mt-4">

        {{-- Bulk Actions --}}
        <div class="d-flex justify-content-between mb-3">

            <div></div>

            <div id="bulkActions" style="display:none;">
                <button type="button" id="approveBtn" class="btn btn-success btn-sm me-2">
                    Approve Selected
                </button>

                <button type="button" id="rejectBtn" class="btn btn-danger btn-sm">
                    Reject Selected
                </button>
            </div>

        </div>

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">

            <!-- Total -->
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon bg-primary-soft">
                        <i class="fa-solid fa-coins"></i>
                    </div>

                    <div>
                        <p class="summary-title">{{ __('Total COD Amount') }}</p>
                        <h4 class="summary-value" id="totalCard">
                            {{ config('currency.symbol') }} {{ number_format($totalAmount, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Cleared -->
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon bg-success-soft">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <div>
                        <p class="summary-title">{{ __('Cleared Amount') }}</p>
                        <h4 class="summary-value text-success" id="clearedCard">
                            {{ config('currency.symbol') }} {{ number_format($clearedAmount, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Pending -->
            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon bg-warning-soft">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div>
                        <p class="summary-title">{{ __('Pending Amount') }}</p>
                        <h4 class="summary-value text-warning" id="pendingCard">
                            {{ config('currency.symbol') }} {{ number_format($pendingAmount, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- Filters --}}
        <div class="card p-3 mb-3">

            <div class="row g-2">

                <div class="col-md-2">
                    <input type="date" id="fromDate" class="form-control">
                </div>

                <div class="col-md-2">
                    <input type="date" id="toDate" class="form-control">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100" id="filterBtn">
                        {{ __('Filter') }}
                    </button>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-secondary w-100" id="resetBtn">
                        {{ __('Reset') }}
                    </button>
                </div>

                <div class="col-md-4">
                    <input type="text" id="searchInput" class="form-control"
                        placeholder="{{ __('Search Driver COD...') }}">
                </div>

            </div>

        </div>

        {{-- Table --}}
        <div class="card p-4 shadow-sm">

            <div class="table-responsive">

                <table id="driverTable" class="table table-hover align-middle">

                    <thead class="table">
                        <tr>
                            <th width="40">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>#</th>
                            <th>Order Number</th>
                            <th>Driver Name</th>
                            <th>Amount</th>
                            {{-- <th>Order Status</th> --}}
                            <th>COD Status</th>
                            <th>Requested At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($driverRequests as $index => $req)
                            @php
                                $order = optional($req->transaction)->order;
                                $driver = optional(optional(optional($req->transaction)->driver)->user);
                                $totalAmount = ((float) optional($order)->total_amount + (float) optional($order)->cod_amount);
                                $currentOrderStatus = optional($order)->status;
                                $currentOrderStatusText = $orderStatusConfig[$currentOrderStatus]['text'] ?? 'Unknown';
                                $currentOrderStatusBadge = $orderStatusConfig[$currentOrderStatus]['badge'] ?? 'bg-secondary';
                                $orderInfo = [
                                    'order_number' => optional($order)->order_number,
                                    'pickup_facility' => optional(optional($order)->pickupFacility)->name,
                                    'pickup_department' => optional($order)->pickup_department,
                                    'pickup_address' => optional($order)->pickup_address,
                                    'contact_name' => optional($order)->contact_name,
                                    'pickup_country_code' => optional($order)->pickup_country_code,
                                    'pickup_phone' => optional($order)->pickup_phone,
                                    'dropoff_facility' => optional(optional($order)->dropoffFacility)->name,
                                    'dropoff_department' => optional($order)->dropoff_department,
                                    'dropoff_address' => optional($order)->dropoff_address,
                                    'recipient_name' => optional($order)->recipient_name,
                                    'dropoff_country_code' => optional($order)->dropoff_country_code,
                                    'dropoff_contact' => optional($order)->dropoff_contact,
                                    'delivery_note' => optional($order)->delivery_note,
                                    'package_count' => optional($order)->package_count,
                                    'specimen_type' => optional(optional($order)->itemType)->name ?? optional($order)->selected_item_type,
                                    'temperature' => optional(optional($order)->temperature)->temperature_name,
                                    'order_type' => optional($order)->order_type,
                                    'total_amount' => optional($order)->total_amount,
                                    'cod_amount' => optional($order)->cod_amount,
                                    'status_text' => $currentOrderStatusText,
                                    'status_badge' => $currentOrderStatusBadge,
                                    'signature_required' => (bool) optional($order)->signature_required,
                                    'photo_required' => (bool) optional($order)->photo_required,
                                    'proof_image' => optional($order)->proof_image,
                                ];
                            @endphp

                            <tr data-amount="{{ $totalAmount }}" data-status="{{ $req->status }}"
                                data-date="{{ $req->requested_at ? \Carbon\Carbon::parse($req->requested_at)->format('Y-m-d') : '' }}">

                                <td>
                                    @if ($req->status == 3)
                                        <input type="checkbox" class="rowCheckbox" value="{{ $req->id }}">
                                    @endif
                                </td>

                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ optional($req->transaction->order)->order_number ?? '-' }}
                                </td>

                                <td>
                                    {{ $driver->first_name ?? '' }}
                                    {{ $driver->last_name ?? '' }}
                                </td>

                                <td>
                                    {{ config('currency.symbol') }}
                                    {{ number_format($totalAmount, 2) }}
                                  
                                </td>

                                {{-- <td>
                                    <span class="badge {{ $currentOrderStatusBadge }}">
                                        {{ $currentOrderStatusText }}
                                    </span>
                                </td> --}}

                                <td>
                                    @if ($req->status == 0)
                                        <span class="badge bg-secondary">{{ __('Initial') }}</span>
                                    @elseif($req->status == 1)
                                        <span class="badge bg-success">{{ __('Approved') }}</span>
                                    @elseif($req->status == 2)
                                        <span class="badge bg-danger">{{ __('Rejected') }}</span>
                                    @elseif($req->status == 3)
                                        <span class="badge bg-warning text-dark">{{ __('Requested') }}</span>
                                    @else
                                        <span class="badge bg-dark">{{ __('Unknown') }}</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $req->requested_at ? \Carbon\Carbon::parse($req->requested_at)->format('d M Y') : '-' }}
                                </td>

                                {{-- <td>
                                    <button class="btn btn-info btn-sm">
                                        View
                                    </button>
                                </td> --}}
                                <td>
                                    <button class="btn btn-info btn-sm viewOrderBtn"
                                        data-order='@json($orderInfo)' data-client='@json(optional(optional($req->transaction)->order)->user)'
                                        data-driver='{{ json_encode([
                                            'first_name' => $driver->first_name ?? '',
                                            'last_name' => $driver->last_name ?? '',
                                            'email' => $driver->email ?? '',
                                            'primary_phone' => optional(optional($req->transaction)->driver)->primary_phone ?? '',
                                            'country_code' => optional(optional($req->transaction)->driver)->country_code ?? '',
                                        ]) }}'>

                                        {{ __('View') }}
                                    </button>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center">
                                    {{ __('No Driver COD requests found.') }}
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Hidden Forms --}}
    <form method="POST" action="{{ $bulkApproveRoute }}" id="approveForm">
        @csrf
        <div id="approveInputs"></div>
    </form>

    <form method="POST" action="{{ $bulkRejectRoute }}" id="rejectForm">
        @csrf
        <div id="rejectInputs"></div>
    </form>

    <div class="modal fade" id="orderDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Order Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="orderDetailsContent"></div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            let today = new Date().toISOString().split('T')[0];

            fromDate.value = today;
            toDate.value = today;

            applyFilter();

        });

        /* FILTER */
        filterBtn.addEventListener('click', applyFilter);

        resetBtn.addEventListener('click', function() {

            let today = new Date().toISOString().split('T')[0];

            fromDate.value = today;
            toDate.value = today;
            searchInput.value = '';

            applyFilter();
        });

        function applyFilter() {

            let from = fromDate.value;
            let to = toDate.value;
            let text = searchInput.value.toLowerCase();

            let rows = document.querySelectorAll('#driverTable tbody tr');

            let total = 0;
            let cleared = 0;
            let pending = 0;
            let currencySymbol = "{{ config('currency.symbol') }}";

            rows.forEach(row => {

                if (row.children.length <= 1) return;

                let show = true;

                let rowDate = row.dataset.date;
                let amount = parseFloat(row.dataset.amount || 0);
                let status = row.dataset.status;
                let rowText = row.innerText.toLowerCase();

                if (from && rowDate < from) show = false;
                if (to && rowDate > to) show = false;
                if (text && !rowText.includes(text)) show = false;

                row.style.display = show ? '' : 'none';

                if (show) {

                    total += amount;

                    if (status == 1) {
                        cleared += amount;
                    }

                    if (status == 3 || status == 2) {
                        pending += amount;
                    }
                }

            });

            totalCard.innerText = currencySymbol + " " + total.toFixed(2);
            clearedCard.innerText = currencySymbol + " " + cleared.toFixed(2);
            pendingCard.innerText = currencySymbol + " " + pending.toFixed(2);
        }

        /* Search Live */
        searchInput.addEventListener('keyup', applyFilter);

        /* Select All */
        selectAll.addEventListener('change', function() {

            document.querySelectorAll('.rowCheckbox').forEach(cb => {
                cb.checked = this.checked;
            });

            toggleBulk();
        });

        document.addEventListener('change', function(e) {

            if (e.target.classList.contains('rowCheckbox')) {
                toggleBulk();
            }
        });

        function toggleBulk() {

            let checked = document.querySelectorAll('.rowCheckbox:checked').length;

            bulkActions.style.display = checked > 0 ? 'block' : 'none';
        }

        /* Approve */
        approveBtn.addEventListener('click', function() {

            let ids = [];

            document.querySelectorAll('.rowCheckbox:checked').forEach(cb => {
                ids.push(cb.value);
            });

            if (ids.length == 0) {
                alert('Select requests');
                return;
            }

            approveInputs.innerHTML = '';

            ids.forEach(id => {
                approveInputs.innerHTML +=
                    `<input type="hidden" name="request_ids[]" value="${id}">`;
            });

            approveForm.submit();
        });

        /* Reject */
        rejectBtn.addEventListener('click', function() {

            let ids = [];

            document.querySelectorAll('.rowCheckbox:checked').forEach(cb => {
                ids.push(cb.value);
            });

            if (ids.length == 0) {
                alert('Select requests');
                return;
            }

            rejectInputs.innerHTML = '';

            ids.forEach(id => {
                rejectInputs.innerHTML +=
                    `<input type="hidden" name="request_ids[]" value="${id}">`;
            });

            rejectForm.submit();
        });
    </script>

    <script>
        document.addEventListener('click', function(e) {

            const btn = e.target.closest('.viewOrderBtn');
            if (!btn) return;

            let order = JSON.parse(btn.getAttribute('data-order') || '{}');
            let client = JSON.parse(btn.getAttribute('data-client') || '{}');
            let driver = JSON.parse(btn.getAttribute('data-driver') || '{}');

            /*
            |--------------------------------------------------------------------------
            | Driver Proof Images
            |--------------------------------------------------------------------------
            */
            let proofImages = [];

            try {

                if (Array.isArray(order.proof_image)) {

                    proofImages = order.proof_image;

                } else if (
                    typeof order.proof_image === 'string' &&
                    order.proof_image !== ''
                ) {

                    proofImages = JSON.parse(order.proof_image);
                }

            } catch (err) {
                console.log(err);
            }

            let proofHtml = '';

            if (proofImages.length > 0) {

                proofHtml += `
        <div class="mt-3">
            <h6 class="mb-2">Payment Proof Image</h6>
            <div class="d-flex flex-wrap gap-2">
        `;

                proofImages.forEach(function(img) {

                    proofHtml += `
<a href="{{ asset('storage') }}/${img}" target="_blank">
    <img src="{{ asset('storage') }}/${img}"
        style="width:110px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
</a>
`;
                });

                proofHtml += `
            </div>
        </div>
        `;

            } else {

                proofHtml = `
        <div class="mt-3">
            <h6>Payment Proof Image</h6>
            <p class="text-muted mb-0">No proof uploaded</p>
        </div>
        `;
            }

            /*
            |--------------------------------------------------------------------------
            | Client Payment Image
            |--------------------------------------------------------------------------
            */
            let clientPaymentHtml = '';

            // if (order.client_payment_image) {

            //     clientPaymentHtml = `
        // <div class="mt-3">
        //     <h6>Client Payment Proof</h6>

        //     <a href="/storage/${order.client_payment_image}" target="_blank">
        //         <img src="/storage/${order.client_payment_image}"
        //             style="width:110px;height:110px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
        //     </a>
        // </div>
        // `;

            // } else {

            //     clientPaymentHtml = `
        // <div class="mt-3">
        //     <h6>Client Payment Proof</h6>
        //     <p class="text-muted mb-0">No payment proof uploaded</p>
        // </div>
        // `;
            // }

            const esc = function(value) {
                if (value === null || value === undefined || value === '') return '-';

                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            const yesNoBadge = function(value) {
                return value
                    ? '<span class="badge bg-success">Yes</span>'
                    : '<span class="badge bg-secondary">No</span>';
            };

            const paymentBadge = function(type) {
                if (type === 'cod') {
                    return '<span class="badge bg-warning text-dark">Cash on Delivery</span>';
                }

                if (type === 'prepaid') {
                    return '<span class="badge bg-success">Prepaid</span>';
                }

                return '-';
            };

            const formatAmount = function(total, cod) {
                const amount = (parseFloat(total) || 0) + (parseFloat(cod) || 0);
                return amount.toFixed(2);
            };

            let currency = '{{ config('currency.symbol') }}';
            let html = `
    <div class="row g-3">
        <div class="col-md-6">
            <div class="border rounded p-3 h-100">
                <h6 class="fw-bold text-primary mb-3">
                    <i class="fa-solid fa-location-dot me-2"></i>Pickup Details
                </h6>
                <p><strong>Pickup Facility:</strong> ${esc(order.pickup_facility)}</p>
                <p><strong>Pickup Department:</strong> ${esc(order.pickup_department)}</p>
                <p><strong>Pickup:</strong> ${esc(order.pickup_address)}</p>
                <p><strong>Contact Name:</strong> ${esc(order.contact_name)}</p>
                <p class="mb-0"><strong>Pickup Phone:</strong> ${esc((order.pickup_country_code ?? '') + ' ' + (order.pickup_phone ?? ''))}</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border rounded p-3 h-100">
                <h6 class="fw-bold text-danger mb-3">
                    <i class="fa-solid fa-map-pin me-2"></i>Dropoff Details
                </h6>
                <p><strong>Dropoff Facility:</strong> ${esc(order.dropoff_facility)}</p>
                <p><strong>Dropoff Department:</strong> ${esc(order.dropoff_department)}</p>
                <p><strong>Drop:</strong> ${esc(order.dropoff_address)}</p>
                <p><strong>Recipient Name:</strong> ${esc(order.recipient_name)}</p>
                <p class="mb-0"><strong>Dropoff Phone:</strong> ${esc((order.dropoff_country_code ?? '') + ' ' + (order.dropoff_contact ?? ''))}</p>
            </div>
        </div>

        <div class="col-md-12">
            <div class="border rounded p-3">
                <h6 class="fw-bold mb-3">
                    <i class="fa fa-box me-2"></i>Order Information
                </h6>
                <div class="row">
                    <div class="col-md-4 mb-3"><strong>Order Number</strong><br>${esc(order.order_number)}</div>
                    <div class="col-md-4 mb-3"><strong>Package Count</strong><br>${esc(order.package_count ?? '0')}</div>
                    <div class="col-md-4 mb-3"><strong>Specimen Type</strong><br>${esc(order.specimen_type)}</div>
                    <div class="col-md-4 mb-3"><strong>Temperature</strong><br>${esc(order.temperature)}</div>
                    <div class="col-md-4 mb-3"><strong>Payment Method</strong><br>${paymentBadge(order.order_type)}</div>
                    <div class="col-md-4 mb-3"><strong>Amount</strong><br>${currency} ${formatAmount(order.total_amount, order.cod_amount)}</div>
                    <div class="col-md-4 mb-3"><strong>Status</strong><br><span class="badge ${esc(order.status_badge)}">${esc(order.status_text)}</span></div>
                    <div class="col-md-4 mb-3"><strong>Signature Required</strong><br>${yesNoBadge(order.signature_required)}</div>
                    <div class="col-md-4 mb-3"><strong>Photo Required</strong><br>${yesNoBadge(order.photo_required)}</div>
                </div>
                ${order.delivery_note ? `<hr><p class="mb-0"><strong>Delivery Note:</strong><br>${esc(order.delivery_note)}</p>` : ''}
            </div>
        </div>

        <div class="col-md-6">
            <div class="border rounded p-3 h-100">
                <h6>Client Details</h6>
                <p><strong>Name:</strong> ${esc((client.first_name ?? '') + ' ' + (client.last_name ?? ''))}</p>
                <p><strong>Email:</strong> ${esc(client.email)}</p>
                <p class="mb-0"><strong>Phone:</strong> ${esc(client.mobile_phone)}</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border rounded p-3 h-100">
                <h6>Driver Details</h6>
                <p><strong>Name:</strong> ${esc((driver.first_name ?? '') + ' ' + (driver.last_name ?? ''))}</p>
                <p><strong>Email:</strong> ${esc(driver.email)}</p>
                <p class="mb-0"><strong>Phone:</strong> ${esc((driver.country_code ?? '') + ' ' + (driver.primary_phone ?? ''))}</p>
            </div>
        </div>

        <div class="col-md-12">
            ${proofHtml}
        </div>

        <div class="col-md-12">
            ${clientPaymentHtml}
        </div>

    </div>
    `;

            document.getElementById('orderDetailsContent').innerHTML = html;

            let modal = new bootstrap.Modal(
                document.getElementById('orderDetailsModal')
            );

            modal.show();

        });
    </script>

@endsection
