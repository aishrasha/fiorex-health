<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'MediGO Logistics' }}</title>
    <link rel="stylesheet" href="{{ asset('web/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/main.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('web/assets/images/logo/medigo.png') }}">
    <link rel="shortcut icon" href="{{ asset('web/assets/images/logo/medigo.png') }}">
    <!-- Local CSS -->
    <!-- Font Awesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Slick Slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Slick JS -->
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <!-- CountUp -->
    <script src="https://cdn.jsdelivr.net/npm/countup.js@2.6.2/dist/countUp.umd.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- lenis -->
    <script src="https://unpkg.com/lenis@1/dist/lenis.min.js"></script>
    <script src="//code.tidio.co/ixwghc30lul8fc3d00muo8w21gqpsz8q.js" async></script>
    <!-- <script src="//code.tidio.co/mberkn7lngtnoybzweg5rsqgeglqa6ob.js" async></script> -->
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/Flip.js"></script>
    <script src="https://cdn.prod.website-files.com/gsap/3.13.0/SplitText.min.js"></script>



    @stack('styles')




    <style>
        /* testimonial */
        .testimonial_slider__item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            padding: 24px;
            margin: 0 15px;
            background-color: white;
            box-shadow: 0px 0px 60px 0px rgba(27, 24, 61, 0.06);
        }

        .testimonial_shape-1 {
            position: absolute;
            top: 0;
            left: 0;
        }

        .testimonial-shape2 {
            position: absolute;
            bottom: 0;
            top: 10px;
            left: 16px;
        }

        .testimonial-avater_box {
            flex: 0 0 auto;
            margin-right: 30px;
            z-index: 999;
        }

        .testimonial_shape-1 span {
            color: var(--brand-dark);
            opacity: 0.6;
        }

        .testimonial-shape2 span {
            color: var(--brand-dark);
            opacity: 0.4;
        }

        .testimonial_slider__item.slick-slide.slick-current.slick-active .testimonial_shape-1 span {
            color: var(--brand-dark);
            opacity: 1;
        }

        .testimonial_slider__item:hover .testimonial_shape-1 span {
            color: var(--brand-dark);
            opacity: 1;
        }

        .testimonial_content_box {
            z-index: 999;
            position: relative;
        }

        .tp-testimonial-avater img {
            height: 130px;
            widows: 130px;
            border-radius: 50%;
        }

        #button-body {
            background: #239cab !important;
        }

        #button-body::before {
            background: #239cab !important;
        }
    </style>
</head>

