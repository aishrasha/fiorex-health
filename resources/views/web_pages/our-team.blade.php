@extends('layout.master')
@section('content')
 <style>
        .full_time_medical_couriers {
            transform: translateX(50%) !important;
            width: max-content;
        }

        .team-section {
            background-color: var(--color-light);
        }

        .team-card {
            background: linear-gradient(to right, #08aaba, #0bd3e7);
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .team-card:hover {
            border-color: var(--brand-light);
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .team-card h5 {
            color: var(--brand-dark);
        }

        .team-card p {
            color: var(--text_primary);
            line-height: 1.6;
        }

        .icon-box {
            width: 60px;
            height: 60px;
            background-color: var(--brand-light);
            color: var(--color-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }

        @media screen and (max-width: 991px) {
            .teams__card {
                /* transform: translateY(50%) !important; */
                transform: translateX(0) !important;
            }

            .full_time_medical_couriers {
                transform: translateX(0%) !important;

            }
        }

        .fixed-cta-btn {
            /* position: fixed; */
            margin-top: 36px;
            bottom: 20px;
            /* distance from bottom */
            right: 20px;
            /* distance from right */
            background: var(--brand-dark) !important;
            /* button color */
            color: #fff;
            padding: 14px 26px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            transition: 0.3s ease;
        }

        .fixed-cta-btn:hover {
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.3);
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



      <section class="py-5">
        <div class="container-fluid">
            <div class="row">


                <div class="section__image-wrap mb-5 px-0 sr position-relative " >
                    <img src="{{asset('web/assets/images/team/team.jpg')}}"
                        alt="" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                    <div class="position-relative translate-middle-y px-4 px-md-0 teams__card">
                        <div class="row px-4">
                            <div
                                class="pt-5 pt-lg-3 col-lg-6 position-relative bg_primary_dark text-black p-3 card rounded-4">

                                <h1 class="mb-2 text-black " data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                                    The Heartbeat<br>
                                    Behind Medigo Logistcs
                                </h1>

                                <p class="" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                                    At Medigo Logistcs, our strength lies in people — dedicated professionals who ensure
                                    every delivery, every
                                    interaction, and every moment of care happens with precision and compassion. Our
                                    operations are built around
                                    trust, speed, and reliability — keeping patients at the center of everything we do.
                                </p>

                                <div
                                    class="flex-row-reverse position-absolute row translate-middle-y w-100 m-0 m-lg-auto" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                    <div class="card col-4 px-4 py-3 rounded-4 full_time_medical_couriers "
                                        data-duration="1200" data-origin="bottom" data-delay="400" data-distance="60px">
                                        <h4 class="title mb-0" style="color:#239cab">80+</h4>
                                        <p class="mb-0">
                                            Passionate full-time<br>
                                            medical couriers<br>
                                            and counting.
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-9">
                            <h2 class="section__title fw-light mb-3 mb-lg-4 sr title title--medium title-about "
                                data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                                Join us in redefining medical logistics — where <span>precision, safety, and
                                    reliability</span> drive every delivery we make.
                            </h2>
                        </div>

                        <div class="col-12 col-md-3 section__text ">
                            <div class="section__description text " >
                                <p data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">At Medigo Logistcs, we’re transforming healthcare logistics with smart,
                                    compliant, and dependable delivery solutions designed exclusively for
                                    the medical industry.</p>
                            </div>
                            <!-- <a href="#" class="section__btn bg_primary_dark text-white rounded-5 px-3 btn "
                               data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                                See How It Works
                            </a> -->
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>


   <section class="team-section py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-10 mx-auto">
                    <h2 class="fw-bold mb-3 title text-black" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">Driven by Expertise, Empowered by Care</h2>
                    <p class="fs-14" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        At <span class="text-brand">Medigo Logistcs</span>, our team is the foundation of reliable and
                        compassionate medical logistics.
                        Every member — from couriers to coordinators — shares a common goal: delivering healthcare with
                        precision, speed, and trust.
                    </p>
                </div>
            </div>

            <div class="row fs-14 g-4">
                <!-- Card 1 -->
                <div class="col-md-4">
                    <div class="team-card p-4 text-center h-100" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-truck-medical"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Specialized Medical Couriers</h5>
                        <p class="">
                            Our couriers are trained in handling sensitive specimens, ensuring that every delivery
                            meets healthcare standards — on time and in perfect condition.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-4">
                    <div class="team-card p-4 text-center h-100" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Personal Commitment</h5>
                        <p>
                            Each Medigo Logistcs team member operates with empathy and accountability,
                            treating every delivery as if it were destined for their own family.
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-4">
                    <div class="team-card p-4 text-center h-100" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Compliance & Safety</h5>
                        <p>
                            Our logistics and dispatch teams maintain full compliance with healthcare protocols,
                            using verified chains of custody and secure data tracking at every step.
                        </p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-4">
                    <div class="team-card p-4 text-center h-100" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <h5 class="fw-bold mb-3">24/7 Coordination Support</h5>
                        <p>
                            Our regional dispatchers ensure seamless communication between labs, clinics,
                            and drivers — providing live updates and proactive route management.
                        </p>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="col-md-4">
                    <div class="team-card p-4 text-center h-100" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-vials"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Lab Partnership Team</h5>
                        <p>
                            Dedicated lab account managers build trusted partnerships to streamline pickup
                            schedules, data sharing, and delivery confirmations with precision.
                        </p>
                    </div>
                </div>

                <!-- Card 6 -->
                <div class="col-md-4">
                    <div class="team-card p-4 text-center h-100" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <div class="icon-box mb-3">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h5 class="fw-bold mb-3">Innovation & Operations</h5>
                        <p>
                            From analytics to automation, our operations experts leverage technology to
                            continuously enhance reliability, speed, and transparency in every delivery cycle.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


  <section class="teams-section py-5 bg-light">
        <div class="container " data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant" data-reveal-duration="1.5" style="translate: none; rotate: none; scale: none; will-change: transform, opacity; filter: blur(0px); transform: translate(0px, 0px); opacity: 1;">
            <div class="row fs-14 align-items-center">

                <!-- Left Image / Right Text -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://media.istockphoto.com/id/2205117139/photo/24-7-continuous-support-service-concept-businesswoman-presents-glowing-icon-representing-24-7.jpg?s=612x612&amp;w=0&amp;k=20&amp;c=-hl-SjtpcHjTkIS6_-ulX4dc8aPbUGI13GdqrnQlChc=" alt="Medigo Logistcs courier on duty" class="img-fluid rounded-4 shadow sr ">
                </div>

                <div class="col-lg-6">
                    <h4 class="mb-3 title title-about" data-mask="" data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25" aria-label="Delivering Care Around the Clock" style="overflow: hidden;"><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">Delivering Care Around the Clock</div></h4>
                    <p data-mask="" data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25" aria-label="At Medigo Logistcs, our team of dedicated medical couriers ensures vital supplies and medications
                        reach their destinations without delay.
                        Day or night, weekend or holiday, we never stop — because patient care doesn’t wait." style="overflow: hidden;"><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);"> At Medigo Logistcs, our team of dedicated medical couriers ensures vital supplies and </div><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">medications reach their destinations without delay. Day or night, weekend or holiday, we </div><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">never stop — because patient care doesn’t wait. </div></p>
                    <p data-mask="" data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25" aria-label="Every courier undergoes rigorous training and brings real-world experience to the job.
                        This dedication translates into reliable, timely deliveries and the trust of countless
                        healthcare providers." style="overflow: hidden;"><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);"> Every courier undergoes rigorous training and brings real-world experience to the job. This </div><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">dedication translates into reliable, timely deliveries and the trust of countless healthcare </div><div aria-hidden="true" style="position: relative; display: block; text-align: start; translate: none; rotate: none; scale: none; opacity: 1; transform: translate(0px, 0px);">providers. </div></p>
                    <ul class="list-unstyled mt-3" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant" data-reveal-duration="1.5" style="translate: none; rotate: none; scale: none; will-change: transform, opacity; filter: blur(0px); transform: translate(0px, 0px); opacity: 1;">
                        <li><strong class="title fs-6 fw-bold text-black">Expert team:</strong> Skilled couriers with extensive
                            hands-on experience.</li>
                        <li><strong class="title fs-6 fw-bold text-black">Always available:</strong> 24/7 operations to support
                            every patient’s needs.</li>
                        <li><strong class="title fs-6 fw-bold text-black">Proven reliability:</strong> High retention rate reflects
                            our commitment to people
                            and service.</li>
                    </ul>

            {{-- 
                <a href="{{route('become-a-driver')}}" class="fixed-cta-btn" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant" data-reveal-duration="1.5" style="translate: none; rotate: none; scale: none; will-change: transform, opacity; filter: blur(0px); transform: translate(0px, 0px); opacity: 1;">Join Our Team</a>
           --}}       
                </div>

            </div>
        </div>

    </section>


     <section class="driver-benefits container my-5">
        <div class="row align-items-center">

            <!-- LEFT TEXT -->
            <div class="col-md-6">
                <h4 class="mb-4 title title-about" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">Grow With a Team That Values You</h4>
                <p class="benefit-tagline text-black " data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                    Empowering our drivers with support, stability, and benefits that truly matter.
                </p>

                <ul class="benefits-list" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                    <li>Comprehensive health coverage for you and your family</li>
                    <li>Fuel, mileage, and vehicle allowance programs</li>
                    <li>Flexible schedules designed around your lifestyle</li>
                    <li>Guaranteed weekly payouts with performance incentives</li>
                    <li>Paid training and continuous skill-development support</li>
                    <li>Wellness and mental-health assistance programs</li>
                    <li>Safety-first equipment and modern delivery tools</li>
                    <li>Paid time off, holidays & special-occasion leave</li>
                    <li>Financial planning assistance & retirement support</li>
                    <li>Exclusive automotive, wellness & travel discounts</li>
                </ul>
            </div>

            <!-- RIGHT SLIDER -->
            <div class="col-md-6" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                <div class="team-image-slider">
                    <img src="{{asset('web/assets/images/team/team-1.jpg')}}" class="slide active" alt="">
                    <img src="{{asset('web/assets/images/team/team-2.jpg')}}" class="slide" alt="">
                    <img src="{{asset('web/assets/images/team/team-3.jpg')}}" class="slide" alt="">
                    <img src="{{asset('web/assets/images/team/team-4.jpg')}}" class="slide" alt="">
                    <img src="{{asset('web/assets/images/team/team-5.jpg')}}" class="slide" alt="">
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

<script>
    let slides = document.querySelectorAll(".team-image-slider .slide");
    let index = 0;

    function changeSlide() {
        slides.forEach((slide, i) => {
            slide.classList.toggle("active", i === index);
        });

        index = (index + 1) % slides.length;
    }

    setInterval(changeSlide, 4000);
</script>

@endsection




@section('jscontent')


@endsection