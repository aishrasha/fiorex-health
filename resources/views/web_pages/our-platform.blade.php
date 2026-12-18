@extends('layout.master')
@section('content')
    <style>
        /* Scoped theme styles for the features accordion */
        #platform-features .accordion-button {
            background:  var(--bg-main);
            color: #fff;
            border: none;
        }

        #platform-features .accordion-button.collapsed {
            background: transparent;
            color: var(--brand-light, #0d6efd);
        }

        #platform-features .accordion-button:focus {
            box-shadow: none;
        }

        .laptop-wrapper {
            position: relative;
            display: inline-block;
            max-width: 620px;
        }

        .laptop-wrapper img {
            width: 100%;
            display: block;
        }

        .laptop-video {
            position: absolute;

            /* 👇 Adjust these values to fit screen perfectly */
            top: 4%;
            left: 18%;
            width: 64%;
            height: 64%;

            object-fit: contain;
            /* background: #000;  */
            border-radius: 6px;
        }
    </style>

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

    <section class="platform-section py-5">
        <div class="container">
            <div class="row text-start mb-5">
                <div class="col-lg-12 sr">
                    <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">The Medigo Logistcs
                        Platform</h2>
                    <p class="color_444 fs-16" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        A unified technology backbone built for healthcare logistics.
                        From real-time tracking to secure data exchange, our platform ensures every delivery runs with
                        speed, transparency, and trust.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="platform-card p-4 text-center h-100">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-satellite-dish"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Real-Time Tracking</h5>
                        <p>
                            Get instant visibility into every delivery. Live GPS tracking ensures clinics, labs, and
                            patients always know where their samples are.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="platform-card p-4 text-center h-100">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Secure Data Management</h5>
                        <p>
                            All medical data is encrypted end-to-end, maintaining HIPAA-grade security and compliance
                            for every exchange and report.
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="platform-card p-4 text-center h-100">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-robot"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Smart Dispatch Automation</h5>
                        <p>
                            AI-driven route optimization automatically assigns the best driver, cutting down delivery
                            times and maximizing daily efficiency.
                        </p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="platform-card p-4 text-center h-100">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Analytics Dashboard</h5>
                        <p>
                            Monitor KPIs like delivery time, distance, and service quality through a central analytics
                            hub built for admins and labs.
                        </p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="platform-card p-4 text-center h-100">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-plug"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Seamless Integrations</h5>
                        <p>
                            Connect easily with hospital and laboratory systems using our secure APIs — ensuring data
                            consistency across all partners.
                        </p>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="platform-card p-4 text-center h-100">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Privacy & Reliability</h5>
                        <p>
                            Every system is built with redundancy, encryption, and constant monitoring — ensuring
                            uptime, safety, and trust 24/7.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section py-3 py-md-4" id="platform-features">
        <div class="container">

            <!-- Section Heading (tighter spacing) -->
            <div class="row mb-4">
                <div class="col-lg-7">

                    <h2 class="fw-light mb-3">
                        Unparalleled Features, Unmatched Benefits
                    </h2>

                    <p class="color_444 mb-0">
                        Experience a simpler, smarter way to manage logistics with features built to streamline <br>
                        operations
                        and support your medical courier needs in one powerful platform.
                    </p>

                </div>
            </div>

            <div class="row align-items-center g-3">

                <!-- LEFT SIDE - ACCORDION -->
                <div class="col-lg-6">

                    <div class="accordion" id="featuresAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne">One-Click Magic: Simplify Your Scheduling</button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#featuresAccordion">
                                <div class="accordion-body">Transform cumbersome tasks into seamless experiences with our
                                    one-click scheduling feature, eliminating delays and headaches.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">The Ultimate Control Center: Real-Time Tracking </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#featuresAccordion">
                                <div class="accordion-body">Maintain unbroken visibility from pickup to delivery, assuring
                                    the safety and integrity of every package.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">Immaculate Chain of Custody: Ensuring Safety and
                                    Compliance </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse"
                                data-bs-parent="#featuresAccordion">
                                <div class="accordion-body">Ensure compliance with secure documentation and digital proof
                                    of delivery.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour">Smart Dispatch &amp; Route Optimization</button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse"
                                data-bs-parent="#featuresAccordion">
                                <div class="accordion-body">AI-powered automation assigns the best courier and optimizes
                                    routes for faster deliveries.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive">Route Optimization: Maximizing Efficiency </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse"
                                data-bs-parent="#featuresAccordion">
                                <div class="accordion-body"> Leverage our AI technology for dynamic route adjustments,
                                    ensuring quick, cost-effective, and compliant deliveries.</div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSix">Data-Driven Excellence: Compliance and Quality
                                    Assurance</button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse"
                                data-bs-parent="#featuresAccordion">
                                <div class="accordion-body">Adhere to compliance and quality standards effortlessly with
                                    our platform's comprehensive data collection and secure chain of custody.</div>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE - IMAGE -->
                {{-- <div class="col-lg-6 text-center">
                    <img src="{{ asset('web/assets/images/home_page/laptop-demo-grey.png.webp') }}"
                        class="img-fluid rounded shadow-sm" alt="Platform Preview" style="max-width:520px;">
                </div> --}}
                <div class="col-lg-6 text-center">
                    <div class="laptop-wrapper">

                        <!-- Laptop Frame Image -->
                        <img src="{{ asset('web/assets/images/Home_page/laptop-demo-grey.png.webp') }}" class="img-fluid"
                            alt="Platform Preview">

                        <!-- Video -->
                        <video class="laptop-video" autoplay muted loop playsinline>
                            <source src="{{ asset('web/assets/video/Dashboard.webm') }}" type="video/webm">
                        </video>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <div id="panel-22-0-0-1" class="so-panel widget widget_statistic-counter" data-index="1">
        <div class="so-widget-statistic-counter so-widget-statistic-counter-style-d75171398898-22">
            <section class="section section--statistic-counter ptsm pbsm" id="statistic-counter">
                <div class="container">
                    <div class="statistics dots--black sr mt-4">
                        <div class="statistics__item">
                            <div class="statistics__title">
                                <span class="counter-number text_primary_dark" data-target="180000">0</span>+
                            </div>
                            <div class="statistics__item-content">medical orders successfully delivered
                            </div>
                        </div>

                        <div class="statistics__item">
                            <div class="statistics__title">
                                <span class="counter-number text_primary_dark" data-target="12000">0</span>+
                            </div>
                            <div class="statistics__item-content">secure routes completed</div>
                        </div>

                        <div class="statistics__item">
                            <div class="statistics__title">
                                <span class="counter-number text_primary_dark" data-target="25">0</span>%
                            </div>
                            <div class="statistics__item-content">
                                cost savings achieved for clients
                            </div>
                        </div>

                        <div class="statistics__item">
                            <div class="statistics__title">
                                <span class="counter-number text_primary_dark" data-target="98">0</span>%
                            </div>
                            <div class="statistics__item-content">
                                on-time delivery performance rate
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>


    <div id="panel-22-0-0-6" class="so-panel widget widget_healthcare-industry-section" data-index="6">
        <div class="so-widget-healthcare-industry-section so-widget-healthcare-industry-section-style-d75171398898-22">
            <section class="section section--healthcare-industry section--gray" id="healthcare-industry-section">

                <div class="container">
                    <h2 class="section__title title sr " data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Benefits of the Medigo Logistcs Platform
                    </h2>
                    <div class="row">
                        <!-- <div class="col-12 text-col">


                                                            <div class="section__subtitle text color_444 sr" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                                data-mask-duration="1.5" data-mask-stagger="0.25">
                                                                Smarter, Faster, and Safer Healthcare Logistics — All in One Place
                                                            </div>

                                                            <div class="section__description sr" >
                                                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                                                                data-mask-duration="1.5" data-mask-stagger="0.25">
                                                                    The Medigo Logistcs Platform empowers healthcare networks with intelligent delivery
                                                                    tools and transparent data systems.
                                                                    From automated dispatching to real-time tracking and compliance-ready reporting,
                                                                    every feature is built to simplify
                                                                    logistics, improve efficiency, and enhance patient outcomes.
                                                                </p>
                                                            </div>

                                                            <div class="sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                                                data-reveal-duration="1.5">
                                                                <div class="repeater__col">
                                                                    <div class=" hover-expand pb-2">
                                                                        <button class="repeater__title">
                                                                            <svg class="repeater__icon repeater__icon--desktop" role="presentation"
                                                                                width="25" height="25" viewBox="0 0 25 25" fill="none"
                                                                                xmlns="https://www.w3.org/2000/svg">
                                                                                <circle cx="12.2461" cy="12.0989" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path d="M17.4453 9.5791L11.1929 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                                <path d="M7.04883 11.6887L11.1917 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                            </svg>
                                                                            Real-Time Visibility & Tracking <svg
                                                                                class="repeater__icon repeater__icon--mobile" role="presentation"
                                                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                                                    stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                                <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                            </svg>
                                                                        </button>
                                                                        <div class=" hover-expand__content">
                                                                            Gain live insights into every delivery with GPS-enabled tracking and
                                                                            automated updates.
                                                                            Clinics, labs, and patients can monitor each courier in real time, ensuring
                                                                            trust and transparency. </div>
                                                                    </div>
                                                                    <div class="hover-expand pb-2">
                                                                        <button class="repeater__title">
                                                                            <svg class="repeater__icon repeater__icon--desktop" role="presentation"
                                                                                width="25" height="25" viewBox="0 0 25 25" fill="none"
                                                                                xmlns="https://www.w3.org/2000/svg">
                                                                                <circle cx="12.2461" cy="12.0989" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path d="M17.4453 9.5791L11.1929 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                                <path d="M7.04883 11.6887L11.1917 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                            </svg>
                                                                            Automated Dispatch & Route Optimization<svg
                                                                                class="repeater__icon repeater__icon--mobile" role="presentation"
                                                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                                                    stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                                <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                            </svg>
                                                                        </button>
                                                                        <div class="hover-expand__content">
                                                                            Intelligent automation matches the right courier with each delivery based on
                                                                            urgency, location,
                                                                            and traffic — reducing delays and optimizing operational costs across your
                                                                            healthcare network. </div>
                                                                    </div>
                                                                    <div class="hover-expand pb-2">
                                                                        <button class="repeater__title">
                                                                            <svg class="repeater__icon repeater__icon--desktop" role="presentation"
                                                                                width="25" height="25" viewBox="0 0 25 25" fill="none"
                                                                                xmlns="https://www.w3.org/2000/svg">
                                                                                <circle cx="12.2461" cy="12.0989" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path d="M17.4453 9.5791L11.1929 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                                <path d="M7.04883 11.6887L11.1917 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                            </svg>
                                                                            Compliance & Secure Data Exchange <svg
                                                                                class="repeater__icon repeater__icon--mobile" role="presentation"
                                                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                                                    stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                                <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                            </svg>
                                                                        </button>
                                                                        <div class="hover-expand__content">
                                                                            Built with healthcare in mind, Medigo Logistcs adheres to strict HIPAA
                                                                            compliance standards,
                                                                            ensuring every delivery and data exchange remains secure, auditable, and
                                                                            compliant. </div>
                                                                    </div>
                                                                    <div class="hover-expand pb-2">
                                                                        <button class="repeater__title">
                                                                            <svg class="repeater__icon repeater__icon--desktop" role="presentation"
                                                                                width="25" height="25" viewBox="0 0 25 25" fill="none"
                                                                                xmlns="https://www.w3.org/2000/svg">
                                                                                <circle cx="12.2461" cy="12.0989" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path d="M17.4453 9.5791L11.1929 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                                <path d="M7.04883 11.6887L11.1917 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                            </svg>
                                                                            Data Analytics & Reporting <svg
                                                                                class="repeater__icon repeater__icon--mobile" role="presentation"
                                                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                                                    stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                                <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                            </svg>
                                                                        </button>
                                                                        <div class="hover-expand__content">
                                                                            Access detailed reports on turnaround time, route efficiency, and delivery
                                                                            performance.
                                                                            Empower administrators to make data-driven decisions that improve operations
                                                                            and service quality. </div>
                                                                    </div>
                                                                    <div class="hover-expand pb-2">
                                                                        <button class="repeater__title">
                                                                            <svg class="repeater__icon repeater__icon--desktop" role="presentation"
                                                                                width="25" height="25" viewBox="0 0 25 25" fill="none"
                                                                                xmlns="https://www.w3.org/2000/svg">
                                                                                <circle cx="12.2461" cy="12.0989" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path d="M17.4453 9.5791L11.1929 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                                <path d="M7.04883 11.6887L11.1917 15.8315" stroke="var(--brand-light)"
                                                                                    stroke-width="2" stroke-linecap="round" />
                                                                            </svg>
                                                                            Scalable for Any Healthcare Network <svg
                                                                                class="repeater__icon repeater__icon--mobile" role="presentation"
                                                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                                xmlns="http://www.w3.org/2000/svg">
                                                                                <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                                                    stroke-width="2" />
                                                                                <path class="repeater__icon-path" d="M12 7.5L12 16.5"
                                                                                    stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                                <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                                                    stroke-linecap="round" />
                                                                            </svg>
                                                                        </button>
                                                                        <div class="hover-expand__content">
                                                                            Whether managing a single lab or a multi-hospital system, the Medigo Logistcs
                                                                            platform scales seamlessly
                                                                            to meet your organization’s logistics needs — today and as you grow. </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div> -->
                        <div class="container my-5">
                            <div class="row g-4">

                                <!-- Column 1 -->
                                <div class="col-md-3 col-sm-6 " data-reveal-delay="0.5" data-reveal=""
                                    data-reveal-type="elegant" data-reveal-duration="1.5">
                                    <div class="p-3 border rounded-3 h-100 text-center">
                                        <h5 class="fw-bold mb-2 title fs-5">Client Login</h5>
                                        <p class="text-white">Access your Medigo Logistcs client dashboard and manage
                                            deliveries.
                                        </p>
                                        <a href="{{ route('login') }}" class="fx-btn w-100">
                                            Client login <i class="fa-solid fa-arrow-right arrow"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Column 2 -->
                                <div class="col-md-3 col-sm-6 " data-reveal-delay="0.5" data-reveal=""
                                    data-reveal-type="elegant" data-reveal-duration="1.5">
                                    <div class="p-3 border rounded-3 h-100 text-center">
                                        <h5 class="fw-bold mb-2 title fs-5">Become a Driver</h5>
                                        <p class="text-white">Join our medical delivery fleet and start earning today.
                                        </p>
                                        <a href="#" class="fx-btn w-100">
                                            Become a Driver <i class="fa-solid fa-arrow-right arrow"></i>
                                        </a>

                                    </div>
                                </div>

                                <!-- Column 3 -->
                                <div class="col-md-3 col-sm-6 " data-reveal-delay="0.5" data-reveal=""
                                    data-reveal-type="elegant" data-reveal-duration="1.5">
                                    <div class="p-3 border rounded-3 h-100 text-center">
                                        <h5 class="fw-bold mb-2 title fs-5">Get a Demo</h5>
                                        <p class="text-white">Explore Medigo Logistcs logistics platform in action.</p>
                                        <a href="{{ route('demo') }}" class="fx-btn w-100">
                                            Get a Demo <i class="fa-solid fa-arrow-right arrow"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Column 4 -->
                                <div class="col-md-3 col-sm-6 " data-reveal-delay="0.5" data-reveal=""
                                    data-reveal-type="elegant" data-reveal-duration="1.5">
                                    <div class="p-3 border rounded-3 h-100 text-center">
                                        <h5 class="fw-bold mb-2 title fs-5">Lets Order</h5>
                                        <p class="text-white">Submit your service request and our team will contact you.
                                        </p>
                                        <button class="fx-btn w-100" data-bs-toggle="modal"
                                            data-bs-target="#inquiryModal">
                                            Lets Order <i class="fa-solid fa-arrow-right arrow"></i>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-12 section__image-wrap sr position-relative overflow-hidden pb-4"
                            data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                            data-reveal-duration="1.5">
                            <!-- <div class="position-relative mx-auto">
                                                                <img src="./assests/images/laptop-demo-white.png-no-bg.png" alt="Laptop"
                                                                    class="laptop-image">

                                                                <div class="video-container">
                                                                    <video class="video" autoplay muted loop playsinline>
                                                                        <source src="./assests/images/dashboard-video-1.mp4" type="video/mp4">
                                                                        Your browser does not support the video tag.
                                                                    </video>
                                                                </div>

                                                            </div> -->
                            <div class="position-relative mx-auto">

                                <img src="{{ asset('web/assets/images/devices-image/medice--image.png') }}" alt="">
                            </div>
                        </div>
                    </div>

                </div>
        </div>
        </section>
    </div>
    </div>
@endsection




@section('jscontent')
@endsection
