@extends('layout.master')
@section('content')
{{-- test --}}
    <style>
        .form-control,
        .form-select {
            border: none;
            border-bottom: 2px solid #ccc;
            border-radius: 0;
            background-color: transparent !important;
            box-shadow: none !important;
            color: #000;
            caret-color: #ffffff;
            padding-left: 0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ccc;
            box-shadow: none;
            background-color: transparent !important;
            color: #000;
        }

        /* Floating labels should stay clean and subtle */
        .form-floating>label,
        label {
            /* color: #fff !important; */
            transition: all 0.2s ease;
            padding-left: 0;
        }

        /* On focus, label color changes */
        .form-control:focus~label,
        .form-select:focus~label {
            color: #000 !important;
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


        .contact_us_form .form-floating>.form-control-plaintext~label::after,
        .contact_us_form .form-floating>.form-control:focus~label::after,
        .contact_us_form .form-floating>.form-control:not(:placeholder-shown)~label::after,
        .contact_us_form .form-floating>.form-select~label::after {

            background-color: transparent !important;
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

 @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <section class="contact-section py-5">
        <div class="container">
            <div class="row g-4 align-items-start">

                <!-- Left Info -->
                <div class="col-md-6 sr" data-duration="1200" data-origin="bottom" data-delay="100">
                    <h2 class="mb-3 title--medium">Contact Us</h2>
                    <h4 class=" mb-4">Your Reliable Partner in Medical Logistics</h4>
                    <p class="text-muted">
                        At <strong>MediGO Logistcs</strong>, we specialize in efficient and secure medical logistics.
                        Whether you need custom delivery solutions or general inquiries, our team is available
                        24/7 to assist with your needs.
                    </p>

                    <p class="mt-4"><strong>Always Available:</strong> 24/7/365 Support</p>
                    <p class="text-muted">Our team ensures seamless operations around the clock for hospitals, labs, and
                        clinics.</p>

                    <ul class="list-unstyled mt-4">
                        <li class="mb-3">
                            <i class="fa-solid fa-phone me-2 text_primary_light"></i>
                            <strong>(877) 851-3097</strong> — Call us anytime for immediate assistance.
                        </li>
                        <li>
                            <i class="fa-solid fa-envelope me-2 text_primary_light"></i>
                            <a href="mailto:support@medigologistcs.health" class="text-decoration-none text-dark">
                                support@medigologistcs.health
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Right Form -->
                <div class="col-md-6 bg_primary_dark rounded-4 p-4 sr" data-duration="1200" data-origin="bottom"
                    data-delay="100">
                    <div class="p-4 shadow-sm rounded-4 contact-form">
                        <h3 class="fw-bold mb-4 ">Let's Connect — We're Here to Help</h3>
                        <p class="description ">Send us a message and we will get back to you before you know
                            it.</p>

                        <form class="row g-4 contact_us_form justify-content-center " method="POST"
                            action="{{ route('contact.submit') }}">
                            @csrf

                            {{-- SUCCESS MESSAGE --}}
                            @if (session('success'))
                                <div class="col-12">
                                    <div class="alert alert-success text-center">
                                        {{ session('success') }}
                                    </div>
                                </div>
                            @endif

                            {{-- VALIDATION ERRORS --}}
                            @if ($errors->any())
                                <div class="col-12">
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            <!-- First and Last Name -->
                            <div class="col-lg-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="first_name" placeholder="John"
                                        value="{{ old('first_name') }}" required />
                                    <label for="firstName">First Name *</label>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="last_name" placeholder="Doe"
                                        value="{{ old('last_name') }}" required />
                                    <label for="lastName">Last Name *</label>
                                </div>
                            </div>

                            <!-- Email and Phone -->
                            <div class="col-lg-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" name="email" placeholder="name@example.com"
                                        value="{{ old('email') }}" required />
                                    <label for="email">Email *</label>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" name="phone" value="{{ old('phone') }}"
                                        placeholder="+1 555 123 4567" />
                                    <label for="phone">Phone Number</label>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" name="message"
                                        placeholder="Write your message" />
                                    <label for="phone">Write your message</label>
                                </div>
                            </div>


                            <!-- Agreement -->
                            <div class="col-12">
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="checkbox" name="agree_terms" value="1"
                                        {{ old('agree_terms') ? 'checked' : '' }} required />
                                    <label class="form-check-label" for="agreeTerms">
                                        Opt-in to receive email and SMS message updates.<br><br>

                                        I agree to receive SMS and e-mails from MediGO Logistcs in accordance with MediGO
                                        Logistcs
                                        Health's communication terms and I have read and understand MediGO Logistcs's <a
                                            href="#" class="color_444"> Privacy Policy </a>
                                        and <a href="#" class="color_444">Terms of Use</a>.
                                    </label>
                                </div>
                            </div>

                            <!-- CAPTCHA -->
                            {{-- <div class="col-12 mt-4">
                                <div class="row">
                                    <div class="">
                                        <div class="recaptcha-box">
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" id="notRobot" required />
                                                <label for="notRobot" class="mb-0 color_444">I’m not a robot</label>
                                            </div>
                                            <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA"
                                                height="40" />
                                        </div>
                                    </div>
                                </div>

                            </div> --}}

                            <div class="col-12 mt-4">
                                <div class="g-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}">
                                </div>

                                @error('g-recaptcha-response')
                                    <small class="text-danger d-block mt-2">
                                        {{ $message }}
                                    </small>
                                @enderror
                            </div>

                            <!-- Submit -->
                            <div class="col-12 text-center mt-4">
                                <button type="submit" class="btn bg_primary_light text-white px-5 py-2 rounded-pill">
                                    Request Demo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>


@endsection




@section('jscontent')
@endsection
