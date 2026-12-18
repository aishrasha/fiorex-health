@extends('layout.dashboard_master')

@section('content')
    <div class="container mt-4">

        <h3 class="mb-4">Admin Earnings Dashboard</h3>

        <!-- ================= SUMMARY CARDS ================= -->
        <div class="row">

            <!-- Admin Wallet -->
            <div class="col-md-3">
                <div class="card shadow p-4">
                    <h6>Admin Wallet Balance</h6>
                    <h4 class="text-success">
                        {{ config('currency.symbol') }}{{ number_format($adminBalance, 2) }}
                    </h4>
                </div>
            </div>

            <!-- Company Wallet -->
            {{-- <div class="col-md-3">
                <div class="card shadow p-4">
                    <h6>Company Wallet Balance</h6>
                    <h4 class="text-info">
                        {{ config('currency.symbol') }} {{ number_format($companyBalance ?? 0, 2) }}
                    </h4>
                </div>
            </div> --}}

            <!-- Admin Commission -->
            <div class="col-md-3">
                <div class="card shadow p-4">
                    <h6>Total Admin Commission</h6>
                    <h4 class="text-primary">
                        {{ config('currency.symbol') }} {{ number_format($totalAdminCommission, 2) }}
                    </h4>
                </div>
            </div>

            <!-- Driver Earnings -->
            <div class="col-md-3">
                <div class="card shadow p-4">
                    <h6>Total Driver Earnings</h6>
                    <h4 class="text-warning">
                        {{ config('currency.symbol') }} {{ number_format($totalDriverEarning, 2) }}
                    </h4>
                </div>
            </div>

        </div>


        <!-- ================= ORDER TABLE ================= -->
        <div class="card shadow mt-4 p-4">

            <h5>Order Wise Earnings</h5>

            <table class="table table-bordered mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Order No</th>
                        <th>Total Amount</th>
                        <th>Admin Commission</th>
                        <th>Driver Earning</th>
                        {{-- <th>Company Earning</th> --}}
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>

                            <td>
                                {{ config('currency.symbol') }} {{ number_format($order->total_amount, 2) }}
                            </td>

                            <td class="text-success">
                                {{ config('currency.symbol') }} {{ number_format($order->commission_amount, 2) }}
                            </td>

                            <td class="text-primary">
                                {{ config('currency.symbol') }} {{ number_format($order->driver_amount, 2) }}
                            </td>

                            {{-- <td class="text-info">
                        {{ config('currency.symbol') }} {{ number_format($order->company_amount ?? 0, 2) }}
                    </td> --}}
                            {{-- <td class="text-info">
                                {{ config('currency.symbol') }}
                                {{ number_format($order->total_amount - $order->commission_amount - $order->driver_amount, 2) }}
                            </td> --}}

                            <td>
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No Completed Orders Found
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

    </div>
@endsection
