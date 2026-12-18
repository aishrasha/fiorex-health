@extends('layout.dashboard_master')
@section('page_title', 'Notification')

@section('content')




   <div class="sub-content px-2 px-md-4 mt-4">
            <div class="card p-3 border-1 shadow-sm">

                <!-- Page Title -->
                <h5 class="fw-semibold mb-3">Notifications</h5>
                <p class="text-muted small mb-4">All your recent notifications will appear here.</p>

                <!-- Notification List -->
                <div class="list-group">

                    <!-- Notification Item -->
                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex flex-shrink-0 align-items-center justify-content-center p-2">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">New order update</div>
                            <div class="small text-muted">Your order #ORD-8421 has been picked up.</div>
                            <small class="text-muted d-block mt-1">2 minutes ago</small>
                        </div>
                    </a>

                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex flex-shrink-0 align-items-center justify-content-center p-2">
                            <i class="fa-solid fa-truck"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Order delivered</div>
                            <div class="small text-muted">Your order #ORD-8320 has been delivered successfully.</div>
                            <small class="text-muted d-block mt-1">15 minutes ago</small>
                        </div>
                    </a>

                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex flex-shrink-0 align-items-center justify-content-center p-2">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Delay Alert</div>
                            <div class="small text-muted">Order #ORD-8231 is running slightly late due to traffic.</div>
                            <small class="text-muted d-block mt-1">1 hour ago</small>
                        </div>
                    </a>

                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex flex-shrink-0 align-items-center justify-content-center p-2">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">Order cancelled</div>
                            <div class="small text-muted">Order #ORD-8012 was cancelled by the admin.</div>
                            <small class="text-muted d-block mt-1">Yesterday</small>
                        </div>
                    </a>

                    <a href="#" class="list-group-item list-group-item-action d-flex gap-3 align-items-start">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex flex-shrink-0 align-items-center justify-content-center p-2">
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">New template saved</div>
                            <div class="small text-muted">“Blood Sample Transfer” template saved successfully.</div>
                            <small class="text-muted d-block mt-1">2 days ago</small>
                        </div>
                    </a>

                </div>
            </div>
        </div>



@endsection



@section('jscontent')


@endsection
