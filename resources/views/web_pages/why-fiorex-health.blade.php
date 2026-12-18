@extends('layout.master')
@section('content')
<style>
        .form-control,
        .form-select {
            border: none;
            border-bottom: 2px solid #ccc;
            border-radius: 0;
            background-color: transparent !important;
            box-shadow: none !important;
            color: #fff;
            padding-left: 0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ccc;
            box-shadow: none;
            background-color: transparent !important;
            color: #fff;
        }

        /* Floating labels should stay clean and subtle */
        .form-floating>label,
        label {
            color: #fff !important;
            transition: all 0.2s ease;
            padding-left: 0;
        }

        /* On focus, label color changes */
        .form-control:focus~label,
        .form-select:focus~label {
            color: #fff !important;
        }

        /* Remove weird white background behind floating labels */
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select:not(:placeholder-shown)~label {
            background-color: transparent !important;
        }

        /* Textareas */
        textarea.form-control {
            resize: none;
        }

        /* Optional: make dropdowns match underline style */
        .form-select {
            appearance: none;
            -webkit-appearance: none;
            background-image: linear-gradient(45deg, transparent 50%, #007b83 50%),
                linear-gradient(135deg, #007b83 50%, transparent 50%);
            background-position: calc(100% - 20px) calc(1.2em + 2px),
                calc(100% - 15px) calc(1.2em + 2px);
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
        }

        .form-select option {
            background-color: #fff;
            color: #1d1d1d;
            padding: 0 8px;
        }

        .recaptcha-box {
            border: 1px solid #d1d1d6;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f9f9fb;
        }

        .recaptcha-box input {
            transform: scale(1.3);
            margin-right: 10px;
        }


        .demo_form .form-floating>.form-control-plaintext~label::after,
        .demo_form .form-floating>.form-control:focus~label::after,
        .demo_form .form-floating>.form-control:not(:placeholder-shown)~label::after,
        .demo_form .form-floating>.form-select~label::after {

            background-color: transparent !important;
        }
        /* .btns{
            outline: none;
            background: transparent;
        } */
    </style>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const lazyImgs = document.querySelectorAll('[data-lazy-src]');
        lazyImgs.forEach(img => {
            const src = img.dataset.lazySrc;
            const srcset = img.dataset.lazySrcset;
            if (src) img.src = src;
            if (srcset) img.srcset = srcset;
        });
    });
</script>


