@extends('layout.master')

<style>
    .styles {
        color: white;
        text-decoration: none !important;
    }

    .header__btn {
        margin-left: 0 !important;
    }

    .form-container {
        background: #1f5664;
        padding: 50px;
        border-radius: 16px;
        max-width: 1300px;
        margin: auto;
        color: #fff;
    }

    /* TITLE */

    .form-title {
        font-size: 30px;
        margin-bottom: 10px;
    }

    .form-desc {
        color: #cde8ee;
        margin-bottom: 35px;
    }

    /* STEP BAR */

    .steps {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 40px;
    }

    .step {
        background: #2a6f7f;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
    }

    .step.active {
        background: #17a2b8;
    }

    /* FORM STEPS */

    .form-step {
        display: none;
    }

    .form-step.active {
        display: block;
    }

    /* GRID */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    /* FIELD */

    .field label {
        display: block;
        font-size: 13px;
        margin-bottom: 5px;
        color: #cde8ee;
    }

    .field input,
    .field select,
    .field textarea {
        width: 100%;
        background: transparent;
        border: none;
        border-bottom: 2px solid rgba(255, 255, 255, 0.4);
        padding: 8px 0;
        color: #fff;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-bottom: 2px solid #3cc5da;
    }
#phone::placeholder {
  color: #FFF;
  font-size: 14px;
  font-style: italic;
}
#address1::placeholder {
  color: #FFF;
  font-size: 14px;
  font-style: italic;
}
::placeholder {
  color: #FFF;
  font-size: 14px;
  font-weight: 400;
}

    /* BUTTONS */

    .form-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
    }

    button {
        background: #17a2b8;
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        color: #fff;
        cursor: pointer;
    }

    button:hover {
        background: #0f8ea2;
    }

    /* MOBILE */

    @media(max-width:900px) {

        .form-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media(max-width:600px) {

        body {
            padding: 10px;
        }

        .form-container {
            padding: 25px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

    }

    .availability-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 20px;
    }

    .day-row {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .daySelect {
        display: none;
        padding: 8px;
        border-radius: 6px;
    }

    .availability-title {
        margin-top: 40px;
        font-size: 20px;
    }

    .availability-desc {
        margin-bottom: 20px;
        color: #cde8ee;
    }
    .career-hero-bg{
    position: relative;
    padding:120px 0;
background-image: url("/web/assets/images/career-head.jpg.webp");
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
}

/* overlay for readability */
.career-hero-bg::before{
    content:"";
    position:absolute;
    inset:0;
    background: linear-gradient(
        to right,
        rgba(255,255,255,0.9) 0%,
        rgba(255,255,255,0.7) 35%,
        rgba(255,255,255,0.3) 60%,
        rgba(255,255,255,0) 100%
    );
}

.career-hero-bg .container{
    position:relative;
    z-index:2;
}

.career-hero-title{
    font-size:48px;
    font-weight:600;
    color:#111;
    line-height:1.2;
}

.career-hero-text{
    font-size:18px;
    color:#444;
    margin:20px 0 30px;
}

.career-btn-primary{
    background:#0d5c63;
    color:#fff;
    padding:12px 26px;
    border-radius:30px;
    text-decoration:none;
    display:inline-block;
}

/* floating stat card */
.career-hero-stat{
    position:absolute;
    bottom:40px;
    left:50%;
    transform:translateX(-50%);
    background:#fff;
    padding:25px 35px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

.career-hero-stat h3{
    font-size:42px;
    color:#0d5c63;
    margin-bottom:5px;
}
.brand-flex-section{
    /* padding:10px 20px; */
    background:#f5f5f5;
}

.brand-flex-wrapper{
    display:flex;
    /* gap:30px; */
    flex-wrap:wrap;
}

.brand-card{
    flex:1 1 calc(33.333% - 20px);
    background:#fff;
    display:flex;
    flex-direction:column;
    /* border-radius:6px; */
    overflow:hidden;
    
}

.brand-card-image img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.brand-card-content{
    padding:25px;
    text-align:center;
}

.brand-card-content h3{
    font-size:20px;
    margin-bottom:12px;
}

.brand-card-content p{
    font-size:15px;
    color:#666;
}
@media (max-width:992px){

    .brand-card{
        flex:1 1 calc(50% - 20px);
    }

}
@media (max-width:576px){

    .brand-flex-wrapper{
        flex-direction:column;
    }

    .brand-card{
        flex:1 1 100%;
    }

    .brand-card-image img{
        height:220px;
    }

}
.mission-banner-modern{
    padding:70px 0;
    background:linear-gradient(135deg,#239CAB,#0f6c78);
    color:#fff;
}

.mission-banner-wrapper{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
}

.mission-banner-text{
    max-width:900px;
}

.mission-banner-title{
    font-size:36px;
    font-weight:600;
    margin-bottom:15px;
}

.mission-banner-desc{
    font-size:17px;
    opacity:0.9;
}

.mission-banner-btn{
    background:#fff;
    color:#0f6c78;
    padding:14px 35px;
    border-radius:30px;
    text-decoration:none;
    font-weight:600;
    white-space:nowrap;
}
@media (max-width:768px){

.mission-banner-wrapper{
    flex-direction:column;
    text-align:center;
}

.mission-banner-action{
    margin-top:20px;
}

}
select{
color:#333;
background:#fff;
}

select option{
color:#333;
}
</style>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const lazyImgs = document.querySelectorAll('[data-lazy-src]');
        lazyImgs.forEach(img => {
            const src = img.dataset.lazySrc;
            const srcset = img.dataset.lazySrcset;
            if (src) img.src = src;
            if (srcset) img.srcset = srcset  ;    
        });
    });
</script>

@section('content')
<section class="career-hero-bg " style="background-image:url('{{asset('web/assets/images/happy-delivery.avif')}}')">>
    <div class="container">
        <div class="row align-items-center">

            <!-- Left Content -->
            <div class="col-lg-6">
                <div class="career-hero-content">
<h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                    data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                    Join MediGo Logistics :
                    A Career Dedicated
                    to Saving Lives </h1>
                <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                    data-mask-duration="1.5" data-mask-stagger="0.25">
                    At MediGo Logistics, our operations are continuous because healthcare is always in demand. We are
                    more than a courier service; we're an integral part of the medical community, actively working
                    24/7/365. If you're passionate about contributing to healthcare and seeking a dynamic career, MediGo
                    Logistics is your platform for making a real difference.
                </p>

                    <div class="career-hero-buttons">
                      <button class="header__btn btns btn_dark_brand text-white rounded-5 fs-12 px-3">
                    <a class="styles" style="color:white " href="#">
                        Apply Now <svg class="section__btn-icon" role="presentation" width="20" height="20"
                            viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15.2929 24.7071C15.6834 25.0976 16.3166 25.0976 16.7071 24.7071L23.0711 18.3431C23.4616 17.9526 23.4616 17.3195 23.0711 16.9289C22.6805 16.5384 22.0474 16.5384 21.6569 16.9289L16 22.5858L10.3431 16.9289C9.95262 16.5384 9.31946 16.5384 8.92893 16.9289C8.53841 17.3195 8.53841 17.9526 8.92893 18.3431L15.2929 24.7071ZM15 8L15 24L17 24L17 8L15 8Z"
                                fill="white"></path>
                            <circle cx="16" cy="16" r="15" stroke="white" stroke-width="2"></circle>
                        </svg>
                    </a>

                </button>
                    </div>

                </div>
            </div>

        </div>

        <!-- Floating Stat Card -->
        <!-- <div class="career-hero-stat">
            <h3><span class="counter-number" data-target="80">80</span>+</h3>
            <p>Full time medical <br> couriers and growing</p>
        </div> -->

    </div>
</section>

{{--<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Image -->
            <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                data-reveal-type="elegant" data-reveal-duration="1.5">
                <div class="position-relative">
                    <img class="img__shape1" src="{{asset('web/assets/images/career-head.jpg.webp')}}"
                        alt="Medical Courier" class="img-fluid rounded shadow-sm">
                    <div class="card end-0 info me-3 p-4 position-absolute section__info shadow-lg bottom-0  ">
                        <div class="section__info-title title--medium sr text_primary_light mb-0">
                            <span class="counter-number " data-target="80">0</span>+
                        </div>
                        <div class="section__info-text">
                            full time medical <br> couriers and growing !
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Text -->
            <div class="col-12 col-md-6 ps-3 sr">
                <h1 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask data-mask-type="lines"
                    data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                    Join MediGo Logistics :
                    A Career Dedicated
                    to Saving Lives </h1>
                <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                    data-mask-duration="1.5" data-mask-stagger="0.25">
                    At MediGo Logistics, our operations are continuous because healthcare is always in demand. We are
                    more than a courier service; we're an integral part of the medical community, actively working
                    24/7/365. If you're passionate about contributing to healthcare and seeking a dynamic career, MediGo
                    Logistics is your platform for making a real difference.
                </p>
                <button class="header__btn btns btn_dark_brand text-white rounded-5 fs-12 px-3">
                    <a class="styles" style="color:white " href="#">
                        Apply Now <svg class="section__btn-icon" role="presentation" width="20" height="20"
                            viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M15.2929 24.7071C15.6834 25.0976 16.3166 25.0976 16.7071 24.7071L23.0711 18.3431C23.4616 17.9526 23.4616 17.3195 23.0711 16.9289C22.6805 16.5384 22.0474 16.5384 21.6569 16.9289L16 22.5858L10.3431 16.9289C9.95262 16.5384 9.31946 16.5384 8.92893 16.9289C8.53841 17.3195 8.53841 17.9526 8.92893 18.3431L15.2929 24.7071ZM15 8L15 24L17 24L17 8L15 8Z"
                                fill="white"></path>
                            <circle cx="16" cy="16" r="15" stroke="white" stroke-width="2"></circle>
                        </svg>
                    </a>

                </button>


            </div>

        </div>
    </div>
</section> --}}

 


<div id="panel-22-0-0-3" class="so-panel widget widget_our-services-section" data-index="3">
    <div class="so-widget-our-services-section so-widget-our-services-section-style-d75171398898-22">
        <section class="section py-5 bg-light" id="our-services">
            <div class="container pt-5">

                <!-- Section Heading -->
                <div class="row mb-5">
                    <div class="col-lg-6">
                        <h2 class="fw-light">

                            Drive with Purpose: A Career That Goes Beyond the Ordinary
                        </h2>
                    </div>
                    <div class="col-lg-6">
                        <p class="text-muted">

                            At MediGo Logistics, the cornerstone of our success is our team's unwavering dedication and
                            expertise. Each member brings unique skills and experiences, united by our mission to
                            pioneer a patient-first approach in medical courier services.
                        </p>
                    </div>
                </div>

<section class="brand-flex-section">

    <div class="brand-flex-wrapper">

        <!-- Card 1 -->
        <div class="brand-card">
            <div class="brand-card-image">
                <img src="{{asset('web/assets/images/toy-truck.avif')}}" alt="">
            </div>

            <div class="brand-card-content">
                <h3>Seeking Frontline Heroes: Be a Catalyst in Medical Logistics</h3>
                <p>
                   We are looking for extraordinary medical couriers to expand our team across the Northeast USA. Bring your dedication to excellence and enjoy the independence of being your own boss, supported by a company that treats you like family.
                </p>
            </div>
        </div>


        <!-- Card 2 -->
        <div class="brand-card">
            <div class="brand-card-content">
                <h3>Leveraging Advanced Technology for Smoother Deliveries</h3>
                <p>
                    Utilize our cutting-edge driver app to streamline your deliveries. Our innovative technology simplifies your work with optimized routing and digital documentation, making your job easier and more efficient..
                </p>
            </div>

            <div class="brand-card-image">
                <img src="{{asset('web/assets/images/how-technology.png')}}" alt="">
            </div>
        </div>


        <!-- Card 3 -->
        <div class="brand-card">
            <div class="brand-card-image">
                <img src="{{asset('web/assets/images/heroic.avif')}}" alt="">
            </div>

            <div class="brand-card-content">
                <h3>Recognizing Excellence: A Culture of Appreciation and Growth</h3>
                <p>
                    At MediGo Logistics, we do more than monitor performance; we recognize and reward it. Stand out by consistently delivering excellence, and gain access to prestigious and fulfilling opportunities..
                </p>
            </div>
        </div>

    </div>

</section>
</div>
           {{-- <div class="container">

                <!-- Section Heading -->
                <div class="row mb-5">
                    <div class="col-lg-6">
                        <h2 class="fw-light">

                            Drive with Purpose: A Career That Goes Beyond the Ordinary
                        </h2>
                    </div>
                    <div class="col-lg-6">
                        <p class="text-muted">

                            At MediGo Logistics, the cornerstone of our success is our team's unwavering dedication and
                            expertise. Each member brings unique skills and experiences, united by our mission to
                            pioneer a patient-first approach in medical courier services.
                        </p>
                    </div>
                </div>

                <!-- 3 Service Boxes -->
                <div class="row g-4">

                    <!-- Box 1 -->
                    <div class="col-lg-4">
                        <div class="p-5 rounded-4 text-white h-100" style="background-color:#239CAB;">

                            <i class="fa-solid fa-box-open fs-3 mb-4"></i>

                            <h5 class="fw-semibold mb-3">

                                Seeking Frontline Heroes: Be a Catalyst in Medical Logistics
                            </h5>

                            <p class="small">

                                We are looking for extraordinary medical couriers to expand our team across the
                                Northeast USA. Bring your dedication to excellence and enjoy the independence of being
                                your own boss, supported by a company that treats you like family.
                            </p>
                        </div>
                    </div>

                    <!-- Box 2 -->
                    <div class="col-lg-4">
                        <div class="p-5 rounded-4 text-white h-100" style="background-color:#239CAB;">

                            <i class="fa-solid fa-user-doctor fs-3 mb-4"></i>

                            <h5 class="fw-semibold mb-3">

                                Leveraging Advanced Technology for Smoother Deliveries
                            </h5>

                            <p class="small">
                                Utilize our cutting-edge driver app to streamline your deliveries. Our innovative
                                technology simplifies your work with optimized routing and digital documentation, making
                                your job easier and more efficient.
                            </p>

                        </div>
                    </div>

                    <!-- Box 3 -->
                    <div class="col-lg-4">
                        <div class="p-5 rounded-4 text-white h-100" style="background-color:#239CAB;">

                            <i class="fa-solid fa-chart-line fs-3 mb-4"></i>

                            <h5 class="fw-semibold mb-3">

                                Recognizing Excellence: A Culture of Appreciation and Growth
                            </h5>

                            <p class="small">
                                At MediGo Logistics, we do more than monitor performance; we recognize and reward it.
                                Stand out by consistently delivering excellence, and gain access to prestigious and
                                fulfilling opportunities.
                            </p>
                        </div>
                    </div>

                </div>
            </div>--}}
        </section>
    </div>
</div>


<section class="py-5">
    <div class="container">
        <div class="row align-items-center">


            <!-- Right Text -->
            <div class="col-12 col-md-6 ps-3 sr">
                <h3 class="section__title title--medium fw-light mb-3 title mb-lg-4 title-about" data-mask
                    data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">

                    Why Just Have a Job <br> When You Can Have a Mission?
                </h3>

                <p class="color_444 mb-4" data-mask data-mask-type="lines" data-mask-delay="0.9"
                    data-mask-duration="1.5" data-mask-stagger="0.25">
                    Join us in our mission to transport critical medical items with the urgency and care they require.
                    Enjoy smooth operations with our user-friendly mobile platform, choosing your own hours for ultimate
                    flexibility.
                </p>
                <h4 class="subtitle mb-3 title text-black">Benefits of Driving at MediGo logistics</h4>
                <ul class="text-start small">
                    <li><strong>Career Progression</strong> : Embrace a career with limitless growth opportunities.</li>
                    <li><strong>Real Impact</strong>: Make a daily difference in patients' lives.</li>
                    <li><strong>Family Atmosphere</strong> : Be part of a team that values connection, mentorship, and a
                        unified mission.</li>

                </ul>
            </div>
            <!-- Left Image -->
            <div class="col-12 col-md-6 mb-4 mb-md-0 text-center sr" data-reveal-delay="0.5" data-reveal=""
                data-reveal-type="elegant" data-reveal-duration="1.5">
                <div class="position-relative">
                    <img src="{{asset('web/assets/images/career-mision.jpg.webp')}}" alt="Medical Courier"
                        class="img-fluid rounded shadow-sm">
                </div>
                <div class="card start-0 info me-3 p-4 position-absolute section__info shadow-lg bottom-0  ">

                    <div class="section__info-text mb-2">

                        Check out the feedback
                        <br> from other drivers in our <br> fleet on their experiences.
                    </div>
                    <button class="header__btn btns btn_dark_brand text-white rounded-5 fs-12 px-3">
                        <a class="styles" style="color:white " href="#">
                            Explore Feedback
                        </a>

                    </button>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="py-5">
    <div class="form-container">

        <h2 class="form-title">Become a Medical Courier at MediGo logistics Today!</h2>
        <p class="form-desc">
            Apply below to join our healthcare logistics team.
        </p>

        <!-- STEP BAR -->

        <div class="steps">
            <div class="step active">GENERAL INFORMATION</div>
            <div class="step">ELIGIBILITY & REQUIREMENTS</div>
            <div class="step">DRIVING & DELIVERY EXPERIENCE </div>
            <div class="step">SKILLS & COMPETENCIES</div>
            <div class="step">DRIVING AVAILABILITY & COMPENSATION</div>
            <div class="step">ADDITIONAL INFORMATION</div>
        </div>

        <form id="multiForm">

            <!-- STEP 1 -->

            <div class="form-step active">

                <div class="form-grid">

                    <div class="field">
                        <label>First Name *</label>
                        <input type="text" required>
                    </div>

                    <div class="field">
                        <label>Last Name *</label>
                        <input type="text" required>
                    </div>

                    <div class="field">
                        <label>Date of Birth *</label>
                        <input type="date" required>
                    </div>

                    <div class="field">
                        <label for="gender">Gender:</label>

                        <select name="gender" id="gender">
                            <option value="Select">Select Options</option>
                            <option value="male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Non-Binary">Non-Binary</option>
                            <option value="Decline to Self-Identity">Decline To Self-Identity</option>
                        </select>
                    </div>

                    <div class="field">

                        <label for="race">Race <span class="required">*</span></label>

                        <select id="race" name="race" required>

                            <option value="">Select option</option>
                            <option value="Hispanic or Latino">Hispanic or Latino</option>
                            <option value="White (Non Hispanic or Latino)">White (Non Hispanic or Latino)</option>
                            <option value="Black or African American">Black or African American</option>
                            <option value="Native Hawaiian or Other Pacific Islander">Native Hawaiian or Other Pacific
                                Islander</option>
                            <option value="Asian">Asian</option>
                            <option value="American Indian or Alaskan Native">American Indian or Alaskan Native</option>
                            <option value="Two or More Races">Two or More Races</option>
                            <option value="Decline to Self-identify">Decline to Self-identify</option>

                        </select>

                    </div>

                    <div class="field">

                        <label for="phone">
                            Primary Phone Number <span class="required">*</span>
                        </label>

                        <input type="tel" id="phone" name="phone" placeholder="Enter phone number" required>

                    </div>
                    <div class="field">

                        <label for="phone">
                            Secondary Phone Number <span class="required">*</span>
                        </label>

                        <input type="tel" id="phone" name="phone" placeholder="Enter phone number" required>

                    </div>





                    <div class="field">
                        <label>Email *</label>
                        <input type="email" required>
                    </div>

                    <div class="field half">

                        <label for="address1">
                            Address Line 1 <span class="required">*</span>
                        </label>

                        <input type="text" id="address1" name="address1" placeholder="Enter address" required>

                    </div>


                    <div class="field half">

                        <label for="address1">
                            Address Line 2 <span class="required">*</span>
                        </label>

                        <input type="text" id="address1" name="address1" placeholder="Enter address" required>

                    </div>
                    <div class="field">
                        <label>City</label>
                        <input type="text">
                    </div>
                    <div class="field">
                        <label>State</label>
                        <input type="text">
                    </div>
                    <div class="field">
                        <label>Zip Code</label>
                        <input type="text">
                    </div>


                </div>

            </div>

            <!-- STEP 2 -->

            <div class="form-step">

                <div class="form-grid">

                    <!-- Driver License -->

                    <div class="field">
                        <label>Valid Driver's License *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>

                    <!-- License State -->

                    <div class="field">
                        <label>Driver License State *</label>
                        <input type="text" placeholder="State">
                    </div>

                    <!-- SSN or EIN -->

                    <div class="field">
                        <label>Applying With *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Social Security Number (SSN)</option>
                            <option>Employment Identification Number (EIN)</option>
                        </select>
                    </div>

                    <!-- Vehicle Type -->

                    <div class="field">
                        <label>Primary Vehicle Type *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Scooter/Bike</option>
                            <option>Sedan</option>
                            <option>SUV</option>
                            <option>Van</option>
                            <option>Truck</option>
                        </select>
                    </div>

                    <!-- Vehicle Ownership -->

                    <div class="field">
                        <label>Vehicle Ownership *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Owned</option>
                            <option>Leased</option>
                        </select>
                    </div>

                    <!-- Plate State -->

                    <div class="field">
                        <label>License Plate State *</label>
                        <input type="text" placeholder="State">
                    </div>

                    <!-- Make -->

                    <div class="field">
                        <label>Vehicle Make *</label>
                        <input type="text">
                    </div>

                    <!-- Model -->

                    <div class="field">
                        <label>Vehicle Model *</label>
                        <input type="text">
                    </div>

                    <!-- Year -->

                    <div class="field">
                        <label>Vehicle Year *</label>
                        <input type="number" min="1000" max="9999">
                    </div>

                    <!-- Secondary Vehicle -->

                    <!-- <div class="field checkbox">
                        <label>
                            <input type="checkbox" id="secondaryVehicle">
                            Do you have a Secondary Vehicle?
                        </label>
                    </div> -->

                    <!-- Insurance -->

                    <div class="field">
                        <label>Active Auto Insurance *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>

                    <!-- EZPass -->

                    <div class="field">
                        <label>Do you have an EZ-Pass *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>

                    <!-- Smartphone -->

                    <div class="field">
                        <label>Smartphone Type *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Android</option>
                            <option>Apple</option>
                        </select>
                    </div>

                    <!-- Provider -->

                    <div class="field">
                        <label>Service Provider *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Verizon</option>
                            <option>AT&T</option>
                            <option>T-Mobile</option>
                            <option>Other</option>
                        </select>
                    </div>

                </div>

            </div>

            <!-- STEP 3 -->

            <div class="form-step">


                <div class="form-grid">

                    <!-- Weather driving -->

                    <div class="field">
                        <label>Comfortable driving in inclement weather? *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>Yes</option>
                            <option>No</option>
                        </select>
                    </div>

                    <!-- Driving hours -->

                    <div class="field">
                        <label>How many hours do you drive per day? *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>&lt;3 hours</option>
                            <option>3-5 hours</option>
                            <option>5-8 hours</option>
                            <option>9-12 hours</option>
                            <option>12+ hours</option>
                        </select>
                    </div>

                    <!-- Miles -->

                    <div class="field">
                        <label>How many miles do you drive per day? *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>0-50 miles</option>
                            <option>50-100 miles</option>
                            <option>100-200 miles</option>
                            <option>200-300 miles</option>
                            <option>300+ miles</option>
                        </select>
                    </div>

                    <!-- Courier years -->

                    <div class="field">
                        <label>Years of courier / delivery experience *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>0 years</option>
                            <option>1 year</option>
                            <option>2 years</option>
                            <option>3 years</option>
                            <option>4 years</option>
                            <option>5 years</option>
                            <option>6 years</option>
                            <option>7 years</option>
                            <option>8 years</option>
                            <option>9 years</option>
                            <option>10+ years</option>
                        </select>
                    </div>

                    <!-- Experience description -->

                    <div class="field">
                        <label>Describe your delivery experience *</label>
                        <textarea rows="4" placeholder="List companies you worked for"></textarea>
                    </div>

                    <!-- Healthcare courier -->

                    <div class="field">
                        <label>Have you worked as a courier for a healthcare facility? *</label>
                        <select required>
                            <option value="">Select option</option>
                            <option>No</option>
                            <option>Blood Bank</option>
                            <option>Hospital</option>
                            <option>Laboratory</option>
                            <option>Pharmacy</option>
                            <option>Medical Courier Service</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <!-- Medical courier years -->

                    <div class="field">
                        <label>Years of medical courier experience</label>
                        <select>
                            <option value="">Select option</option>
                            <option>0 years</option>
                            <option>1 year</option>
                            <option>2 years</option>
                            <option>3 years</option>
                            <option>4 years</option>
                            <option>5 years</option>
                            <option>6 years</option>
                            <option>7 years</option>
                            <option>8 years</option>
                            <option>9 years</option>
                            <option>10+ years</option>
                        </select>
                    </div>

                    <!-- Medical courier description -->

                    <div class="field">
                        <label>Describe your medical courier experience</label>
                        <textarea rows="4" placeholder="Companies and medical facilities you worked with"></textarea>
                    </div>

                </div>

            </div>

            <!-- STEP 4 -->

            <div class="form-step">

                <div class="form-grid">

                    <!-- Customer service -->

                    <div class="field">
                        <label>
                            Describe your experience in customer service and why it is important
                            when interacting with medical staff daily. *
                        </label>

                        <textarea rows="5" placeholder="Type your answer"></textarea>
                    </div>

                    <!-- Motivation -->

                    <div class="field">
                        <label>
                            What personally motivates you to come in every day and work? *
                        </label>

                        <textarea rows="5" placeholder="Type your answer"></textarea>
                    </div>

                    <!-- Medical courier -->

                    <div class="field">
                        <label>
                            Why are you interested in a career as a Medical Courier? *
                        </label>

                        <textarea rows="5" placeholder="Type your answer"></textarea>
                    </div>

                    <!-- Why join -->

                    <div class="field">
                        <label>
                            Why do you want to join MediGo logistics? *
                        </label>

                        <textarea rows="5" placeholder="Type your answer"></textarea>
                    </div>

                    <!-- Case study -->

                    <div class="field">
                        <label>
                            Case Study: You have two high-priority deliveries but there is traffic delay.
                            How would you handle this situation? *
                        </label>

                        <textarea rows="5" placeholder="Type your answer"></textarea>
                    </div>

                    <!-- Unique skills -->

                    <div class="field">
                        <label>
                            What unique skills or qualities set you apart? Why should we hire you? *
                        </label>

                        <textarea rows="5" placeholder="Type your answer"></textarea>
                    </div>

                </div>

            </div>

            <!-- STEP 5 -->

            <div class="form-step">

                <div class="form-grid">

                    <!-- currently employed -->
                    <div class="field">
                        <label for="employed">Are you currently employed? *</label>
                        <select id="employed" name="employed" required>
                            <option value="">Select option</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <!-- employer -->
                    <div class="field">
                        <label for="employer">Current or most recent employer *</label>
                        <input type="text" id="employer" name="employer" placeholder="Type your answer" required>
                    </div>

                    <!-- role -->
                    <div class="field">
                        <label for="jobRole">Job Role *</label>
                        <input type="text" id="jobRole" name="job_role" placeholder="Type your answer" required>
                    </div>

                    <!-- full or part -->
                    <div class="field">
                        <label for="workType">Full-time or Part-time? *</label>
                        <select id="workType" name="work_type" required>
                            <option value="">Select option</option>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                        </select>
                    </div>

                    <!-- primary or secondary -->
                    <div class="field">
                        <label for="jobPriority">Main or Secondary job? *</label>
                        <select id="jobPriority" name="job_priority" required>
                            <option value="">Select option</option>
                            <option value="Primary only">Primary and only job</option>
                            <option value="Primary with secondary">Primary job but will have secondary</option>
                            <option value="Secondary">Secondary job</option>
                        </select>
                    </div>

                    <!-- desired pay -->
                    <div class="field">
                        <label for="weeklyPay">Desired Weekly Gross Pay ($) *</label>
                        <input type="number" id="weeklyPay" name="weekly_pay" placeholder="Type amount" required>
                    </div>

                    <!-- outside hours -->
                    <div class="field">
                        <label for="outsideHours">Availability outside normal hours *</label>
                        <select id="outsideHours" name="outside_hours" required>
                            <option value="">Select option</option>
                            <option value="Always">Always willing</option>
                            <option value="Often">Often willing</option>
                            <option value="Sometimes">Sometimes willing</option>
                            <option value="Rarely">Rarely willing</option>
                            <option value="Not willing">Not willing</option>
                        </select>
                    </div>

                    <!-- start date -->
                    <div class="field">
                        <label for="startDate">Earliest start date *</label>
                        <input type="date" id="startDate" name="start_date" required>
                    </div>

                </div>


                <h4 class="availability-title">What hours are you available to drive?</h4>

                <p class="availability-desc">
                    Select the days you can work and choose your availability.
                </p>


                <div class="availability-grid">

                    <!-- Monday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="mon">
                            Monday
                        </label>

                        <select id="mon" name="monday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option value="Total">Total Availability</option>
                            <option value="Morning">Morning (8am - 4pm)</option>
                            <option value="Afternoon">Afternoon (12pm - 8pm)</option>
                            <option value="Evening">Evening (4pm - 12am)</option>
                            <option value="Overnight">Overnight (10pm - 4am)</option>
                            <option value="Flexible">Flexible</option>
                        </select>
                    </div>


                    <!-- Tuesday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="tue">
                            Tuesday
                        </label>

                        <select id="tue" name="tuesday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option>Total Availability</option>
                            <option>Morning (8am - 4pm)</option>
                            <option>Afternoon (12pm - 8pm)</option>
                            <option>Evening (4pm - 12am)</option>
                            <option>Overnight (10pm - 4am)</option>
                            <option>Flexible</option>
                        </select>
                    </div>


                    <!-- Wednesday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="wed">
                            Wednesday
                        </label>

                        <select id="wed" name="wednesday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option>Total Availability</option>
                            <option>Morning (8am - 4pm)</option>
                            <option>Afternoon (12pm - 8pm)</option>
                            <option>Evening (4pm - 12am)</option>
                            <option>Overnight (10pm - 4am)</option>
                            <option>Flexible</option>
                        </select>
                    </div>


                    <!-- Thursday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="thu">
                            Thursday
                        </label>

                        <select id="thu" name="thursday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option>Total Availability</option>
                            <option>Morning (8am - 4pm)</option>
                            <option>Afternoon (12pm - 8pm)</option>
                            <option>Evening (4pm - 12am)</option>
                            <option>Overnight (10pm - 4am)</option>
                            <option>Flexible</option>
                        </select>
                    </div>


                    <!-- Friday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="fri">
                            Friday
                        </label>

                        <select id="fri" name="friday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option>Total Availability</option>
                            <option>Morning (8am - 4pm)</option>
                            <option>Afternoon (12pm - 8pm)</option>
                            <option>Evening (4pm - 12am)</option>
                            <option>Overnight (10pm - 4am)</option>
                            <option>Flexible</option>
                        </select>
                    </div>


                    <!-- Saturday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="sat">
                            Saturday
                        </label>

                        <select id="sat" name="saturday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option>Total Availability</option>
                            <option>Morning (8am - 4pm)</option>
                            <option>Afternoon (12pm - 8pm)</option>
                            <option>Evening (4pm - 12am)</option>
                            <option>Overnight (10pm - 4am)</option>
                            <option>Flexible</option>
                        </select>
                    </div>


                    <!-- Sunday -->
                    <div class="day-row">
                        <label>
                            <input type="checkbox" class="dayCheck" data-target="sun">
                            Sunday
                        </label>

                        <select id="sun" name="sunday_time" class="daySelect" disabled>
                            <option value="">Select availability</option>
                            <option>Total Availability</option>
                            <option>Morning (8am - 4pm)</option>
                            <option>Afternoon (12pm - 8pm)</option>
                            <option>Evening (4pm - 12am)</option>
                            <option>Overnight (10pm - 4am)</option>
                            <option>Flexible</option>
                        </select>
                    </div>

                </div>

            </div>

            <!-- STEP 6 -->

            <div class="form-step">

                <div class="form-grid">

                    <!-- Additional Message -->

                    <div class="field full">
                        <label>
                            Is there anything additional you'd like to share with our hiring team? *
                        </label>

                        <textarea placeholder="Type your answer" minlength="50" required></textarea>

                        <small class="helper">
                            Please enter at least 50 characters.
                        </small>
                    </div>


                    <!-- Resume -->

                    <div class="field">
                        <label>Upload your resume</label>
                        <input type="file" accept=".pdf,.doc,.docx">
                        <small>Max file size: 50MB</small>
                    </div>


                    <!-- Video Upload -->

                    <div class="field">
                        <label>
                            Upload a short video introducing yourself and explaining why you are the ideal candidate.
                        </label>

                        <input type="file" accept="video/*">
                        <small>Max file size: 50MB</small>
                    </div>


                    <!-- Reference Option -->

                    <div class="field">
                        <label>
                            Can you provide a professional reference? *
                        </label>

                        <select id="referenceSelect" required>
                            <option value="">Select option</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>


                </div>



                <!-- Reference Fields -->

               



                <!-- Consent -->

                

               

                

            </div>




            <!-- BUTTONS -->

            <div class="form-footer">

                <button type="button" id="prevBtn">Previous</button>
                <button type="button" id="nextBtn">Next</button>

            </div>

        </form>

    </div>
</section>
{{--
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
                        <h2 class="section__title title sr mb-5" data-mask data-mask-type="lines" data-mask-delay="0.9"
                            data-mask-duration="1.5" data-mask-stagger="0.25">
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
                                            <img src="{{asset('web/assets/images/hipaa.png')}}"
                                                class="logos__image img-fluid" alt="HIPAA">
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
                                        We provide secure, compliant transport of medical specimens with full
                                        chain-of-custody.
                                    </p>

                                    <p id="deliverText2">
                                        Our couriers follow strict HIPAA/OSHA standards ensuring proper handling and
                                        confidentiality.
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
                    <img class="rounded-5 img__shape2" src="{{asset('web/assets/images/2149035891.jpg')}}"
                        alt="Medical Courier" class="img-fluid rounded shadow-sm">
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
                    <h2 class="fw-light mb-3 mb-lg-4 sr title title--medium title-about" data-mask
                        data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
                        Transforming Medical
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

</section>--}}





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
<script>
    document.querySelectorAll("input, textarea").forEach(field => {

  field.addEventListener("input", function () {

    // Regex to detect ANY html tag including script
    const htmlRegex = /<[^>]*>/g;

    if (htmlRegex.test(this.value)) {
      alert("HTML or script tags are not allowed.");
      
      // remove tags automatically
      this.value = this.value.replace(htmlRegex, "");
    }

  });

});
document.querySelectorAll("input, textarea").forEach(field=>{
  field.setAttribute("pattern","^[^<>]*$");
});
</script>
<script>

    let currentStep = 0;

    const steps = document.querySelectorAll(".form-step");
    const stepIndicators = document.querySelectorAll(".step");

    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");

    function showStep(index) {

        steps.forEach((step, i) => {
            step.classList.toggle("active", i === index);
        });

        stepIndicators.forEach((step, i) => {
            step.classList.toggle("active", i <= index);
        });

        prevBtn.style.display = index === 0 ? "none" : "inline-block";
        nextBtn.textContent = index === steps.length - 1 ? "Submit" : "Next";

    }

    showStep(currentStep);

    nextBtn.onclick = function () {

        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        } else {
            document.getElementById("multiForm").submit();
        }

    };

    prevBtn.onclick = function () {

        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }

    };
    document.querySelectorAll(".dayCheck").forEach(box => {

        box.addEventListener("change", function () {

            let select = document.getElementById(this.dataset.day);

            if (this.checked) {
                select.style.display = "block";
            } else {
                select.style.display = "none";
            }

        });

    });

</script>


@endsection




@section('jscontent')


@endsection