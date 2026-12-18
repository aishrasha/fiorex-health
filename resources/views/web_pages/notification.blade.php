@extends('layout.dashboard_master')
@section('page_title', 'Notifications')

@section('content')

    <style>
        .toggle-card {
            border-radius: 12px;
            transition: 0.3s;
        }

        .toggle-card:hover {
            transform: translateY(-3px);
        }

        /* SWITCH */
        .switch {
            position: relative;
            display: inline-block;
            width: 42px;
            height: 22px;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            background: #ccc;
            border-radius: 20px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            transition: 0.3s;
        }

        .slider:before {
            content: "";
            position: absolute;
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
        }

        input:checked+.slider {
            background: #0d6efd;
        }

        input:checked+.slider:before {
            transform: translateX(20px);
        }

        .notification-unread {
            background: #f8f9ff;
            border-left: 3px solid #0d6efd;
        }
    </style>

    <div class="container py-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- SETTINGS --}}
        <form method="POST" action="{{ route('notifications.update') }}">
            @csrf

            <!-- GENERAL -->
            {{-- <div class="card p-4 mb-4 toggle-card shadow-sm">
                <h6 class="fw-semibold mb-3">General Alerts</h6>

                <!-- Email -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Email Alerts</span>

                    <label class="switch">
                        <input type="checkbox"
                            name="email_alerts"
                            {{ $settings->email_alerts ? 'checked' : '' }}>

                        <span class="slider"></span>
                    </label>
                </div>

                <!-- SMS -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>SMS Alerts</span>

                    <label class="switch">
                        <input type="checkbox"
                            name="sms_alerts"
                            {{ $settings->sms_alerts ? 'checked' : '' }}>

                        <span class="slider"></span>
                    </label>
                </div>
            </div> --}}

            <!-- OPERATIONS -->
            <div class="card p-4 mb-4 toggle-card shadow-sm">
                <h6 class="fw-semibold mb-3">Operations Alerts</h6>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Delivery Complete</span>

                    <label class="switch">
                        <input type="checkbox" name="delivery_complete" {{ $settings->delivery_complete ? 'checked' : '' }}
                            @cannot('manage-notification-actions')
                             disabled
                           @endcannot>

                        <span class="slider"></span>
                    </label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Delay Alert</span>

                    <label class="switch">
                        <input type="checkbox" name="delay_alert" {{ $settings->delay_alert ? 'checked' : '' }}
                        
                            @cannot('manage-notification-actions')
                             disabled
                           @endcannot>

                        <span class="slider"></span>
                    </label>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Temperature Breach</span>

                    <label class="switch">
                        <input type="checkbox" name="temperature_breach"
                            {{ $settings->temperature_breach ? 'checked' : '' }}
                            
                            @cannot('manage-notification-actions')
                             disabled
                           @endcannot>

                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            <!-- BILLING -->
            <div class="card p-4 mb-4 toggle-card shadow-sm">
                <h6 class="fw-semibold mb-3">Billing Alerts</h6>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span>Invoice Reminder</span>

                    <label class="switch">
                        <input type="checkbox" name="invoice_reminder" {{ $settings->invoice_reminder ? 'checked' : '' }}>

                        <span class="slider"></span>
                    </label>
                </div>
            </div>

            @can('manage-notification-actions')
                <button class="btn btn-primary px-4">
                    Save notification
                </button>
            @endcan
        </form>

        {{-- NOTIFICATIONS --}}
        <div class="card mt-4 shadow-sm">
            <div class="card-body">

                <h5 class="fw-semibold mb-3">
                    Recent Notifications
                </h5>

                <div class="list-group">

                    @forelse($alerts as $alert)
                        <a href="javascript:void(0)" onclick="markAsRead({{ $alert->id }})"
                            id="alert-{{ $alert->id }}"
                            class="list-group-item list-group-item-action d-flex gap-3 align-items-start {{ !$alert->is_read ? 'notification-unread' : '' }}">

                            {{-- ICON --}}
                            <div
                                class="
                                @if ($alert->type == 'delivery_complete') bg-success bg-opacity-10 text-success
                                @elseif($alert->type == 'delay_alert')
                                    bg-warning bg-opacity-10 text-warning
                                @elseif($alert->type == 'temperature_breach')
                                    bg-danger bg-opacity-10 text-danger
                                @elseif($alert->type == 'invoice_reminder')
                                    bg-info bg-opacity-10 text-info
                                @else
                                    bg-primary bg-opacity-10 text-primary @endif

                                rounded-circle d-flex flex-shrink-0 align-items-center justify-content-center p-2">

                                @if ($alert->type == 'delivery_complete')
                                    <i class="fa-solid fa-truck"></i>
                                @elseif($alert->type == 'delay_alert')
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                @elseif($alert->type == 'temperature_breach')
                                    <i class="fa-solid fa-temperature-high"></i>
                                @elseif($alert->type == 'invoice_reminder')
                                    <i class="fa-solid fa-file-invoice"></i>
                                @else
                                    <i class="fa-solid fa-bell"></i>
                                @endif

                            </div>

                            {{-- CONTENT --}}
                            <div class="flex-grow-1">

                                <div class="fw-semibold">
                                    {{ $alert->title }}
                                </div>

                                <div class="small text-muted">
                                    {{ $alert->message }}
                                </div>

                                <small class="text-muted d-block mt-1">
                                    {{ $alert->created_at->diffForHumans() }}
                                </small>

                            </div>

                        </a>

                    @empty

                        <div class="text-center py-4 text-muted">
                            No notifications found
                        </div>
                    @endforelse

                </div>

            </div>
        </div>

    </div>

@endsection

@section('jscontent')

    <script>
        function markAsRead(id) {
            fetch(`{{ route('notifications.read', ':id') }}`.replace(':id', id), {

                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }

                })
                .then(res => res.json())
                .then(data => {

                    if (data.success) {
                        document.getElementById(`alert-${id}`)
                            .classList.remove('notification-unread');
                    }

                });
        }
    </script>

@endsection
