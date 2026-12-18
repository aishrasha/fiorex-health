@extends('layout.master')
@section('content')
    <style>
        .wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        /* Sidebar */
        .sidebar {
            width: 25%;
            height: fit-content;
            position: sticky;
            top: 5%;
            background-color: var(--color-light);
            border: 1px solid var(--color-border);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar h3 {
            color: var(--brand-dark);
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar li {
            margin-bottom: 10px;
        }

        .sidebar a {
            text-decoration: none;
            color: var(--text_primary);
            display: block;
            padding: 8px 10px;
            border-radius: 6px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: var(--brand-light);
            color: #fff;
        }

        /* Main content */
        .main {
            width: 70%;
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            border: 1px solid var(--color-border);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            display: flex;
            flex-direction: column;
            /* gap: 2rem; */
        }

        .main h2 {
            color: var(--brand-dark);
            margin-bottom: 1rem;
        }

        .main h4 {
            color: var(--brand-dark);
            margin-top: 1rem;
            margin-bottom: 0.5rem;
        }

        .main p {
            color: var(--text_secondary);
            line-height: 1.7;
            font-size: 0.9rem;
        }

        @media (max-width: 991px) {
            .wrapper {
                flex-direction: column;
            }

            .sidebar,
            .main {
                width: 100%;
            }

            .sidebar {
                position: relative;
                top: auto;
            }
        }

        .so-widget-faq-section-style-d75171398898-22 .faq__content {
            color: #444 !important;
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

    {{-- <section>
        <div id="panel-22-0-0-8" class="so-panel widget widget_faq-section panel-last-child" data-index="8">
            <div class="so-widget-faq-section so-widget-faq-section-style-d75171398898-22">
                <section class="section section--faq-section" id="faq-section">
                    <div class="container">
                        <h2 class="section__title title sr" data-duration="1200" data-origin="bottom" data-delay="100"
                            data-distance="60px">
                            Frequently Asked Questions </h2>
                        <div class="sr" data-duration="1200" data-origin="bottom" data-delay="200" data-distance="60px"
                            itemscope itemtype="https://schema.org/FAQPage" data-id="10">
                            <div class="faq__col">
                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>1. What does MediGO Logistics do different?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>MediGO logistics stands out with our <a class="text_primary_light"
                                                    href="#">medical-only courier services</a>, , ensuring safety,
                                                compliance, and tailored care. Our couriers are fully uniformed and trained
                                                to handle medical packages, while utilizing our custom driver mobile app,
                                                combined for unparalleled service for every order.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>2. Can you handle urgent deliveries?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Absolutely. We specialize in STAT (emergency) and same-day deliveries,
                                                leveraging our network for rapid, reliable medical deliveries. We also offer
                                                recurring orders and routes.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>3. Do you offer delivery tracking?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Yes, we provide real-time tracking for all shipments, offering you and your
                                                clients visibility and peace of mind from order placement to delivery.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>4. What qualifications do your couriers have?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Our couriers are trained and certified, adhering to HIPAA and OSHA standards,
                                                with ongoing education in safety and handling. Our drivers are also fully
                                                uniformed!</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>5. How can I start using MediGO Health?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Reach out today. Whether you want to use us as a back-up or if you want to
                                                place daily orders with us, we will get you set-up so you can place your
                                                first order within minutes!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="faq__col">
                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>6. What types of vehicles are in your fleet?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>We use a variety of vehicles, including sedans, vans, and bikes, to
                                                accommodate any size or type of medical delivery.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>7. How does MediGO Logistcs boost logistics efficiency?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Our logistics expertise and technology streamline operations, cutting costs
                                                and delivery times, offering a more efficient alternative to in-house
                                                drivers and even outdated courier service providers.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>8. How easy is integration with our operations?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Onboarding onto the carGO Health platform is seamless, ensuring our services
                                                enhance your processes smoothly. It’s quick and easy to get set-up, and
                                                you’ll be able to place your first order within minutes!</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>9. Is your service available in my area?</span>

                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>We serve the Northeast and Mid-Atlantic, and are expanding. Let us know where
                                                you need us, and we'll explore how we can assist you.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="faq__item hover-item" itemscope itemprop="mainEntity"
                                    itemtype="https://schema.org/Question">
                                    <button class="faq__title" itemprop="name">
                                        <span>10. What are your costs?</span>
                                        <svg class="faq__icon" role="presentation" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="12" cy="12" r="11" stroke="var(--brand-light)"
                                                stroke-width="2" />
                                            <path class="faq__icon-path" d="M12 7.5L12 16.5" stroke="var(--brand-light)"
                                                stroke-width="2" stroke-linecap="round" />
                                            <path d="M7.5 12L16.5 12" stroke="var(--brand-light)" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </button>
                                    <div class="faq__content hover-item__content" itemscope itemprop="acceptedAnswer"
                                        itemtype="https://schema.org/Answer">
                                        <div itemprop="text">
                                            <p>Our pricing is tailored, based on delivery type, distance, and your needs, benefiting from our platform's volume. Contact us for a detailed quote.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section> --}}
    <section>
    <div id="panel-22-0-0-8"
         class="so-panel widget widget_faq-section panel-last-child"
         data-index="8">

        <div class="so-widget-faq-section so-widget-faq-section-style-d75171398898-22">

            <section class="section section--faq-section" id="faq-section">
                <div class="container">

                    <h2 class="section__title title sr"
                        data-duration="1200"
                        data-origin="bottom"
                        data-delay="100"
                        data-distance="60px">
                        Frequently Asked Questions
                    </h2>

                    <div class="sr"
                         data-duration="1200"
                         data-origin="bottom"
                         data-delay="200"
                         data-distance="60px"
                         itemscope
                         itemtype="https://schema.org/FAQPage">

                        @php
                            $half = ceil($faqs->count() / 2);
                            $leftFaqs = $faqs->slice(0, $half);
                            $rightFaqs = $faqs->slice($half);
                        @endphp

                        {{-- LEFT COLUMN --}}
                        <div class="faq__col">
                            @foreach($leftFaqs as $faq)
                                <div class="faq__item hover-item"
                                     itemscope
                                     itemprop="mainEntity"
                                     itemtype="https://schema.org/Question">

                                    <button class="faq__title" itemprop="name">
                                        <span>
                                            {{ $loop->iteration }}.
                                            {{ $faq->question }}
                                        </span>

                                        <svg class="faq__icon"
                                             role="presentation"
                                             width="24"
                                             height="24"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="12" cy="12" r="11"
                                                    stroke="var(--brand-light)"
                                                    stroke-width="2"/>

                                            <path d="M12 7.5L12 16.5"
                                                  stroke="var(--brand-light)"
                                                  stroke-width="2"
                                                  stroke-linecap="round"/>

                                            <path d="M7.5 12L16.5 12"
                                                  stroke="var(--brand-light)"
                                                  stroke-width="2"
                                                  stroke-linecap="round"/>
                                        </svg>
                                    </button>

                                    <div class="faq__content hover-item__content"
                                         itemscope
                                         itemprop="acceptedAnswer"
                                         itemtype="https://schema.org/Answer">

                                        <div itemprop="text">
                                            {!! $faq->answer !!}
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- RIGHT COLUMN --}}
                        <div class="faq__col">
                            @foreach($rightFaqs as $faq)
                                <div class="faq__item hover-item"
                                     itemscope
                                     itemprop="mainEntity"
                                     itemtype="https://schema.org/Question">

                                    <button class="faq__title" itemprop="name">
                                        <span>
                                            {{ $loop->iteration + $half }}.
                                            {{ $faq->question }}
                                        </span>

                                        <svg class="faq__icon"
                                             role="presentation"
                                             width="24"
                                             height="24"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             xmlns="http://www.w3.org/2000/svg">

                                            <circle cx="12" cy="12" r="11"
                                                    stroke="var(--brand-light)"
                                                    stroke-width="2"/>

                                            <path d="M12 7.5L12 16.5"
                                                  stroke="var(--brand-light)"
                                                  stroke-width="2"
                                                  stroke-linecap="round"/>

                                            <path d="M7.5 12L16.5 12"
                                                  stroke="var(--brand-light)"
                                                  stroke-width="2"
                                                  stroke-linecap="round"/>
                                        </svg>
                                    </button>

                                    <div class="faq__content hover-item__content"
                                         itemscope
                                         itemprop="acceptedAnswer"
                                         itemtype="https://schema.org/Answer">

                                        <div itemprop="text">
                                            {!! $faq->answer !!}
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div>
            </section>

        </div>
    </div>
</section>







    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Initialize ScrollReveal
            const sr = ScrollReveal();

            // Select all elements with .sr class
            document.querySelectorAll('.sr').forEach(el => {
                sr.reveal(el, {
                    origin: el.dataset.origin || 'bottom', // default origin
                    distance: el.dataset.distance || '60px', // default distance
                    duration: el.dataset.duration ? parseInt(el.dataset.duration) : 1000,
                    delay: el.dataset.delay ? parseInt(el.dataset.delay) : 0,
                    opacity: el.dataset.opacity ? parseFloat(el.dataset.opacity) : 0,
                    reset: false // animate only once
                });
            });
        });

        if (document.querySelectorAll('.counter-number').length > 0) {
            const sr = ScrollReveal({
                distance: '0px',
                duration: 600
            });
            document.querySelectorAll('.counter-number').forEach(el => {
                sr.reveal(el, {
                    beforeReveal: function() {
                        const target = +el.dataset.target;
                        const counter = new countUp.CountUp(el, target, {
                            duration: 2
                        });
                        if (!counter.error) counter.start();
                    }
                });
            });
        }

        $(document).ready(function() {
            $("#hide-show-menu").on("click", function() {
                $("body").toggleClass("mobile-menu-active");
            });
        });
    </script>
    <script>
        // Smooth scroll
        document.querySelectorAll('.sidebar a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Active menu item highlight
        const sections = document.querySelectorAll('section[id]');
        window.addEventListener('scroll', () => {
            let scrollPos = window.scrollY + 120;
            sections.forEach(sec => {
                const link = document.querySelector(`.sidebar a[href="#${sec.id}"]`);
                if (sec.offsetTop <= scrollPos && sec.offsetTop + sec.offsetHeight > scrollPos) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
@endsection




@section('jscontent')
    <!-- custom js -->
@endsection
