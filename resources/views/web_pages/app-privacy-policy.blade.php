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
        <h2 class="title--medium mb-4">Privacy Policy</h2>
        <div class="wrapper gap-5 pb-5 pb-2">
            <!-- Sidebar -->
            <!-- <aside class="sidebar">
                <ul>
                    <li><a href="#intro" class="active">Introduction</a></li>
                    <li><a href="#data-collection">Data Collection</a></li>
                    <li><a href="#tracking-data">Location & Tracking Data</a></li>
                    <li><a href="#use-info">Use of Information</a></li>
                    <li><a href="#sharing">Data Sharing & Disclosure</a></li>
                    <li><a href="#security">Data Security</a></li>
                    <li><a href="#retention">Data Retention</a></li>
                    <li><a href="#rights">Your Rights</a></li>
                    <li><a href="#cookies">Cookies & Analytics</a></li>
                    <li><a href="#compliance">Regulatory Compliance</a></li>
                    <li><a href="#updates">Policy Updates</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                </ul>
            </aside> -->

            <!-- Main Content -->
            <div class="main">

                <!-- Introduction -->
                <section id="intro">
                    <h4>Introduction</h4>
                    <p>
                        Welcome to <strong>Medigo Logistcs</strong> — a trusted platform specializing in secure,
                        time-sensitive medical delivery and logistics tracking.
                        We understand that privacy and data protection are essential in the healthcare ecosystem.
                        This Privacy Policy explains how we collect, use, store, and protect your information when you
                        access our platform,
                        whether as a healthcare provider, courier, or patient recipient.
                    </p>
                    <p>
                        Our commitment extends beyond convenience — we prioritize confidentiality, data integrity,
                        and compliance with healthcare privacy standards such as HIPAA and relevant data protection
                        laws.
                    </p>
                </section>

                <!-- Data Collection -->
                <section id="data-collection">
                    <h4>Data Collection</h4>
                    <p>
                        To ensure reliable service, we collect information that helps us manage medical deliveries,
                        authenticate users, and provide real-time updates. Data collected includes:
                    </p>
                    <ul>
                        <li><strong>Personal Information:</strong> Name, email address, phone number, company details,
                            and delivery preferences.</li>
                        <li><strong>Patient or Recipient Details:</strong> Delivery address, contact person, and in
                            certain cases,
                            medical identifiers or reference numbers required for accurate dispatch and confirmation.
                        </li>
                        <li><strong>Courier Information:</strong> Profile details, driver identification, license, and
                            employment verification.</li>
                        <li><strong>Operational Data:</strong> Delivery status, timestamps, route history, digital
                            signatures,
                            and proof-of-delivery images (if applicable).</li>
                        <li><strong>Technical Data:</strong> Device type, IP address, browser, operating system, and app
                            usage patterns.</li>
                    </ul>
                    <p>
                        All data is collected directly from users or authorized healthcare partners involved in
                        logistics coordination.
                    </p>
                </section>

                <!-- Tracking Data -->
                <section id="tracking-data">
                    <h4>Location & Tracking Data</h4>
                    <p>
                        As a logistics and tracking platform, Medigo Logistcs uses GPS and real-time tracking to ensure
                        accuracy, safety, and transparency of every delivery.
                    </p>
                    <ul>
                        <li><strong>GPS Tracking:</strong> Courier location is continuously monitored during active
                            deliveries
                            to provide accurate ETAs and ensure package security.</li>
                        <li><strong>Delivery Logs:</strong> We maintain route data and activity records to validate
                            performance,
                            prevent loss, and support compliance audits.</li>
                        <li><strong>User Control:</strong> You can disable location access when not using the delivery
                            application.</li>
                    </ul>
                    <p>
                        Tracking data is used solely for operational and safety purposes and is never sold or shared for
                        marketing.
                    </p>
                </section>

                <!-- Use of Information -->
                <section id="use-info">
                    <h4>Use of Information</h4>
                    <p>We use your data to operate efficiently, enhance service quality, and ensure regulatory
                        compliance:</p>
                    <ul>
                        <li>To manage delivery orders, confirmations, and route assignments.</li>
                        <li>To notify healthcare clients and recipients of shipment progress and status.</li>
                        <li>To verify courier identity and maintain accountability in medical deliveries.</li>
                        <li>To improve our logistics software, optimize delivery routes, and enhance real-time
                            visibility.</li>
                        <li>To maintain safety, prevent fraud, and detect unauthorized activity.</li>
                        <li>To comply with healthcare regulations and data retention laws.</li>
                    </ul>
                    <p>
                        Medigo Logistcs never uses sensitive patient data for advertising or unrelated marketing.
                    </p>
                </section>

                <!-- Sharing -->
                <section id="sharing">
                    <h4>Data Sharing & Disclosure</h4>
                    <p>
                        We share limited data with trusted entities only when necessary for service delivery:
                    </p>
                    <ul>
                        <li><strong>Healthcare Providers:</strong> To verify and coordinate delivery details and patient
                            confirmations.</li>
                        <li><strong>Authorized Couriers:</strong> Access to pickup and drop-off information limited to
                            assigned deliveries.</li>
                        <li><strong>Technology Vendors:</strong> Secure hosting, tracking systems, and customer support
                            tools under confidentiality agreements.</li>
                        <li><strong>Regulatory Authorities:</strong> Only if required by law, investigation, or medical
                            compliance audit.</li>
                    </ul>
                    <p>
                        All third-party partners are bound by confidentiality and data protection clauses.
                    </p>
                </section>

                <!-- Security -->
                <section id="security">
                    <h4>Data Security</h4>
                    <p>
                        We apply multi-layered security measures to protect your data, including encryption in transit
                        and at rest,
                        secure access tokens, firewalls, and ongoing system audits. Internal access is strictly
                        role-based and
                        limited to authorized personnel.
                    </p>
                    <p>
                        Although we maintain robust safeguards, no system can be fully immune from risks.
                        We recommend users follow security best practices — such as protecting passwords and using
                        verified devices.
                    </p>
                </section>

                <!-- Retention -->
                <section id="retention">
                    <h4>Data Retention</h4>
                    <p>
                        Medigo Logistcs retains data only for as long as necessary to complete deliveries, meet legal
                        obligations,
                        and maintain operational records. Delivery logs and tracking data are stored securely for a
                        limited duration
                        before being anonymized or deleted according to our retention schedule.
                    </p>
                </section>

                <!-- Rights -->
                <section id="rights">
                    <h4>Your Rights</h4>
                    <p>
                        Depending on your location, you may exercise rights regarding your personal data, including:
                    </p>
                    <ul>
                        <li>Accessing a copy of your stored personal information.</li>
                        <li>Requesting correction or deletion of incorrect data.</li>
                        <li>Restricting certain processing or withdrawing consent.</li>
                        <li>Requesting a summary of your delivery-related records.</li>
                    </ul>
                    <p>
                        To exercise your rights, contact our Data Protection Officer (DPO) via the email below.
                    </p>
                </section>

                <!-- Cookies -->
                <section id="cookies">
                    <h4>Cookies & Analytics</h4>
                    <p>
                        Our website uses cookies and analytics tools to monitor performance, detect issues,
                        and personalize your experience. These technologies do not collect medical or sensitive data.
                    </p>
                    <p>
                        You may manage cookie preferences through your browser settings. Disabling cookies may
                        limit some platform features such as real-time map views or login persistence.
                    </p>
                </section>

                <!-- Compliance -->
                <section id="compliance">
                    <h4>Regulatory Compliance</h4>
                    <p>
                        Medigo Logistcs complies with all applicable data protection and healthcare privacy regulations,
                        including HIPAA, GDPR (where applicable), and state-level data security laws.
                        Our processes are designed to ensure confidentiality, integrity, and availability of all
                        protected data.
                    </p>
                </section>

                <!-- Updates -->
                <section id="updates">
                    <h4>Policy Updates</h4>
                    <p>
                        We may update this Privacy Policy as our services evolve or in response to legal changes.
                        Updates will be posted with a revised “Last Updated” date. Continued use of our platform implies
                        acceptance of these terms.
                    </p>
                </section>

                <!-- Contact -->
                <section id="contact">
                    <h4>Contact Us</h4>
                    <p>
                        For privacy inquiries, data access requests, or compliance questions, please reach out to:
                    </p>
                    <p>
                        <strong>Data Protection Officer (DPO)</strong><br>
                        Medigo Logistcs Privacy Team<br>
                        <strong>Email:</strong> <a class="color_444"
                            href="mailto:privacy@MedigoLogistcshealth.com">privacy@MedigoLogistcshealth.com</a><br>
                        <strong>Phone:</strong> +1 (800) 555-1023<br>
                        <strong>Address:</strong> 125 Healthcare Drive, Boston, MA 02118, USA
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

