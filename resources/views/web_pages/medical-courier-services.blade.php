@extends('layout.master')
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <img src="{{ asset('web/assets/images/delivery-boy.jpg') }}" alt="Medical Courier"
                            class="img-fluid rounded img__shape9 shadow-sm">
                    </div>
                </div>

                <!-- Right Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Your One-Stop-Shop:
                        <br>Precision, Reliability,
                        and Care for Medical Deliveries
                    </h2>
                    <p class="color_444 mb-4 " data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        At MediGO logistic, we understand that traditional courier services fall short of addressing the
                        unique demands of the healthcare industry. This has led us to create a custom courier service
                        specifically tailored to assist medical institutions with both urgent emergencies and the everyday
                        logistical needs of healthcare providers.
                    </p>
                    {{-- <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        We go beyond transportation. Our trained couriers uphold strict compliance standards and
                        handle every delivery with care, ensuring every specimen, medication, or medical supply
                        reaches its destination on time and intact.
                        With MediGO Logistcs, logistics becomes a seamless extension of patient care.
                    </p> --}}
                </div>
            </div>

            <div class="row align-items-center">

                <!-- Left Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                        Your Trusted Partner in Healthcare Logistics
                    </h1>

                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        We strive to be your first choice in medical logistics, with a focus on reliability and patient
                        care. Our goal is to become an indispensable part of your healthcare delivery. This dedication stems
                        from a compelling story behind our inception, with an operations team that lives and breathes our
                        common mission.
                    </p>

                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        This unique blend of dedication, coverage, and professionalism positions us as a critical support
                        system, propelling healthcare logistics forward.
                    </p>
                </div>

                <!-- Right Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <img src="{{ asset('web/assets/images/Home_page/handshake-Cover.jpg') }}" alt="Medical Courier"
                            class="img-fluid rounded img__shape9 shadow-sm">
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Section 2: Left image, right content -->
    <div id="panel-22-0-0-3" class="so-panel widget widget_our-services-section" data-index="3">
        <div class="so-widget-our-services-section so-widget-our-services-section-style-d75171398898-22">
            <section class="section py-5 bg-light" id="our-services">
                <div class="container">

                    <!-- Section Heading -->
                    <div class="row mb-5">
                        <div class="col-lg-6">
                            <h2 class="fw-light">
                                The Modern Medical Courier Service
                            </h2>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-muted">
                                We are more than a courier service — we are an indispensable
                                pillar in healthcare logistics, offering seamless integration
                                with your in-house operations while ensuring timely,
                                compliant, and secure deliveries.
                            </p>
                        </div>
                    </div>

                    <!-- 3 Service Boxes -->
                    <div class="row g-4">

                        <!-- Box 1 -->
                        <div class="col-lg-4">
                            <div class="p-5 rounded-4 text-white h-100" style="background:linear-gradient(to right, #08aaba, #0bd3e7);">

                                <i class="fa-solid fa-box-open fs-3 mb-4"></i>

                                <h5 class="fw-semibold mb-3">
                                    Simplified Deliveries Made Possible Through Advanced Tech
                                </h5>

                                <ul class="list-unstyled small">
                                    <li class="mb-2"> <strong>• One-Click Ordering:</strong>
                                        Fast and effortless booking in seconds.</li>
                                    <li class="mb-2"><strong>• AI-Powered Route Optimization:</strong>
                                        Smarter routes for faster deliveries.</li>
                                    <li class="mb-2"> <strong>• Real-Time Tracking:</strong>
                                        Live visibility from pickup to drop-off.</li>
                                    <li><strong>• Full Chain-of-Custody:</strong>
                                        Secure handling with digital records.</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Box 2 -->
                        <div class="col-lg-4">
                            <div class="p-5 rounded-4 text-white h-100" style="background:linear-gradient(to right, #08aaba, #0bd3e7);">

                                <i class="fa-solid fa-user-doctor fs-3 mb-4"></i>

                                <h5 class="fw-semibold mb-3">
                                    Best-in-Class Medical Couriers
                                </h5>

                                <p class="small">
                                    Our drivers are professional, uniformed, and experienced,
                                    backed by certifications and a commitment to medical-only
                                    deliveries. We help healthcare networks expand seamlessly.
                                </p>
                                <p class="small">
                                    Each courier is trained in HIPAA compliance, temperature-sensitive handling,
                                    and time-critical transport protocols — ensuring every delivery meets
                                    the highest standards of safety, confidentiality, and reliability.
                                </p>
                            </div>
                        </div>

                        <!-- Box 3 -->
                        <div class="col-lg-4">
                            <div class="p-5 rounded-4 text-white h-100" style="background:linear-gradient(to right, #08aaba, #0bd3e7);">

                                <i class="fa-solid fa-chart-line fs-3 mb-4"></i>

                                <h5 class="fw-semibold mb-3">
                                    Maximizing Efficiency and Cost Savings
                                </h5>

                                <ul class="list-unstyled small">

                                    <li class="mb-3">
                                        <strong>• Intelligent Route Optimization:</strong>
                                        Reduces delays and improves delivery efficiency.
                                    </li>

                                    <li class="mb-3">
                                        <strong>• Insightful Reporting:</strong>
                                        Data-driven insights to track performance and costs.
                                    </li>

                                    <li>
                                        <strong>• Volume-Adaptive Pricing:</strong>
                                        Flexible pricing that scales with your needs.
                                    </li>

                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Section 4: Left image, right content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <img src="{{ asset('web/assets/images/driver-verticle.jpg') }}" alt="Medical Courier"
                            class="img-fluid rounded img__shape9 shadow-sm">
                    </div>
                </div>

                <!-- Right Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Experience the Future
                        <br>with MediGO logistics
                    </h1>
                    <p class="color_444 mb-4 " data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        We're not just a courier service; we're an integral part of your healthcare team. Our advanced
                        technology, specialized courier fleet, and patient-first approach ensure that we're not only meeting
                        but exceeding the needs of modern healthcare logistics. Partner with us to experience a logistics
                        service that truly understands and caters to the sensitive and critical nature of medical
                        deliveries.
                    </p>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Want to learn more or are ready to place an order? Contact us and let's reshape patient-care
                        logistics, together.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('jscontent')
@endsection
