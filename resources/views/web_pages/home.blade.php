@extends('layout.master')


@section('content')
<style>
    .statistics__item .statistics__title span{
        color:white !important;
    }
</style>


<div id="" class="so-panel hero_img_section" data-index="0">
    <div class="align-items-center d-flex hero_section_main_wrapper section so-widget-head-section">

        <div class="align-items-center d-flex h-100 justify-content-center py-5 py-md-0 w-100">
            <!-- <div class="container">
                    <div class="row mt-4 mt-md-2 mt-lg-0">
                        <div class="col-md-6 col-12 section__text">
                            <h1 class="section__title title--big sr" data-duration="1200" data-origin="bottom"
                                data-delay="200" data-distance="60px" data-opacity="0">
                                Fast, Reliable Healthcare Logistics
                            </h1>

                            <div class="text sr" data-duration="1200" data-origin="bottom" data-delay="100"
                                data-distance="60px" data-opacity="0">
                                Experience seamless delivery designed for the medical world.
                                Our intelligent platform manages every step — from pickup to drop-off —
                                ensuring critical supplies, specimens, and equipment arrive safely and on
                                time.
                                Precision, care, and compliance drive everything we do.
                            </div>

                            <a href="#" class="btn btn_dark_brand shadow-lg text-white rounded-5 px-3 sr"
                                data-duration="1200" data-origin="bottom" data-delay="200" data-distance="60px"
                                data-opacity="0">
                                Schedule a Demo
                            </a>

                        </div>
                        <div class="col-md-6 col-12 position-relative sr" data-duration="1200" data-delay="1000"
                            data-opacity="0">
                            <div class="section__image-wrap  d-flex justify-content-center align-items-center h-100">
                                <img class="rounded-3 hero_img"
                                    src="https://media.istockphoto.com/id/1846516435/photo/woman-receiving-medicine-at-home.jpg?s=612x612&w=0&k=20&c=m1_h5cIxLobZID2glIEq6d2JTrm4mZLjtL3RoTl9E94="
                                    alt="">
                            </div>
                        </div>
                    </div>



                </div> -->


            <div class="container">
                <div class="row mt-4 mt-md-2 mt-lg-0">

                    <div class="col-md-6 col-12 section__text">

                        <h1 class="section__title title--big" data-mask data-mask-type="lines" data-mask-delay="0.9"
                            data-mask-duration="1.5" data-mask-stagger="0.25">
                            Fast, Reliable Healthcare Logistics
                        </h1>

                        <div class="text" data-mask data-mask-type="lines" data-mask-delay="0.9"
                            data-mask-duration="1.5" data-mask-stagger="0.25">
                            Experience seamless delivery designed for the medical world.
                        </div>

                        <a href="#" class="btn btn_dark_brand shadow-lg  btn-white-bg rounded-5 px-3" data-reveal
                            data-reveal-type="elegant" data-reveal-origin="bottom" data-reveal-delay="0.2"
                            data-reveal-distance="60px">
                            Schedule a Demo
                        </a>

                    </div>

                    <div class="col-md-6 col-12 position-relative">

                        <div class="section__image-wrap d-flex justify-content-center align-items-center h-100"
                            data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                            data-reveal-duration="1.5">

                            <img class="rounded-3 hero_img"
                                src="{{asset('web/assets/images/Home_page/delivery.jpg')}}"
                                alt="">
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

<div class="marquee-wrapper">
    <div class="marquee-track">

        <!-- ITEM 1 -->
        <div class="marquee-item">
            <p>Respect on the go</p>
            <i class="fa-solid fa-location-dot"></i>
        </div>


        <div class="marquee-item">
            <p>Every ride counts</p>
            <svg height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                <path fill="currentColor"
                    d="M277.2 479L282.1 508.2C204.5 492.6 143.9 430.4 130.7 352C203.5 353.6 265.2 406.8 277.2 479zM320 128C391.1 128 453.1 166.6 486.3 224L153.7 224C186.9 166.6 248.9 128 320 128zM362.8 479C374.8 406.8 436.5 353.6 509.3 352C496.1 430.4 435.5 492.7 357.9 508.2L362.8 479zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 272C346.5 272 368 293.5 368 320C368 346.5 346.5 368 320 368C293.5 368 272 346.5 272 320C272 293.5 293.5 272 320 272z" />
            </svg>
        </div>

        <div class="marquee-item">
            <p>Driven by care</p>
            <i class="fa-solid fa-headset"></i>
        </div>

        <div class="marquee-item">
            <p>Move with meaning</p>
            <i class="fa-regular fa-user"></i>
        </div>

        <!-- Repeat again for seamless loop -->
        <div class="marquee-item">
            <p>Respect on the go</p>
            <i class="fa-solid fa-location-dot"></i>
        </div>


        <div class="marquee-item">
            <p>Every ride counts</p>
            <svg height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                <path fill="currentColor"
                    d="M277.2 479L282.1 508.2C204.5 492.6 143.9 430.4 130.7 352C203.5 353.6 265.2 406.8 277.2 479zM320 128C391.1 128 453.1 166.6 486.3 224L153.7 224C186.9 166.6 248.9 128 320 128zM362.8 479C374.8 406.8 436.5 353.6 509.3 352C496.1 430.4 435.5 492.7 357.9 508.2L362.8 479zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 272C346.5 272 368 293.5 368 320C368 346.5 346.5 368 320 368C293.5 368 272 346.5 272 320C272 293.5 293.5 272 320 272z" />
            </svg>
        </div>

        <div class="marquee-item">
            <p>Driven by care</p>
            <i class="fa-solid fa-headset"></i>
        </div>

        <div class="marquee-item">
            <p>Move with meaning</p>
            <i class="fa-regular fa-user"></i>
        </div>
        <div class="marquee-item">
            <p>Respect on the go</p>
            <i class="fa-solid fa-location-dot"></i>
        </div>


        <div class="marquee-item">
            <p>Every ride counts</p>
            <svg height="1.4rem" width="1.4rem" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                <path fill="currentColor"
                    d="M277.2 479L282.1 508.2C204.5 492.6 143.9 430.4 130.7 352C203.5 353.6 265.2 406.8 277.2 479zM320 128C391.1 128 453.1 166.6 486.3 224L153.7 224C186.9 166.6 248.9 128 320 128zM362.8 479C374.8 406.8 436.5 353.6 509.3 352C496.1 430.4 435.5 492.7 357.9 508.2L362.8 479zM320 576C461.4 576 576 461.4 576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 461.4 178.6 576 320 576zM320 272C346.5 272 368 293.5 368 320C368 346.5 346.5 368 320 368C293.5 368 272 346.5 272 320C272 293.5 293.5 272 320 272z" />
            </svg>
        </div>

        <div class="marquee-item">
            <p>Driven by care</p>
            <i class="fa-solid fa-headset"></i>
        </div>

        <div class="marquee-item">
            <p>Move with meaning</p>
            <i class="fa-regular fa-user"></i>
        </div>

    </div>
</div>

