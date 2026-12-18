@extends('layout.master')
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

@section('content')

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <img class="img__shape9" src="{{asset('web/assets/images/2147767528.jpg')}}" alt="Medical Courier"
                            class="img-fluid rounded shadow-sm">
                        <div class="card end-0 info me-3 p-4 position-absolute section__info shadow-lg top-0 ">
                            <div class="section__info-title title--medium sr text_primary_light mb-0">
                                <span class="counter-number " data-target="40">0</span>+
                            </div>
                            <div class="section__info-text">
                                orders fulfilled daily
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Reliable Deliveries
                        Powering
                        Healthcare Everywhere</h1>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        At Medigo Logistcs, we specialize in seamless medical courier solutions that serve every corner of
                        the healthcare ecosystem. From critical medications to life-saving cell therapies, we ensure
                        timely and secure delivery so patients and providers can focus on what matters most.
                    </p>
                </div>

            </div>
        </div>
    </section>
    <section class="py-5">
        <div class="container sr">
            <!-- Section Heading -->
            <div class="text-center mb-5">
                <h2 class="mb-3 mb-lg-4 section-heading sr title title-about" data-mask data-mask-type="lines" data-mask-delay="0.9"
                    data-mask-duration="1.5" data-mask-stagger="0.25">Our Healthcare Logistics Services</h2>
                <p class="section-subtitle" data-mask data-mask-type="lines" data-mask-delay="0.9"
                    data-mask-duration="1.5" data-mask-stagger="0.25">Reliable, efficient, and specialized transport
                    solutions for medical and
                    healthcare needs</p>
            </div>

            <div class="features-slider-section">
                <div class="features-slider">

                    <!-- Card 1 -->
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-shipping-fast fa-3x"></i>
                        </div>
                        <h3 class="title">Rapid Deliveries</h3>
                        <p class="subtitle">Timely & Dependable</p>
                        <div class="description">
                            We ensure that critical medical supplies, lab samples, and equipment reach their destination
                            quickly and safely, every time.
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-thermometer-half fa-3x"></i>
                        </div>
                        <h3 class="title">Temperature-Controlled Transport</h3>
                        <p class="subtitle">Preserving Integrity</p>
                        <div class="description">
                            Sensitive vaccines, medications, and biological samples are transported under strict
                            temperature management to maintain their effectiveness.
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-map-marker-alt fa-3x"></i>
                        </div>
                        <h3 class="title">Live Shipment Tracking</h3>
                        <p class="subtitle">Stay Informed</p>
                        <div class="description">
                            Monitor the progress of your deliveries in real-time with our advanced tracking system,
                            ensuring transparency and peace of mind.
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-pills fa-3x"></i>
                        </div>
                        <h3 class="title">Medication Handling Excellence</h3>
                        <p class="subtitle">Safe & Secure</p>
                        <div class="description">
                            We follow strict protocols to handle and transport medications safely, minimizing risk of
                            damage, contamination, or errors.
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-hospital fa-3x"></i>
                        </div>
                        <h3 class="title">Hospital Supply Support</h3>
                        <p class="subtitle">Streamlined Operations</p>
                        <div class="description">
                            From essential equipment to critical documents, we help hospitals maintain smooth operations
                            with timely supply deliveries.
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="feature-card">
                        <div class="icon">
                            <i class="fas fa-tooth fa-3x"></i>
                        </div>
                        <h3 class="title">Dental Labs & Clinics</h3>
                        <p class="subtitle">Precision Transport</p>
                        <div class="description">
                            Dental prosthetics and materials are delivered securely and promptly, ensuring dental
                            practices can provide uninterrupted patient care.
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <div id="panel-22-0-0-3" class="so-panel widget widget_our-services-section" data-index="3">
        <div class="so-widget-our-services-section so-widget-our-services-section-style-d75171398898-22">
            <section class="section section--our-services section--green" id="our-services">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <h2 class="section-title mb-4 sr" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Our Specialized Medical Delivery
                                Services</h2>

                            <div class="services d-none d-lg-grid ">
                                <div class="service">
                                    <div class="service__content">
                                        <i class="fa-solid fa-bolt service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">On-Demand Deliveries</h6>
                                        <div class="service__description">
                                            <p>Flexible, on-call service for laboratories, hospitals, and
                                                clinics. Get urgent deliveries dispatched instantly through
                                                our smart routing system with live tracking.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="service">
                                    <div class="service__content">
                                        <i class="fa-solid fa-route service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">Dedicated Medical Routes</h6>
                                        <div class="service__description">
                                            <p>Custom multi-stop delivery routes optimized for healthcare
                                                networks. We ensure precision timing, temperature control,
                                                and compliance at every stop.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="service">
                                    <div class="service__content">
                                        <i class="fa-solid fa-truck-medical service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">Emergency (STAT) Pickups</h6>
                                        <div class="service__description">
                                            <p>Swift, 24/7 emergency response for time-sensitive medical
                                                shipments. Our drivers ensure immediate pickup and rapid
                                                transport for critical samples, organs, and equipment.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="service">
                                    <div class="service__content">
                                        <i class="fa-solid fa-calendar-check service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">Scheduled & Recurring Deliveries
                                        </h6>
                                        <div class="service__description">
                                            <p>Automate your daily, weekly, or monthly logistics with
                                                reliable recurring delivery services designed to minimize
                                                administrative effort and maximize efficiency.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="services-slider">
                                <div class="service_item">
                                    <div class="service__content sr">
                                        <i class="fa-solid fa-bolt service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">On-Demand Deliveries</h6>
                                        <div class="">
                                            <p>Flexible, on-call service for laboratories, hospitals, and
                                                clinics. Get urgent deliveries dispatched instantly through
                                                our smart routing system with live tracking.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="service_item">
                                    <div class="service__content">
                                        <i class="fa-solid fa-route service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">Dedicated Medical Routes</h6>
                                        <div class="">
                                            <p>Custom multi-stop delivery routes optimized for healthcare
                                                networks. We ensure precision timing, temperature control,
                                                and compliance at every stop.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="service_item">
                                    <div class="service__content">
                                        <i class="fa-solid fa-truck-medical service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">Emergency (STAT) Pickups</h6>
                                        <div class="">
                                            <p>Swift, 24/7 emergency response for time-sensitive medical
                                                shipments. Our drivers ensure immediate pickup and rapid
                                                transport for critical samples, organs, and equipment.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="service_item">
                                    <div class="service__content">
                                        <i class="fa-solid fa-calendar-check service__icon fs-4 text_primary_light"></i>
                                        <h6 class="service__title fs-14">Scheduled & Recurring Deliveries
                                        </h6>
                                        <div class="">
                                            <p>Automate your daily, weekly, or monthly logistics with
                                                reliable recurring delivery services designed to minimize
                                                administrative effort and maximize efficiency.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>

                        <div class="col-12 col-lg-6 delivery__col">
                            <h2 class="section__title title sr mb-5" data-mask data-mask-type="lines"
                                data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                What We Deliver
                            </h2>
                            <!-- <div class="row" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                <div class="col-12 col-md-6 sr">
                                    <div class="delivery">
                                        <h3 class="delivery__title text">Medical Specimens</h3>
                                        <h3 class="delivery__title text">Blood & Plasma Products</h3>
                                        <h3 class="delivery__title text">Organs, Cells & Tissues</h3>
                                        <h3 class="delivery__title text">Clinical Trial Materials</h3>
                                        <h3 class="delivery__title text">Pharmaceuticals & Vaccines</h3>
                                        <h3 class="delivery__title text">Medical Devices & Equipment</h3>
                                    </div>
                                    <div class="logos">
                                        <div class="logos__item">
                                            <img decoding="async" width="317" height="175"
                                                src="./assests/images/hipaa.png" class="logos__image img-fluid"
                                                alt="HIPAA Compliant" />
                                        </div>

                                        <div class="logos__item">
                                            <img width="59" height="59" decoding="async"
                                                src="./assests/images/department-of-transportation-usa-color.svg"
                                                class="logos__image img-fluid"
                                                alt="U.S. Department of Transportation Certified" />
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 sr">


                                    <div class="section__description">
                                        <p data-mask data-mask-type="lines" data-mask-delay="0.9">From life-saving
                                            specimens to precision instruments, we manage
                                            the secure and compliant transport of vital healthcare materials
                                            with end-to-end visibility.</p>
                                        <p data-mask-duration="1.5" data-mask-stagger="0.25">All our couriers are
                                            trained in HIPAA and OSHA protocols,
                                            ensuring complete confidentiality, proper handling, and
                                            regulatory compliance. Each delivery reinforces trust between
                                            healthcare providers and their patients.</p>
                                    </div>


                                </div>
                            </div> -->

                            <div class="row what-we-deliver-row">

                                <!-- LEFT COLUMN: TITLES -->
                                <div class="col-12 col-md-6">
                                    <div class="d-flex flex-column justify-content-between h-100">
                                        <div class="delivery">
                                            <h3 class="delivery__title text tab-item active" data-id="specimens">Medical
                                                Specimens</h3>
                                            <h3 class="delivery__title text tab-item" data-id="blood">Blood & Plasma
                                                Products</h3>
                                            <h3 class="delivery__title text tab-item" data-id="cells">Organs, Cells &
                                                Tissues</h3>
                                            <h3 class="delivery__title text tab-item" data-id="clinical">Clinical Trial
                                                Materials</h3>
                                            <h3 class="delivery__title text tab-item" data-id="pharma">Pharmaceuticals &
                                                Vaccines</h3>
                                            <h3 class="delivery__title text tab-item" data-id="devices">Medical Devices
                                                &
                                                Equipment</h3>
                                        </div>

                                        <div class="logos mt-3">
                                            <div class="logos__item">
                                                <img src="{{asset('web/assets/images/hipaa.png')}}" class="logos__image img-fluid"
                                                    alt="HIPAA">
                                            </div>
                                            <div class="logos__item">
                                                <img src="{{asset('web/assets/images/department-of-transportation-usa-color.svg')}}"
                                                    class="logos__image img-fluid" alt="DOT">
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <!-- RIGHT COLUMN -->
                                <div class="col-12 col-md-6">

                                    <!-- NEW IMAGE / VIDEO SECTION -->
                                    <div class="deliver-img-wrap mb-3">
                                        <img id="deliverImage" src="{{asset('web/assets/images/deliver/specimens.jpg')}}"
                                            class="img-fluid rounded shadow" alt="">
                                    </div>

                                    <!-- TEXT SECTION -->
                                    <div class="section__description">
                                        <p id="deliverText1">
                                            We provide secure, compliant transport of medical specimens with full chain-of-custody.
                                        </p>

                                        <p id="deliverText2">
                                            Our couriers follow strict HIPAA/OSHA standards ensuring proper handling and confidentiality.
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>



    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">


                <!-- Left Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <!-- <img class="img__shape" src="./assests//images/hospital-8786638_1280.jpg" alt="Medical Courier" -->
                        <img class="rounded-5 img__shape2" src="{{asset('web/assets/images/2149035891.jpg')}}" alt="Medical Courier"
                            class="img-fluid rounded shadow-sm">
                    </div>
                </div>

                <!-- Right Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Personalized Medical
                        Courier
                        Solutions You Can Trust</h1>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        We tailor our courier services to meet the specific demands of your healthcare facility, driving
                        operational excellence and improving patient outcomes. Connect with us for a custom consultation
                        to discover how we can support your unique logistics needs.
                    </p>
                </div>


            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-6 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <img src="{{asset('web/assets/images/Home_page/about-page.jpg.webp')}}"
                        alt="Medical Logistics Dashboard" />
                </div>
                <div class="col-12 col-md-6 sr">
                    <div class="d-flex flex-column justify-content-center h-100">
                        <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                            data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Transforming Medical
                            Logistics with
                            Innovation</h2>
                        <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                            data-mask-stagger="0.25">
                            Partner with us to streamline your healthcare deliveries through cutting-edge technology and
                            reliable service, ensuring your critical materials reach their destination safely and on
                            time.
                        </p>
                        <div class="text-center" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                            data-reveal-duration="1.5">
                            <a href="{{route('contact')}}"
                                class="btn rounded-pill px-3 mt-4 bg_primary_dark text-white d-inline-block">see how it
                                works</a>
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


    $(document).ready(function () {
        $('.features-slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: true,
            arrows: false,
            pauseOnHover: true,
            responsive: [
                {
                    breakpoint: 992,
                    settings: { slidesToShow: 2 }
                },
                {
                    breakpoint: 576,
                    settings: { slidesToShow: 1 }
                }
            ]
        });
    });

    $(document).ready(function () {
        if (window.innerWidth < 992) {
            $('.services-slider').removeClass("services");
            $('.services-slider').slick({
                dots: true,
                arrows: false,
                infinite: false,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 4,
                responsive: [
                    {
                        breakpoint: 993,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 3,
                            infinite: true,
                            dots: true
                        }
                    },
                    {
                        breakpoint: 773,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 2
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1,
                            slidesToScroll: 1
                        }
                    }
                ]
            });
        }
    });



