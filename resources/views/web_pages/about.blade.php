@extends('layout.master')
  
   <style>
        /* body {
            color: #444;
            font-family: Figtree, sans-serif !important;
            font-optical-sizing: auto;
            font-size: 12px;
            font-style: normal;
            font-weight: 400;
        } */

        /* .bg_dark {
            background-color: var(--color-dark) !important;
        } */

        /* .bg_primary_dark {
            background-color: var(--brand-dark) !important;
        } */

        /* .bg_primary_light {
            background-color: var(--brand-light) !important;
        } */

        /* .title_dark {
            color: var(--color-dark) !important;
        } */

        /* .text_dark {
            color: var(--color-dark) !important;
        } */

        /* .text_primary_dark {
            color: var(--brand-dark) !important;
        } */

        /* .text_primary_light {
            color: var(--brand-light) !important;
        } */

        /* .title_dark {
            color: var(--color-dark) !important;
        } */

        /* .fs-12 {
            font-size: 12px !important;
        } */

        .color_444 {
            color: #444444 !important;
        }

          .color_4444 {
            color: #FFF !important;
        }
        /* .repeater__item:hover .repeater__content {
            transition: all 0.3s ease-in-out;
            height: auto !important;
            visibility: visible !important;
            opacity: 1 !important;
        } */

        /* .logo_next,
        .logo_pre {
            display: none;
        } */

        /* .testimonial {
            min-height: 400px;
        } */

        /* .slick-prev:before,
        .slick-next:before {
            color: #fff;
            font-size: 24px;

        } */

        /* .slick-dots li.slick-active button:before {
            color: #fff;
        }

        .slick-dots li button:before {
            color: #fff;
        } */

        /* .testimonial__arrow--prev,
        .testimonial__arrow--next {
            background-color: transparent !important;
            border: none !important;

        } */

        /* .btn.bg_primary_light:hover {
            background-color: var(--brand-dark) !important;
        }

        .btn.bg_primary_dark:hover {
            background-color: var(--brand-light) !important;
        } */

        /* .repeater__list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .repeater__list-item {
            background: #f8f9fa;
            border: 1px solid var(--brand-light);
            border-radius: 6px;
            padding: 10px 18px;
            font-size: 16px;
            color: var(--brand-light);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .repeater__list-item.active {
            background: var(--brand-light);
            color: #fff;
        }

        .repeater__list-item svg path {
            stroke: var(--brand-light);
            transition: stroke 0.3s ease;
        }

        .repeater__list-item.active svg path {
            stroke: #fff;
        } */

        /* .repeater__content {
            display: none;
            opacity: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .repeater__content.active {
            display: block;
            opacity: 1;
            max-height: 2000px;
        } */

        /* .hover-expand {
            position: relative;
            cursor: pointer;
        }

        .hover-expand__content {
            padding-left: 40px;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: all 0.4s ease-in-out;
        } */

        /* Preview on hover */
        /* .hover-expand:hover .hover-expand__content {
            max-height: 250px;
            opacity: 1;
        } */

        /* Stay open when clicked */
        /* .hover-expand.active .hover-expand__content {
            max-height: 250px;
            opacity: 1;
        } */




        /* .so-widget-vertical-slider-section-style-d75171398898-22 .repeater__list-item.active {
            background-color: transparent !important;

        }

        .so-widget-vertical-slider-section-style-d75171398898-22 .repeater__list-item.active {
            color: var(--brand-light) !important;
        } */

        /* .repeater__list-icon {
            fill: var(--brand-light) !important;
        } */

        /* .so-widget-left-image-text-section-style-d75171398898-22 .testimonial {
            top: 100px !important;
        } */

        /* .fs-14 {
            font-size: 14px;
        } */


        /* .services-slider .service_item {
            min-height: 240px;
            margin: 0;

            background-color: #155b75;
            border: none;
            border-radius: 24px;
            color: inherit;
            font-size: inherit;
            line-height: inherit;
            margin-left: 8px;
            margin-right: 8px;
            overflow: hidden;
            outline: 0;
            padding: 20px;
            position: relative;
            text-align: left;
        }

        .services-slider {
            margin: 0 -10px;
            display: none;
        }

        .how-to-works-slider .repeater__item {}

        .how-to-works-slider {
            margin: 0 -10px;
        } */



        @media (min-width: 1400px) {

            .container,
            .container-lg,
            .container-md,
            .container-sm,
            .container-xl,
            .container-xxl {
                max-width: 1850px !important;
                padding-left: 100px ! important;
                padding-right: 100px ! important;
            }
        }

        @media (min-width: 1520px) {
            .container {
                padding-left: 64px;
                padding-right: 64px;
            }
        }

        /* @media screen and (max-width: 991px) {
            .services-slider {
                display: block;
            }
        } */



        @media (min-width: 768px) {

            .container,
            .container-md,
            .container-sm {
                max-width: 96% !important;
            }
        }
    </style>

    <style>
        .section__info-icon-wrap {
            align-items: center;
            background-color: #f4f4f5;
            border-radius: 16px;
            display: flex;
            height: 64px;
            justify-content: center;
            margin-bottom: 20px;
            position: relative;
            width: 64px;
        }

        @media (min-width: 1366px) {
            .section__info-icon-wrap {
                height: 80px;
                height: 80px;

            }
        }
    </style>

    <style>
        body {
            background: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: auto;
        }

        .process-container {
            min-width: 1800px;
            padding: 40px;
            position: relative;
        }

        .section-header {
            background: #f5f5f5;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-weight: 600;
            color: #666;
            font-size: 14px;
            letter-spacing: 1px;
        }

        .flow-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 40px;
            position: relative;
        }

        .person-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 150px;
        }

        .person-circle {
            width: 78px;
            height: 78px;
            background: var(--brand-dark);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            margin-bottom: 10px;
            position: relative;
        }

        .person-label {
            text-align: center;
            font-weight: 600;
            font-size: 13px;
            color: #1e3a5f;
            line-height: 1.3;
            max-width: 140px;
        }

        .action-box {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px 20px;
            min-width: 150px;
            text-align: center;
            position: relative;
        }

        .action-text {
            font-size: 13px;
            color: #333;
            line-height: 1.4;
        }

        .action-subtext {
            font-size: 11px;
            color: #e74c3c;
            margin-top: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .action-subtext i {
            font-size: 10px;
        }

        .arrow {
            font-size: 24px;
            color: #999;
        }

        .issues-section {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 25px;
            margin-top: 30px;
            position: relative;
        }

        .issues-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .issue-column {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .issue-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 12px;
            color: #555;
            line-height: 1.5;
        }

        .issue-item i {
            color: #e74c3c;
            margin-top: 2px;
            font-size: 11px;
            flex-shrink: 0;
        }

        .center-box {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            min-width: 200px;
        }

        .center-title {
            color: #5b6b9e;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .outsourced-label {
            color: #5b6b9e;
            font-weight: 600;
            font-size: 11px;
        }

        .curved-arrow-container {
            position: relative;
            width: 100px;
            height: 80px;
        }

        .curved-arrow {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .straight-arrow {
            width: 60px;
            height: 2px;
            background: #999;
            position: relative;
        }

        .straight-arrow::after {
            content: '';
            position: absolute;
            right: -8px;
            top: -4px;
            width: 0;
            height: 0;
            border-left: 8px solid #999;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
        }

        .bubble {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            padding: 15px 20px;
            position: relative;
            max-width: 250px;
            font-size: 12px;
            color: #333;
        }

        .bubble::before {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-top: 10px solid white;
        }

        .vertical-line {
            width: 2px;
            height: 60px;
            background: #999;
            margin: 10px auto;
            position: relative;
        }

        .vertical-line::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: -4px;
            width: 0;
            height: 0;
            border-top: 8px solid #999;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
        }

        .highlight-blue {
            color: #5b6b9e;
        }

        .diagram__title {
            color: var(--color-dark);
            font-size: 16px;
            font-weight: 700;
            line-height: 24px;
            text-align: center;
            text-transform: uppercase;
        }


        .about-us_section .hero-section {
            background-color: var(--color-light);
            padding: 80px 0;
        }

        .about-us_section .hero-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
            max-width: 1200px;
            margin: 0 auto;
            flex-wrap: wrap;
            padding: 0 20px;
        }

        .about-us_section .hero-image img {
            width: 480px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .about-us_section .hero-content {
            flex: 1;
            min-width: 320px;
        }

        .about-us_section .hero-content h1 {
            font-size: 2.2rem;
            font-weight: 600;
            color: var(--text_primary);
            margin-bottom: 16px;
        }

        .about-us_section .hero-content p {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            margin-bottom: 24px;
            max-width: 480px;
        }

        .about-us_section .hero-btn {
            background-color: var(--brand-dark);
            color: #fff;
            padding: 12px 28px;
            border-radius: 32px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .about-us_section .hero-btn:hover {
            background-color: var(--brand-light);
            box-shadow: 0 6px 20px rgba(0, 123, 131, 0.3);
        }
     .features-section{
padding:80px 20px;
background:#f7f9fc;
}

.features-title{
text-align:center;
font-size:32px;
margin-bottom:60px;
}

.features-timeline{
position:relative;
max-width:900px;
margin:auto;
}

.features-timeline::before{
content:"";
position:absolute;
left:50%;
top:0;
width:3px;
height:100%;
background:#e1e6ef;
transform:translateX(-50%);
}

.feature{
position:relative;
width:50%;
padding:20px 40px;
box-sizing:border-box;
}

.feature:nth-child(odd){
left:0;
text-align:right;
}

.feature:nth-child(even){
left:50%;
}

.feature-dot{
position:absolute;
top:25px;
right:-8px;
width:16px;
height:16px;
background:#06a8b8 !important;
border-radius:50%;
}

.feature:nth-child(even) .feature-dot{
left:-8px;
}

.feature-content{
background:white;
padding:18px 22px;
border-radius:10px;
box-shadow:0 6px 18px rgba(0,0,0,0.08);
transition:.3s;
}

.feature-content:hover{
transform:translateY(-4px);
box-shadow:0 10px 22px rgba(0,0,0,0.15);
}

.feature-content h3{
font-size:16px;
margin:0;
}

/* MOBILE */

@media(max-width:768px){

.features-timeline::before{
left:20px;
}

.feature{
width:100%;
padding-left:60px;
padding-right:20px;
margin-bottom:25px;
}


.feature:nth-child(odd),
.feature:nth-child(even){
left:0;
text-align:left;
}

.feature-dot{
left:12px;
right:auto;
}
.feature:nth-child(even) .feature-dot {
    left: 12px;
}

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

    
    <section class="fiorex-slider pb-4">

        <div class="slider_about">

            <!-- Slide 1 -->
            <div class="slide-item">
                <img src="{{asset('web/assets/images/about_slide-1.jpg')}}" alt="">
                <div class="overlay">
                    <h2>Support, Anytime</h2>
                    <p>24/7 driver assistance—because you’re never alone on the road.</p>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide-item">
                <img src="{{asset('web/assets/images/about_slide_2.jpg')}}" alt="">
                <div class="overlay">
                    <h2>Better Pay, Always</h2>
                    <p>Never earn less than $15 per ride—the best rates in the city.</p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide-item">
                <img src="{{asset('web/assets/images/about_slider_3.jpg')}}" alt="">
                <div class="overlay">
                    <h2>No Hidden Cuts</h2>
                    <p>What you earn is yours: 0% commissions, just a flat weekly fee.</p>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="slide-item">
                <img src="{{asset('web/assets/images/about_slider_4.jpg')}}" alt="">
                <div class="overlay">
                    <h2>Affordable Driver Support</h2>
                    <p>Low-cost financing for insurance, repairs, and other essential services.</p>
                </div>
            </div>

            <!-- Slide 5 -->
            <div class="slide-item">
                <img src="{{asset('web/assets/images/about_slider_5.jpg')}}" alt="">
                <div class="overlay">
                    <h2>Drive With Impact</h2>
                    <p>Every ride helps uplift drivers and invest in the community.</p>
                </div>
            </div>

        </div>


    </section>


    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Image -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                    data-reveal-type="elegant" data-reveal-duration="1.5">
                    <div class="position-relative">
                        <img src="{{asset('web/assets/images/2147767528.jpg')}}" alt="Medical Courier"
                            class="img-fluid rounded img__shape9 shadow-sm">
                    </div>
                </div>

                <!-- Right Text -->
                <div class="col-12 col-md-6 ps-3 sr">
                    <h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Transforming
                        <br>Patient-Care
                        Logistics
                    </h1>
                    <p class="color_444 mb-4 " data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        At MediGO Logistcs, we’re redefining medical logistics with precision, reliability, and
                        compassion.
                        Our mission is to bridge the gap between healthcare providers and patients by delivering
                        critical medical items safely and efficiently — every time.
                    </p>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        We go beyond transportation. Our trained couriers uphold strict compliance standards and
                        handle every delivery with care, ensuring every specimen, medication, or medical supply
                        reaches its destination on time and intact.
                        With MediGO Logistcs, logistics becomes a seamless extension of patient care.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section--gray py-5">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left Column -->
                <div class="col-12 col-lg-7">
                    <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium" data-mask data-mask-type="lines"
                        data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">Medical Logistics
                        Reimagined</h2>
                    <p class="color_4444 fw-semibold mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        The traditional medical courier model often overlooks the most vital part of healthcare — the
                        patient.
                        This gap creates inefficiencies, delays, and unnecessary complications that impact care quality.
                        At MediGO Logistcs, we’re rethinking how medical logistics work — by putting patients first in
                        every delivery.
                    </p>
                    <p class="color_4444" data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5"
                        data-mask-stagger="0.25">
                        Whether it’s transporting critical lab samples, urgent medications, or life-saving equipment,
                        every MediGO Logistcs delivery is handled with precision, reliability, and compassion.
                        Our mission is to make every handoff feel as important as caring for a patient directly.
                    </p>
                </div>

                <!-- Right Column -->
                <div class="col-12 col-lg-5 sr">
                    <div class="bg-white rounded-4 shadow-sm p-4 ">
                        <div class="mb-3 section__info-icon-wrap">
                            <i class="fa-solid fa-notes-medical text_primary_light fs-2 "></i>
                        </div>

                        <div class="fw-light mb-3 mb-lg-4 sr title title--medium title-about">
                            Our Philosophy: <br /><span>Every Package, <br />A Patient</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="cities-section container">
        <h2 style="color:#06a8b8" class="title">Cities We Serve</h2>
        <div class="row">
            <div class="col-12">
                <div class="locations-wrap">

                    <!-- LEFT SIDE LIST -->
                    <aside class="left-panel">
                        {{-- <h3>Pick a location</h3> --}}
                        <h3>Serving Savannah, GA</h3>

                        <div class="search-box">
                            <input id="searchInput" type="search" placeholder="Search city or state..." />
                        </div>

                        <div class="city-list" id="cityList"></div>
                    </aside>

                    <!-- MAP AREA -->
                    <main class="map-area m-auto">
                        <div class="map-container m-auto" id="mapContainer">
                            <img class="map-img" src="{{asset('web/assets/images/svg-shapes/map.svg')}}" alt="USA Map">
                        </div>
                    </main>
                </div>
            </div>
        </div>

    </section>
<section class="features-section">

<h2 class="features-title">Technology Built for Clinical Precision</h2>

<div class="features-timeline">

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>End-to-End Real-Time Visibility</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Audit-Ready Chain-of-Custody Records</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Temperature Integrity Monitoring</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Time-Critical STAT Tracking</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Automated Compliance Reporting</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Digital POD with Signature Verification</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Live Driver Dispatch Control</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Immediate Exception Escalation</h3>
</div>
</div>

<div class="feature">
<div class="feature-dot"></div>
<div class="feature-content">
<h3>Secure Healthcare-Grade Data Handling</h3>
</div>
</div>

</div>

</section>


    <!-- <section class="position-relative overflow-hidden">
        <div class="container-fluid px-0">
            <div class="row g-0 align-items-center">

                <div class="col-12">
                    <img src="https://www.cargo.health/wp-content/uploads/2024/05/our-goal-bg-2048x700.jpg.webp"
                        alt="MediGO Logistcs Courier" class="img-fluid w-100 object-fit-cover"
                        style="height: 500px; object-position: center;">
                </div>

                <div
                    class="position-absolute top-50 end-0 ps-4 translate-middle-y pe-4 pe-md-5 col-12 col-md-6 col-lg-5">
                    <div class="bg_primary_dark text-white rounded-4 shadow-lg p-4 p-md-5 sr">
                        <h2 class="fw-semibold mb-3" data-mask data-mask-type="lines" data-mask-delay="0.9"
                            data-mask-duration="1.5" data-mask-stagger="0.25">Our Goal: Be an Extension of Your Team You
                            Can Trust</h2>
                        <p class="fw-light mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                            data-mask-duration="1.5" data-mask-stagger="0.25">
                            At MediGO Logistcs, we’re more than a courier — we’re your logistics partner in healthcare.
                            Our technology-driven operations, skilled couriers, and patient-first philosophy
                            ensure we don’t just meet but exceed the standards of modern medical delivery.
                            Together, we make every shipment as reliable and vital as patient care itself.
                        </p>

                        <div style="position: absolute;right: 30px;bottom: -20px;"
                            class="d-inline-flex align-items-center bg-white text-dark rounded-3 gap-3 px-3 py-2 shadow-sm">
                            <i class="fa-solid fa-location-arrow text-primary me-2"></i>
                            <div class="small">
                                <span class="fw-semibold">En Route</span> <br>
                                <span class="text-muted">5 min • 1.5 mi</span>
                            </div>
                            <div class="ms-3 bg_primary_dark text-white rounded-circle d-flex align-items-center justify-content-center"
                                style="width: 35px; height: 35px;">
                                <i class="fa-solid fa-paper-plane"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section> -->
    <section class="section section--green">
        <div class="container">
            <!-- <div class="row">
                <div class="col-12 col-md-6">
                    <img class="img__shape9" src="./assests/images/2147767593.jpg" alt="Medical Logistics Dashboard" />
                </div>
                <div class="col-12 col-md-6">
                    <div class="d-flex flex-column justify-content-center h-100">
                        <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium" data-mask data-mask-type="lines"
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
                            <a href="#contact"
                                class="btn rounded-pill px-3 mt-4 bg_primary_dark text-white d-inline-block">Get in
                                Touch</a>
                        </div>
                    </div>
                </div>

            </div> -->
            <h2 class="max_w-50 mb-3 mb-md-5 m-auto fw-light mb-3title title--medium text-center" data-mask
                data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                It’s not just about where
                you’re going.
                It’s about how we get
                there.
            </h2>
            <div class="row fs-14 g-3" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                data-reveal-duration="1.5">

                <div class="col-md-6">
                  <p> We’re redefining what it means to ride and drive with an ethical approach — one inspired by agape,
                    the ancient Greek word for selfless love, rooted in compassion, service, and putting others first.
                    For us, every ride is an act of care.</p>
                </div>
                <div class="col-md-6">
                    <p>Our transparent pricing means no hidden fees for riders and fairer earnings for drivers. And it goes
                    beyond the trip: we invest in the communities we serve, making every mile count toward something
                    bigger.</p>
                </div>


            </div>
            <div class="gg-main" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                data-reveal-duration="1.5">
                <div class="gallery-wrapper" id="gallery">
                    <div class="d-flex gap-2 align-items-center left-side ">
                        <div class="side-images">
                            <img src="{{asset('web/assets/images/driver-verticle.jpg')}}"
                                alt="Volunteer 1" />
                        </div>
                        <div class="side-images">

                            <img src="{{asset('web/assets/images/about-driver-2.jpg')}}"
                                alt="Volunteer 2" />
                            <img src="{{asset('web/assets/images/about-driver-4.jpg')}}"
                                alt="Volunteer 3" />
                        </div>
                    </div>


                    <div class="center-image-container">
                        <img id="centerImg" class="center-image" src="{{asset('web/assets//images/man-verticle.jpg')}}"
                            alt="Center Volunteer" />
                    </div>

                    <div class="d-flex gap-2 align-items-center right-side ">

                        <div class="side-images">

                            <img src="{{asset('web/assets/images/about-driver-3.jpg')}}"
                                alt="Volunteer 2" />
                            <img src="{{asset('web/assets/images/about-us-driver-5.jpg')}}"
                                alt="Volunteer 3" />
                        </div>
                        <div class="side-images">
                            <img src="{{asset('web/assets/images/Home_page/driver-imagess.jfif')}}"
                                alt="Volunteer 1" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    {{-- <section class="container pb-5">
        <div class="row">
            <div class="col-md-6 order-1 order-md-0">
                <div class=" inquiry-section">
                    <h2 class="title fw-medium">New Client Inquiry</h2>
                    <p class="section-subtext">Leave your information below and tell us what services you need.</p>

                    <form id="clientInquiryForm" class="inquiry-form">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" class="form-control shadow-none " name="name" required
                                placeholder="Enter your full name">

                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <!-- <input type="email" id="email" name="email" required placeholder="Enter your email"> -->
                            <input type="email" class="form-control shadow-none " required
                                placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" class="form-control shadow-none " name="phone" required
                                placeholder="Enter your phone number">
                        </div>

                        <div class="form-group">
                            <label for="description">Describe the services you need *</label>
                            <textarea id="description" class="form-control shadow-none" name="description" rows="5"
                                required placeholder="Tell us more..."></textarea>
                        </div>

                        <button type="submit" class="btns btn_dark_brand text-white">Submit Inquiry</button>
                    </form>

                    <div id="thankYouMessage" class="thank-you-message">
                        Thank you! An agent will get back to you shortly.
                    </div>
                </div>
            </div>
            <div class="col-md-6 my-5 order-0 order-md-1">
                <img class="about_us_form h-100 object-fit-cover" src="{{asset('web/assets/images/about-form.webp')}}" alt="">
            </div>
        </div>

    </section> --}}

  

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

    $(document).ready(function () {
        $("#hide-show-menu").on("click", function () {
            $("body").toggleClass("mobile-menu-active");
        });
    });

    // smooth scroll js by lenis

    // const lenis = new Lenis({
    //     autoRaf: true
    // });
    // lenis.start();
    // let isOpened = false;

    // function update() {
    //     lenis.start();
    // }

    // update();


</script>


<script>
    $(".slider_about").slick({
        dots: false,
        arrows: true,
        autoplay: true,
        autoplaySpeed: 3500,
        infinite: true,
        speed: 800,
        fade: false,
        cssEase: "ease-in-out",
    });
</script>
<!-- map -->
<script>
    // List of sample cities + coordinates (percentages relative to the image)
    // You can adjust top/left percentages to better fit your map image.
   const cities = [
                // { id: "newyork", name: "New York, NY", left: 88, top: 34, available: true },
                // { id: "newjersey", name: "New Jersey", left: 88, top: 38, available: true },
                // { id: "philly", name: "Philadelphia, PA", left: 85.5, top: 37, available: true },
                { id: "MidTown", name: "MidTown", left: 82, top: 35, available: true },
                { id: "ChatHam ParkWay", name: "ChatHam ParkWay", left: 88, top: 32, available: true },
                { id: "White Bluff", name: "White Bluff", left: 90, top: 29, available: true },
                { id: "Windsor Forest", name: "Windsor Forest", left: 87, top: 25, available: true },

                // Coming Soon
                { id: "Georgetown", name: "Georgetown", left: 82, top: 90, coming: true },
                // { id: "chicago", name: "Chicago, IL", left: 64, top: 34, coming: true },
                // { id: "atlanta", name: "Atlanta, GA", left: 74, top: 64, coming: true },
        {
        id: "savannah",
        name: "Savannah, GA",
        left: 78,   // Adjust slightly if needed
        top: 72,    // Adjust slightly if needed
        available: true
    }
    ];

    const mapContainer = document.getElementById("mapContainer");
    const cityListEl = document.getElementById("cityList");
    const searchInput = document.getElementById("searchInput");

    cities.forEach(city => {
        const li = document.createElement("div");
        li.className = "city-item";
        li.dataset.id = city.id;

        li.innerHTML = `
        <span class="city-name">${city.name}</span>
        ${city.coming
                ? '<span class="tag coming">Coming Soon</span>'
                : '<span class="tag available">Available</span>'
            }
    `;

        cityListEl.appendChild(li);

        const marker = document.createElement("div");
        marker.className = "marker";
        marker.dataset.id = city.id;
        marker.style.left = city.left + "%";
        marker.style.top = city.top + "%";

        marker.innerHTML = `<div class="dot"></div>`;
        mapContainer.appendChild(marker);

        li.addEventListener("click", () => selectCity(city.id));
        marker.addEventListener("click", () => selectCity(city.id));
    });

    function selectCity(id) {
        document.querySelectorAll(".city-item").forEach(i => i.classList.remove("active"));
        document.querySelector(`.city-item[data-id="${id}"]`).classList.add("active");

        document.querySelectorAll(".marker").forEach(m => m.classList.remove("active"));
        document.querySelector(`.marker[data-id="${id}"]`).classList.add("active");
    }

    searchInput.addEventListener("input", function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll(".city-item").forEach(i => {
            i.style.display = i.textContent.toLowerCase().includes(q) ? "" : "none";
        });
    });


    // initial: show first city
    // selectCity(cities[0].id);
</script>


<script>
    gsap.registerPlugin(ScrollTrigger);

    const centerImage = document.getElementById('centerImg');
    const leftSide = document.querySelector('.left-side');
    const rightSide = document.querySelector('.right-side');
    const gallery = document.getElementById('gallery');

    ScrollTrigger.create({
        trigger: gallery,
        start: "top 18%", // trigger when gallery top hits 18% viewport height (about 15% from bottom)
        end: "bottom top",
        scrub: 1,
        onUpdate: self => {
            if (self.progress > 0) {
                // Expand center image & hide sides
                centerImage.classList.add('center-expanded');
                leftSide.classList.add('hide-sides');
                rightSide.classList.add('hide-sides');
                // Make center container flex 1, sides flex 0
                gallery.querySelector('.center-image-container').style.flex = '1';
                leftSide.style.flex = '0';
                rightSide.style.flex = '0';
            } else {
                // Reset to original
                centerImage.classList.remove('center-expanded');
                leftSide.classList.remove('hide-sides');
                rightSide.classList.remove('hide-sides');
                gallery.querySelector('.center-image-container').style.flex = '1';
                leftSide.style.flex = '1';
                rightSide.style.flex = '1';
            }
        }
    });
</script>




<script>
    // <!-- clientInquiryForm  form submit -->

document.getElementById("clientInquiryForm").addEventListener("submit", function (e) {
    e.preventDefault(); // prevents page reload on submit

    // Hide the form
    document.getElementById("clientInquiryForm").style.display = "none";

    // Show thank you message
    document.getElementById("thankYouMessage").style.display = "block";
});

</script>






@endsection


@section('jscontent')
<!-- custom js -->

<!-- testing git comment  -->






@endsection