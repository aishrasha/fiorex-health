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

        .color_444 {
            color: #000;
        }  
        
        
        /* ===============================
   SECTION
=================================*/

.section--text-with-image {
    padding: 90px 0;
    background: #f7f8fa;
}

.container {
    max-width: 1140px;
    margin: auto;
    padding: 0 20px;
}

/* ===============================
   TITLE & DESCRIPTION
=================================*/

/* .section__title {
    text-align: center;
    font-size: 38px;
    font-weight: 600;
   
    margin-bottom: 20px;
} */

.section__description {
    text-align: start;
    max-width: 720px;
    /* margin: 0 auto 60px auto; */
    font-size: 16px;
    line-height: 1.7;
    color: #6c757d;
    margin-bottom: 20px;
}

/* ===============================
   REPEATER GRID
=================================*/

.repeater {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 45px 70px;
}

/* ===============================
   REPEATER ITEM
=================================*/

.repeater__item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}

/* ===============================
   ICON BOX
=================================*/

.repeater__icon-wrap {
    width: 60px;
    height: 60px;
    min-width: 60px;
    background: #eef1f4;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.repeater__icon {
    width: 28px;
    height: 28px;
}

/* ===============================
   TEXT AREA
=================================*/

.repeater__info {
    flex: 1;
}

.repeater__title {
    font-size: 18px;
    font-weight: 600;
    color: #1c1c1c;
    margin-bottom: 8px;
}

.repeater__description p {
    margin: 0;
    font-size: 15px;
    line-height: 1.6;
    color: #6c757d;
}

/* ===============================
   HOVER EFFECT
=================================*/

.repeater__item:hover .repeater__icon-wrap {
    background: #e3e7ec;
    transition: 0.3s;
}

/* ===============================
   RESPONSIVE
=================================*/