<div id="pl-22" class="panel-layout">
    <div id="pg-22-0" class="panel-grid panel-no-style">
        <div id="" class="panel-grid-cell w-100">
            <!-- created separate above  -->
            <!-- <div id="" class="so-panel hero_img_section" data-index="0">



                    <div class="so-widget-head-section hero_section_main_wrapper">
                        <section class="section">
                            <div class="container">
                                <div class="row mt-4 mt-md-2 mt-lg-0">
                                    <div class="col-md-6 col-12 section__text">
                                        <h1 class="section__title title--big sr" data-duration="1200"
                                            data-origin="bottom" data-delay="200" data-distance="60px" data-opacity="0">
                                            Fast, Reliable Healthcare Logistics
                                        </h1>

                                        <div class="text sr" data-duration="1200" data-origin="bottom" data-delay="100"
                                            data-distance="60px" data-opacity="0">
                                            Experience seamless delivery designed for the medical world.
                                            Our intelligent platform manages every step — from pickup to drop-off —
                                            ensuring critical supplies, specimens, and equipment arrive safely and on
                                            time.
                                            Precision, care, and compliance drive everything we do.
                                        </div>

                                        <a href="#" class="btn btn_dark_brand shadow-lg text-white rounded-5 px-3 sr"
                                            data-duration="1200" data-origin="bottom" data-delay="200"
                                            data-distance="60px" data-opacity="0">
                                            Schedule a Demo
                                        </a>

                                    </div>
                                    <div class="col-md-6 col-12 position-relative sr" data-duration="1200"
                                        data-delay="1000" data-opacity="0">
                                        <div
                                            class="section__image-wrap  d-flex justify-content-center align-items-center h-100">
                                            <img class="rounded-3 hero_img"
                                                src="https://media.istockphoto.com/id/1846516435/photo/woman-receiving-medicine-at-home.jpg?s=612x612&w=0&k=20&c=m1_h5cIxLobZID2glIEq6d2JTrm4mZLjtL3RoTl9E94="
                                                alt="">
                                        </div>
                                    </div>
                                </div>



                            </div>
                        </section>
                    </div>
                </div> -->
            <div id="panel-22-0-0-1" class="so-panel widget widget_statistic-counter" data-index="1">
                <div class="so-widget-statistic-counter so-widget-statistic-counter-style-d75171398898-22">
                    <section class="section section--statistic-counter section--gray ptsm pbsm"
                        id="statistic-counter">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-md-6 col-12">
                                    <h2 class="section__title title" data-mask data-mask-type="lines"
                                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                        Reliable Medical Deliveries that Save Time and Lives
                                    </h2>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="section__description fs-14 color_444 sr text-white" data-mask
                                        data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        At <strong class>Medigo Logistcs</strong>, precision and trust are at the heart of
                                        every delivery.
                                        From <a href="#" class="color_444 text-white ">critical lab samples</a> to
                                        <strong>life-saving medical
                                            supplies</strong>,
                                        our dedicated network ensures every shipment reaches its destination safely
                                        and on time.
                                        We’re not just moving parcels — <strong>we’re delivering health,
                                            reliability, and care</strong>.
                                    </div>
                                </div>
                            </div>

                            <div class="statistics dots--black sr mt-4" data-reveal data-reveal-type="elegant"
                                data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                <div class="statistics__item">
                                    <div class="statistics__title">
                                        <span class="counter-number " style="color:#fff"
                                            data-target="180000">0</span>+
                                    </div>
                                    <div class="statistics__item-content" data-mask data-mask-type="lines"
                                        data-mask-delay="0.9"  style="color:#fff" data-mask-duration="1.5" data-mask-stagger="0.25">
                                        medical orders successfully delivered
                                    </div>
                                </div>

                                <div class="statistics__item">
                                    <div class="statistics__title">
                                        <span class="counter-number text_primary_dark"  style="color:#fff" data-target="12000">0</span>+
                                    </div>
                                    <div class="statistics__item-content" data-mask data-mask-type="lines"
                                        data-mask-delay="0.9"  style="color:#fff" data-mask-duration="1.5" data-mask-stagger="0.25">
                                        secure routes completed</div>
                                </div>

                                <div class="statistics__item">
                                    <div class="statistics__title">
                                        <span class="counter-number text_primary_dark"  style="color:#fff" data-target="99">0</span>%
                                    </div>
                                    <div class="statistics__item-content"  style="color:#fff" data-mask data-mask-type="lines"
                                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                        client satisfaction & reliability rate
                                    </div>
                                </div>

                                <div class="statistics__item">
                                    <div class="statistics__title">
                                        <span class="counter-number text_primary_dark" style="color:#fff"  data-target="5">0</span>+
                                        years
                                    </div>
                                    <div class="statistics__item-content"  style="color:#fff" data-mask data-mask-type="lines"
                                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                        average industry experience per courier
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>


            <!-- <div id="panel-22-0-0-3" class="so-panel widget widget_our-services-section" data-index="3">
                    <div class="so-widget-our-services-section so-widget-our-services-section-style-d75171398898-22">
                        <section class="section section--our-services section--green" id="our-services">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 col-lg-6">
                                        <h2 class="section-title mb-4 sr" data-duration="1200" data-origin="bottom"
                                            data-delay="100" data-distance="60px">Our Specialized Medical Delivery
                                            Services</h2>

                                        <div class="services d-none d-lg-grid ">
                                            <div class="service">
                                                <div class="service__content  sr" data-duration="1200"
                                                    data-origin="bottom" data-delay="100" data-distance="60px">
                                                    <i
                                                        class="fa-solid fa-bolt service__icon fs-4 text_primary_light"></i>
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
                                                    <i
                                                        class="fa-solid fa-route service__icon fs-4 text_primary_light"></i>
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
                                                    <i
                                                        class="fa-solid fa-truck-medical service__icon fs-4 text_primary_light"></i>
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
                                                    <i
                                                        class="fa-solid fa-calendar-check service__icon fs-4 text_primary_light"></i>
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
                                                <div class="service__content sr" data-duration="1200"
                                                    data-origin="bottom" data-delay="100" data-distance="60px">
                                                    <i
                                                        class="fa-solid fa-bolt service__icon fs-4 text_primary_light"></i>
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
                                                    <i
                                                        class="fa-solid fa-route service__icon fs-4 text_primary_light"></i>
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
                                                    <i
                                                        class="fa-solid fa-truck-medical service__icon fs-4 text_primary_light"></i>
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
                                                    <i
                                                        class="fa-solid fa-calendar-check service__icon fs-4 text_primary_light"></i>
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
                                        <h2 class="section__title title sr mb-5" data-duration="1200"
                                            data-origin="bottom" data-delay="300" data-distance="60px">
                                            What We Deliver
                                        </h2>
                                        <div class="row">
                                            <div class="col-12 col-md-6 sr" data-duration="1200" data-origin="bottom"
                                                data-delay="400" data-distance="60px">
                                                <div class="delivery">
                                                    <h3 class="delivery__title text">Medical Specimens</h3>
                                                    <h3 class="delivery__title text">Blood & Plasma Products</h3>
                                                    <h3 class="delivery__title text">Organs, Cells & Tissues</h3>
                                                    <h3 class="delivery__title text">Clinical Trial Materials</h3>
                                                    <h3 class="delivery__title text">Pharmaceuticals & Vaccines</h3>
                                                    <h3 class="delivery__title text">Medical Devices & Equipment</h3>
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-6 sr" data-duration="1200" data-origin="bottom"
                                                data-delay="500" data-distance="60px">
                                                <div class="section__description">
                                                    <p>From life-saving specimens to precision instruments, we manage
                                                        the secure and compliant transport of vital healthcare materials
                                                        with end-to-end visibility.</p>
                                                    <p>All our couriers are trained in HIPAA and OSHA protocols,
                                                        ensuring complete confidentiality, proper handling, and
                                                        regulatory compliance. Each delivery reinforces trust between
                                                        healthcare providers and their patients.</p>
                                                </div>

                                                <div class="logos">
                                                    <div class="logos__item">
                                                        <img decoding="async" width="317" height="175"
                                                            src="https://www.cargo.health/wp-content/uploads/2024/05/hpaa-logo-color.png"
                                                            class="logos__image img-fluid" alt="HIPAA Compliant" />
                                                    </div>

                                                    <div class="logos__item">
                                                        <img width="59" height="59" decoding="async"
                                                            src="https://www.cargo.health/wp-content/uploads/2024/05/department-of-transportation-usa-color.svg"
                                                            class="logos__image img-fluid"
                                                            alt="U.S. Department of Transportation Certified" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </section>
                    </div>
                </div> -->

            <div id="panel-22-0-0-4" class="so-panel widget widget_order-story-section" data-index="4">
                <div class="so-widget-order-story-section so-widget-order-story-section-style-d75171398898-22">
                    <section class="section section--order-story" id="order-story-section">
                        <div class="container how-to-works-slider_container">
                            <!-- Transforming Every Delivery into a Digital Journey
 -->

                            <h3 class="section__subtitle subtitle sr" data-mask data-mask-type="lines"
                                data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                <span class="title fs-3 title-about"> Smart Care Logistics:</span> <br />
                                <span>From Request to Delivery — Fully Tracked, Secure, and Transparent</span>
                            </h3>

                            <div class="repeater how-to-works-slider trust-sider-dots px-3">
                                <!-- 01 -->
                                <div class="repeater__item sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                    <div class="repeater__icon-wrap">
                                        <i
                                            class="fa-solid fs-3 text_primary_dark fa-clipboard-list repeater__icon"></i>
                                        <div class="repeater__number">01</div>
                                    </div>
                                    <h3 class="repeater__title text fw-bold">Order Creation</h3>
                                    <div class="repeater__description ">
                                        <p>Start your delivery journey in seconds by entering essential pick-up and
                                            drop details, urgency, and handling instructions — all from one simple
                                            dashboard.</p>
                                    </div>
                                </div>

                                <!-- 02 -->
                                <div class="repeater__item sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                    <div class="repeater__icon-wrap">
                                        <i class="fa-solid fs-3 text_primary_dark fa-robot repeater__icon"></i>
                                        <div class="repeater__number">02</div>
                                    </div>
                                    <h3 class="repeater__title fw-bold text">AI-Powered Dispatch</h3>
                                    <div class="repeater__description ">
                                        <p>Our intelligent system instantly assigns the most efficient and qualified
                                            courier, ensuring that your medical delivery is handled by the right
                                            person every time.</p>
                                    </div>
                                </div>

                                <!-- 03 -->
                                <div class="repeater__item sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                    <div class="repeater__icon-wrap">
                                        <i class="fa-solid fs-3 text_primary_dark fa-clock repeater__icon"></i>
                                        <div class="repeater__number">03</div>
                                    </div>
                                    <h3 class="repeater__title fw-bold text">Live Pick-up Tracking</h3>
                                    <div class="repeater__description ">
                                        <p>Stay informed with minute-by-minute updates as our driver approaches the
                                            collection site, providing accurate ETAs for complete transparency and
                                            reliability.</p>
                                    </div>
                                </div>

                                <!-- 04 -->
                                <div class="repeater__item sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                    <div class="repeater__icon-wrap">
                                        <i
                                            class="fa-solid fs-3 text_primary_dark fa-check-to-slot repeater__icon"></i>
                                        <div class="repeater__number">04</div>
                                    </div>
                                    <h3 class="repeater__title fw-bold text">Verified Pick-up</h3>
                                    <div class="repeater__description ">
                                        <p>Each handover is digitally verified, capturing all required data points
                                            and signatures to maintain the integrity of every specimen or package in
                                            transit.</p>
                                    </div>
                                </div>

                                <!-- 05 -->
                                <div class="repeater__item  sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                    <div class="repeater__icon-wrap">
                                        <i class="fa-solid fs-3 text_primary_dark fa-route repeater__icon"></i>
                                        <div class="repeater__number">05</div>
                                    </div>
                                    <h3 class="repeater__title fw-bold text">Real-Time Delivery ETA</h3>
                                    <div class="repeater__description ">
                                        <p>Receive live progress notifications as your delivery makes its way
                                            through the network — ensuring every recipient knows exactly when to
                                            expect arrival.</p>
                                    </div>
                                </div>

                                <!-- 06 -->
                                <div class="repeater__item sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">
                                    <div class="repeater__icon-wrap">
                                        <i
                                            class="fa-solid fs-3 text_primary_dark fa-shield-heart repeater__icon"></i>
                                        <div class="repeater__number">06</div>
                                    </div>
                                    <h3 class="repeater__title fw-bold text">Delivery Assurance</h3>
                                    <div class="repeater__description ">
                                        <p>Once delivered, every item is confirmed, timestamped, and verified
                                            through our secure system — closing the loop on a fully traceable chain
                                            of custody.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </section>
                </div>
            </div>


            <div class="section--gray">
                <div class="testimonial_main_wrapper">
                    <section class="section section--left-image-text" id="left-image-text-section">
                        <div class="container">
                            <div class="row mb-5">
                                <!-- <div class="position-relative mx-auto">

                                        <img src="./assests/images/devices-image/main-app.webp" alt="">
                                    </div> -->
                                <!-- <div class="col-12 sr" data-duration="1200" data-delay="1000" data-opacity="0"> -->
                                <div class="col-12 col-md-6 sr" data-reveal data-reveal-type="elegant"
                                    data-reveal-origin="bottom" data-reveal-delay="0.2" data-reveal-distance="60px">

                                    <div class="position-relative text-center py-5">

                                        <!-- <img class="" src="./assests/images/devices-image/main-app2.png" alt=""> -->
                                        <img src="{{asset('web/assets/images/devices-image/medice-image.png')}}"
                                            data-src="{{asset('web/assets/images/devices-image/medice-image.png')}}" alt="Imagess" class="lazy-image" />


                                        <button class="mt-4 btn bg_primary_dar btn-white-bg px-3"
                                            data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                            data-reveal-duration="1.5">Book Demo</button>
                                    </div>
                                    <!-- <div class="position-relative">
                                         
                                            <div
                                                class="testimonial_img_section__image testimonial_img_position-absolute testimonial_img_posre">
                                                <img src="./assests/images/laptop-demo-white-removebg.png"
                                                    alt="Background Image">
                                            </div>

                                            <div class="testimonial card p-0 pb-4 border-0"
                                                style="height: max-content;">
                                                <div class="testimonial__list card-body flex-fill border-0">

                                                    <div class="testimonial__item flex-fill">
                                                        <div class="testimonial__row">
                                                            <div class="testimonial__image">
                                                                <img class="rounded-5"
                                                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS-kyB2JPzgQbZ1h5hPGeOYD1Qstk0Po8IOGA&s"
                                                                    alt="John Doe" width="150" height="150" />
                                                            </div>
                                                            <div class="testimonial__info">
                                                                <div class="testimonial__title">John Doe</div>
                                                                <div class="testimonial__position">CEO, Medilink
                                                                    Solutions
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="testimonial__content">
                                                            “Partnering with Medigo Logistcs has completely revolutionized
                                                            how
                                                            we manage our medical logistics.
                                                            Their dedicated team ensures every time-sensitive shipment
                                                            arrives on schedule,
                                                            allowing us to focus more on patient outcomes rather than
                                                            delivery concerns.
                                                            The accuracy, transparency, and constant communication they
                                                            provide give our organization confidence in every order.”
                                                        </div>
                                                    </div>

                                                    <div class="testimonial__item flex-fill">
                                                        <div class="testimonial__row">
                                                            <div class="testimonial__image">
                                                                <img class="rounded-5"
                                                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQcpMoW9w2Vjld7lOwUSwWp_X_xtig4AdkaXw&s"
                                                                    alt="Jane Smith" width="150" height="150" />
                                                            </div>
                                                            <div class="testimonial__info">
                                                                <div class="testimonial__title">Jane Smith</div>
                                                                <div class="testimonial__position">Operations Manager,
                                                                    BioTrans Labs</div>
                                                            </div>
                                                        </div>
                                                        <div class="testimonial__content">
                                                            “Medigo Logistcs has set a new benchmark for reliability in
                                                            medical transport.
                                                            Their communication is proactive, their delivery windows are
                                                            precise,
                                                            and their tracking tools make it easy to monitor every stage
                                                            of
                                                            transit.
                                                            Our team has saved hours of coordination time each week
                                                            thanks
                                                            to their seamless, technology-driven workflow.”
                                                        </div>
                                                    </div>

                                                    <div class="testimonial__item flex-fill">
                                                        <div class="testimonial__row">
                                                            <div class="testimonial__image">
                                                                <img class="rounded-5"
                                                                    src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRW6FhncJA57fuJZAgzfnQNBQUxGVmGElTlVw&s"
                                                                    alt="Dr. Mark Lee" width="150" height="150" />
                                                            </div>
                                                            <div class="testimonial__info">
                                                                <div class="testimonial__title">Dr. Mark Lee</div>
                                                                <div class="testimonial__position">Chief Pathologist,
                                                                    Metro
                                                                    Labs</div>
                                                            </div>
                                                        </div>
                                                        <div class="testimonial__content">
                                                            “For critical sample transport, Medigo Logistcs has become an
                                                            integral extension of our operations.
                                                            Their platform streamlines scheduling, provides real-time
                                                            delivery verification,
                                                            and upholds the strictest medical handling standards.
                                                            The combination of efficiency, security, and affordability
                                                            makes
                                                            them a trusted partner for our lab’s most urgent cases.”
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="testimonial__footer card-footer bg-white border-0 pb-0">
                                                    <div class="testimonial__arrows">
                                                        <button class="testimonial__arrow testimonial__arrow--prev">

                                                            <svg class="testimonial__arrow testimonial__arrow--prev slick-arrow"
                                                                role="presentation" width="33" height="33"
                                                                viewBox="0 0 33 33" fill="none"
                                                                xmlns="https://www.w3.org/2000/svg"
                                                                aria-disabled="false" style="">
                                                                <path class="testimonial__arrow-fill"
                                                                    d="M7.53899 17.3192C7.14846 16.9286 7.14846 16.2955 7.53899 15.905L13.9029 9.54099C14.2935 9.15047 14.9266 9.15047 15.3172 9.54099C15.7077 9.93152 15.7077 10.5647 15.3172 10.9552L9.66031 16.6121L15.3172 22.2689C15.7077 22.6594 15.7077 23.2926 15.3172 23.6831C14.9266 24.0737 14.2935 24.0737 13.9029 23.6831L7.53899 17.3192ZM24.2461 17.6121L8.24609 17.6121L8.24609 15.6121L24.2461 15.6121L24.2461 17.6121Z">
                                                                </path>
                                                                <circle class="testimonial__arrow-stroke" cx="16"
                                                                    cy="16" r="15"
                                                                    transform="matrix(4.37114e-08 -1 -1 -4.37114e-08 32.2461 32.6121)"
                                                                    stroke-width="2"></circle>
                                                            </svg>

                                                        </button>
                                                        <button class="testimonial__arrow testimonial__arrow--next">

                                                            <svg class="testimonial__arrow testimonial__arrow--next slick-arrow"
                                                                role="presentation" width="33" height="33"
                                                                viewBox="0 0 33 33" fill="none"
                                                                xmlns="https://www.w3.org/2000/svg"
                                                                aria-disabled="false" style="">
                                                                <path class="testimonial__arrow-fill"
                                                                    d="M24.9532 17.3192C25.3437 16.9286 25.3437 16.2955 24.9532 15.905L18.5892 9.54099C18.1987 9.15047 17.5655 9.15047 17.175 9.54099C16.7845 9.93152 16.7845 10.5647 17.175 10.9552L22.8319 16.6121L17.175 22.2689C16.7845 22.6594 16.7845 23.2926 17.175 23.6831C17.5655 24.0737 18.1987 24.0737 18.5892 23.6831L24.9532 17.3192ZM8.24609 17.6121L24.2461 17.6121L24.2461 15.6121L8.24609 15.6121L8.24609 17.6121Z">
                                                                </path>
                                                                <circle class="testimonial__arrow-stroke" cx="16.2461"
                                                                    cy="16.6121" r="15"
                                                                    transform="rotate(-90 16.2461 16.6121)"
                                                                    stroke-width="2"></circle>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                    <div class="testimonial__counter">1 / 3</div>
                                                </div>
                                            </div>
                                        </div> -->






                                </div>
                                <div class="col-md-6 col-12 text-col">
                                    <!-- <div class=" col-12 text-col"> -->
                                    <h2 class="section__title title sr" data-reveal data-reveal-type="elegant"
                                        data-reveal-origin="bottom" data-reveal-delay="0.2"
                                        data-reveal-distance="60px">
                                        Smarter Deliveries. Human Touch.
                                    </h2>
                                    <div class="section__description sr" data-reveal data-reveal-type="elegant"
                                        data-reveal-origin="bottom" data-reveal-delay="0.2"
                                        data-reveal-distance="60px">
                                        <p class="fs-12">
                                            Experience the future of <strong>medical logistics</strong> with Medigo Logistcs
                                            Health —
                                            where innovation meets compassion. Our intelligent systems ensure every
                                            delivery is <strong>timely, traceable, and secure</strong>, while our
                                            dedicated team
                                            brings a human touch to every mile traveled.
                                            With technology driving precision and care guiding every action,
                                            we make sure <strong>health always arrives on time</strong>.
                                        </p>
                                    </div>

                                    <div class="repeater sr" data-reveal data-reveal-type="elegant"
                                        data-reveal-origin="bottom" data-reveal-delay="0.2"
                                        data-reveal-distance="60px">
                                        <div class="repeater__col fs-14">
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Expert Handling with a Personal Touch <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Your medical shipments are handled by trained professionals who
                                                    combine precision with compassion. Every delivery is treated as
                                                    a mission to protect patient well-being and ensure safe,
                                                    efficient transport. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Peace of Mind <svg class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Stay informed every step of the way with real-time tracking,
                                                    instant notifications, and transparent updates — giving you full
                                                    confidence in your deliveries and operational control. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Comprehensive Compliance <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    We strictly adhere to HIPAA, OSHA, and state regulations,
                                                    maintaining the highest standards of privacy, safety, and
                                                    documentation throughout every stage of the delivery process.
                                                </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Enhanced Security &amp; Accountability <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Our advanced chain-of-custody protocols ensure every handoff is
                                                    verified, logged, and traceable — guaranteeing integrity,
                                                    safety, and accountability for every shipment. </div>
                                            </div>
                                        </div>
                                        <div class="repeater__col fs-14">
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Seamless End-to-End Solution <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    From pickup to proof of delivery, Medigo Logistcs provides a
                                                    complete logistics ecosystem. Place orders easily, track
                                                    progress in real time, and ensure patients receive what they
                                                    need — faster and safer. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Uninterrupted Service &amp; Support <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Enjoy 24/7/365 driver availability and customer support,
                                                    ensuring every medical delivery is completed on time — even
                                                    during emergencies. We make reliability our promise, not just a
                                                    feature. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Cost-Effective Solutions <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Cut operational costs without compromising quality. Medigo Logistcs
                                                    Health’s efficient delivery network and optimized routes offer a
                                                    more affordable alternative to maintaining in-house fleets or
                                                    traditional couriers. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Data-Driven Deliver Insights <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Harness the power of real-time analytics to uncover route
                                                    efficiencies, track performance, and reduce delivery times and
                                                    expenses — empowering smarter, evidence-based logistics
                                                    decisions. </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#"
                                        class="section__btn btn  btn-white-bg rounded-5 px-3 sr"
                                        data-reveal data-reveal-type="elegant" data-reveal-origin="bottom"
                                        data-reveal-delay="0.2" data-reveal-distance="60px">
                                        See it in Action </a>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <section class="section pt-4">
                <div class="container" data-reveal data-reveal-type="elegant" data-reveal-origin="bottom"
                    data-reveal-delay="0.1" data-reveal-distance="60px">
                    <div class="row justify-content-center">

                        <div class="ptsm align-items-center hero_section_main_wrapper row">
                            <div class="logos-slider__title fs-12 col-12">
                                <h2 class="mb-3 sr text text_primary_dark text-wrap text-black">Trusted by Leading Hospitals &
                                    Clinics
                                </h2>
                            </div>
                            <div class="logos-slider col-12">
                                <div class="logos-slider__wrap slider trust-sider-dots ">
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt=""
                                            data-lazy-src="{{asset('web/assets/images/logos/logo-1.jpg')}}" /><noscript><img
                                                decoding="async" src="{{asset('web/assets/images/logos/logo-1.jpg')}}"
                                                class="logos-slider__image img-fluid" alt="1" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt=""
                                            data-lazy-src="{{asset('web/assets/images/logos/800w-Vzs70eymEHI.webp')}}" /><noscript><img
                                                decoding="async" src="{{asset('web/assets/images/logos/800w-Vzs70eymEHI.webp')}}"
                                                class="logos-slider__image img-fluid" alt="2" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img class="logos-slider__image img-fluid"
                                            src="{{asset('web/assets/images/logos/new-york-blood-center.jpg')}}" alt="3">
                                    </div>
                                    <div class="logos-slider__item">
                                        <img class="logos-slider__image img-fluid"
                                            src="{{asset('web/assets/images/logos/northwell-logo.webp')}}" alt="4">
                                    </div>
                                    <div class="logos-slider__item">
                                        <img class="logos-slider__image img-fluid"
                                            src="{{asset('web/assets/images/logos/vls-pharmacy-logo.webp')}}" alt="5">
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="6"
                                            data-lazy-src="{{asset('web/assets/images/logos/abstract-wings-cross-healthcare-icon_1034893-5552.avif')}}" /><noscript><img
                                                decoding="async"
                                                src="{{asset('web/assets/images/logos/abstract-wings-cross-healthcare-icon_1034893-5552.avif')}}"
                                                class="logos-slider__image img-fluid" alt="6" /></noscript>
                                    </div>
                                    <!-- <div class="logos-slider__item bg-none">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="7"
                                            data-lazy-src="{{asset('web/assets/images/logos/hand-drawn-heart-healthcare-logo_23-2150594181.avif')}}" /><noscript><img
                                                decoding="async"
                                                src="{{asset('web/assets/images/logos/hand-drawn-heart-healthcare-logo_23-2150594181.avif')}}"
                                                class="logos-slider__image img-fluid" alt="7" /></noscript>
                                    </div> -->
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="8"
                                            data-lazy-src="{{asset('web/assets/images/logos/pngtree-healthy-lifestyle-logo-featuring-a-person-and-heart-vector-png-image_15444269.png')}}" /><noscript><img
                                                decoding="async"
                                                src="{{asset('web/assets/images/logos/pngtree-healthy-lifestyle-logo-featuring-a-person-and-heart-vector-png-image_15444269.png')}}"
                                                class="logos-slider__image img-fluid" alt="8" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="9"
                                            data-lazy-src="{{asset('web/assets/images/logos/images.jfif')}}" /><noscript><img
                                                decoding="async" src="{{asset('web/assets/images/logos/images.jfif')}}"
                                                class="logos-slider__image img-fluid" alt="9" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="10"
                                            data-lazy-src="{{asset('web/assets/images/logos/sm_5ae8198fec951.png')}}" /><noscript><img
                                                decoding="async" src="{{asset('web/assets/images/logos/sm_5ae8198fec951.png')}}"
                                                class="logos-slider__image img-fluid" alt="10" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="11"
                                            data-lazy-src="{{asset('web/assets/images/logos/images.png')}}" /><noscript><img
                                                decoding="async" src="{{asset('web/assets/images/logos/images.png')}}"
                                                class="logos-slider__image img-fluid" alt="11" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="12"
                                            data-lazy-src="{{asset('web/assets/images/logos/png-transparent-hospital-clinic-medical-logo-cross-symbol-illustration-medical-center-thumbnail.png')}}" /><noscript><img
                                                decoding="async"
                                                src="{{asset('web/assets/images/logos/png-transparent-hospital-clinic-medical-logo-cross-symbol-illustration-medical-center-thumbnail.png')}}"
                                                class="logos-slider__image img-fluid" alt="12" /></noscript>
                                    </div>
                                    <div class="logos-slider__item">
                                        <img decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%20198%20146'%3E%3C/svg%3E"
                                            class="logos-slider__image img-fluid" alt="13"
                                            data-lazy-src="{{asset('web/assets/images/logos/210-2100094_clerical-medical-logo-hd-png-download.png')}}" /><noscript><img
                                                decoding="async"
                                                src="{{asset('web/assets/images/logos/210-2100094_clerical-medical-logo-hd-png-download.png')}}"
                                                class="logos-slider__image img-fluid" alt="13" /></noscript>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>


            <section class="section section--gray">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7 col-lg-7">
                            <div class="tp-testimonial-title-box text-center">
                                <h2 class="section section__tilte title fs-2 mb-3 pb-3 pt-0" data-mask
                                    data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                    data-mask-stagger="0.25">OUR CLIENTS
                                    FEEDBACK
                                </h2>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="testimonial_slider_active h-auto" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">

                    <!-- ITEM 1 -->
                    <div class="testimonial_slider__item h-auto ">
                        <div>
                            <div class="testimonial_shape-1">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="211px" height="133px">
                                        <path fill-rule="evenodd" fill="currentColor"
                                            d="M0.000,132.999 C0.000,132.999 16.793,17.048 211.000,-0.002 L0.000,-0.002 L0.000,132.999 Z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="testimonial-shape2">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="196px" height="310px">
                                        <path fill-rule="evenodd" fill="currentColor"
                                            d="M96.000,309.999 C96.000,309.999 -48.188,165.369 169.000,6.998 C169.000,6.998 -62.000,58.699 17.000,309.999 L96.000,309.999 Z" />
                                        <path fill-rule="evenodd" fill="#fffbfc"
                                            d="M196.000,309.999 C196.000,309.999 -4.000,164.561 196.000,-0.002 C196.000,-0.002 -53.275,136.228 96.000,309.999 L196.000,309.999 Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="testimonial_content_box d-sm-flex align-items-center justify-content-between">
                            <div class="testimonial-avater_box">
                                <div class="tp-testimonial-avater">
                                    <img src="{{asset('web/assets/images/Home_page/client1.jfif')}}"
                                        alt="">
                                </div>
                                <div class="tp-testimonial-avater-icon">
                                    <span><i class="fa fa-quote-right"></i></span>
                                </div>
                            </div>

                            <div class="tp-testimonial-dsc">
                                <div class="tp-testimonial-review mb-15">
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                </div>

                                <p>
                                    “Partnering with Medigo Logistcs has completely transformed how our team manages
                                    time-critical medical shipments. Their dependability removes stress from our
                                    daily operations.”
                                </p>

                                <div class="tp-testimonial-info d-flex align-items-center">
                                    <h3 class="tp-testimonial-title">Annette Black,</h3>
                                    <span class="tp-testimonial-design">CEO, Medilink Solutions</span>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- ITEM 2 -->
                    <div class="testimonial_slider__item h-auto">
                        <div>
                            <div class="testimonial_shape-1">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="211px" height="133px">
                                        <path fill-rule="evenodd" fill="currentColor"
                                            d="M0.000,132.999 0 17.048 211.000,-0.002 0.000,-0.002 Z" />
                                    </svg>
                                </span>
                            </div>
                            <div class="testimonial-shape2">
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="196px" height="310px">
                                        <path fill-rule="evenodd" fill="currentColor"
                                            d="M96.000,309.999 -48.188,165.369 169.000,6.998 -62.000,58.699 Z" />
                                        <path fill-rule="evenodd" fill="#fffbfc"
                                            d="M196.000,309.999 -4.000,164.561 196.000,-0.002 -53.275,136.228 Z" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div class="testimonial_content_box d-sm-flex align-items-center justify-content-between">
                            <div class="testimonial-avater_box">
                                <div class="tp-testimonial-avater">
                                    <img src="{{asset('web/assets/images/Home_page/client2.jfif')}}"
                                        alt="">
                                </div>
                                <div class="tp-testimonial-avater-icon">
                                    <span><i class="fa fa-quote-right"></i></span>
                                </div>
                            </div>

                            <div class="tp-testimonial-dsc">
                                <div class="tp-testimonial-review mb-15">
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                    <span><i class="fas fa-star text_primary_dark"></i></span>
                                </div>

                                <p>
                                    “Medigo Logistcs has set a new reliability benchmark in medical logistics. Their
                                    precision scheduling and real-time tracking tools make daily operations much
                                    smoother.”
                                </p>

                                <div class="tp-testimonial-info d-flex align-items-center">
                                    <h3 class="tp-testimonial-title">James K. Goins,</h3>
                                    <span class="tp-testimonial-design">Operations Manager, BioTrans Labs</span>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- ITEM 3 -->
                    <div class="testimonial_slider__item">
                        <div>
                            <div class="testimonial_shape-1"><span><svg xmlns="http://www.w3.org/2000/svg"
                                        width="211" height="133">
                                        <path fill="currentColor" d="M0 133S16 17 211 0H0z" />
                                    </svg></span></div>
                            <div class="testimonial-shape2"><span><svg xmlns="http://www.w3.org/2000/svg"
                                        width="196" height="310">
                                        <path fill="currentColor" d="M96 310S-48 165 169 7C169 7-62 59 17 310z" />
                                        <path fill="#fff" d="M196 310S-4 165 196 0c0 0-53 136 96 310z" />
                                    </svg></span></div>
                        </div>

                        <div class="testimonial_content_box d-sm-flex align-items-center justify-content-between">
                            <div class="testimonial-avater_box">
                                <div class="tp-testimonial-avater">
                                    <img src="{{asset('web/assets/images/Home_page/client3.jpg')}}" alt="">
                                </div>
                                <div class="tp-testimonial-avater-icon"><span><i
                                            class="fa fa-quote-right"></i></span></div>
                            </div>

                            <div class="tp-testimonial-dsc">
                                <div class="tp-testimonial-review mb-15">
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                </div>

                                <p>
                                    “Their team is extremely responsive. Every shipment arrives exactly as planned,
                                    with detailed verification at every stage.”
                                </p>

                                <div class="tp-testimonial-info d-flex align-items-center">
                                    <h3 class="tp-testimonial-title">Michael Harris,</h3>
                                    <span class="tp-testimonial-design">Director of Logistics, Pathway Labs</span>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- ITEM 4 -->
                    <div class="testimonial_slider__item">
                        <div>
                            <div class="testimonial_shape-1"><span><svg xmlns="http://www.w3.org/2000/svg"
                                        width="211" height="133">
                                        <path fill="currentColor" d="M0 133S16 17 211 0H0z" />
                                    </svg></span></div>
                            <div class="testimonial-shape2"><span><svg xmlns="http://www.w3.org/2000/svg"
                                        width="196" height="310">
                                        <path fill="currentColor" d="M96 310S-48 165 169 7C169 7-62 59 17 310z" />
                                        <path fill="#fff" d="M196 310S-4 165 196 0c0 0-53 136 96 310z" />
                                    </svg></span></div>
                        </div>

                        <div class="testimonial_content_box d-sm-flex align-items-center justify-content-between">
                            <div class="testimonial-avater_box">
                                <div class="tp-testimonial-avater">
                                    <img src="{{asset('web/assets/images/Home_page/client4.jpg')}}" alt="">
                                </div>
                                <div class="tp-testimonial-avater-icon"><span><i
                                            class="fa fa-quote-right"></i></span></div>
                            </div>

                            <div class="tp-testimonial-dsc">
                                <div class="tp-testimonial-review mb-15">
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                </div>

                                <p>
                                    “The consistency and professionalism Medigo Logistcs brings is unmatched.
                                    We’ve seen major improvements in turnaround time.”
                                </p>

                                <div class="tp-testimonial-info d-flex align-items-center">
                                    <h3 class="tp-testimonial-title">Sophia Turner,</h3>
                                    <span class="tp-testimonial-design">Lab Operations Lead</span>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- ITEM 5 -->
                    <div class="testimonial_slider__item">
                        <div>
                            <div class="testimonial_shape-1"><span><svg></svg></span></div>
                            <div class="testimonial-shape2"><span><svg></svg></span></div>
                        </div>

                        <div class="testimonial_content_box d-sm-flex align-items-center justify-content-between">
                            <div class="testimonial-avater_box">
                                <div class="tp-testimonial-avater">
                                    <img src="{{asset('web/assets/images/Home_page/client5.jpg')}}" alt="">
                                </div>
                                <div class="tp-testimonial-avater-icon"><span><i
                                            class="fa fa-quote-right"></i></span></div>
                            </div>

                            <div class="tp-testimonial-dsc">
                                <div class="tp-testimonial-review mb-15">
                                    <i class="fas fa-star text_primary_dark"></i><i
                                        class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i><i
                                        class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                </div>

                                <p>
                                    “Dependable, transparent, efficient — Medigo Logistcsis the partner every medical
                                    facility needs.”
                                </p>

                                <div class="tp-testimonial-info d-flex align-items-center">
                                    <h3 class="tp-testimonial-title">Daniel Lewis,</h3>
                                    <span class="tp-testimonial-design">Chief Technologist, ScanPath Labs</span>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- ITEM 6 -->
                    <div class="testimonial_slider__item">
                        <div>
                            <div class="testimonial_shape-1"><span><svg></svg></span></div>
                            <div class="testimonial-shape2"><span><svg></svg></span></div>
                        </div>

                        <div class="testimonial_content_box d-sm-flex align-items-center justify-content-between">
                            <div class="testimonial-avater_box">
                                <div class="tp-testimonial-avater">
                                    <img src="{{asset('web/assets/images/Home_page/client6.jpg')}}" alt="">
                                </div>
                                <div class="tp-testimonial-avater-icon"><span><i
                                            class="fa fa-quote-right"></i></span></div>
                            </div>

                            <div class="tp-testimonial-dsc">
                                <div class="tp-testimonial-review mb-15">
                                    <i class="fas fa-star text_primary_dark"></i><i
                                        class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i><i
                                        class="fas fa-star text_primary_dark"></i>
                                    <i class="fas fa-star text_primary_dark"></i>
                                </div>

                                <p>
                                    “Their customer service team goes above and beyond. Every request is handled
                                    with urgency and care.”
                                </p>

                                <div class="tp-testimonial-info d-flex align-items-center">
                                    <h3 class="tp-testimonial-title">Emily Carter,</h3>
                                    <span class="tp-testimonial-design">Healthcare Facility Manager</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </section>

             <section class="timeline-section py-5">
                    <div class="container">

                        <div class="timeline-wrapper">

                            <!-- LEFT SIDE (Sticky) -->
                            <div class="timeline-left">

                                <h2 class="fw-medium title mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                    data-mask-duration="1.5" data-mask-stagger="0.25">How We Works</h2>
                                <p class="timeline-desc" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                    We focus on what truly matters—supporting our drivers...
                                </p>
                            </div>



                            <!-- RIGHT SIDE (scroll items) -->
                            <div class="timeline-right">
                                <!-- OVERLAY LINE + PROGRESS -->
                                <div class="timeline-line-wrapper">
                                    <div class="timeline-line-track"></div>
                                    <div class="timeline-line-progress"></div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-circle"></div>
                                    <h3 data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">24/7/365 live driver support</h3>
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">We’re with you every mile...</p>
                                    <img data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                        data-reveal-duration="1.5" class="img-fluid rounded"
                                        src="{{asset('web/assets/images/support-team.jpg')}}" />
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-circle"></div>
                                    <h3 data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">$15 minimum trip</h3>
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">You’ll never ride without fair pay...</p>
                                    <img data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                        data-reveal-duration="1.5" class="img-fluid rounded"
                                        src="{{asset('web/assets/images/driver.jpg')}}" />
                                </div>

                                <div class="timeline-item">
                                    <div class="timeline-circle"></div>
                                    <h3 data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">No commission on driver pay</h3>
                                    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">You keep 100% of your earnings...</p>
                                    <img data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                        data-reveal-duration="1.5" class="img-fluid rounded"
                                        src="{{asset('web/assets/images/driver-2.jpg')}}" />
                                </div>

                            </div>
                        </div>

                    </div>
            </section>



          <section class="section--gray section pb-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <h2 class="section__title title sr" data-mask data-mask-type="lines"
                                    data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                    Medigo Logistcs: <br />Your Trusted Partner in Medical Delivery Excellence
                                </h2>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="section__description sr" data-mask data-mask-type="lines"
                                    data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25" style="color:white">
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
                                <div class="f-health-list" data-reveal-delay="0.5" data-reveal=""
                                    data-reveal-type="elegant" data-reveal-duration="1.5" >

                                    <button
                                        class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1 active" 
                                        data-id="1"  style="background:transparent !important ">
                                        <i class="fa fa-arrow-right"></i> Care-Focused Delivery Standards
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="2">
                                        <i class="fa fa-arrow-right"></i> Expert Healthcare Logistics
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="3">
                                        <i class="fa fa-arrow-right"></i> Smart & Modern Delivery Systems
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="4">
                                        <i class="fa fa-arrow-right"></i> Clear & Honest Cost Structure
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="5">
                                        <i class="fa fa-arrow-right"></i> Certified Medical Transport Fleet
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="6">
                                        <i class="fa fa-arrow-right"></i> Advanced Tech-Driven Solutions
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="7">
                                        <i class="fa fa-arrow-right"></i> Round-the-Clock Client Assistance
                                    </button>

                                    <button class="btns d-flex gap-1 align-items-center text_primary_dark mt-0 pt-1"
                                        data-id="8">
                                        <i class="fa fa-arrow-right"></i>Tailored Medical Logistics Plans
                                    </button>

                                </div>
                            </div>

                            <!-- RIGHT SIDE CONTENT -->
                            <div class="px-0 f-health-wrapper-right">

                                <!-- TAB CONTENT WRAPPER -->
                                <div class="section-hero">

                                    <!-- TAB 1 -->
                                    <div class="tab-box" id="tab-1">
                                        <div class="row g-0 align-items-stretch h-100">

                                            <div class="col-md-6 content-side ps-3 py-3 order-1 order-md-0">
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    We prioritize accuracy and care by delivering healthcare logistics
                                                    backed by
                                                    reliable analysis and patient-focused processes.
                                                </p>

                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    Our team is dedicated exclusively to healthcare transport, ensuring
                                                    safe
                                                    and
                                                    compliant handling of all medical items.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    We streamline healthcare logistics through advanced workflows
                                                    designed
                                                    to
                                                    improve speed, accuracy, and coordination.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    We believe in fair, open pricing—giving clients full clarity and
                                                    predictable
                                                    budgeting without hidden fees.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    Our certified fleet ensures secure, temperature-stable, and timely
                                                    healthcare
                                                    transportation for all medical partners.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    We implement modern tools and connected technologies to maintain
                                                    precision
                                                    across every step of the delivery chain.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    Our support team ensures smooth coordination and dependable
                                                    communication,
                                                    available whenever you need assistance.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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
                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                    data-mask-duration="1.5" data-mask-stagger="0.25">
                                                    We offer fully adaptable logistics solutions built around the unique
                                                    needs of
                                                    hospitals, labs, and medical centers.
                                                </p>
                                                <ul class="points" data-reveal-delay="0.5" data-reveal=""
                                                    data-reveal-type="elegant" data-reveal-duration="1.5">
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


     





            <div id="panel-22-0-0-6" class="so-panel widget widget_healthcare-industry-section" data-index="6">
                <div
                    class="so-widget-healthcare-industry-section so-widget-healthcare-industry-section-style-d75171398898-22">
                    <section class="section section--healthcare-industry" id="healthcare-industry-section">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-lg-6 text-col">
                                    <h2 class="section__title title sr" data-mask data-mask-type="lines"
                                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                                        The Complete Medical Delivery Platform for Modern Healthcare
                                    </h2>

                                    <div class="section__subtitle text color_444 sr" data-mask
                                        data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                                        data-mask-stagger="0.25">
                                        Your Reliable Partner for Medical Logistics Across the Northeast &amp;
                                        Mid-Atlantic
                                    </div>

                                    <div class="section__description sr" data-reveal data-reveal-type="elegant"
                                        data-reveal-origin="bottom" data-reveal-delay="0.2"
                                        data-reveal-distance="60px">
                                        <p>
                                            With a dynamic network of over 80 strategically located drivers
                                            throughout the
                                            Northeast and Mid-Atlantic, our flexible “floating courier” system
                                            ensures
                                            fast, dependable, and secure
                                            <a class="color_444" href="#">medical
                                                courier services</a>
                                            for healthcare facilities, laboratories, pharmacies, and patients.
                                            Every delivery is backed by precision, professionalism, and a commitment
                                            to patient care.
                                        </p>
                                    </div>

                                    <div class="repeater sr" data-reveal data-reveal-type="elegant"
                                        data-reveal-origin="bottom" data-reveal-delay="0.2"
                                        data-reveal-distance="60px">
                                        <div class="repeater__col">
                                            <div class=" hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Healthcare Providers &amp; Clinics <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class=" hover-expand__content">
                                                    Our service ensures timely and secure delivery of lab samples,
                                                    medical records, and essential supplies, enhancing patient care
                                                    through efficient logistics support. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Hospitals &amp; Health Systems <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    We offer comprehensive logistics solutions for hospitals,
                                                    including emergency deliveries, interdepartmental transfers, and
                                                    the transport of sensitive specimens, ensuring continuity of
                                                    care. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Medical Laboratories <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Specializing in the transport of lab samples, our couriers
                                                    maintain the integrity of specimens with strict adherence to
                                                    temperature controls and handling protocols, facilitating
                                                    accurate and timely results. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Biotech &amp; Pharma <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Our couriers provide critical support for the biotech and
                                                    pharmaceutical industries, handling sensitive materials,
                                                    clinical trial logistics, and regulatory compliance with
                                                    precision and care. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Blood Banks <svg class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    With specialized transport solutions for blood and blood
                                                    products, we ensure these critical materials are delivered under
                                                    the required conditions, supporting life-saving transfusions and
                                                    treatments. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Fertility Clinics <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Recognizing the sensitivity of reproductive materials, our
                                                    services offer secure and compassionate handling of specimens,
                                                    ensuring they reach their destination in optimal condition.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="repeater__col">
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Care Facilities &amp; Nursing Homes <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    We support the unique needs of long-term care facilities by
                                                    providing reliable delivery of lab specimens and
                                                    pharmaceuticals, enhancing the quality of care for residents.
                                                </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Dental Laboratories <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Our courier services cater to dental labs with prompt and
                                                    careful transport of dental molds, equipment, and supplies,
                                                    ensuring dental practices can provide timely patient care.
                                                </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Infusion Centers <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    We facilitate the critical delivery of medications and supplies
                                                    to infusion centers, ensuring patients receive their treatments
                                                    without delay in a controlled environment. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Specialty Pharmacies <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Our services are tailored to specialty pharmacies, offering
                                                    secure, temperature-controlled transport of high-cost
                                                    medications, ensuring they reach patients in perfect condition.
                                                </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Veterinary Clinics <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Extending our services to veterinary clinics, we ensure timely
                                                    delivery of veterinary samples, medications, and supplies,
                                                    supporting the health and well-being of animals. </div>
                                            </div>
                                            <div class="hover-expand pb-2">
                                                <button class="repeater__title">
                                                    <svg class="repeater__icon repeater__icon--desktop"
                                                        role="presentation" width="25" height="25"
                                                        viewBox="0 0 25 25" fill="none"
                                                        xmlns="https://www.w3.org/2000/svg">
                                                        <circle cx="12.2461" cy="12.0989" r="11"
                                                            stroke="var(--brand-light)" stroke-width="2" />
                                                        <path d="M17.4453 9.5791L11.1929 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.04883 11.6887L11.1917 15.8315"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                    </svg>
                                                    Research Institutions <svg
                                                        class="repeater__icon repeater__icon--mobile"
                                                        role="presentation" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                            stroke-width="2" />
                                                        <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                            stroke="var(--brand-light)" stroke-width="2"
                                                            stroke-linecap="round" />
                                                        <path d="M7.5 12L16.5 12" stroke="var(--brand-light)"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </button>
                                                <div class="hover-expand__content">
                                                    Supporting the advancement of medical research, our couriers
                                                    provide secure and efficient transport of research samples and
                                                    sensitive materials, contributing to scientific breakthroughs
                                                    and innovation. </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 section__image-wrap sr position-relative overflow-hidden"
                                    data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                    data-reveal-duration="1.5">

                                    <!-- Main Image -->
                                    <div class="position-relative">
                                        <!-- <picture decoding="async" class="section__image img-fluid">
                                            <source type="image/webp"
                                                data-lazy-srcset="https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car.jpg.webp 1550w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-300x263.jpg.webp 300w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-1024x898.jpg.webp 1024w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-768x673.jpg.webp 768w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-1536x1347.jpg.webp 1536w"
                                                sizes="(max-width: 1550px) 100vw, 1550px" />
                                            <img decoding="async" width="1550" height="1359"
                                                src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%201550%201359'%3E%3C/svg%3E"
                                                alt="A map with numerous car icons indicating the locations of Medigo Logistcs medical couriers across a region."
                                                data-lazy-srcset="https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car.jpg 1550w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-300x263.jpg 300w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-1024x898.jpg 1024w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-768x673.jpg 768w, https://www.cargo.health/wp-content/uploads/2024/05/maps-with-car-1536x1347.jpg 1536w"
                                                data-lazy-sizes="(max-width: 1550px) 100vw, 1550px"
                                                data-lazy-src="wp-content/uploads/2024/05/maps-with-car.jpg" />
                                        </picture> -->
                                        <div >
                                            <img class="section__image img-fluid" src="{{asset('web/assets/images/Home_page/maps-with-car.jpg.webp')}}" alt="">
                                        </div>

                                        <!-- Car Images (keep old classes) -->
                                        <img width="52" height="42" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2052%2042'%3E%3C/svg%3E"
                                            class="section__image-car section__image-car--1 position-absolute"
                                            style="top:10%; left:20%;" alt="car"
                                            data-lazy-src="{{asset('web/assets/images/Home_page/car-light-blue.svg')}}" />

                                        <!-- 2nd car: half inside, half outside bottom-left -->
                                        <img width="52" height="42" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2052%2042'%3E%3C/svg%3E"
                                            class="section__image-car section__image-car--2 position-absolute"
                                            style="bottom:-21px; left:0;" alt="car"
                                            data-lazy-src="{{asset('web/assets/images/Home_page/blue-car.svg')}}" />

                                        <img width="52" height="42" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2052%2042'%3E%3C/svg%3E"
                                            class="section__image-car section__image-car--3 position-absolute"
                                            style="top:30%; left:60%;" alt="car"
                                            data-lazy-src="{{asset('web/assets/images/Home_page/car-light-blue.svg')}}" />

                                        <img width="52" height="42" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2052%2042'%3E%3C/svg%3E"
                                            class="section__image-car section__image-car--4 position-absolute"
                                            style="top:50%; left:40%;" alt="car"
                                            data-lazy-src="{{asset('web/assets/images/Home_page/blue-car.svg')}}" />

                                        <img width="52" height="42" decoding="async"
                                            src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2052%2042'%3E%3C/svg%3E"
                                            class="section__image-car section__image-car--5 position-absolute"
                                            style="top:70%; left:70%;" alt="car"
                                            data-lazy-src="{{asset('web/assets/images/Home_page/car-light-blue.svg')}}" />
                                        <!-- Info Box -->
                                        <div class="section__info position-absolute bottom-0 start-0 ">
                                            <div class="section__info-title title--medium sr">
                                                <span class="counter-number " style="color:#239cab"
                                                    data-target="40">0</span>+
                                            </div>
                                            <div class="section__info-text">
                                                full-time medical couriers and growing!
                                            </div>
                                        </div>
                                    </div>


                                </div>

                            </div>
                        </div>
                    </section>
                </div>
            </div>




        </div>
    </div>
