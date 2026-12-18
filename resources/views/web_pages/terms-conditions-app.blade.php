{{--@extends('layout.master')
@section('content')--}}
 <style>
        .wrapper {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .title--medium{
            text-align: center;
            font-size: 2rem ;
            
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
            color: var(--bs-body-color);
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
            margin: auto;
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
            font-size: 1.3rem;
            
        }

        .main p {
            color: var(--text_secondary);
            line-height: 1.7;
            font-size: 1rem;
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

 <!-- ===== MAIN CONTENT ===== -->
    <section class="section pt-lg-5 container">
        <h2 class="title--medium mb-4">Terms and Conditions</h2>
        <div class="wrapper gap-5 pb-5 pb-2">
            <!-- Sidebar -->
            <!-- <aside class="sidebar">
                <ul>
                    <li><a href="#intro" class="active">Introduction</a></li>
                    <li><a href="#acceptance">Acceptance of Terms</a></li>
                    <li><a href="#services">Scope of Services</a></li>
                    <li><a href="#user-accounts">User Accounts & Responsibilities</a></li>
                    <li><a href="#tracking">Tracking & Delivery Data</a></li>
                    <li><a href="#limitations">Service Limitations</a></li>
                    <li><a href="#liability">Liability Disclaimer</a></li>
                    <li><a href="#intellectual">Intellectual Property</a></li>
                    <li><a href="#privacy">Privacy & Data Handling</a></li>
                    <li><a href="#prohibited">Prohibited Conduct</a></li>
                    <li><a href="#termination">Account Suspension or Termination</a></li>
                    <li><a href="#indemnification">Indemnification</a></li>
                    <li><a href="#governing">Governing Law</a></li>
                    <li><a href="#updates">Changes to Terms</a></li>
                    <li><a href="#contact">Contact Information</a></li>
                </ul>
            </aside> -->

            <!-- Main Content -->
            <div class="main">

                <!-- Introduction -->
                <section id="intro">
                    <h4>Introduction</h4>
                    <p>
                        Welcome to <strong>Medigo Logistcs</strong>, a trusted platform for medical delivery, logistics,
                        and tracking services.
                        These Terms of Use (“Terms”) govern your access to and use of our website, mobile applications,
                        APIs, and related services.
                    </p>
                    <p>
                        By using our platform, you agree to comply with these Terms and any applicable laws or
                        regulations governing medical logistics and data protection.
                        If you do not agree with these Terms, please refrain from using our services.
                    </p>
                </section>

                <!-- Acceptance -->
                <section id="acceptance">
                    <h4>Acceptance of Terms</h4>
                    <p>
                        Your continued access or use of Medigo Logistcs’s services constitutes your acceptance of these
                        Terms of Use.
                        You also agree to our <a href="/privacy-policy">Privacy Policy</a>, which outlines how we handle
                        personal and delivery-related data.
                    </p>
                    <p>
                        These Terms apply to all users — including healthcare organizations, couriers, and patients or
                        recipients of deliveries.
                    </p>
                </section>

                <!-- Scope of Services -->
                <section id="services">
                    <h4>Scope of Services</h4>
                    <p>
                        Medigo Logistcs provides secure, compliant, and trackable medical delivery solutions, including
                        pickup, transportation, and delivery of healthcare materials,
                        such as lab specimens, prescriptions, and medical devices.
                    </p>
                    <p>
                        We also offer tools for real-time tracking, route optimization, and delivery confirmations
                        through our web and mobile platforms.
                    </p>
                    <p>
                        Our services are designed exclusively for authorized medical, pharmaceutical, and healthcare
                        clients and may not be used for non-medical or commercial parcel shipping.
                    </p>
                </section>

                <!-- User Accounts -->
                <section id="user-accounts">
                    <h4>User Accounts & Responsibilities</h4>
                    <p>
                        To use our services, users may be required to create an account and provide accurate contact and
                        identification details.
                        You are responsible for maintaining the confidentiality of your login credentials and for all
                        activities under your account.
                    </p>
                    <p>
                        Users agree to:
                    </p>
                    <ul>
                        <li>Provide accurate, current, and complete registration details.</li>
                        <li>Comply with all delivery and safety protocols established by Medigo Logistcs.</li>
                        <li>Use the platform only for authorized healthcare-related purposes.</li>
                        <li>Immediately report unauthorized access or suspected misuse of their account.</li>
                    </ul>
                </section>

                <!-- Tracking -->
                <section id="tracking">
                    <h4>Tracking & Delivery Data</h4>
                    <p>
                        Medigo Logistcs uses real-time GPS tracking and delivery confirmation technologies to maintain
                        transparency and accuracy.
                        By using our services, you consent to the collection and use of tracking data as part of
                        operational safety and verification.
                    </p>
                    <p>
                        Tracking data may include courier location, route history, timestamps, and proof-of-delivery
                        confirmations.
                    </p>
                </section>

                <!-- Limitations -->
                <section id="limitations">
                    <h4>Service Limitations</h4>
                    <p>
                        While Medigo Logistcs strives to ensure timely deliveries, certain factors such as weather,
                        regulatory restrictions, or
                        third-party logistics constraints may cause delays. We are not liable for delays caused by
                        circumstances beyond our reasonable control.
                    </p>
                    <p>
                        Our platform is provided on an “as is” and “as available” basis without guarantees of
                        uninterrupted operation or error-free functionality.
                    </p>
                </section>

                <!-- Liability -->
                <section id="liability">
                    <h4>Liability Disclaimer</h4>
                    <p>
                        To the maximum extent permitted by law, Medigo Logistcs shall not be liable for any indirect,
                        incidental, or consequential damages
                        arising from your use or inability to use our services, including loss of data, delays, or
                        missed deliveries.
                    </p>
                    <p>
                        We are not responsible for any medical decisions or outcomes resulting from delayed or failed
                        deliveries.
                        Responsibility for clinical care and patient communication rests with the healthcare provider.
                    </p>
                </section>

                <!-- Intellectual Property -->
                <section id="intellectual">
                    <h4>Intellectual Property</h4>
                    <p>
                        All trademarks, content, software, graphics, and materials on the Medigo Logistcs platform are
                        owned or licensed by Medigo Logistcs.
                        Users may not copy, modify, distribute, or reproduce any materials without prior written
                        consent.
                    </p>
                </section>

                <!-- Privacy -->
                <section id="privacy">
                    <h4>Privacy & Data Handling</h4>
                    <p>
                        Your privacy is important to us. All information collected through our platform is governed by
                        our
                        <a href="/privacy-policy">Privacy Policy</a>. By using our services, you consent to the
                        collection and processing of your data as described therein.
                    </p>
                </section>

                <!-- Prohibited Conduct -->
                <section id="prohibited">
                    <h4>Prohibited Conduct</h4>
                    <p>
                        Users agree not to:
                    </p>
                    <ul>
                        <li>Use the platform for unlawful or non-medical purposes.</li>
                        <li>Submit false or misleading information.</li>
                        <li>Interfere with or attempt to disrupt platform functionality.</li>
                        <li>Collect or store data of other users without consent.</li>
                        <li>Engage in any activity that compromises the security or performance of Medigo Logistcs’s
                            systems.</li>
                    </ul>
                </section>

                <!-- Termination -->
                <section id="termination">
                    <h4>Account Suspension or Termination</h4>
                    <p>
                        Medigo Logistcs reserves the right to suspend or terminate any account that violates these Terms,
                        poses a security threat, or engages in unauthorized activity.
                    </p>
                    <p>
                        Termination may occur without prior notice in cases of severe or repeated violations.
                    </p>
                </section>

                <!-- Indemnification -->
                <section id="indemnification">
                    <h4>Indemnification</h4>
                    <p>
                        You agree to indemnify and hold harmless Medigo Logistcs, its affiliates, and employees from any
                        claims, damages,
                        or losses arising out of your misuse of the platform, breach of these Terms, or violation of
                        applicable laws.
                    </p>
                </section>

                <!-- Governing Law -->
                <section id="governing">
                    <h4>Governing Law</h4>
                    <p>
                        These Terms of Use are governed by and construed in accordance with the laws of the State of
                        Massachusetts, USA,
                        without regard to conflict of law principles. Any disputes shall be resolved in the courts
                        located in Boston, MA.
                    </p>
                </section>

                <!-- Updates -->
                <section id="updates">
                    <h4>Changes to Terms</h4>
                    <p>
                        Medigo Logistcs may update these Terms periodically to reflect legal, operational, or
                        technological changes.
                        The latest version will always be available on this page with the effective date clearly stated.
                    </p>
                    <p>
                        Continued use of the platform after updates implies acceptance of the revised Terms.
                    </p>
                </section>

                <!-- Contact -->
                <section id="contact">
                    <h4>Contact Information</h4>
                    <p>
                        For questions, clarifications, or legal notices related to these Terms, please contact:
                    </p>
                    <p>
                        <strong>Medigo Logistcs Legal Department</strong><br>
                        125 Healthcare Drive, Boston, MA 02118, USA<br>
                        <strong>Email:</strong> <a class="color_444"
                            href="mailto:legal@medigologistcs.com">legal@medigologistcs.com</a><br>
                        <strong>Phone:</strong> +1 (800) 555-1023
                    </p>
                </section>

            </div>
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
    // Smooth scroll
    document.querySelectorAll('.sidebar a').forEach(link => {
        link.addEventListener('click', function (e) {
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




{{--

@endsection




@section('jscontent')
<!-- custom js -->
@endsection--}}
