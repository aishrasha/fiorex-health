<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('web/assets/images/logo/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('web/assets/images/logo/logo.png') }}">
<link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <!-- Bootstrap -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <!-- Font Awesome -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> -->
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('dashboard/assets/styles/select2.min.css') }}">

    <!-- jQuery (required by Select2) - load jQuery before Select2 JS -->
    <script src="{{ asset('dashboard/assets/js/jquery-3.6.0.min.js') }}"></script>
    <!-- Select2 JS -->
    <script src="{{ asset('dashboard/assets/js/select2.min.js') }}"></script>


    <script src="{{ asset('dashboard/assets/js/lenis.min.js') }}"></script>
    <!-- flatpickr -->
    <link rel="stylesheet" href="{{ asset('dashboard/assets/styles/flatpickr.min.css') }}">
    <script src="{{ asset('dashboard/assets/js/flatpickr.js') }}"></script>


    <!-- Sortable JS -->
    <script src="{{ asset('dashboard/assets/js/Sortable.min.js') }}"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>


    <link rel="stylesheet" href="{{ asset('dashboard/assets/styles/common-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('dashboard/assets/styles/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dashboard/assets/styles/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dashboard/assets/styles/select2.min.css') }}">

    @stack('styles')

    <style>
        .user-dropdown {
            width: 240px;
            border-radius: 10px;
        }

        .dropdown-item {
            font-size: 14px;
            padding: 10px 16px;
            transition: 0.2s;
        }

        .dropdown-item:hover {
            background: #f5f7fb;
        }

        .dropdown-item i {
            font-size: 15px;
            width: 18px;
            text-align: center;
        }
    </style>



</head>