</div>


<script src="{{ asset('web/assets/js/gsap.js')}}"></script>
<script src="{{asset('web/assets/js/index.js')}}"></script>







<!-- 
<script>
    document.addEventListener("DOMContentLoaded", function () {
     
        const sr = ScrollReveal();

      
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

    $(document).ready(function() {
        $("#hide-show-menu").on("click", function() {
            $("body").toggleClass("mobile-menu-active");
        });
    });

    const lenis = new Lenis({
        autoRaf: true,
        lerp: 0.1,
        wheelMultiplier: 0.7,
    });
    lenis.start();

    const button = document.querySelector("#toggle");
    const modal = document.querySelector("#modal");

    let isOpened = false;

    function update() {
        lenis.start();
        if (isOpened) {
            lenis.stop();
        } else {
            lenis.start();
        }
    }

    update();
</script> -->

<script type="text/javascript">
    $(document).ready(function() {
        let dots = false;
        if (window.innerWidth < 767) {
            dots = true;
        }
        $('.slider').slick({
            infinite: true, 
            speed: 500, 
            slidesToShow: 7, // Number of slides to show
            slidesToScroll: 1, // Number of slides to scroll
            autoplay: true, // Enable autoplay
            autoplaySpeed: 2000, // Autoplay interval
            dots: dots,
            control: false,
            arrows: false,
            responsive: [{
                    breakpoint: 1500,
                    settings: {
                        slidesToShow: 8,
                    }
                },
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 7,
                    }
                },
                {
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 6,
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 4,
                    }
                }
            ]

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
    $(document).ready(function() {
        const $slider = $('.testimonial__list');
        const $counter = $('.testimonial__counter');

        $slider.on('init reInit afterChange', function(event, slick, currentSlide) {
            const i = (currentSlide ? currentSlide : 0) + 1;
            $counter.text(i + ' / ' + slick.slideCount);
        });

        $slider.slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            prevArrow: $('.testimonial__arrow--prev'),
            nextArrow: $('.testimonial__arrow--next'),
            dots: false,
            infinite: true,
            speed: 600,
            autoplay: true,
            autoplaySpeed: 5000,
            adaptiveHeight: true

        });
    });
</script>

<script>
    $(document).ready(function() {
        if (window.innerWidth < 992) {
            $('.services-slider').removeClass("services");
            $('.services-slider').slick({
                dots: true,
                arrows: false,
                infinite: false,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 4,
                responsive: [{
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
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

    $(document).ready(function() {
        const $expandItems = $('.hover-expand');

        // Toggle on click
        $expandItems.on('click', function(e) {
            e.stopPropagation();
            const $this = $(this);

            // Close others
            $expandItems.not($this).removeClass('active');

            // Toggle this one
            $this.toggleClass('active');
        });

        // Click outside closes all
        $(document).on('click', function() {
            $expandItems.removeClass('active');
        });
    });

    $(document).ready(function() {

        let dots = false;
        if (window.innerWidth < 1200) {
            dots = true;
        }
        $('.how-to-works-slider').slick({
            slidesToShow: 6, // max items for large screens
            slidesToScroll: 1,
            arrows: false,
            dots: dots,
            infinite: false,
            responsive: [{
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
    //   $(".repeater__content").hover(
    //     function () {
    //       // Mouse enter — show the description
    //       $(this).find(".repeater__description").removeClass("d-none").addClass("d-block");
    //     },
    //     function () {
    //       // Mouse leave — hide the description
    //       $(this).find(".repeater__description").removeClass("d-block").addClass("d-none");
    //     }
    //   );
    // });

    $(document).ready(function() {
        if (window.innerWidth < 960) {
            $(".repeater__item").hover(
                function() {
                    $(this).closest(".repeater__content").addClass("active");
                },
                function() {
                    $(this).closest(".repeater__content").removeClass("active");
                }
            );
        }

    });


    // let lastScrollY = window.scrollY;
    // const header = document.querySelector('.header');
    // const headerHeight = header.offsetHeight; // Get the header height

    // window.addEventListener('scroll', function() {
    //     const scrollTop = window.scrollY;

    //     // Add or remove 'header_sticky' class based on scroll position
    //     if (scrollTop > headerHeight) {
    //         header.classList.add('header_sticky');
    //     } else {
    //         header.classList.remove('header_sticky');
    //     }

    //     // Change 'top' property based on scroll direction
    //     if (scrollTop > lastScrollY) {
    //         // Scrolling DOWN
    //         header.style.top = "-44px"; // Hide header
    //     } else {
    //         // Scrolling UP
    //         header.style.top = "0"; // Show header
    //     }

    //     lastScrollY = scrollTop; // Update the scroll position for next scroll event
    // });



    $('.testimonial_slider_active').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        arrows: false,
        dots: true,
        autoplay: true,
        autoplaySpeed: 2200,
        responsive: [{
                breakpoint: 1200,
                settings: {
                    slidesToShow: 2,
                }
            },
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                }
            }
        ],
    });
</script>


<script>
    $(document).ready(function() {

        $(".f-health-list button").on("click", function() {

            let id = $(this).data("id");

            $(".f-health-list button").removeClass("active");
            $(this).addClass("active");

            $(".tab-box").addClass("d-none");
            $("#tab-" + id).removeClass("d-none");
        });

    });
</script>





@endsection



@section('jscontent')






@endsection