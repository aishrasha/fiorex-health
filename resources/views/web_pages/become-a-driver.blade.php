@extends('layout.master')

@section('content')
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



<style>
    .bg_grad {
        background: linear-gradient(90deg, var(--brand-dark) 0%, #814abb 100%);
    }

    .driver-reg-form-tabs .nav-link:not(.active) {
        color: #fff !important;
        opacity: 0.6;
    }

    .driver-reg-form-tabs .nav-link.active {
        color: #182353 !important;
        background-color: #fff !important;
    }

    .driver-reg-form .form-select,
    .driver-reg-form .form-control {
        box-shadow: none !important;
    }
</style>

<!-- Page Header -->
<section class="page-header section--gray">
    <h1 class="title--medium title mb-3" data-mask data-mask-type="lines" data-mask-delay="0.9"
        data-mask-duration="1.5" data-mask-stagger="0.25">
        Become a Medical Courier with MediGO Logistcs
    </h1>
    <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
        Join our network of professional healthcare drivers and help deliver critical medical supplies on time.
    </p>
</section>


<!-- DRIVER / MEDICAL COURIER REGISTRATION (multi-step) -->
<section class="container-fluid bg_gredient my-5">
    <div class="container ">
        <div class="card bg_grad text-white shadow-sm">
            <div class="card-body p-4">

                <h3 class="mb-2">Become a Medical Courier</h3>
                <p class="text-white-50 mb-4">Please complete the application. Fields marked * are required.</p>

                <!-- STEP INDICATORS -->
                <ul class="nav nav-pills mb-4 driver-reg-form-tabs" id="stepTabs" role="tablist">
                    <li class="nav-item me-2"><button class="nav-link active">1. General</button></li>
                    <li class="nav-item me-2"><button class="nav-link">2. Eligibility</button></li>
                    <li class="nav-item me-2"><button class="nav-link">3. Driving & Delivery</button></li>
                    <li class="nav-item me-2"><button class="nav-link">4. Skills</button></li>
                    <li class="nav-item me-2"><button class="nav-link">5. Availability</button></li>
                    <li class="nav-item"><button class="nav-link">6. Additional</button></li>
                </ul>

                <form id="driverForm" novalidate class="driver-reg-form">

                    <!-- STEP 1 -->
                    <div class="step">
                        <h5 class="mb-3">General Information</h5>
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">First name *</label>
                                <input type="text" class="form-control" name="firstName" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Last name *</label>
                                <input type="text" class="form-control" name="lastName" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Date of birth *</label>
                                <input type="text" class="form-control datepicker" name="dob" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Gender *</label>
                                <select class="form-select select2" name="gender" required>
                                    <option value="">Select</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Non-binary</option>
                                    <option>Prefer not to say</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Race / Ethnicity</label>
                                <select class="form-select select2" name="race">
                                    <option value="">Select</option>
                                    <option>Asian</option>
                                    <option>Black / African American</option>
                                    <option>Hispanic / Latino</option>
                                    <option>White</option>
                                    <option>Other</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Primary phone *</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>

                            <div class="col-12">
                                <hr>
                            </div>

                            <div class="col-md-8">
                                <label class="form-label">Address line 1 *</label>
                                <input type="text" class="form-control" name="address1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Address line 2</label>
                                <input type="text" class="form-control" name="address2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">City *</label>
                                <input type="text" class="form-control" name="city" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">State *</label>
                                <select class="form-select select2" name="state" required>
                                    <option value="">Select state</option>
                                    <option>New York</option>
                                    <option>New Jersey</option>
                                    <option>Connecticut</option>
                                    <option>Pennsylvania</option>
                                    <option>Massachusetts</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">ZIP *</label>
                                <input type="text" class="form-control" name="zipcode" required>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="step d-none">
                        <h5 class="mb-3">Eligibility & Requirements</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Valid Driver's License? *</label>
                                <select class="form-select select2" id="hasLicense" name="hasLicense">
                                    <option value="">Select</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>

                            <div class="col-md-6 license-details d-none">
                                <label class="form-label">License State *</label>
                                <select class="form-select select2" name="licenseState">
                                    <option value="">Select</option>
                                    <option>New York</option>
                                    <option>New Jersey</option>
                                    <option>Pennsylvania</option>
                                </select>
                            </div>

                            <div class="col-md-6 license-details d-none">
                                <label class="form-label">License Number *</label>
                                <input type="text" class="form-control" name="licenseNumber">
                            </div>

                            <div class="col-md-6 license-details d-none">
                                <label class="form-label">License Expiration *</label>
                                <input type="text" class="form-control datepicker" name="licenseExpiry">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Applying with *</label>
                                <select class="form-select select2" name="ssnOrEin">
                                    <option value="">Select</option>
                                    <option value="ssn">SSN</option>
                                    <option value="ein">EIN</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Do you have auto insurance? *</label>
                                <select class="form-select select2" id="hasInsurance" name="hasInsurance">
                                    <option value="">Select</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>

                            <div class="col-md-6 insurance-details d-none">
                                <label class="form-label">Auto Policy Insurer *</label>
                                <input type="text" class="form-control" name="insurer">
                            </div>

                            <div class="col-md-6 insurance-details d-none">
                                <label class="form-label">Auto Policy Expiration *</label>
                                <input type="text" class="form-control datepicker" name="policyExpiry">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Do you have an EZ-Pass? *</label>
                                <select class="form-select select2" name="ezpass">
                                    <option value="">Select</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Smartphone Type *</label>
                                <select class="form-select select2" name="smartphoneType">
                                    <option value="">Select</option>
                                    <option>Android</option>
                                    <option>iPhone</option>
                                    <option>Other</option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="step d-none">
                        <h5 class="mb-3">Driving & Delivery Experience</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Years of experience *</label>
                                <select class="form-select select2" id="yearsExp" name="yearsExp">
                                    <option value="">Select</option>
                                    <option value="0">0 Years (No Experience)</option>
                                    <option value="1">1 Year</option>
                                    <option value="2">2 Years</option>
                                    <option value="3">3+ Years</option>
                                </select>
                            </div>

                            <div class="col-md-6 exp-details d-none">
                                <label class="form-label">Held courier role before? *</label>
                                <select class="form-select select2" name="priorCourier">
                                    <option value="">Select</option>
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>

                            <div class="col-md-6 exp-details d-none">
                                <label class="form-label">Years as medical courier</label>
                                <select class="form-select select2" name="yearsMedicalCourier">
                                    <option value="">Select</option>
                                    <option>Less than 1</option>
                                    <option>1 year</option>
                                    <option>2 years</option>
                                    <option>3+ years</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Hours driven per day *</label>
                                <select class="form-select select2" name="hoursPerDay">
                                    <option value="">Select</option>
                                    <option>&lt;3 hours</option>
                                    <option>3-5 hours</option>
                                    <option>5-8 hours</option>
                                    <option>8+ hours</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Miles driven per day *</label>
                                <select class="form-select select2" name="milesPerDay">
                                    <option value="">Select</option>
                                    <option>0-50</option>
                                    <option>50-100</option>
                                    <option>100-200</option>
                                    <option>200+</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Describe your delivery experience</label>
                                <textarea class="form-control" name="deliveryDescription" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4 -->
                    <div class="step d-none">
                        <h5 class="mb-3">Skills & Competencies</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">What motivates you? *</label>
                                <textarea class="form-control" name="motivation" rows="2"></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Customer service experience *</label>
                                <textarea class="form-control" name="customerService" rows="2"></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Certifications (HIPAA, OSHA, etc.)</label>
                                <input type="text" class="form-control" name="certifications">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 5 -->
                    <div class="step d-none">
                        <h5 class="mb-3">Availability & Compensation</h5>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Days available</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" name="days[]" value="Mon">
                                        Mon
                                    </label>
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" name="days[]" value="Tue">
                                        Tue
                                    </label>
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" name="days[]" value="Wed">
                                        Wed
                                    </label>
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" name="days[]" value="Thu">
                                        Thu
                                    </label>
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" name="days[]" value="Fri">
                                        Fri
                                    </label>
                                    <label class="form-check">
                                        <input type="checkbox" class="form-check-input" name="days[]" value="Sat">
                                        Sat
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Preferred shift *</label>
                                <select class="form-select select2" name="shift">
                                    <option value="">Select</option>
                                    <option>Morning (6am–12pm)</option>
                                    <option>Afternoon (12pm–6pm)</option>
                                    <option>Evening (6pm–12am)</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Expected weekly earnings</label>
                                <input type="text" class="form-control" name="expectedEarnings" placeholder="$">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Do you have a secondary vehicle?</label>
                                <select class="form-select select2" id="secondaryVehicle" name="secondaryVehicle">
                                    <option value="">Select</option>
                                    <option value="no">No</option>
                                    <option value="yes">Yes</option>
                                </select>
                            </div>

                            <div class="col-md-6 secondary-details d-none">
                                <label class="form-label">Secondary vehicle type</label>
                                <input type="text" class="form-control" name="secondaryVehicleType">
                            </div>
                        </div>
                    </div>

                    <!-- STEP 6 -->
                    <div class="step d-none">
                        <h5 class="mb-3">Additional Information & Consent</h5>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Anything else you'd like to tell us?</label>
                                <textarea class="form-control" name="additionalInfo" rows="3"></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Upload Driver's license</label>
                                <input type="file" class="form-control" name="licenseFile" accept="image/*,.pdf">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Background check consent *</label>
                                <select class="form-select select2" name="backgroundConsent">
                                    <option value="">Select</option>
                                    <option>Yes, I consent</option>
                                    <option>No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <button type="button" class="btn btn-outline-light" id="prevBtn"
                            style="display:none">Previous</button>
                        <div>
                            <small class="text-white me-3" id="stepIndicator">Step 1 of 6</small>
                            <button type="button" class="btn bg_primary_light text-white" id="nextBtn">Next</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>




<a href="{{route('contact')}}" class="contact-fixed-btn btn bg_primary_light text-white">Contact Us</a>
</body>
<!-- custom js -->
<script src="./js/header.js"></script>
<script src="./js/lenis.js"></script>
<script src="./js/gsap.js"></script>
<script src="./js/index.js"></script>
<script>
    $(document).ready(function() {
        $("#hide-show-menu").on("click", function() {
            $("body").toggleClass("mobile-menu-active");
        });
    });
</script>


<!-- ====== jQuery Step Logic ====== -->
<!-- ---------------- jQuery: Step logic + conditional fields + validation ---------------- -->
<script>
    $(function() {

        /* -----------------------------------------------------
         * SELECT2 INITIALIZATION
         * ----------------------------------------------------- */
        $(".select2").select2({
            width: "100%",
            dropdownAutoWidth: true,
            placeholder: "Select option"
        });

        /* -----------------------------------------------------
         * DATE PICKERS
         * ----------------------------------------------------- */
        $(".datepicker").flatpickr({
            dateFormat: "m/d/Y",
            allowInput: true
        });


        /* -----------------------------------------------------
         * STEP HANDLING
         * ----------------------------------------------------- */
        const steps = $(".step");
        let idx = 0;

        function showStep(i) {
            steps.addClass("d-none").eq(i).removeClass("d-none");

            $("#stepTabs .nav-link")
                .removeClass("active")
                .eq(i).addClass("active");

            $("#prevBtn").toggle(i > 0);
            $("#nextBtn").text(i === steps.length - 1 ? "Submit Application" : "Next");

            $("#stepIndicator").text("Step " + (i + 1) + " of " + steps.length);

            runConditionalLogic();
        }

        showStep(idx);


        /* -----------------------------------------------------
         * NEXT BUTTON
         * ----------------------------------------------------- */
        $("#nextBtn").on("click", function() {

            const requiredVisible = steps.eq(idx)
                .find("[required]")
                .filter(function() {
                    return $(this).is(":visible");
                });

            let valid = true;

            requiredVisible.each(function() {
                if (!$(this).val()) {
                    $(this).addClass("is-invalid");
                    valid = false;
                } else {
                    $(this).removeClass("is-invalid");
                }
            });

            if (!valid) {
                $("html,body").animate({
                    scrollTop: $(".is-invalid").first().offset().top - 120
                }, 300);
                return;
            }

            if (idx < steps.length - 1) {
                idx++;
                showStep(idx);
                $("html,body").animate({
                    scrollTop: $(".card").offset().top - 50
                }, 250);
            } else {
                alert("Driver Application Submitted (Demo Only)");
            }
        });


        /* -----------------------------------------------------
         * PREVIOUS BUTTON
         * ----------------------------------------------------- */
        $("#prevBtn").on("click", function() {
            if (idx > 0) {
                idx--;
                showStep(idx);
                $("html,body").animate({
                    scrollTop: $(".card").offset().top - 50
                }, 250);
            }
        });


        /* -----------------------------------------------------
         * TABS CLICK
         * ----------------------------------------------------- */
        $("#stepTabs .nav-link").on("click", function(e) {
            e.preventDefault();
            const i = $(this).index();
            if (i <= idx) {
                idx = i;
                showStep(idx);
            }
        });


        /* -----------------------------------------------------
         * CONDITIONAL LOGIC WRAPPER
         * ----------------------------------------------------- */
        function runConditionalLogic() {
            toggleLicenseSection();
            toggleInsuranceSection();
            toggleExperienceSection();
            toggleSecondaryVehicle();
        }


        /* -----------------------------------------------------
         * LICENSE SECTION (YES → show)
         * ----------------------------------------------------- */
        function toggleLicenseSection() {
            const v = $("#hasLicense").val();
            const box = $(".license-details");

            if (v === "yes") {
                box.removeClass("d-none")
                    .find("input,select").attr("required", true);
            } else {
                box.addClass("d-none")
                    .find("input,select").val("").removeAttr("required").removeClass("is-invalid");
            }
        }
        $("#hasLicense").on("change", toggleLicenseSection);


        /* -----------------------------------------------------
         * INSURANCE SECTION
         * ----------------------------------------------------- */
        function toggleInsuranceSection() {
            const v = $("#hasInsurance").val();
            const box = $(".insurance-details");

            if (v === "yes") {
                box.removeClass("d-none")
                    .find("input").attr("required", true);
            } else {
                box.addClass("d-none")
                    .find("input").val("").removeAttr("required").removeClass("is-invalid");
            }
        }
        $("#hasInsurance").on("change", toggleInsuranceSection);


        /* -----------------------------------------------------
         * EXPERIENCE SECTION
         * ----------------------------------------------------- */
        function toggleExperienceSection() {
            const yrs = Number($("#yearsExp").val());
            const box = $(".exp-details");

            if (yrs > 0) {
                box.removeClass("d-none")
                    .find("input,select,textarea").attr("required", true);
            } else {
                box.addClass("d-none")
                    .find("input,select,textarea").val("").removeAttr("required").removeClass("is-invalid");
            }
        }
        $("#yearsExp").on("input change", toggleExperienceSection);


        /* -----------------------------------------------------
         * SECONDARY VEHICLE SECTION
         * ----------------------------------------------------- */
        function toggleSecondaryVehicle() {
            const v = $("#secondaryVehicle").val();
            const box = $(".secondary-details");

            if (v === "yes") {
                box.removeClass("d-none")
                    .find("input").attr("required", true);
            } else {
                box.addClass("d-none")
                    .find("input").val("").removeAttr("required").removeClass("is-invalid");
            }
        }
        $("#secondaryVehicle").on("change", toggleSecondaryVehicle);


        /* -----------------------------------------------------
         * REMOVE INVALID ON CHANGE
         * ----------------------------------------------------- */
        $(document).on("input change", "input,select,textarea", function() {
            if ($(this).val()) $(this).removeClass("is-invalid");
        });

    });
</script>


@endsection


@section('jscontent')