<body>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const lazyImgs = document.querySelectorAll('[data-lazy-src]');
            lazyImgs.forEach(img => {
                const src = img.dataset.lazySrc;
                const srcset = img.dataset.lazySrcset;
                if (src) img.src = src;
                if (srcset) img.srcset = srcset;
            });
        });
    </script>

    <header class="header header_sticky">

        {{-- Top Bar --}}
        <div class="top-bar">
            <div class="container">
                <div class="top-bar__row">

                    {{-- Contact --}}
                    <a class="top-bar__item" href="{{ route('contact') }}" target="_blank"
                        aria-label="MediGO Logistcs contact">
                        <svg class="top-bar__icon" role="presentation" width="25" height="24" viewBox="0 0 25 24"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20.2885 3.9231H4.21154C3.40435 3.9231 2.75 4.57746 2.75 5.38463V17.8077C2.75 18.6149 3.40435 19.2692 4.21154 19.2692H20.2885C21.0957 19.2692 21.75 18.6149 21.75 17.8077V5.38463C21.75 4.57746 21.0957 3.9231 20.2885 3.9231Z"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M2.75 5.75006L11.3146 10.9009C11.5772 11.0551 11.9082 11.1395 12.25 11.1395C12.5918 11.1395 12.9228 11.0551 13.1854 10.9009L21.75 5.75006"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Contact Us
                    </a>

                    {{-- Phone --}}
                    <a class="top-bar__item" href="tel:1234567890" aria-label="MediGO Logistcs phone">
                        <svg class="top-bar__icon" role="presentation" width="16" height="16" viewBox="0 0 16 16"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5.58685 5.90214C6.05085 6.86856 6.68337 7.77432 7.48443 8.57537C8.28548 9.37642 9.19124 10.0089 10.1577 10.4729C10.2408 10.5129 10.2823 10.5328 10.3349 10.5481C10.5218 10.6026 10.7513 10.5635 10.9096 10.4502C10.9542 10.4183 10.9923 10.3802 11.0685 10.3039C11.3016 10.0709 11.4181 9.95434 11.5353 9.87815C11.9772 9.59082 12.5469 9.59082 12.9889 9.87815C13.106 9.95434 13.2226 10.0709 13.4556 10.3039L13.5856 10.4339C13.9398 10.7882 14.117 10.9653 14.2132 11.1556C14.4046 11.5339 14.4046 11.9808 14.2132 12.3591C14.117 12.5494 13.9399 12.7265 13.5856 13.0808L13.4805 13.1859C13.1274 13.539 12.9508 13.7156 12.7108 13.8504C12.4445 14 12.0308 14.1076 11.7253 14.1067C11.45 14.1058 11.2619 14.0524 10.8856 13.9456C8.86333 13.3717 6.95509 12.2887 5.36311 10.6967C3.77112 9.1047 2.68814 7.19646 2.11416 5.1742C2.00735 4.7979 1.95395 4.60975 1.95313 4.33445C1.95222 4.02897 2.0598 3.61531 2.20941 3.34897C2.34424 3.10895 2.52078 2.93241 2.87386 2.57933L2.97895 2.47424C3.33325 2.11995 3.5104 1.9428 3.70065 1.84657C4.07903 1.65519 4.52587 1.65519 4.90424 1.84657C5.0945 1.9428 5.27164 2.11995 5.62594 2.47424L5.75585 2.60415C5.98892 2.83722 6.10546 2.95376 6.18165 3.07094C6.46898 3.51287 6.46898 4.08259 6.18165 4.52452C6.10546 4.6417 5.98892 4.75824 5.75585 4.99131Z"
                                stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        (123) 456-7890
                    </a>

                    {{-- Login --}}
                    {{-- <a class="top-bar__item" href="{{ route('login') }}" aria-label="MediGO Logistcs login url">
                        <svg class="top-bar__icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path class="top-bar__icon-path"
                                d="M8 5.33334L10.6667 8.00001M10.6667 8.00001L8 10.6667M10.6667 8.00001H2M2.22521 4.66668C3.37791 2.67401 5.53239 1.33334 8 1.33334C11.6819 1.33334 14.6667 4.31811 14.6667 8.00001C14.6667 11.6819 11.6819 14.6667 8 14.6667C5.53239 14.6667 3.37791 13.326 2.22521 11.3333"
                                stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Customer Login
                    </a> --}}

                    @auth
                        @if (auth()->user()->role == 'customer')
                            <a class="top-bar__item" href="{{ route('dashboard') }}"
                                aria-label="Customer Dashboard">

                                <svg class="top-bar__icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path class="top-bar__icon-path"
                                        d="M8 5.33334L10.6667 8.00001M10.6667 8.00001L8 10.6667M10.6667 8.00001H2M2.22521 4.66668C3.37791 2.67401 5.53239 1.33334 8 1.33334C11.6819 1.33334 14.6667 4.31811 14.6667 8.00001C14.6667 11.6819 11.6819 14.6667 8 14.6667C5.53239 14.6667 3.37791 13.326 2.22521 11.3333"
                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                                Company Dashboard
                            </a>
                        @elseif(auth()->user()->role == 'admin')
                            <a class="top-bar__item" href="{{ route('dashboard') }}" aria-label="Admin Dashboard">

                                <svg class="top-bar__icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path class="top-bar__icon-path"
                                        d="M8 5.33334L10.6667 8.00001M10.6667 8.00001L8 10.6667M10.6667 8.00001H2M2.22521 4.66668C3.37791 2.67401 5.53239 1.33334 8 1.33334C11.6819 1.33334 14.6667 4.31811 14.6667 8.00001C14.6667 11.6819 11.6819 14.6667C5.53239 14.6667 3.37791 13.326 2.22521 11.3333"
                                        stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                                Admin Dashboard
                            </a>
                        @endif
                    @else
                        <a class="top-bar__item" href="{{ route('login') }}" aria-label="MediGO Logistics login url">

                            <svg class="top-bar__icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path class="top-bar__icon-path"
                                    d="M8 5.33334L10.6667 8.00001M10.6667 8.00001L8 10.6667M10.6667 8.00001H2M2.22521 4.66668C3.37791 2.67401 5.53239 1.33334 8 1.33334C11.6819 1.33334 14.6667 4.31811 14.6667 8.00001C14.6667 11.6819 11.6819 14.6667 8 14.6667C5.53239 14.6667 3.37791 13.326 2.22521 11.3333"
                                    stroke="white" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            Company Login
                        </a>
                    @endauth

                </div>
            </div>
        </div>

        {{-- Main Header --}}
        <div class="container">
            <div class="header__row">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="header__logo">
                    <img class="logo-img" src="{{ asset('web/assets/images/logo/medigo.png') }}"
                        alt="MediGO Logistcs">
                </a>

                {{-- Navigation --}}
                <nav class="header__menuWrap">
                    <ul id="menu-main-menu" class="header__menu main_header">

                        <li class="nav-item">
                            <a title="About Us" href="{{ route('about') }}" class="nav-link">About Us</a>
                        </li>

                        <li class="nav-item menu-item-has-children dropdown">
                            <a title="Medical Courier Services" href="{{ route('medical-courier-services') }}"
                                class="nav-link">
                                Medical Courier Services
                            </a>
                            <!-- <div class="dropdown-menu__wrapper">
                            <ul class="dropdown-menu">
                                <li class="nav-item">
                                    <a title="Who We Serve" href="{{ route('who') }}" class="dropdown-item">
                                        Who We Serve
                                    </a>
                                </li>
                            </ul>
                        </div> -->
                        </li>

                        <li class="nav-item">
                            <a title="Our Platform" href="{{ route('platform') }}" class="nav-link">Our Platform</a>
                        </li>

                        <li class="nav-item">
                            <a title="Why MediGO Logistcs" href="{{ route('why-fiorex') }}" class="nav-link">
                                Why MediGO Logistcs
                            </a>
                        </li>

                        <li class="nav-item menu-item-has-children dropdown">
                            <a title="Our Team" href="{{ route('team') }}" class="nav-link">Our Team</a>
                            <div class="dropdown-menu__wrapper">
                                <ul class="dropdown-menu">
                                    <li class="nav-item">
                                        <a title="Join Our Fleet" href="{{ route('fleet') }}" class="dropdown-item">
                                            Join Our Fleet
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>

                    </ul>
                </nav>

                {{-- CTA Button --}}
                <a class="header__btn btns btn_dark_brand text-white rounded-5 fs-12 px-3"
                    href="{{ route('demo') }}">
                    Get a Demo
                </a>

                {{-- Mobile Menu --}}
                <div id="hide-show-menu" class="hide-show-menu">
                    <div class="hide-show-menu__icon"></div>
                </div>

            </div>
        </div>

    </header>

    <div class="header__mask"></div>




    <!-- main content -->

    @yield('content')






    <footer class="footer-new py-5 footer-new-bottom" itemscope itemtype="https://schema.org/WPFooter">
        <div class="container">

            <div class="row gy-4 align-items-start">
                <div class="">
                    <a href="{{ url('/') }}" class="d-inline-block mb-3">
                        <img src="{{ asset('web/assets/images/logo/medigo.png') }}" class="img-fluid"
                            alt="MediGO Logistcs Logo" style="max-height:95px; ">
                    </a>
                    <!-- <p class="fw-semibold small text-light mb-0">
                        Delivering Health,<br> One Mile at a Time
                    </p> -->
                </div>
                <!-- Logo + Description -->
                <div class="col-sm-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">SERVICES</h6>

                    <ul class="list-unstyled services_section footer-links fs-14">
                        <li> STAT / Emergency Delivery</li>
                        <li>Scheduled Daily Lab Pickups</li>
                        <li>Recurring Routed Deliveries</li>
                        <li>Laboratory Specimen Transport</li>
                        <li>Temperature-Controlled Transport
                            (Ambient / Refrigerated / Frozen)</li>
                        <li> Hospital-to-Hospital
                            Transfers</li>
                        <li>Chain-of-Custody Transport</li>
                        <li>Real-Time GPS Tracking & Proof of Delivery</li>

                    </ul>


                </div>
                <!-- Menu Links -->
                <div class="col-sm-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Pages</h6>

                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('login') }}">Customer Login</a></li>
                        <li><a href="{{ route('fleet') }}">Join Our Fleet</a></li>

                        <li><a href="{{ route('blogs') }}">Blogs</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('termsconditions') }}">Terms of Use</a></li>
                        <li><a href="{{ route('faq') }}">FAQs</a></li>
                    </ul>
                </div>

                <!-- Address + Social Icons -->
                <div class="col-sm-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Contact</h6>


                    <a href="tel:1234567890" class="d-block text-light">
                        <i class="fas fa-phone me-1"></i> (123) 456-7890</a>
                    <a href="mailto:MediGOlogistics@gmail.com" class="d-block text-light">
                        <i class="far fa-envelope-open me-1"></i> medigologistics@gmail.com
                    </a>

                    <p class="mb-3 pt-3 text-light">
                        MediGO Logistcs, Inc.<br>
                        442 5th Ave, Suite 2801<br>
                        New York, NY 10018
                    </p>
                    <div class="d-flex gap-2 mb-3">
                        <a class="footer-icon" href="https://www.linkedin.com/company/" target="_blank">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a class="footer-icon" href="https://www.indeed.com/cmp/" target="_blank">
                            <svg width="15" height="20" role="presentation" viewBox="0 0 15 20"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                    d="M7.07494 17.9694V10.6678C7.28763 10.687 7.49232 10.6966 7.70662 10.6966C8.72529 10.6966 9.68479 10.4294 10.4988 9.95259V17.9678C10.4988 18.6527 10.3357 19.1583 10.019 19.4959C9.70399 19.832 9.285 20 8.77647 20C8.27593 20 7.87932 19.832 7.55309 19.4847C7.23806 19.1487 7.07494 18.6431 7.07494 17.9694ZM7.09413 0.47159C9.21464 -0.272488 11.6294 -0.232484 13.4429 1.29408C13.7803 1.60131 14.1657 1.98855 14.3192 2.4446C14.5031 3.02066 13.6779 2.38379 13.5644 2.30538C12.9727 1.92774 12.3826 1.61091 11.7205 1.39329C8.15438 0.322774 4.78012 2.25738 2.682 5.26249C1.80565 6.59063 1.23474 7.98918 0.766179 9.52694C0.715005 9.69496 0.675026 9.91418 0.582274 10.0614C0.489521 10.231 0.542294 9.60695 0.542294 9.58615C0.612658 8.95088 0.74539 8.33642 0.910105 7.72195C1.87761 4.44801 4.01731 1.72132 7.09413 0.47159ZM11.2009 6.35381C11.2009 7.74435 10.0734 8.87247 8.68371 8.87247C7.29402 8.87247 6.1682 7.74435 6.1682 6.35381C6.1682 4.96326 7.29402 3.83514 8.68371 3.83514C10.0734 3.83514 11.2009 4.96166 11.2009 6.35381Z"
                                    fill="#000"></path>
                            </svg>
                        </a>
                        <a class="footer-icon" href="https://twitter.com/" target="_blank">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a class="footer-icon" href="#">
                            <i class="fa-brands fa-google"></i>
                        </a>
                    </div>
                    {{-- <div>

                        <h6 class="text-white fw-bold mb-3"> We Accept</h6>
                        <div class="d-flex gap-1">

                            <img class="cards-img" src="{{asset('web/assets/images/visa-card.png')}}" alt="">
                            <img class="cards-img" src="{{asset('web/assets/images/mastercard.png')}}" alt="">
                            <img class="cards-img" src="{{asset('web/assets/images/amex1.png')}}" alt="">
                            <img class="cards-img" src="{{asset('web/assets/images/discover-card.png')}}" alt="">
                        </div>
                    </div> --}}
                </div>




                <!-- Buttons + Certification Logos -->
                <div class="col-sm-6 col-lg-3">
                    {{-- <div class="d-flex flex-wrap gap-3 mb-3">
                        <a href="{{ url('/') }}" class="btn btn-light rounded-pill px-3">Home</a>
                        <a href="{{route('contact')}}" class="btn btn-light rounded-pill px-3">Contact</a>
                        <a href="{{ route('about') }}" class="btn btn-light rounded-pill px-3">About</a>
                        <a href="{{route('demo')}}" class="btn btn-light  rounded-pill px-3">Get Demo</a>
                        <a href="{{route('login')}}" class="btn btn-light  rounded-pill px-3">Client Login</a>
                    </div> --}}

                    <div class="d-flex gap-1 align-items-center">
                        <img src="{{ asset('web/assets/images/Home_page/footer-hpaa-logo.webp') }}" width="120"
                            alt="HIPAA Certification">

                        <img src="{{ asset('web/assets/images/Home_page/osha.webp') }}" width="120"
                            alt="Osha Certification">

                        <img src="{{ asset('dashboard/assets/images/svg/department-of-transportation-usa-color.svg') }}"
                            width="45" alt="DOT Certification">
                    </div>
                </div>

            </div>
        </div>

        <div class="footer-new-bottom mt-4 py-3">
            <div class="container text-center text-light small">
                © 2026 MediGO Logistics · All Rights Reserved.
            </div>
        </div>
    </footer>
    <a href="{{ route('contact') }}" class="contact-fixed-btn btns bg_primary_light text-white">Contact Us</a>
</body>
<!-- custom js -->
<script src="{{ asset('web/assets/js/header.js') }}"></script>
<script src="{{ asset('web/assets/js/lenis.js') }}"></script>
<script src="{{ asset('web/assets/js/gsap.js') }}"></script>
<script src="{{ asset('web/assets/js/index.js') }}"></script>

@stack('scripts')



</html>
