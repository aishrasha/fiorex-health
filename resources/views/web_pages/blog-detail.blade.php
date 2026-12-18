@extends('layout.master')
@section('content')
 <style>
        .blog_details .hero {
            background: linear-gradient(155deg, var(--brand-dark), #3132c0) !important;
            color: #fff;
            padding: 80px 0;
            text-align: center;
        }

        .blog_details .hero h1 {
            font-weight: 700;
            font-size: 2.5rem;
        }

        .blog_details .hero p {
            font-size: 1.1rem;
            margin-top: 10px;
        }

        .blog_details .blog-content {
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            margin-top: -60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .blog_details .blog-content img {
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .blog_details .author-box {
            display: flex;
            align-items: center;
            background: #f0f4ff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 40px;
        }

        .blog_details .author-box img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin-right: 15px;
        }

        .blog_details .related-posts h4 {
            margin-top: 60px;
            font-weight: 600;
        }

        .card-img-top {
            max-height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .blog_details .related-posts .card {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .blog_details .related-posts .card:hover {
            transform: translateY(-5px);
        }

        .blog_details .comment-form {
            margin-top: 60px;
        }

        .blog_details .btn-gradient {
            background: var(--brand-dark);
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-gradient:hover {
            opacity: 0.9;
        }

        .read-more {
            color: var(--brand-light);
            font-weight: 600;
            text-decoration: none;
        }

        .read-more:hover {
            color: var(--brand-dark);
            text-decoration: underline;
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



    <div class="blog_details">

        <!-- Blog Content -->
        <section class="hero">
            <div class="container" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">
                <h1>Revolutionizing MediGO Logistcs: The Future of Health Logistics</h1>
                <p><i class="fa-regular fa-calendar"></i> Nov 8, 2025 | <i class="fa-regular fa-user"></i> By MediGO Logistcs
                    Health</p>
            </div>
        </section>

        <!-- Blog Content -->
        <section class="container">
            <div class="blog-content mb-3" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">
                <img  src="{{asset('web/assets/images/track-order-lp.jpg')}}" alt="MediGO Logistcs" class="img-fluid">

                <p>
                    In the healthcare industry, <strong>MediGO Logistcs logistics</strong> play a crucial role in saving
                    lives.
                    Whether it’s transporting <strong>vaccines, blood samples, organs, or temperature-sensitive
                        medicines</strong>,
                    timely and safe delivery is a matter of precision and reliability.
                    At <strong>MediGO Logistcs</strong>, we combine technology and logistics excellence to redefine how
                    medical shipments move across the country.
                </p>

                <h4>1. The Importance of Temperature-Controlled Delivery</h4>
                <p>
                    Many medical items require specific temperature conditions to remain effective.
                    Vaccines, for instance, must be transported between <strong>+2°C and +8°C</strong> to retain
                    potency.
                    MediGO Logistcs uses <strong>IoT-based monitoring</strong> systems to track every shipment’s
                    temperature, humidity, and location in real time.
                </p>

                <img src="{{asset('web/assets/images/pharmacists-hand.jpg')}}" alt="Cold Chain Delivery" class="img-fluid mb-4">

                <h4>2. Smart Tracking for Real-Time Transparency</h4>
                <p>
                    Our delivery system ensures <strong>full visibility</strong> from pickup to destination.
                    Clients and hospitals can track their medical shipments via our dashboard,
                    receiving instant updates and alerts if any temperature variation or route deviation occurs.
                </p>

                <blockquote class="blockquote p-3 bg-light border-start border-3 border-primary rounded mt-3">
                    “In healthcare logistics, seconds matter — and transparency saves lives.”
                </blockquote>

                <h4 class="mt-4">3. Partnering with Hospitals and Labs</h4>
                <p>
                    We work closely with hospitals, diagnostic labs, and pharmacies to ensure seamless coordination in
                    pickup schedules, packaging, and delivery timing. Every delivery partner at MediGO Logistcs is
                    <strong>trained in medical-grade handling protocols</strong> to maintain compliance and safety
                    standards.
                </p>

                <h4>4. Sustainability in Health Logistics</h4>
                <p>
                    MediGO Logistcs also focuses on reducing its carbon footprint by using <strong>eco-friendly cold
                        boxes</strong>,
                    optimized delivery routes, and electric delivery vehicles where possible — combining health and
                    sustainability.
                </p>

                <!-- Author Section -->
                <div class="author-box mt-4">
                    <img src="{{asset('web/assets/images/Home_page/46.jpg')}}" alt="Author">
                    <div>
                        <h6 class="mb-1">Rahul Mehta</h6>
                        <small>Logistics Head, MediGO Logistcs</small>
                        <p class="mt-2 mb-0 text-muted">
                            Rahul leads MediGO Logistcs’s logistics innovation team with over 12 years of experience
                            in cold-chain transportation and supply chain technology.
                        </p>
                    </div>
                </div>

                <!-- Related Posts -->
                <div class="related-posts">
                    <h4 data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Related Articles</h4>
                    <div class="row g-4 mt-2">
                        <div class="col-md-4">
                            <div class="card h-100">
                                <img data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5" src="{{asset('web/assets/images/2148577151.jpg')}}" class="card-img-top" alt="Vaccine Delivery">
                                <div class="card-body">
                                    <h6 class="card-title" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Cold Chain Innovation in Vaccine Delivery</h6>
                                    <a href="#" class="read-more" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Read more →</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <img  data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5" src="{{asset('web/assets/images/woman-mask-packing-parcel-box.jpg')}}" class="card-img-top"
                                    alt="Drone Delivery">
                                <div class="card-body">
                                    <h6 class="card-title" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">The Role of Drones in Emergency Medical Supply</h6>
                                    <a href="#" class="read-more" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Read more →</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <img data-reveal-delay="0.5" data-reveal="" data-reveal-type="elegant"
                                data-reveal-duration="1.5" src="{{asset('web/assets/images/delivery-concept-blue.jpg')}}" class="card-img-top"
                                    alt="Hospital Logistics">
                                <div class="card-body">
                                    <h6 class="card-title" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Building Reliable Hospital Supply Chains</h6>
                                    <a href="#" class="read-more" data-mask data-mask-type="lines" data-mask-delay="0.9"
                                data-mask-duration="1.5" data-mask-stagger="0.25">Read more →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Comment Form -->
                <div class="comment-form">
                    <h4 class="mb-3">Leave a Comment</h4>
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" rows="4" placeholder="Your Comment..." required></textarea>
                        </div>
                        <button type="submit" class="btn-gradient">Post Comment</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
<script>
    // Toggle between login/signup/forgot forms
    const loginForm = document.getElementById("loginForm");
    const signupForm = document.getElementById("signupForm");
    const forgotForm = document.getElementById("forgotForm");

    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener("click", e => {
            e.preventDefault();
            const target = e.target.getAttribute("href").replace("#", "");
            [loginForm, signupForm, forgotForm].forEach(f => f.classList.add("d-none"));
            if (target === "signup") signupForm.classList.remove("d-none");
            else if (target === "forgot") forgotForm.classList.remove("d-none");
            else loginForm.classList.remove("d-none");
        });
    });
</script>

<script>
    // Image preview logic
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function () {
            const output = document.getElementById('profilePreview');
            output.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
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

    $(document).ready(function () {
        $("#hide-show-menu").on("click", function () {
            $("body").toggleClass("mobile-menu-active");
        });
    });
</script>



@endsection




@section('jscontent')
<!-- custom js -->
@endsection