<body>


    <!-- Overlay (mobile) -->
    <div id="overlay" class="overlay"></div>
    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">

                <!-- Header -->
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="logoutModalLabel">
                        <i class="fa-solid fa-circle-exclamation icon-primary me-2"></i>
                        Confirm Logout
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <p class="mb-1">Are you sure you want to logout?</p>
                    <small class="text-muted">You will be redirected to the login page.</small>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Cancel
                    </button>

                    <button type="button" class="btn btn-primary" id="logoutConfirmBtn">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </div>

            </div>
        </div>
    </div>


    @php
        $role = Auth::user()->role;
    @endphp

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar d-flex flex-column">
        <!-- <h4 class="text-center mb-4">Dashboard</h4> -->
        <a href="#" class="header__logo text-start pt-0" aria-label="Medigo-logistics">







            <img class="rounded-2 w-50 " src="{{ asset('web/assets/images/logo/logo.png') }}" alt="Medigo-logistics">
        </a>


        <ul class="list-unstyled side_nav_group px-4">

            {{-- MY PROFILE --}}

            {{-- <li>
                <a href="{{ route('my-profile') }}">
                    <i class="fa-solid fa-user me-2"></i> My Profile
                </a>
            </li> --}}

            {{-- DASHBOARD --}}
            <li>
                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-house me-2"></i> Dashboard
                </a>
            </li>

            {{-- CUSTOMER MENU --}}
            @if ($role === 'customer')
                <li>
                    <a href="{{ route('create-order') }}">
                        <i class="fa-solid fa-truck me-2"></i> New Order
                    </a>
                </li>

                <li>
                    <a href="{{ route('active-order') }}">
                        <i class="fa-solid fa-clock me-2"></i> Active Orders
                    </a>
                </li>

                <li>
                    <a href="{{ route('order-history') }}">
                        <i class="fa-solid fa-clock-rotate-left me-2"></i> Orders History
                    </a>
                </li>

                {{-- <li>
                    <a href="#">
                        <i class="fa-solid fa-arrows-rotate me-2"></i> Recurring Routes
                    </a>
                </li> --}}

                <li>
                    <a href="{{ route('facilities-list') }}">
                        <i class="fa-solid fa-building me-2"></i> Facilities
                    </a>
                </li>

                <li>
                    <a href="{{ route('billing') }}">
                        <i class="fa-solid fa-money-bill-1-wave me-2"></i> Billing
                    </a>
                </li>

                <li>
                    <a href="{{ route('reports') }}">
                        <i class="fa-solid fa-chart-line me-2"></i> Reports
                    </a>
                </li>


                <li>
                    <a href="{{ route('notification') }}">
                        <i class="fa-solid fa-bell me-2"></i> Notifications
                    </a>
                </li>

                <li>
                    <a href="{{ route('compliance') }}">
                        <i class="fa-solid fa-shield-check me-2"></i> Compliance
                    </a>
                </li>

                {{-- <li>
                    <a href="#">
                        <i class="fa-solid fa-truck me-2"></i> Active Orders
                    </a>
                </li> --}}


                {{-- <li>
                <a href="{{ route('order-template') }}">
                    <i class="fa-solid fa-star me-2"></i> Order Templates
                </a>
            </li> --}}

                {{-- <li>
                    <a href="{{ route('track-order') }}">
                        <i class="fa-solid fa-route me-2"></i> Track Order
                    </a>
                </li> --}}
            @endif

            @if ($role === 'admin')
                <li>
                    <a href="{{ route('orders') }}">
                        <i class="fa-solid fa-list-check me-2"></i>Order
                    </a>
                </li>
                <li>
                    <a href="{{ route('drivers') }}">
                        <i class="fa-solid fa-user-tie me-2"></i> Driver
                    </a>
                </li>

                <li>
                    <a href="{{ route('vehicles') }}">
                        <i class="fa-solid fa-truck me-2"></i> Vehicle
                    </a>
                </li>
                <li>
                    <a href="{{ route('companies.index') }}">
                        <i class="fa-solid fa-building me-2"></i> Company
                    </a>
                </li>

                {{-- <li>
                    <a href="{{ route('billing') }}">
                        <i class="fa-solid fa-money-bill-1-wave me-2"></i> Billing
                    </a>
                </li> --}}

                <li>
                    <a href="{{ route('admin-earning') }}">
                        <i class="fa-solid fa-money-bill-wave me-2"></i> Earnings
                    </a>
                </li>

                <li>
                    <a href="{{ route('settings') }}">
                        <i class="fa-solid fa-gear me-2"></i> Settings
                    </a>
                </li>




                {{-- <li>
                    <a href="{{ route('admin.faqsection') }}">
                        <i class="fa-solid fa-circle-question me-2"></i> FAQ Section
                    </a>
                </li> --}}
            @endif

            {{-- SHARED MENU: ADMIN + CUSTOMER --}}
            @if (in_array($role, ['admin', 'customer']))
                {{-- <li>
                    <a href="#">
                        <i class="fa-solid fa-chart-line me-2"></i>Reports
                    </a>
                </li> --}}


                {{-- <li>
                    <a href="{{ route('invoice') }}">
                        <i class="fa-solid fa-file-invoice me-2"></i> Invoice
                    </a>
                </li> --}}


                <li>
                    <a href="{{ route('users.index') }}">
                        <i class="fa-solid fa-users me-2"></i> Users
                    </a>
                </li>

                <li>
                    <a href="{{ route('roles.index') }}">
                        <i class="fa-solid fa-user-shield me-2"></i> Roles
                    </a>
                </li>

                <li>
                    <a href="{{ route('support') }}">
                        <i class="fa-solid fa-question-circle me-2"></i> Support
                    </a>
                </li>
            @endif

            {{-- ADMIN MENU ONLY --}}


        </ul>



    </div>

    <div class="content">
        <div class="top-nav sticky-top py-3 px-4">
            <div class="d-flex justify-content-between">
                <div class="d-flex gap-2 align-items-center">
                    <i id="hamburger" class="fa-solid fa-bars hamburger-btn me-3"></i>
                    <h5 class="text-capitalize mb-0">@yield('page_title')</h5>

                </div>

                <div class="d-flex gap-3 justify-content-between align-items-center">

                    <div class="input-group top_search">

                        <input type="text" class="form-control rounded-4 border-0 px-3" placeholder="Search"
                            aria-label="Search" aria-describedby="basic-addon1">
                    </div>

                    <a href="#" id="notifyBell"
                        class="bg-white notify_bell btn d-flex p-2 rounded-circle position-relative">
                        <i class="fa-solid fa-bell"></i>
                        <span id="notifBadge"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size:10px;">
                            4
                        </span>
                    </a>



                    <!-- Notification Panel -->
                    <div id="notificationPanel" class="notification-panel"></div>
                    <!-- Avatar Dropdown -->
                    {{-- <div class="dropdown">
                        <a href="#"
                            class="nav_user_icon btn p-0 d-flex align-items-center justify-content-center rounded-circle"
                            id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS-kyB2JPzgQbZ1h5hPGeOYD1Qstk0Po8IOGA&s"
                                class="avatar-img" alt="User Avatar">
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                           
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"
                                        style="border:none; background:none;">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div> --}}

                    {{-- <div class="dropdown">

                        <a href="#" class="nav_user_icon btn p-0 d-flex align-items-center gap-2"
                            id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">

                            <!-- ✅ USER IMAGE -->
                            <img src="{{ Auth::user()->photo
                                ? asset('storage/profile/' . Auth::user()->photo)
                                : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->first_name) }}"
                                class="rounded-circle" width="35" height="35" alt="User Avatar">

                        </a>

                        <!-- ✅ DROPDOWN -->
                        <ul class="dropdown-menu dropdown-menu-end shadow">

                            <!-- USER INFO -->
                            <li class="px-3 py-2 border-bottom">
                                <strong>{{ Auth::user()->first_name }}</strong><br>
                                <small class="text-muted">{{ Auth::user()->email }}</small>
                            </li>

                            <!-- LOGOUT -->
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div> --}}

                    <div class="dropdown">

                        <!-- USER ICON -->
                        <a href="#" class="nav_user_icon d-flex align-items-center" id="userDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">

                            <img src="{{ Auth::user()->photo
                                ? asset('storage/profile/' . Auth::user()->photo)
                                : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->first_name) }}"
                                class="rounded-circle border border-2 border-white shadow-sm" width="38"
                                height="38" style="object-fit: cover;">
                        </a>

                        <!-- DROPDOWN -->
                        <div class="dropdown-menu dropdown-menu-end p-0 border-0 shadow user-dropdown">

                            <!-- USER INFO -->
                            <div class="d-flex align-items-center gap-3 p-3 border-bottom">

                                <img src="{{ Auth::user()->photo
                                    ? asset('storage/profile/' . Auth::user()->photo)
                                    : asset('web/assets/images/default.jpg') }}"
                                    onerror="this.onerror=null;this.src='{{ asset('web/assets/images/default.jpg') }}';"
                                    class="rounded-circle" width="45" height="45" style="object-fit: cover;">

                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ Auth::user()->first_name }}</h6>
                                    <small class="text-muted">{{ Auth::user()->email }}</small>
                                </div>

                            </div>

                            <!-- MENU -->
                            <div class="py-2">

                                <a href="{{ route('my-profile') }}"
                                    class="dropdown-item d-flex align-items-center gap-2">
                                    <i class="ri-user-3-line text-primary"></i>
                                    <span>My Profile</span>
                                </a>

                            </div>

                            <hr class="my-1">

                            <!-- LOGOUT -->
                            <div class="py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="dropdown-item d-flex align-items-center gap-2 text-danger">
                                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>


                </div>
            </div>
        </div>


        @yield('content')

    </div>


    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>



    <script src="{{ asset('dashboard/assets/js/sidebar.js') }}"></script>

    <!-- Bootstrap JS -->
    <script src="{{ asset('dashboard/assets/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
            // initialize flatpickr on elements that use the project's class
            flatpickr(".flatpickr-datetime", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
                minDate: "today"
            });
        })
    </script>

    <script>
        // Sortable steps
        new Sortable(document.getElementById('instructionList'), {
            animation: 150,
            onEnd: numberInstructions
        });
        new Sortable(document.getElementById('dropOffInstructionList'), {
            animation: 150,
            onEnd: numberInstructions
        });

        // Add instruction
        $('#addInstruction').click(function() {
            $('#instructionList').append(`
          <li class="list-group-item d-flex align-items-center justify-content-between">
           <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                <input type="text" class="form-control shadow-none" placeholder="Instruction">
            <button type="button" class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i class="fa fa-trash"></i></button>
          </li>
        `);
            numberInstructions();
        });

        // Add drop-off instruction
        $('#addDropOffInstruction').click(function() {
            $('#dropOffInstructionList').append(`
          <li class="list-group-item d-flex align-items-center justify-content-between">
           <span class="drag-handle"><i class="fa fa-grip-vertical me-2"></i></span>
                <input type="text" class="form-control shadow-none" placeholder="Instruction">
            <button type="button" class="btn ms-2 btn-sm btn-outline-danger remove-instruction"><i class="fa fa-trash"></i></button>
          </li>
        `);
            numberInstructions();
            dropOffNumberInstructions();
        });

        // Remove instruction
        $(document).on('click', '.remove-instruction', function() {
            $(this).closest('li').remove();
            numberInstructions();
            dropOffNumberInstructions();
        });

        // Numbering steps
        function numberInstructions() {
            $('#instructionList li').each(function(index) {
                $(this).find('.step-number').remove();
                $(this).prepend(`<strong class="step-number me-2">${index + 1}.</strong>`);
            });
        }

        function dropOffNumberInstructions() {
            $('#dropOffInstructionList li').each(function(index) {
                $(this).find('.step-number').remove();
                $(this).prepend(`<strong class="step-number me-2">${index + 1}.</strong>`);
            });
        }
        numberInstructions();
        dropOffNumberInstructions();
    </script>
    <!-- specimen type other -->
    <script>
        $(document).ready(function() {
            const $itemTypeSelect = $("#itemTypeSelect");
            const $otherItemInput = $("#otherItemInput");
            const $selectedItemInput = $("#selectedItemType");

            // On selection change
            $itemTypeSelect.on("change", function() {
                const val = $(this).val();
                if (val === "Other") {
                    $otherItemInput.removeClass("d-none").focus();
                    $selectedItemInput.val(""); // clear hidden until user types
                } else {
                    $otherItemInput.addClass("d-none");
                    $selectedItemInput.val(val);
                }
            });

            // On typing in the "Other" input
            $otherItemInput.on("input", function() {
                $selectedItemInput.val($(this).val().trim());
            });
        });
    </script>


    <script>
        let map, directionsService, directionsRenderer;
        let originAuto, destAuto;
        let originPlace, destPlace;
        let originMarker, destMarker;

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                zoom: 12,
                center: {
                    lat: 28.6139,
                    lng: 77.2090
                } // Default center
            });

            directionsService = new google.maps.DirectionsService();
            directionsRenderer = new google.maps.DirectionsRenderer({
                map: map,
                suppressMarkers: true // We use custom markers
            });

            // Custom icons
            const originIcon = {
                url: "https://maps.google.com/mapfiles/kml/paddle/grn-circle.png", // Pick-up icon
                scaledSize: new google.maps.Size(40, 40)
            };
            const destIcon = {
                url: "https://maps.google.com/mapfiles/kml/paddle/red-circle.png", // Drop-off icon
                scaledSize: new google.maps.Size(40, 40)
            };

            // Initialize autocomplete
            originAuto = new google.maps.places.Autocomplete(
                document.getElementById("origin-input")
            );
            destAuto = new google.maps.places.Autocomplete(
                document.getElementById("destination-input")
            );

            // Listener for place selection
            originAuto.addListener("place_changed", () => {
                originPlace = originAuto.getPlace();
                if (!originPlace.geometry) return;

                const loc = originPlace.geometry.location;
                if (!originMarker) {
                    originMarker = new google.maps.Marker({
                        position: loc,
                        map: map,
                        draggable: true,
                        icon: originIcon,
                        title: "Pick-up"
                    });
                    originMarker.addListener("dragend", updateOriginAddress);
                } else {
                    originMarker.setPosition(loc);
                }
                map.panTo(loc);
                drawRoute();
            });

            destAuto.addListener("place_changed", () => {
                destPlace = destAuto.getPlace();
                if (!destPlace.geometry) return;

                const loc = destPlace.geometry.location;
                if (!destMarker) {
                    destMarker = new google.maps.Marker({
                        position: loc,
                        map: map,
                        draggable: true,
                        icon: destIcon,
                        title: "Drop-off"
                    });
                    destMarker.addListener("dragend", updateDestAddress);
                } else {
                    destMarker.setPosition(loc);
                }
                map.panTo(loc);
                drawRoute();
            });
        }

        // Update address input when marker is dragged
        function updateOriginAddress() {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                location: originMarker.getPosition()
            }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById("origin-input").value = results[0].formatted_address;
                    originPlace = {
                        geometry: {
                            location: originMarker.getPosition()
                        }
                    };
                    drawRoute();
                }
            });
        }

        function updateDestAddress() {
            const geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                location: destMarker.getPosition()
            }, (results, status) => {
                if (status === "OK" && results[0]) {
                    document.getElementById("destination-input").value = results[0].formatted_address;
                    destPlace = {
                        geometry: {
                            location: destMarker.getPosition()
                        }
                    };
                    drawRoute();
                }
            });
        }

        function drawRoute() {
            if (!originPlace || !destPlace) return;

            const origin = originPlace.geometry.location;
            const destination = destPlace.geometry.location;

            directionsService.route({
                origin: origin,
                destination: destination,
                travelMode: google.maps.TravelMode.DRIVING
            }, function(result, status) {
                if (status === "OK") {
                    directionsRenderer.setDirections(result);
                } else {
                    console.error("Route failed:", status);
                }
            });
        }

        window.initMap = initMap;
    </script>


    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDZJeyoEuQtJJu76CerMPFDUyCg5creS6Y
                                                                         &libraries=places&callback=initMap"></script>

    <script>
        /* Orders Line Chart */
        (function() {
            const ctx = document.getElementById('ordersChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: "Scheduled",
                        borderColor: "#3b82f6",
                        backgroundColor: "rgba(59,130,246,0.15)",
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        data: [900, 1100, 1000, 1300, 1500, 1400, 1200]
                    }, {
                        label: "Emergency",
                        borderColor: "#ef4444",
                        backgroundColor: "rgba(239,68,68,0.15)",
                        tension: 0.4,
                        fill: true,
                        pointRadius: 0,
                        data: [300, 450, 400, 600, 780, 620, 550]
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    maintainAspectRatio: false
                }
            });
        })();

        /* Revenue Trend Line Chart */
        (function() {
            const ctx = document.getElementById('revenueChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: "Revenue",
                        borderColor: "#10b981",
                        backgroundColor: "rgba(16,185,129,0.15)",
                        tension: 0.35,
                        fill: true,
                        pointRadius: 0,
                        data: [5200, 6100, 5800, 7200, 8200, 7600, 6900]
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    maintainAspectRatio: false
                }
            });
        })();

        /* Orders by Type Donut */
        (function() {
            const ctx = document.getElementById('orderTypeDonut').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Emergency', 'Prescription', 'Lab Kits', 'Equipment'],
                    datasets: [{
                        data: [45, 30, 15, 10],
                        backgroundColor: ['#ef4444', '#3b82f6', '#f59e0b', '#10b981']
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        })();

        /* Revenue Growth Radial */
        (function() {
            const ctx = document.getElementById('growthRadial').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Growth', 'Remaining'],
                    datasets: [{
                        data: [72, 28],
                        backgroundColor: ['#10b981', '#e5e7eb'],
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        })();
    </script>

    <!-- Temperature and urgency select -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Elements
            const customTiming = document.getElementById("customTimingFields");
            const tempBtns = document.querySelectorAll(".temp-btn");
            const temperatureInput = document.getElementById("temperatureCondition");

            // const urgencySelect = document.getElementById("urgencySelect");
            // // Toggle custom timing
            // urgencySelect.addEventListener("change", () => {
            //     customTiming.classList.toggle("d-none", urgencySelect.value !== "scheduled");
            // });

            // Temperature selection
            tempBtns.forEach(btn => {
                btn.addEventListener("click", () => {
                    tempBtns.forEach(b => b.classList.remove("active"));
                    btn.classList.add("active");
                    temperatureInput.value = btn.dataset.value;
                });
            });


        });
    </script>

    <script></script>







    <script src="{{ asset('web/assets/js/lenis.js') }}"></script>
</body>



<script>
    const logoutUrl = "{{ route('logout') }}";
</script>

<script>
    const NotificationUrl = "{{ route('notification') }}";
</script>



@stack('scripts')


</html>