@media (max-width: 992px) {

    .repeater {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .section__title {
        font-size: 30px;
    }

    .section__description {
        margin-bottom: 40px;
    }
}

@media (max-width: 576px) {

    .section--text-with-image {
        padding: 60px 0;
    }

    .section__title {
        font-size: 26px;
    }

    .repeater__icon-wrap {
        width: 50px;
        height: 50px;
    }

    .repeater__icon {
        width: 24px;
        height: 24px;
    }

}
    </style>
</head>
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


    <section class="section ">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Image -->
                <div class="col-12 col-md-6 ps-3 " >
                    <h1 class="section__title title--medium title fw-light mb-3 mb-lg-4 title-about" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">See us in Action Through a Live Demo
                    </h1>
                    <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">

                        Experience MediGO Logistcs dedication to efficiency, compliance, and prioritizing patient care
                        first-hand! Witness the simplicity firsthand. Get your queries addressed and be ready to place
                        your first order on the very same day!
                    </p>

                    <a href="#" class="btns bg_primary_light text-white rounded-pill px-4 py-2" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">Book a Demo <span>
                            <i class="fa fa-circle-down ms-2"></i>
                        </span></a>
                </div>

                <!-- Right Text -->
                <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-duration="1200" data-delay="1000"
                    data-opacity="0">
                    <div class="position-relative" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">
                        <img class=""
                            src="{{asset('web/assets/images/Home_page/laptop-demo-grey.png.webp')}}"
                            alt="Medical Courier" class="img-fluid rounded shadow-sm">

                    </div>
                </div>


            </div>
        </div>
    </section>
    <section class="section section--text-with-image" id="our-platform-section">
    <div class="container">
                <h2 class="section__title title sr is-visible fw-light text-black" data-duration="1200" data-origin="bottom" data-distance="60px" data-sr-id="5" style="; visibility: visible;  -webkit-transform: translateY(0) scale(1); opacity: 1;transform: translateY(0) scale(1); opacity: 1;-webkit-transition: all, -webkit-transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0s; transition: all, transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0s; ">
            Our Platform Speaks for Itself        </h2>
                        <div class="section__description sr is-visible  fw-light" data-duration="1200" data-origin="bottom" data-delay="100" data-distance="60px" data-sr-id="6" style="; visibility: visible;  -webkit-transform: translateY(0) scale(1); opacity: 1;transform: translateY(0) scale(1); opacity: 1;-webkit-transition: all, -webkit-transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.1s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.1s; transition: all, transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.1s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.1s; ">
            Join us for an interactive live demo to explore the real-time capabilities and features of the carGO Health platform, led by our knowledgeable experts.        </div>
                        <div class="repeater">
                            <div class="repeater__item sr is-visible" data-duration="1200" data-origin="bottom" data-delay="300" data-distance="60px" data-sr-id="7" style="; visibility: visible;  -webkit-transform: translateY(0) scale(1); opacity: 1;transform: translateY(0) scale(1); opacity: 1;-webkit-transition: all, -webkit-transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.3s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.3s; transition: all, transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.3s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.3s; ">
                                            <div class="repeater__icon-wrap">
                            <img width="48" height="48" decoding="async" src="{{asset('web/assets/images/live-video-icon.sv')}}" class="repeater__icon img-fluid entered lazyloaded" alt="live video" data-lazy-src="https://www.cargo.health/wp-content/uploads/2024/05/live-video-icon.svg" data-ll-status="loaded"><noscript><img width="48" height="48" decoding="async" src="https://www.cargo.health/wp-content/uploads/2024/05/live-video-icon.svg" class="repeater__icon img-fluid" alt="live video" /></noscript>                        </div>
                                        <div class="repeater__info">
                                            <div class="repeater__title  fw-light">
                            Interactive Live Demo                        </div>
                                                                <div class="repeater__description  fw-light">
                            <p>Receive a guided tour of the carGO Health platform led by experts, demonstrating our user-friendly interface, real-time operations, and unique features that distinguish us.</p>
                        </div>
                                        </div>
                </div>
                            <div class="repeater__item sr is-visible" data-duration="1200" data-origin="bottom" data-delay="400" data-distance="60px" data-sr-id="8" style="; visibility: visible;  -webkit-transform: translateY(0) scale(1); opacity: 1;transform: translateY(0) scale(1); opacity: 1;-webkit-transition: all, -webkit-transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.4s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.4s; transition: all, transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.4s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.4s; ">
                                            <div class="repeater__icon-wrap ">
                            <img width="48" height="48" decoding="async" src="{{asset('web/assets/images/arrow-roadmap-icon.svg')}}"class="repeater__icon img-fluid entered lazyloaded" alt="roadmap" data-lazy-src="https://www.cargo.health/wp-content/uploads/2024/05/arrow-roadmap-icon.svg" data-ll-status="loaded"><noscript><img width="48" height="48" decoding="async" src="https://www.cargo.health/wp-content/uploads/2024/05/arrow-roadmap-icon.svg" class="repeater__icon img-fluid" alt="roadmap" /></noscript>                        </div>
                                        <div class="repeater__info">
                                            <div class="repeater__title  fw-light">
                            See Efficiency in Action                        </div>
                                                                <div class="repeater__description  fw-light">
                            <p>Observe how our platform streamlines operational efficiency and compliance, ensuring that medical deliveries are swift, secure, and reliable.</p>
                        </div>
                                        </div>
                </div>
                            <div class="repeater__item sr is-visible" data-duration="1200" data-origin="bottom" data-delay="500" data-distance="60px" data-sr-id="9" style="; visibility: visible;  -webkit-transform: translateY(0) scale(1); opacity: 1;transform: translateY(0) scale(1); opacity: 1;-webkit-transition: all, -webkit-transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.5s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.5s; transition: all, transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.5s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.5s; ">
                                            <div class="repeater__icon-wrap">
                            <img width="48" height="48" decoding="async" src="{{asset('web/assets/images/chat-icon.svg')}}" class="repeater__icon img-fluid entered lazyloaded" alt="chat" data-lazy-src="https://www.cargo.health/wp-content/uploads/2024/05/chat-icon.svg" data-ll-status="loaded"><noscript><img width="48" height="48" decoding="async" src="https://www.cargo.health/wp-content/uploads/2024/05/chat-icon.svg" class="repeater__icon img-fluid" alt="chat" /></noscript>                        </div>
                                        <div class="repeater__info">
                                            <div class="repeater__title  fw-light">
                            Personalized Q&amp;A Session                        </div>
                                                                <div class="repeater__description  fw-light">
                            <p>Have specific questions? Our demo includes a personalized Q&amp;A session to address your unique queries and show how our platform can meet your needs.</p>
                        </div>
                                        </div>
                </div>
                            <div class="repeater__item sr is-visible" data-duration="1200" data-origin="bottom" data-delay="600" data-distance="60px" data-sr-id="10" style="; visibility: visible;  -webkit-transform: translateY(0) scale(1); opacity: 1;transform: translateY(0) scale(1); opacity: 1;-webkit-transition: all, -webkit-transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.6s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.6s; transition: all, transform 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.6s, opacity 1.2s cubic-bezier(0.4, 0.2, 0.4, 1) 0.6s; ">
                                            <div class="repeater__icon-wrap">
                            <img width="48" height="48" decoding="async" src="{{asset('web/assets/images/dashboard-icon.svg')}}" class="repeater__icon img-fluid entered lazyloaded" alt="dashboard" data-lazy-src="https://www.cargo.health/wp-content/uploads/2024/05/dashboard-icon.svg" data-ll-status="loaded"><noscript><img width="48" height="48" decoding="async" src="https://www.cargo.health/wp-content/uploads/2024/05/dashboard-icon.svg" class="repeater__icon img-fluid" alt="dashboard" /></noscript>                        </div>
                                        <div class="repeater__info">
                                            <div class="repeater__title  fw-light">
                            Customized to Your Logistics Needs                        </div>
                                                                <div class="repeater__description  fw-light">
                            <p>Discover the versatility of our platform and how it can be customized to address the specific needs of your niche within the Healthcare industry.</p>
                        </div>
                                        </div>
                </div>
                    </div>
         
            </div>    
</section>


    <section class="section section--gray">
        <div class="container  rounded-4 p-4">
            <div class="mb-4 row">
                <div class="col-md-6 text-light ">
                    <h2 class="mb-3 section__title gsection_title fw-bold" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Experience the Next Generation of <span class="text-brand">Medical Logistics</span> with MediGO Logistcs
                        Health
                    </h2>
                    <p class="mb-4 text-light" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        Request a personalized demo to discover how MediGO Logistcs intelligent delivery network can
                        transform your medical logistics — improving speed, safety, and reliability for every shipment.
                    </p>
                </div>
            </div>

            <form class="row g-4 demo_form justify-content-center" data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5">

                <!-- First and Last Name -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="firstName" placeholder="John" required />
                        <label for="firstName">First Name *</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="lastName" placeholder="Doe" required />
                        <label for="lastName">Last Name *</label>
                    </div>
                </div>

                <!-- Email and Phone -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" placeholder="name@example.com" required />
                        <label for="email">Email *</label>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="tel" class="form-control" id="phone" placeholder="+1 555 123 4567" />
                        <label for="phone">Phone Number</label>
                    </div>
                </div>

                <!-- Organization Name -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="organization" placeholder="Your Organization"
                            required />
                        <label for="organization">Organization Name *</label>
                    </div>
                </div>

                <!-- Organization Type -->
                <div class="col-md-6">
                    <div class="form-floating">
                        <select class="form-select" id="organizationType" required>
                            <option value="" selected disabled>Select Organization Type</option>
                            <option>Laboratory</option>
                            <option>Blood Bank</option>
                            <option>Pharmacy</option>
                            <option>Hospital / Clinic</option>
                            <option>Biopharma / Research</option>
                            <option>Homecare</option>
                            <option>Other</option>
                        </select>
                        <label for="organizationType">Organization Type *</label>
                    </div>
                </div>

                <!-- Medical Courier Questions -->
                <div class="col-12 col-md-6">
                    <label class="form-label mt-3">Are you currently using a medical courier or delivery service?
                        *</label>
                    <select class="form-select" id="usingCourier" required>
                        <option value="" selected disabled>Select option</option>
                        <option>Yes</option>
                        <option>No</option>
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label mt-3">If yes, how satisfied are you with your current delivery
                        solution?</label>
                    <select class="form-select" id="satisfaction">
                        <option value="" selected disabled>Select option</option>
                        <option>Very Satisfied</option>
                        <option>Satisfied</option>
                        <option>Neutral</option>
                        <option>Dissatisfied</option>
                        <option>Very Dissatisfied</option>
                    </select>
                </div>

                <div class="col-12">
                    <div class="form-floating mt-3">
                        <textarea class="form-control" id="challenges" placeholder="Describe challenges"
                            style="height: 100px" required></textarea>
                        <label for="challenges">What challenges or inefficiencies are you facing in your current
                            logistics process? *</label>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-floating mt-3">
                        <input type="text" class="form-control" id="hearAbout"
                            placeholder="How did you hear about MediGO Logistcs?" required />
                        <label for="hearAbout">How did you hear about MediGO Logistcs? *</label>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-floating mt-3">
                        <textarea class="form-control" id="additionalInfo" placeholder="Other details"
                            style="height: 100px"></textarea>
                        <label for="additionalInfo">Any other information or requirements you'd like to share before
                            your demo?</label>
                    </div>
                </div>

                <!-- Agreement -->
                <div class="col-12">
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required />
                        <label class="form-check-label" for="agreeTerms">
                            I agree to receive communication from MediGO Logistcs in accordance with its communication
                            policy.
                            I have read and understand MediGO Logistcs’s <a href="#" class="color_444">Privacy Policy</a>
                            and <a href="#" class="color_444">Terms of Use</a>.
                        </label>
                    </div>
                </div>

                <!-- CAPTCHA -->
                <div class="col-12 mt-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="recaptcha-box">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" id="notRobot" required />
                                    <label for="notRobot" class="mb-0 color_444 text-black">I’m not a robot</label>
                                </div>
                                <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA"
                                    height="40" />
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Submit -->
                <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn border-white bg_primary_light text-white px-5 py-2 rounded-pill">
                        Request Demo
                    </button>
                </div>
            </form>
        </div>
    </section>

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
</script>

<script>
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
</script>

<script>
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



@endsection




@section('jscontent')



@endsection