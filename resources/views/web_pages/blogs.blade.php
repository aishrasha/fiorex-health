@extends('layout.master')
@section('content')  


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



<!-- Page Header -->
    <section class="page-header section--gray">
        <h1 class="title--medium title mb-3" data-mask data-mask-type="lines" data-mask-delay="0.9"
            data-mask-duration="1.5" data-mask-stagger="0.25">MediGO Logistcs Insights</h1>
        <p data-mask data-mask-type="lines" data-mask-delay="0.9" data-mask-duration="1.5" data-mask-stagger="0.25">
            Explore articles on healthcare innovation, medical logistics, and digital health transformation.</p>
    </section>

    <!-- Blog Grid -->
    <div class="container my-5">
        <div class="row g-4">

            <!-- Blog Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card blog-card sr" data-duration="1200" data-delay="1000" data-opacity="0">
                    <img src="{{asset('web/assets/images/Home_page/delivery-box-medical-masks-hospital-260nw-1682700184.webp')}}"
                        class="card-img-top" alt="Healthcare Logistics">
                    <div class="blog-content" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        <h5>Revolutionizing Medical Deliveries with Smart Logistics</h5>
                        <div class="blog-meta">October 15, 2025 • 5 min read</div>
                        <p>Discover how MediGO Logistcs is transforming medical supply chains through technology-driven
                            logistics and real-time tracking systems.</p>
                        <a href="{{route('detailed-blog')}}" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- Blog Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card blog-card  sr" data-duration="1200" data-delay="1000" data-opacity="0">
                    <img src="{{asset('web/assets/images/Home_page/medicine-man-courier-mask-gloves-with-medical-pills-purchases-prevention-coronovirus-safety-home-quarantine-concept-volunteer-with-donation-goods_493343-16356.avif')}}"
                        class="card-img-top" alt="Healthcare Data">
                    <div class="blog-content" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        <h5>Data Security in Digital Healthcare</h5>
                        <div class="blog-meta">October 20, 2025 • 4 min read</div>
                        <p>Data protection is vital in healthcare. Learn how MediGO Logistcs maintains secure patient
                            logistics with encrypted digital systems.</p>
                        <a href="{{route('detailed-blog')}}" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

            <!-- Blog Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card blog-card  sr" data-duration="1200" data-delay="1000" data-opacity="0">
                    <img src="{{asset('web/assets/images/Home_page/istockphoto-1286375843-612x612.jpg')}}"
                        class="card-img-top" alt="Medical Courier">
                    <div class="blog-content" data-mask data-mask-type="lines" data-mask-delay="0.9"
                        data-mask-duration="1.5" data-mask-stagger="0.25">
                        <h5>The Future of Medical Courier Services</h5>
                        <div class="blog-meta">November 1, 2025 • 6 min read</div>
                        <p>AI and automation are redefining courier efficiency. Here’s what’s next for medical
                            deliveries and healthcare logistics.</p>
                        <a href="{{route('detailed-blog')}}" class="read-more">Read More →</a>
                    </div>
                </div>
            </div>

        </div>
    </div>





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



@endsection




@section('jscontent')


@endsection