</script>

<!--WHAT WE DELIVER SECTION   -->
<script>
    $(document).ready(function () {

        // content database
        const deliverData = {
            specimens: {
                img: "{{asset('web/assets/images/deliver/specimens.jpg')}}",
                text1: "We provide secure, compliant transport of medical specimens with full chain-of-custody.",
                text2: "Our couriers follow strict HIPAA/OSHA standards ensuring proper handling and confidentiality."
            },
            blood: {
                img: "{{asset('web/assets/images/deliver/blood.jpg')}}",
                text1: "Rapid and temperature-controlled delivery of blood & plasma products.",
                text2: "Guaranteed compliance with medical safety and emergency handling protocols."
            },
            cells: {
                img: "{{asset('web/assets/images/deliver/cells.jpg')}}",
                text1: "Sensitive transport of organs, cells, and tissues for critical procedures.",
                text2: "Maintained under strict time and temperature conditions."
            },
            clinical: {
                img: "{{asset('web/assets/images/deliver/specimens.jpg')}}",
                text1: "Reliable delivery of clinical trial materials with precision and tracking.",
                text2: "Supporting research facilities with accurate and compliant logistics."
            },
            pharma: {
                img: "{{asset('web/assets/images/deliver/pharma.jpg')}}",
                text1: "Secure movement of pharmaceuticals and vaccines under regulated temperature.",
                text2: "Proper handling at every step ensuring efficiency and safety."
            },
            devices: {
                img: "{{asset('web/assets/images/deliver/devices.jpg')}}",
                text1: "Transport of medical devices, instruments, and specialized equipment.",
                text2: "Handled with utmost care and compliance standards."
            }
        };

        // click event for titles
        $(".tab-item").on("click", function () {

            let id = $(this).data("id");

            // update active highlighting
            $(".tab-item").removeClass("active");
            $(this).addClass("active");

            // update right side image + text
            $("#deliverImage").attr("src", deliverData[id].img);
            $("#deliverText1").text(deliverData[id].text1);
            $("#deliverText2").text(deliverData[id].text2);
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize ScrollReveal
        const sr = ScrollReveal();

        // Select all elements with .sr class
        document.querySelectorAll('.sr').forEach(el => {
            sr.reveal(el, {
                origin: el.dataset.origin || 'bottom',        // default origin
                distance: el.dataset.distance || '60px',      // default distance
                duration: el.dataset.duration ? parseInt(el.dataset.duration) : 1000,
                delay: el.dataset.delay ? parseInt(el.dataset.delay) : 0,
                opacity: el.dataset.opacity ? parseFloat(el.dataset.opacity) : 0,
                reset: false                                   // animate only once
            });
        });
    });

    if (document.querySelectorAll('.counter-number').length > 0) {
        const sr = ScrollReveal({ distance: '0px', duration: 600 });
        document.querySelectorAll('.counter-number').forEach(el => {
            sr.reveal(el, {
                beforeReveal: function () {
                    const target = +el.dataset.target;
                    const counter = new countUp.CountUp(el, target, { duration: 2 });
                    if (!counter.error) counter.start();
                }
            });
        });
    }

    $(document).ready(function () {
        $("#hide-show-menu").on("click", function () {
            $("body").toggleClass("mobile-menu-active");
        });
    });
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
        if (window.innerWidth < 960) {
            $(".repeater__item").hover(
                function () {
                    $(this).closest(".repeater__content").addClass("active");
                },
                function () {
                    $(this).closest(".repeater__content").removeClass("active");
                }
            );
        }

    });
</script>

@endsection




@section('jscontent')


@endsection
