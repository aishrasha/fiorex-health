@extends('layout.master')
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
@section('content')


    <!-- Medical Logistics Overview Section -->
    <section class="section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 pe-md-5 sr">
                    <h2 class="fw-light mb-3 mb-lg-4 title title--medium" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                        Precision, Reliability, and Care in Every Medical Delivery
                    </h2>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        At <strong>MediGO Logistcs</strong>, we go beyond traditional courier solutions to deliver
                        a specialized logistics service built for the unique challenges of healthcare.
                        From urgent emergencies to routine deliveries, our team ensures speed, accuracy,
                        and complete care in every transport.
                    </p>
                </div>
                <div class="col-md-6 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                    <div class="section__image-wrap">
                        <img src="{{asset('web/assets/images/driving-van.jpg')}}" class="img-fluid img__shape9"
                            alt="MediGO Logistcs driver delivering medical packages with care" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trusted Partner Section -->
    <section class="section bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 order-md-1 order-0 pe-md-5 sr">
                    <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                        Your Trusted Partner in Healthcare Logistics
                    </h2>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        MediGO Logistcs is more than a courier — we are your logistics ally.
                        Our mission is to strengthen the connection between care providers, labs,
                        and patients through timely, secure, and compliant deliveries.
                        Our operations team is built around a single purpose: ensuring that every
                        medical shipment supports better patient outcomes.
                    </p>
                    <p class="color_444" data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                        data-mask-stagger="0.25">
                        This commitment to service, technology, and dependability positions us as a
                        trusted partner in the evolving world of medical logistics.
                    </p>
                </div>
                <div class="col-md-6 order-1 order-md-0 sr">
                    <div class="section__image-wrap position-relative">
                        <img data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                            data-reveal-duration="1.5"
                            src="{{asset('web/assets/images/Home_page/handshake-Cover.jpg')}}"
                            class="img-fluid img__shape8 rounded" alt="Doctor and MediGO Logistcs courier handshake" />
                        <div class="info-box position-absolute bottom-0 start-0 card sr p-3 rounded-top sr">
                            <h4 class="info__title title--medium mb-2 title" data-mask data-mask-type="lines"
                                data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">100%</h4>
                            <p class="small fw-normal title mb-0" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Client retention & complete
                                satisfaction</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Medical Courier Section -->
    <section class="section">
        <div class="container">
            <h2 class="fw-light mb-5 mb-lg-4 sr title title--medium sr" data-mask data-mask-type="lines"
                data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                The Modern Medical Courier Service
            </h2>

            <div class="row g-4">
                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="service-card p-4 text-center border rounded h-100">
                        <span class="mb-3 d-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"
                                fill="none">
                                <g clip-path="url(#clip0_595_13721)">
                                    <path
                                        d="M17.2118 11.9497H5.21177C4.30245 11.9497 3.43039 12.3109 2.78741 12.9539C2.14442 13.5969 1.7832 14.469 1.7832 15.3783V42.807C1.7832 43.7163 2.14442 44.5882 2.78741 45.2314C3.43039 45.8742 4.30245 46.2356 5.21177 46.2356H36.0689C37.9625 46.2356 39.4974 44.7003 39.4974 42.807V29.0926"
                                        stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M1.7832 20.521H24.0689" stroke="var(--brand-light)" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10.3555 37.6638L15.4983 32.5208L10.3555 27.3779"
                                        stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M20.6406 37.6641H25.7835" stroke="var(--brand-light)" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M25.3575 13.538C24.1543 13.3286 24.1543 11.6014 25.3575 11.3921C29.7164 10.6337 33.1833 7.31362 34.1295 2.99156L34.202 2.66026C34.4624 1.47112 36.1554 1.46372 36.4262 2.65054L36.5143 3.03663C37.4953 7.33831 40.9633 10.6304 45.31 11.3866C46.5193 11.597 46.5193 13.333 45.31 13.5434C40.9633 14.2996 37.4953 17.5917 36.5143 21.8934L36.4262 22.2795C36.1554 23.4663 34.4624 23.4589 34.202 22.2698L34.1295 21.9385C33.1833 17.6164 29.7164 14.2963 25.3575 13.538Z"
                                        stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_595_13721">
                                        <rect width="48" height="48" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <h4 class="subtitle mb-3 title">Simplified Deliveries with Smart Tech</h4>
                        <ul class="text-start small">
                            <li><strong>One-Click Ordering:</strong> Simplify your medical deliveries.</li>
                            <li><strong>AI Route Optimization:</strong> Boost delivery speed and reliability.</li>
                            <li><strong>Real-Time Tracking:</strong> Stay informed at every step.</li>
                            <li><strong>Chain of Custody:</strong> Ensure transparency and compliance.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="service-card p-4 text-center border rounded h-100">
                        <!-- <img src="https://www.cargo.health/wp-content/uploads/2024/05/user-check-icon.svg" width="48"
                            alt="Certified Couriers" class="mb-3" /> -->
                        <span class="mb-3 d-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"
                                fill="none">
                                <g clip-path="url(#clip0_595_13758)">
                                    <path
                                        d="M17.1437 18.8572C21.8776 18.8572 25.7151 15.0196 25.7151 10.2858C25.7151 5.55192 21.8776 1.71436 17.1437 1.71436C12.4098 1.71436 8.57227 5.55192 8.57227 10.2858C8.57227 15.0196 12.4098 18.8572 17.1437 18.8572Z"
                                        stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M17.1434 42.8573H1.71484V40.9986C1.74214 38.3854 2.43134 35.8215 3.71806 33.5469C5.0048 31.2722 6.84707 29.3607 9.0728 27.991C11.2986 26.6213 13.8352 25.8381 16.4456 25.7145C16.6784 25.7035 16.911 25.6977 17.1434 25.6973C17.3758 25.6977 17.6085 25.7035 17.8412 25.7145C20.4517 25.8381 22.9883 26.6213 25.2141 27.991C26.494 28.7786 27.647 29.7454 28.6406 30.8574"
                                        stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M46.2863 29.1431L32.572 46.2859L25.7148 41.1431"
                                        stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_595_13758">
                                        <rect width="48" height="48" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <h4 class="subtitle mb-3">Certified Medical Couriers</h4>
                        <p class="small">
                            Our professional drivers are trained, background-checked, and fully certified
                            to handle medical materials with precision and care.
                        </p>
                        <p class="small">
                            With MediGO Logistcs’s extensive network, labs and healthcare providers can expand
                            operations seamlessly into new regions with confidence.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                    data-reveal-duration="1.5">
                    <div class="service-card p-4 text-center border rounded h-100">
                        <!-- <img src="https://www.cargo.health/wp-content/uploads/2024/05/graph-arrow-increase-icon.svg"
                            width="48" alt="Efficiency and Savings" class="mb-3" /> -->
                        <span class="mb-3 d-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"
                                fill="none">
                                <path d="M32.5723 12H46.2866V25.7143" stroke="var(--brand-light)" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path
                                    d="M46.2863 12L26.9148 31.3714C26.5944 31.6855 26.1636 31.8615 25.7148 31.8615C25.2661 31.8615 24.8353 31.6855 24.5148 31.3714L16.6291 23.4857C16.3087 23.1716 15.8779 22.9957 15.4291 22.9957C14.9804 22.9957 14.5496 23.1716 14.2291 23.4857L1.71484 36"
                                    stroke="var(--brand-light)" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <h4 class="subtitle mb-3">Maximize Efficiency and Savings</h4>
                        <ul class="text-start small">
                            <li><strong>Smart Routing:</strong> Reduce turnaround times and costs.</li>
                            <li><strong>Analytics & Reporting:</strong> Identify new efficiencies.</li>
                            <li><strong>Flexible Pricing:</strong> Scales with your delivery volume.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Future Vision Section -->
    <section class="section bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 pe-md-5">
                    <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium sr" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">
                        Experience the Future with MediGO Logistcs
                    </h2>
                    <p class="color_444 mb-4 fs-14 sr" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">
                        MediGO Logistcs is redefining medical logistics with a technology-driven approach,
                        expert couriers, and a patient-first mindset. Every shipment is handled as if it
                        were critical to patient care — because it is.
                    </p>
                    <h5 class=" mb-4 title fw-light fs-5 sr" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">
                        Ready to modernize your healthcare logistics? Let’s create a solution built for your needs.
                    </h5>
                    <a href="{{route('get-a-demo')}}" class="btn bg_primary_light text-white px-4 rounded-pill sr"
                        data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">Request a
                        Demo</a>
                </div>
                <div class="col-md-6 sr" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                    <div class="section__image-wrap">
                        <img class="img__shape3"
                            src="{{asset('web/assets/images/Home_page/delivery-guide.webp')}}"
                            class="img-fluid rounded"
                            alt="MediGO Logistcs app showing delivery tracking on a smartphone" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    





@endsection



@section('jscontent')

<!-- custom js -->


@endsection