<section class="py-5">
        <div class="container">
            <div class="row align-items-center">


                <!-- Right Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h1 class="section__title title--medium fw-light mb-3 title mb-lg-4 title-about" data-mask
                        data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                        The Right Route to Reliability:
                        <br />Why We Lead the Way
                    </h1>
                    </h1>
                    <h3 class="color_444 mb-4 subtitle" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Our Philosophy: Patient-Care in Every Package
                    </h3>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        We are committed to treating each package with the same level of care as
                        a patient, supporting healthcare institutions in their mission to
                        deliver exceptional care.
                    </p>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Our foundation rests on three key elements that operate seamlessly
                        together: our dedicated couriers, our innovative technology, and our
                        overarching mission. It's our unique approach and perspective towards
                        these pillars that set us apart from others.
                    </p>
                </div>
                <!-- Left Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <img src="{{asset('web/assets/images/Home_page/why-head.jpg.webp')}}"
                            alt="Medical Courier" class="img-fluid rounded shadow-sm">
                    </div>
                </div>
            </div>
        </div>
    </section>


    
    <section class="section--gray section pb-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6">
                    <h2 class="section__title title sr" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Medigo Logistcs: <br />Your Trusted Partner in Medical Delivery Excellence
                    </h2>
                </div>
                <div class="col-12 col-md-6">
                    <div class="section__description sr text-white" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        <p>In today’s fast-paced world of healthcare logistics, Medigo Logistcs
                            understands the urgency and care needed in every medical shipment — from
                            specimens to life-saving equipment.</p>
                        <p>Our mission is simple yet powerful: <strong>to become a seamless
                                extension of your organization</strong>, giving you complete peace
                            of mind while we handle the entire delivery chain. Our team’s
                            dedication, advanced tracking technology, and specialized fleet ensure
                            your shipments always reach their destination safely and on time.</p>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 my-4">

                <!-- LEFT SIDE TABS -->
                <div class="f-health-wrapper-left">
                    <div class="f-health-list" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                        data-reveal-duration="1.5">

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1 active"
                            data-id="1" style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Care-Focused Delivery Standards
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="2"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Expert Healthcare Logistics
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="3"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Smart & Modern Delivery Systems
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="4"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Clear & Honest Cost Structure
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="5"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Certified Medical Transport Fleet
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="6"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Advanced Tech-Driven Solutions
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="7"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i> Round-the-Clock Client Assistance
                        </button>

                        <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1" data-id="8"  style="outline: none;
            background: transparent;">
                            <i class="fa fa-arrow-right"></i>Tailored Medical Logistics Plans
                        </button>

                    </div>
                </div>

                <!-- RIGHT SIDE CONTENT -->
                <div class="px-0 f-health-wrapper-right" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">

                    <!-- TAB CONTENT WRAPPER -->
                    <div class="section-hero">

                        <!-- TAB 1 -->
                        <div class="tab-box" id="tab-1">
                            <div class="row g-0 align-items-stretch h-100">

                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        We prioritize accuracy and care by delivering healthcare logistics
                                        backed by
                                        reliable analysis and patient-focused processes.
                                    </p>

                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                        data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-user-md"></i> Trusted by nationwide
                                            medical
                                            providers</li>
                                        <li><i class="fa-solid fa-heart-pulse"></i> Extensive data-driven
                                            reliability</li>
                                        <li><i class="fa-solid fa-file-medical"></i> Professionally reviewed
                                            reporting</li>
                                    </ul>
                                </div>

                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/Home_page/courier-delivery.jpg')}}"
                                        class="masked-img h-100" alt="">
                                </div>

                            </div>
                        </div>

                        <!-- TAB 2 -->
                        <div class="tab-box d-none" id="tab-2">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        Our team is dedicated exclusively to healthcare transport, ensuring
                                        safe
                                        and
                                        compliant handling of all medical items.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                        data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-truck-medical"></i> Certified laboratory
                                            transport</li>
                                        <li><i class="fa-solid fa-vial"></i> Secure movement of fragile
                                            specimens</li>
                                        <li><i class="fa-solid fa-shield-heart"></i> Full adherence to
                                            medical
                                            standards</li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/Home_page/men-deliverying.jpg')}}"
                                        class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3 -->
                        <div class="tab-box d-none" id="tab-3">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        We streamline healthcare logistics through advanced workflows
                                        designed
                                        to
                                        improve speed, accuracy, and coordination.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-gears"></i> Smart delivery route
                                            optimization
                                        </li>
                                        <li><i class="fa-solid fa-clock"></i> Real-time shipment visibility
                                        </li>
                                        <li><i class="fa-solid fa-route"></i> Automated task distribution
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/Home_page/photos-1.jfif')}}"
                                        class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                        <!-- TAB 4 -->
                        <div the="tab-4" class="tab-box d-none" id="tab-4">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        We believe in fair, open pricing—giving clients full clarity and
                                        predictable
                                        budgeting without hidden fees.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-money-check-dollar"></i> Transparent cost
                                            structure</li>
                                        <li><i class="fa-solid fa-calculator"></i> Accurate upfront
                                            estimates
                                        </li>
                                        <li><i class="fa-solid fa-scale-balanced"></i> Honest, equitable
                                            pricing
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/Home_page/using-pc.jpg')}}"
                                        class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                        <!-- TAB 5 -->
                        <div class="tab-box d-none" id="tab-5">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        Our certified fleet ensures secure, temperature-stable, and timely
                                        healthcare
                                        transportation for all medical partners.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-van-shuttle"></i> Fully equipped medical
                                            vehicles</li>
                                        <li><i class="fa-solid fa-car-side"></i> Fast and reliable delivery
                                        </li>
                                        <li><i class="fa-solid fa-user-shield"></i> Professionally trained
                                            drivers</li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/2147767607.png')}}" class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                        <!-- TAB 6 -->
                        <div class="tab-box d-none" id="tab-6">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        We implement modern tools and connected technologies to maintain
                                        precision
                                        across every step of the delivery chain.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-microchip"></i> Advanced tracking systems
                                        </li>
                                        <li><i class="fa-solid fa-mobile-screen"></i> On-demand digital
                                            monitoring</li>
                                        <li><i class="fa-solid fa-wifi"></i> Integrated smart sensors</li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/delivery-persons/technology.jpg')}}"
                                        class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                        <!-- TAB 7 -->
                        <div class="tab-box d-none" id="tab-7">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        Our support team ensures smooth coordination and dependable
                                        communication,
                                        available whenever you need assistance.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-headset"></i> 24/7 customer support</li>
                                        <li><i class="fa-solid fa-envelope"></i> Quick-response service</li>
                                        <li><i class="fa-solid fa-handshake-angle"></i> Dedicated client
                                            specialists</li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/support-team.jpg')}}" class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                        <!-- TAB 8 -->
                        <div class="tab-box d-none" id="tab-8">
                            <div class="row g-0 align-items-stretch h-100">
                                <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        We offer fully adaptable logistics solutions built around the unique
                                        needs of
                                        hospitals, labs, and medical centers.
                                    </p>
                                    <ul class="points" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                        <li><i class="fa-solid fa-sliders"></i> Flexible delivery programs
                                        </li>
                                        <li><i class="fa-solid fa-box"></i> Customized packaging options
                                        </li>
                                        <li><i class="fa-solid fa-handshake"></i> Personalized partnership
                                            plans
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6 img-col order-0 order-md-1">
                                    <img src="{{asset('web/assets/images/2147767593.jpg')}}" class="h-100 masked-img">
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>


    <script>
    // document.addEventListener("DOMContentLoaded", function () {
    //     // Initialize ScrollReveal
    //     const sr = ScrollReveal();

    //     // Select all elements with .sr class
    //     document.querySelectorAll('.sr').forEach(el => {
    //         sr.reveal(el, {
    //             origin: el.dataset.origin || 'bottom',        // default origin
    //             distance: el.dataset.distance || '60px',      // default distance
    //             duration: el.dataset.duration ? parseInt(el.dataset.duration) : 1000,
    //             delay: el.dataset.delay ? parseInt(el.dataset.delay) : 0,
    //             opacity: el.dataset.opacity ? parseFloat(el.dataset.opacity) : 0,
    //             reset: false                                   // animate only once
    //         });
    //     });
    // });


    $(document).ready(function () {
        $("#hide-show-menu").on("click", function () {
            $("body").toggleClass("mobile-menu-active");
        });
    });

    // if (document.querySelectorAll('.counter-number').length > 0) {
    //     const sr = ScrollReveal({ distance: '0px', duration: 600 });
    //     document.querySelectorAll('.counter-number').forEach(el => {
    //         sr.reveal(el, {
    //             beforeReveal: function () {
    //                 const target = +el.dataset.target;
    //                 const counter = new countUp.CountUp(el, target, { duration: 2 });
    //                 if (!counter.error) counter.start();
    //             }
    //         });
    //     });
    // }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const buttons = document.querySelectorAll(".repeater__list-item");
        const contents = document.querySelectorAll(".repeater__content");

        // set first active by default
        if (buttons.length > 0 && contents.length > 0) {
            buttons[0].classList.add("active");
            contents[0].classList.add("active");
        }

        // handle click events
        buttons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const id = btn.getAttribute("data-id");

                // remove active from all
                buttons.forEach((b) => b.classList.remove("active"));
                contents.forEach((c) => c.classList.remove("active"));

                // add active to selected
                btn.classList.add("active");
                document.querySelector(`.repeater__content[data-id="${id}"]`).classList.add("active");
            });
        });
    });

    $(document).ready(function () {
        const $expandItems = $('.hover-expand');

        // Toggle on click
        $expandItems.on('click', function (e) {
            e.stopPropagation();
            const $this = $(this);

            // Close others
            $expandItems.not($this).removeClass('active');

            // Toggle this one
            $this.toggleClass('active');
        });

        // Click outside closes all
        $(document).on('click', function () {
            $expandItems.removeClass('active');
        });
    });

    $(document).ready(function () {

        let dots = false;
        if (window.innerWidth < 1200) {
            dots = true;
        }
        $('.how-to-works-slider').slick({
            slidesToShow: 6,  // max items for large screens
            slidesToScroll: 1,
            arrows: false,
            dots: dots,
            infinite: false,
            responsive: [
                {
                    breakpoint: 1600,
                    settings: {
                        slidesToShow: 6,
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 5,
                    }
                },
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 4,
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 2,
                    }
                }
            ]
        });
    });

    // $(document).ready(function () {
    //     if (window.innerWidth < 960) {
    //         $(".repeater__item").hover(
    //             function () {
    //                 $(this).closest(".repeater__content").addClass("active");
    //             },
    //             function () {
    //                 $(this).closest(".repeater__content").removeClass("active");
    //             }
    //         );
    //     }

    // });
</script>

<!-- Medigo Logistcs section tab clicks code -->
<script>
    $(document).ready(function () {

        $(".f-health-list button").on("click", function () {

            let id = $(this).data("id");

            // remove active class from all buttons
            $(".f-health-list button").removeClass("active");
            $(this).addClass("active");

            if (window.innerWidth > 767) {
                // ---- DESKTOP (use tabs as before) ----
                $(".tab-box").addClass("d-none");
                $(".tab-box").removeClass("section-hero");
                $("#tab-" + id).removeClass("d-none");
            } else {
                // ---- MOBILE (show accordion under clicked button) ----
                $(".tab-box").removeClass("mobile-open"); // hide all
                $(".tab-box").addClass("section-hero mb-4"); // hide all
                $("#tab-" + id).insertAfter($(this));     // move content below button
                $("#tab-" + id).addClass("mobile-open");  // show
            }
        });
        $(".f-health-list button").first().trigger("click");

    });

</script>


@endsection




@section('jscontent')



@endsection
