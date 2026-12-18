@extends('layout.master') @section('content')
    <STYLE>
        /* Root Variables */
        :root {
            --primary-teal: #0bd3e7;
            --primary-cyan: #08aaba;
            --bg-main: linear-gradient(to right, #08aaba, #0bd3e7);
            --primary-blue: #0ea5e9;
            --dark-teal: #115e59;
            --light-teal: #5eead4;
            --white: #ffffff;
            --off-white: #f8fafc;
            --text-dark: #0f172a;
            --text-gray: #475569;
            --shadow-color: rgba(6, 182, 212, 0.15);
        }

        /* Base Styles */
        body {
            font-family: "DM Sans", sans-serif;
            background: linear-gradient(135deg, #f0fdfa 0%, #ecfeff 50%, #f0f9ff 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1600px !important;
            margin: auto;
        }

        /* Hero Section */
        .hero-container {
            width: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.85) 100%);
            border-radius: 32px;
            padding: 30px;
            box-shadow: 0 20px 60px var(--shadow-color), 0 0 0 1px rgba(6, 182, 212, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.8s ease-out;
            margin: auto;
        }

        .hero-container::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            max-width: 1600px;
            gap: 80px;
            position: relative;
            z-index: 1;
            padding: 30px 100px;
            border-radius: 50px;
            height: 380px;
            margin: auto;
            background: linear-gradient(to right, #08aaba, #0bd3e7);
        }

        .left-content {
            animation: slideInLeft 1s ease-out 0.2s backwards;
        }

        .headline {
            font-family: "Sora", sans-serif;
            font-size: 50px;
            font-weight: 800;
            line-height: 1;
            color: #fff;
            margin-bottom: 28px;
            letter-spacing: -0.02em;
            width: 80%;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .description {
            font-size: 1.2rem;
            line-height: 1.2;
            color: #fff;
            font-weight: 400;
            animation: fadeIn 1s ease-out 0.4s backwards;
        }

        .cta-button {
            display: inline-block;
            padding: 10px 18px;
            background: #fff;
            color: #06a8b8;
            font-family: "Sora", sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(6, 182, 212, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2) inset;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 1s ease-out 0.6s backwards;
        }

        .cta-button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .cta-button:hover::before {
            left: 100%;
        }

        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(6, 182, 212, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.3) inset;
        }

        .cta-button:active {
            transform: translateY(0);
        }

        .right-content {
            display: flex;
            justify-content: center;
            align-items: center;
            animation: slideInRight 1s ease-out 0.3s backwards;
        }

        .doctor-image-wrapper {
            position: absolute;
            width: 100%;
            max-width: 480px;

            border-radius: 24px;
            overflow: hidden;
            bottom: -46px;
            z-index: 10;
        }

        .doctor-image {
            width: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Floating Cards */
        .floating-card {
            position: absolute;
            background: white;
            border-radius: 8px;
            padding: 6px 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(6, 182, 212, 0.1);
            animation: float 3s ease-in-out infinite;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            display: flex;
            gap: 10px;
            width: 10%;
        }

        .card-1 {
            top: 25%;
            left: 63%;
            animation-delay: 0s;
        }

        .card-2 {
            top: 40%;
            right: 25%;
            animation-delay: 1s;
        }

        .card-3 {
            bottom: 33%;
            left: 66%;
            animation-delay: 2s;
            z-index: 11;
        }

        .card-icon {
            width: 50px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #000;
            color: #fff;
        }

        .card-text {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 4px;
            display: flex;
            gap: 20px;
            width: 100%;
        }

        .card-subtext {
            font-size: 0.75rem;
            color: var(--text-gray);
            height: 7px;
            width: 100%;
            background: #d9d9d9;
        }

        .card-insider {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            width: 100%;
        }

        .insider-1 {
            height: 7px;
            width: 60%;
            background: #d9d9d9;
        }

        .insider-2 {
            height: 7px;
            width: 40%;
            background: #d9d9d9;
        }

        .icon-teal {
            background: #239cab;
        }

        .icon-cyan {
            background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%);
        }

        .icon-blue {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        }

        /* Main Container */
        .main-container {
            min-height: auto;
            display: flex;
            padding: 40px 0;
            position: relative;
        }

        /* Doctor Section */
        .doctor-section {
            position: relative;
            display: flex;
            align-items: flex-end;
            justify-content: end;
        }

        .doctor-image {
            position: relative;
            z-index: 2;
            height: 67%;
        }

        .doctor-image img {
            max-width: 100%;
            height: auto;
        }

        /* Teal background shape */
        .teal-bg-shape {
            border-radius: 50px;
            width: 360px;
            height: 380px;
            background: linear-gradient(90deg, #08b2c4 0%, #0492a8 100%);
            z-index: 1;
            opacity: 0.9;
            position: relative;
        }

        .mobile-ui {
            position: absolute;
            right: 7%;
            top: 10%;
        }

        .nurse-img {
            position: absolute;
            left: -96px;
            width: 100%;
            top: -20%;
            height: 120%;
        }

        .plus-image {
            position: absolute;
            bottom: -123px;
            left: -150px;
            height: 80%;
        }

        /* Content Section */
        .content-section {
            position: relative;
            z-index: 4;
            display: flex;
            justify-content: start;
            align-items: start;
            flex-direction: column;
        }

        .main-heading {
            font-size: 2rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .main-heading .highlight {
            color: #06a8b8;
        }

        .subtitle {
            font-size: 1rem;
            color: #666;
        }

        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            gap: 20px;
            align-items: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            max-width: 350px;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background: var(--bg-main);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .feature-icon i {
            font-size: 22px;
            color: white;
        }

        .feature-content h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .feature-content p {
            font-size: 0.9rem;
            color: #666;
            margin: 0;
            line-height: 1.5;
        }

        /* Brasil Marketing Banner */
        .brasil-marketing-banner-container {
            width: 100%;
            max-width: 1600px;
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin: auto;
        }

        .brasil-marketing-banner-content {
            display: grid;
            grid-template-columns: 45% 55%;
            min-height: 600px;
            max-width: 1400px;
            margin: auto;
        }

        .brasil-marketing-left-section {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
            align-items: end;
        }

        .brasil-marketing-headline {
            font-size: 40px;
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.2;
            margin-bottom: 16px;
            width: 78%;
        }

        .brasil-marketing-subheadline {
            font-size: 16px;
            color: #000;
            margin-bottom: 10px;
            line-height: 1.5;
            width: 80%;
        }

        .brasil-marketing-feature-cards {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: end;
        }

        .brasil-marketing-feature-card {
            background: transparent;
            border-radius: 16px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 30px;
            transition: all 0.3s ease;
            border: 2px solid #b1e0e1;
            width: 80%;
        }

        .brasil-marketing-feature-card:hover {
            background: #ffffff;
            border-color: #17a2b8;
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.12);
            transform: translateX(4px);
        }

        .brasil-marketing-icon-wrapper {
            width: 10%;
            height: auto;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brasil-marketing-icon-wrapper i {
            width: 80px;
            height: 80px;
            font-size: 60px;
            color: #06a8b8;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            padding-left: 10px;
        }

        .brasil-marketing-feature-text p {
            font-size: 16px;
            font-weight: 600;
            color: #06a8b8;
            line-height: 1.5;
        }

        .brasil-marketing-right-section {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: start;
            padding: 40px 0px;
            overflow: hidden;
        }

        .brasil-marketing-map-container {
            position: relative;
            width: 100%;
            max-width: 600px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: start;
        }

        .brasil-marketing-map-image {
            width: 100%;
            height: auto;
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 10px 30px rgba(23, 162, 184, 0.15));
        }

        /* Process Section */
        .process-section {
            max-width: 1600px;
            margin: 40px auto;
            padding: 32px 16px 18px;
            background:linear-gradient(to right, #08aaba, #0bd3e7);
            border-radius: 28px;
            position: relative;
            overflow: hidden;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .main-heading span {
            color: #000;
        }

        /* Timeline */
        .timeline {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 32px;
            width: 100%;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .circle {
            width: 34px;
            height: 34px;
            margin: 0 auto;
            border-radius: 50%;
            background: #025761;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }

        .pill {
            display: inline-block;
            margin: 12px 0 0px;
            padding: 6px 10px;
            background: #fff;
            color: #0b6f73;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
        }

        .phone {
            width: min(100%, 320px);
            margin: 0 auto;
            border-radius: 22px;
            padding: 10px;
            overflow: visible;
        }

        .phone img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 14px;
            display: block;
            position: relative;
            z-index: 1;
        }

        .shadow-gradient::before {
            content: "";
            position: absolute;
            left: 15%;
            right: 15%;
            bottom: -22px;
            height: 70px;
            background: linear-gradient(180deg, rgba(8, 178, 196, 1), rgba(4, 146, 168, 1));
            filter: blur(25px);
            border-radius: 999px;
            z-index: 3;
            pointer-events: none;
        }

        .timeline::before {
            content: "";
            position: absolute;
            top: 100px;
            left: 0%;
            right: 0%;
            height: 4px;
            background: #025761;

        }

        /* ============================================
                                   RESPONSIVE MEDIA QUERIES - ORDERED BY SIZE
                                   ============================================ */

        /* Desktop Large - 1450px */
        @media (max-width: 1450px) {
            .hero-container {
                padding: 60px 40px;
            }

            .headline {
                font-size: 2.5rem;
                width: 70%;
            }

            .hero-content {
                gap: 60px;
                height: 24rem;
            }

            .doctor-image-wrapper {
                bottom: -10px;
            }

            .floating-card {
                width: 15%;
            }

            .card-1 {
                top: 21%;
                left: 59%;
            }

            .card-2 {
                top: 35%;
                right: 24%;
            }

            .card-3 {
                bottom: 38%;
                left: 63%;
            }
        }

        /* Desktop Medium - 1100px */
        @media (max-width: 1100px) {
            .headline {
                width: 100%;
            }

            .description {
                width: 90%;
            }
        }

        /* Tablet Large - 1024px */
        @media (max-width: 1024px) {
            .hero-container {
                padding: 60px 40px;
            }

            .hero-content {
                padding: 30px 40px;
                gap: 60px;
                height: 24rem;
            }

            .doctor-image-wrapper {
                bottom: 0px;
                max-width: 435px;
            }

            .doctor-image {
                height: 80%;
            }

            .left-content {
                margin: auto;
            }

            .headline {
                font-size: 2rem;
            }

            .description {
                font-size: 1rem;
            }

            .cta-button {
                font-size: 1rem;
                padding: 10px;
            }

            .floating-card {
                width: 20%;
            }

            .card-1 {
                top: 21%;
                left: 55%;
            }

            .card-2 {
                top: 35%;
                right: 21%;
            }

            .card-3 {
                bottom: 38%;
                left: 63%;
            }

            .brasil-marketing-banner-content {
                grid-template-columns: 1fr 1fr;
            }

            .brasil-marketing-left-section {
                padding: 40px 30px;
            }

            .brasil-marketing-headline {
                font-size: 36px;
            }

            .brasil-marketing-right-section {
                min-height: 500px;
            }

        }

        @media (max-width: 998px) {
            .timeline::before {
                top: 145px;
            }

        }

        /* Tablet - 991px */
        @media (max-width: 991px) {
            .main-heading {
                font-size: 2.2rem;
            }
        }

        /* Mobile Large - 768px */
        @media (max-width: 768px) {

            /* Hero Section */
            .hero-container {
                padding: 24px;
                border-radius: 20px;
            }

            .row {
                flex-wrap: wrap !important;
            }

            .hero-content {
                grid-template-columns: 1fr;
                padding: 32px 24px;
                gap: 0px;
                height: 560px;
                text-align: center;
                position: relative;
            }

            .right-content {
                position: relative;
            }

            .left-content {
                margin: 0;
            }

            .headline {
                font-size: 2rem;
                width: 100%;
                line-height: 1.2;
            }

            .description {
                font-size: 1rem;
                width: 100%;
            }

            .cta-button {
                width: 100%;
                padding: 14px 24px;
                font-size: 1rem;
            }

            .doctor-image-wrapper {


                bottom: -32px;

            }

            .doctor-image {
                /* position: relative; */
                z-index: 2;
                object-fit: fill;
                height: auto;
                width: 72%;
            }

            .floating-card {
                width: 17%;
                padding: 3px 5px;
                left: 50%;

            }

            .card-3 {
                bottom: 45%;
                left: 38%;
            }

            .card-2 {
                top: 11%;
                left: 36%;
            }

            .card-1 {
                top: -14%;
                left: 34%;
            }


            .card-icon {
                width: 36px;
                height: 22px;
            }

            .card-text {
                font-size: 0.85rem;
                gap: 10px;
            }

            .card-subtext {
                height: 4px;
            }

            .doctor-section {
                justify-content: center;
                padding-bottom: 70px;
            }

            .content-section {
                padding-top: 80px;
                align-items: center;
                justify-content: center;
            }

            .main-heading {
                font-size: 1.8rem;
            }

            .feature-card {
                max-width: 450px;
            }

            .brasil-marketing-banner-content {
                grid-template-columns: 1fr;
            }

            .brasil-marketing-right-section {
                justify-content: center;
            }

            .brasil-marketing-feature-cards {
                align-items: center;
            }

            .brasil-marketing-left-section {
                align-items: center;
            }

            .step {
                padding-top: 30px;
            }

            .timeline {
                grid-template-columns: repeat(1, 1fr);
                position: relative;
            }

            .timeline::before {
                content: "";
                position: absolute;
                top: 0;
                bottom: 0;
                /* makes it vertical */
                left: 20px;
                /* adjust based on circle position */
                width: 4px;
                /* thickness of the line */
                background: #025761;
            }

            .timeline::before {
                content: "";
                position: absolute;
                top: 0;
                bottom: 0;
                left: 50%;
                transform: translateX(-50%);
                width: 4px;
                background: #025761;
                height: 1200px;
            }

            .insider-2 {
                height: 4px;
            }

            .insider-1 {
                height: 4px;
            }
        }

        /* Desktop Timeline */

        @media (max-width: 662px) {
            .card-1 {
                top: -29%;
                left: 34%;
            }

            .card-2 {
                top: 0%;
                left: 37%;
            }

            .card-3 {
                bottom: 50%;
                left: 39%;
            }

            .card-text {
                gap: 10px;
            }
        }

        /* Mobile Small - 550px */


        /* Mobile Extra Small - 480px */
        @media (max-width: 480px) {
            .hero-container {
                padding: 30px 20px;
                border-radius: 20px;
            }

            .hero-content {
                height: 450px;
                gap: 17px;
            }

            .brasil-marketing-feature-text p {
                font-size: 1rem;
            }

            .brasil-marketing-feature-card {
                width: 90%;
                flex-direction: column;
                gap: 0px !important;
            }

            .headline {
                font-size: 1.2rem;
                margin: auto;
                width: 100%;
                padding-bottom: 5px;
            }

            .description {
                font-size: 0.9rem;
                width: 100%;
                margin: auto;
            }

            .cta-button {
                font-size: 0.9rem;
                padding: 5px;
                margin-top: 10px;
            }

            .card-insider {
                gap: 1px;
            }



            .doctor-section {
                justify-content: center;
            }

            .teal-bg-shape {
                width: 250px;
                height: 250px;
            }

            .mobile-ui {
                position: absolute;
                right: 7%;
                top: 10%;
                height: 91%;
            }

            .nurse-img {
                position: absolute;
                left: -71px;
                width: 100%;
                top: -20%;
                height: 120%;
            }

            .plus-image {
                position: absolute;
                bottom: -52px;
                left: -68px;
                height: 53%;
            }

            .main-heading {
                width: 100%;
                font-size: 1.5rem;
            }

            .floating-card {
                gap: 4px;
                width: 24%;
                padding: 2px 5px;
            }

            .card-text {
                gap: 3px;
            }

            .insider-1 {
                height: 3px;
            }

            .insider-2 {
                height: 3px;
            }

            .card-subtext {
                height: 3px;
            }

            .card-icon {
                width: 28px;
                height: 16px;
            }

            .doctor-image-wrapper {
                position: absolute;
                bottom: -32px;

            }

            .doctor-image {
                position: relative;
                height: 100%;
                width: 80%;
            }

            .card-1 {
                top: -35%;
                left: 28%;
            }

            .card-2 {

                top: -7%;
                left: 31%;
            }

            .card-3 {
                bottom: 53%;
                left: 35%;
            }

            .subtitle {
                width: 100%;
                line-height: 20px;
            }

            .brasil-marketing-left-section {
                align-items: start;
                padding: 10px 14px;
            }
        }

        @media (max-width: 425px) {
            .card-1 {
                top: -24%;
                left: 28%;
            }

            .card-2 {
                top: 2%;
                left: 32%;
            }

            .card-3 {
                bottom: 48%;
                left: 34%;
            }


        }

        @media (max-width: 375px) {
            .card-1 {
                top: -1%;
                left: 28%;
            }

            .card-2 {
                top: 23%;
                left: 32%;
            }

            .card-3 {
                bottom: 32%;
                left: 34%;
            }

            .card-icon {
                width: 22px;
                height: 13px;
            }

        }


        .testimonial-card {
            background:linear-gradient(to right, #08aaba, #0bd3e7);
            box-shadow:
                0 12px 30px rgba(0, 0, 0, 0.12),
                0 4px 12px rgba(0, 0, 0, 0.08);
        }


        /* Section */
        .saas-hero {
            padding: 40px 20px;
            background: #f6fbfb;
        }

        .saas-hero__container {
            max-width: 1200px;
            margin: auto;
            background: linear-gradient(to right, #08aaba, #0bd3e7);
            border-radius: 32px;
            padding: 60px 50px;
            color: #fff;
        }

        /* Header */
        .saas-hero__header {
            text-align: center;
            margin-bottom: 50px;

        }

        .saas-hero__title {
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 700;
            margin-bottom: 12px;
            width: 70%;
            margin: auto;
        }

        .saas-hero__subtitle {
            font-size: 16px;
            opacity: 0.9;
        }

        /* Layout */
        .saas-hero__content {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 10px;
            align-items: center;
        }

        /* Laptop */
        .saas-hero__device {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .saas-hero__image {
            max-width: 589px;
            width: 100%;
            border-radius: 16px;
            /* box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25); */
            z-index: 2;
        }

        /* Ripple */
        .saas-hero__ripple {
            position: absolute;
            top: -40px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.25);
            animation: saas-ripple 3s infinite ease-out;
        }

        @keyframes saas-ripple {
            0% {
                transform: scale(0.7);
                opacity: 1;
            }

            100% {
                transform: scale(1.3);
                opacity: 0;
            }
        }

        /* Features */
        .saas-hero__features {
            display: flex;
            flex-direction: column;
            gap: 40px;
            align-items: flex-start;
        }

        .saas-hero__feature {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 7px 12px;
            background: #ffffff;
            border-radius: 18px;
            color: #0e6f73;
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.15);

            /* Tail controls */
            --tail-height: 15px;
            --tail-width: 20px;
            --tail-left: 24px;
        }

        /* Speech bubble tail - Right-angle triangle */
        .saas-hero__feature::after {
            content: "";
            position: absolute;
            bottom: calc(var(--tail-height) * -1);
            left: var(--tail-left);
            width: 0;
            height: 0;
            border-top: var(--tail-height) solid #ffffff;
            border-right: var(--tail-width) solid transparent;
        }

        /* Large bubble */
        .saas-hero__feature--w1 {
            --tail-height: 30px;
            --tail-width: 36px;
            --tail-left: 21px;
        }



        .saas-hero__feature--w2 {
            --tail-height: 30px;
            --tail-width: 26px;
            --tail-left: 21px;
        }

        .saas-hero__feature--w3 {
            --tail-height: 17px;
            --tail-width: 16px;
            --tail-left: 18px;
        }

        /* Icon */
        .saas-hero__icon {
            width: 45px;
            height: 49px;
            background: #fff;
            color: #06a8b8;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 41px;
            flex-shrink: 0;
        }

        /* Text */
        .saas-hero__text {
            font-size: 14px;
            line-height: 1.45;
            font-weight: 500;
            margin: auto;
        }

        /* 🔹 DIFFERENT WIDTHS */
        .saas-hero__feature--w1 {
            max-width: 420px;
        }

        .saas-hero__feature--w2 {
            max-width: 340px;
        }

        .saas-hero__feature--w3 {
            max-width: 300px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .saas-hero__content {
                grid-template-columns: 1fr 1fr;
            }

            .saas-hero__features {
                align-items: start;
            }
        }

        @media (max-width: 640px) {
            .saas-hero__container {
                padding: 40px 20px;
            }

            .saas-hero__feature--bubble {
                max-width: 100%;
            }

            .saas-hero__feature--bubble::before {
                display: none;
            }

            .saas-hero {
                padding: 20px;
            }

            .saas-hero__content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 320px) {
            .hero-content {
                height: 340px;

            }

            .card-1 {
                top: -57%;
                left: 28%;
            }

            .card-2 {
                top: -18%;
                left: 31%;
            }

            .card-3 {
                bottom: 47%;
                left: 34%;
            }

            .headline {
                font-size: 1rem;
            }

            .description {
                font-size: 0.8rem;
            }

            .cta-button {
                font-size: 0.8rem;
                padding: 6px;
                margin-top: 6px;
            }

            .insider-2 {
                height: 2px;
            }

            .insider-1 {
                height: 2px;
            }

            .card-subtext {
                height: 2px;
            }

            .card-icon {
                width: 18px;
                height: 11px;
            }

            .content-section {
                padding-top: 5px;
            }

            .teal-bg-shape {
                width: 200px;
                height: 200px;
            }

            .plus-image {
                position: absolute;
                bottom: -52px;
                left: -68px;
                height: 63%;
            }

            .doctor-section {
                justify-content: end;
            }

            .main-heading {
                font-size: 1rem;
            }

            .subtitle {
                font-size: 0.8rem;
            }

            .feature-content h3 {
                font-size: 1rem;
            }

            .brasil-marketing-headline {
                font-size: 16px;
            }

            .brasil-marketing-subheadline {
                font-size: 0.9rem;
            }

            h2 {
                font-size: 1rem;
            }

            .saas-hero__title {
                font-size: 1rem;
            }


        }

        .section-7 {
            padding: 40px 20px;
            background: #f6fbfb;
        }


        .main-section-image {
            width: 100%;
            max-width: 1200px;
            height: 500px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
        }

        .secondary-image_container {
            max-width: fit-content;
            position: relative;
        }

        .rounded_image {
            position: relative;
        }

        /* Floating badge (renamed from upper_div) */
        .floating-badge {
            position: absolute;
            background:linear-gradient(to right, #08aaba, #0bd3e7);
            color: white;
            height: 50px;
            width: 200px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        /* Badge positions */
        .floating-badge--one {
            left: -31%;
            top: 9%;
        }

        .floating-badge--two {
            right: -29%;
            top: 10%;
            background: #000;
        }

        .floating-badge--three {
            left: -28%;
            bottom: 32%;
            background: #000;
        }

        .floating-badge--four {
            right: -27%;
            bottom: 30%;
        }

        /* Optional icon styling */
        .floating-badge .icon {
            font-size: 16px;
        }

        .floating-badge i {
            font-size: 25px;

        }

        @media (max-width: 768px) {
            .floating-badge {
                position: absolute;
                background: #0d939d;
                color: white;
                height: fit-content;
                width: 126px;
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 6px 12px;
                border-radius: 8px;
                font-size: 14px;
            }

            .floating-badge--three {
                left: -8%;
                bottom: 32%;
                background: #000;
            }

            .floating-badge--four {
                right: -8%;
                bottom: 30%;
            }

            .floating-badge--one {
                left: -5%;
                top: 9%;
            }

            .floating-badge--three {
                left: -8%;
                bottom: 32%;
                background: #000;
            }
        }

        @media (max-width: 480px) {
            .floating-badge {
                font-size: 11px
            }

            .floating-badge i .floating-badge i {
                font-size: 18px;
            }

            .floating-badge--one {
                left: 6%;
                top: 4%;
            }

            .floating-badge--two {
                right: -2%;
                top: 5%;
                background: #000;
            }

            .floating-badge--three {
                left: -5%;
                bottom: 32%;
                background: #000;
            }

            .floating-badge--four {
                right: -4%;
                bottom: 30%;
            }

        }

        @media (max-width: 375px) {
            .floating-badge--four {
                right: -8%;
                bottom: 47%;
            }

            .floating-badge--three {
                left: -5%;
                bottom: 45%;
                background: #000;
            }

            .floating-badge--two {
                right: -8%;
                top: 5%;
                background: #000;
            }

            .floating-badge--one {
                left: -9%;
                top: 4%;
            }

            .floating-badge i {
                font-size: 17px;
            }

            .floating-badge {
                font-size: 9px;
                gap: 5px;
                padding: 6px 6px;
            }

        }

        @media (max-width: 320px) {
            .floating-badge i {
                font-size: 17px;
            }

            .floating-badge {
                font-size: 9px;
            }

            .floating-badge {
                width: 79px;
                gap: 2px;
            }

            .floating-badge--three {
                left: -9%;
                bottom: 19%;
                background: #000;
            }

            .floating-badge--four {
                right: -7%;
                bottom: 29%;
            }

            .saas-hero__header {
                margin-bottom: 10px;
            }
        }

        .text-teal {
            color: #0fa3ad;
        }

        .pricing-card {
            background: #ffffff;
            border: 1px solid #e6f4f5;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        }

        .divider {
            width: 110px;
            height: 4px;
            background: #0fa3ad;
            border-radius: 4px;
        }

        .placeholder-block {
            width: 60%;
            height: 70px;
            background: #bfe9ec;

        }

        .placeholder-block-top {
            width: 60%;
            height: 10px;
            background: #bfe9ec;

        }

        .placeholder-block-bottom {
            width: 60%;
            height: 10px;
            background: #bfe9ec;

        }


        .feature-line {
            width: 100%;
            height: 25px;
            background: #bfe9ec;

        }

        .btn-teal {
            background: #0fa3ad;
            color: #ffffff;
            font-weight: 600;
        }

        .btn-teal:hover {
            background: #0fa3ad;
            color: #ffffff;
        }

        .whatsaap-wrapper {
            margin: 60px auto;

            border-radius: 14px;
            padding: 20px 24px;
        }

        .whatsapp-contact {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: #bfe9ec;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
        }

        .whatsapp-message {
            flex: 1;
        }

        .whatsapp-message p {
            margin: 0;
            font-size: 1rem;
            color: #025761;
            line-height: 1.4;
            font-weight: 500;
        }

        /* Button polish */
        .btn-teal {
            background: #0fa3ad;
            color: #fff;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
        }

        .btn-teal i {
            font-size: 1.2rem;
        }

        /* 📱 Mobile Responsive */
        @media (max-width: 768px) {
            .whatsapp-contact {
                flex-direction: column;
                text-align: center;
            }

            .whatsapp-message {
                width: 100%;
            }

            .btn-teal {
                width: 100%;
                justify-content: center;
                padding: 12px 20px;
            }
        }

        .support-section {
            background: #dff3f3;
            border-radius: 20px;
            position: relative;
        }

        .support-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #000;
        }

        .support-text {
            font-size: 1rem;
            color: #4b5563;
            line-height: 1.6;
            max-width: 520px;
        }

        .btn-support {
            background: #0fa3ad;
            color: #fff;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
        }

        .btn-support:hover {
            background: #0c8f98;
            color: #fff;
        }

        /* Image styling */


        .image-bg-shape {
            position: absolute;
            top: -26%;
            left: 56%;
            width: 300px;
            height: 300px;


            border-radius: 40px;

        }

        .support-image {
            position: relative;
            z-index: 2;
            max-width: 87%;
        }

        /* 📱 Responsive */
        @media (max-width: 768px) {
            .support-section {
                text-align: center;
            }

            .support-text {
                margin: auto;
            }

            .support-image-wrapper {
                margin-top: 30px;
                text-align: center;
                height: 300px;
                max-width: 100%;

            }

            .image-bg-shape {
                position: relative;
                top: 0%;
                left: 0%;
                width: 300px;
                height: 300px;
            }

            .support-title {
                font-size: 1.5rem;
            }

            .support-text {
                font-size: 1rem;
            }

        }

        .detailed-conatainer {
            display: flex;
            justify-content: center;
            align-items: center;

            padding: 30px;
            max-width: 1100px;
            margin: auto;

        }

        @media (max-width: 768px) {
            .detailed-conatainer {
                flex-direction: column;

                width: 100%;
                height: 550px;
                gap: 0px;
            }

            .main-section-image {
                height: 400px;
            }
        }

        @media (max-width: 480px) {
            .main-section-image {
                height: 300px;
            }
        }


        /* =========================================
       CARE LOGISTICS – MATCHING YOUR DESIGN
    ========================================= */

        .care-logistics {
            padding: 80px 20px;
            background: linear-gradient(135deg, #f0fdfa 0%, #ecfeff 50%, #f0f9ff 100%);
        }

        .care-logistics .container {
            background: #ffffff;
            border-radius: 28px;
            padding: 60px 40px;
            box-shadow: 0 20px 60px rgba(6, 182, 212, 0.08);
            position: relative;
        }

        .care-logistics h3 {
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
        }

        .care-logistics h5 {
            color: #64748b;
        }

        /* Steps Layout */
        .step-item {
            text-align: center;
            position: relative;
            z-index: 2;
        }

        /* Horizontal Line */
        .care-logistics .row {
            position: relative;
            margin-top: 60px;
        }

        .care-logistics .row::before {
            content: "";
            position: absolute;
            top: 45px;
            left: 5%;
            right: 5%;
            height: 3px;
            background: #dbeafe;
            z-index: 1;
        }

        /* Icon Box */
        .icon-wrapper {
            position: relative;
            display: inline-block;
        }

        .icon-box {
            width: 90px;
            height: 90px;
            background: linear-gradient(to right, #08aaba, #0bd3e7);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #fff;
            box-shadow: 0 10px 25px rgba(6, 182, 212, 0.25);
        }

        /* Step Number Bubble */
        .step-number {
            position: absolute;
            top: -14px;
            right: -14px;
            width: 42px;
            height: 42px;
            background: #ffffff;
            color: #0c8f99;
            font-weight: 700;
            font-size: 14px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Step Text */
        .step-item h6 {
            margin-top: 20px;
            font-weight: 700;
            color: #0f172a;
        }

        .step-item p {
            font-size: 14px;
            color: #64748b;
            line-height: 1.6;
        }

        /* Remove line on mobile */
        @media (max-width: 768px) {

            .care-logistics .container {
                padding: 40px 20px;
            }

            .care-logistics .row::before {
                display: none;
            }

            .step-item {
                margin-bottom: 40px;
            }
        }

  .section-logos{
    padding:60px 20px;
    background:#fff;
    text-align:center;
}

.logos-title{
    font-size:20px;
    margin-bottom:40px;
    font-weight:600;
}

.logos-slider{
    width:100%;
    margin:auto;
}

.logos-item{
    padding:20px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.logos-item img{
    max-height:60px;
    width:auto;
    opacity:0.7;
    transition:0.3s;
}

.logos-item img:hover{
    opacity:1;
}

/* dots */

.slick-dots li button:before{
    font-size:10px;
    color:#000;
}

.slick-dots li.slick-active button:before{
    color:#000;
}

/* Tablet */

@media (max-width:992px){

.logos-title{
    font-size:18px;
}

.logos-item img{
    max-height:50px;
}

}

/* Mobile */

@media (max-width:576px){

.section-logos{
    padding:40px 15px;
}

.logos-title{
    font-size:16px;
}

.logos-item{
    padding:10px;
}

.logos-item img{
    max-height:40px;
}

}
    </STYLE>



    <div class="hero-container">
        <div class="hero-content">
            <div class="left-content">
                <h1 class="headline">
                    <span class="headline-gradient">Doctor without shifts,</span> never
                    again.
                </h1>
                <p class="description">
                    We connect qualified doctors with hospitals, clinics, and
                    medical practices across Brazil. Find job opportunities
                </p>
                <a href="#" class="cta-button">Explore subscription plans</a>
            </div>

            <div class="right-content">
                <div class="doctor-image-wrapper">
                    <img src="{{ asset('web/assets/images/newimages/doctor.png') }}"
                        alt="Professional doctor wearing a white coat and stethoscope holding a laptop"
                        class="doctor-image" />
                </div>

                <!-- Floating UI Cards -->
                <div class="floating-card card-1">
                    <div class="card-icon icon-teal"></div>
                    <div class="card-insider">
                        <div class="card-text">
                            <div class="insider-1"></div>
                            <div class="insider-2"></div>
                        </div>
                        <div class="card-subtext"></div>
                    </div>
                </div>

                <div class="floating-card card-2">
                    <div class="card-icon icon-teal"></div>
                    <div class="card-insider">
                        <div class="card-text">
                            <div class="insider-1"></div>
                            <div class="insider-2"></div>
                        </div>
                        <div class="card-subtext"></div>
                    </div>
                </div>

                <div class="floating-card card-3">
                    <div class="card-icon icon-teal"></div>
                    <div class="card-insider">
                        <div class="card-text">
                            <div class="insider-1"></div>
                            <div class="insider-2"></div>
                        </div>
                        <div class="card-subtext"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main-container">
        <div class="container">
            <div class="row">
                <!-- Doctor Section -->
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="doctor-section">
                        <div class="teal-bg-shape">
                            <img class="nurse-img" src="{{ asset('web/assets/images/newimages/Nurse.png') }}"
                                alt="" />
                            <img class="mobile-ui" src="{{ asset('web/assets/images/newimages/menu_ui.png') }}"
                                alt="" />
                            <img class="plus-image" src="{{ asset('web/assets/images/newimages/plus.png') }}"
                                alt="" />
                        </div>
                    </div>
                </div>

                <!-- Content Section -->
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="content-section">
                        <h1 class="main-heading">
                            <span class="highlight">Doctor,</span> leave the headache<br />
                            to us!
                        </h1>
                        <p class="subtitle">
                            Focus only on completing your shifts...
                        </p>

                        <!-- Feature Cards -->
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="feature-content">
                                <h3>Huge Demand for Doctors</h3>
                                <p>
                                    Hundreds of new shift opportunities arise daily.
                                </p>
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <div class="feature-content">
                                <h3>
                                    Easy Connection Between Employers and Professionals
                                </h3>
                                <p>
                                    In just a few clicks, you can secure your first shift.
                                </p>
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="feature-content">
                                <h3>Financial Organization & Management</h3>
                                <p>
                                    Shift reports and organized tracking of payments and earnings.
                                </p>
                            </div>
                        </div>

                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-filter"></i>
                            </div>
                            <div class="feature-content">
                                <h3>Filter by Specialty and Region</h3>
                                <p>
                                    Find the perfect shift for you, based on your location and specialty.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="brasil-marketing-banner-container">
        <div class="brasil-marketing-banner-content">
            <!-- Left Section: Text and Features -->
            <div class="brasil-marketing-left-section">
                <h1 class="brasil-marketing-headline">We are present in every state across the country...</h1>
                <p class="brasil-marketing-subheadline">Your presence with us strengthens what truly stands out.</p>

                <div class="brasil-marketing-feature-cards">
                    <div class="brasil-marketing-feature-card">
                        <div class="brasil-marketing-icon-wrapper">
                            <i class="fa-solid fa-1"></i>
                        </div>
                        <div class="brasil-marketing-feature-text">

                            <p> Fast and efficient service. Quick and personalized solutions
                                for your needs throughout the entire national territory.</p>
                        </div>
                    </div>

                    <div class="brasil-marketing-feature-card">
                        <div class="brasil-marketing-icon-wrapper">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="brasil-marketing-feature-text">

                            <p> A large and specialized consulting team ready for you.
                                Qualified professionals available in all Brazilian states.</p>
                        </div>
                    </div>

                    <div class="brasil-marketing-feature-card">
                        <div class="brasil-marketing-icon-wrapper">
                            <i class="fa-regular fa-comment"></i>
                        </div>
                        <div class="brasil-marketing-feature-text">

                            <p> Fast support and customization for all your current needs.
                                Direct and efficient communication with our team distributed across Brazil.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Section: Map and Profiles -->
            <div class="brasil-marketing-right-section">
                <div class="brasil-marketing-map-container">
                    <!-- Brazil Map -->
                    <img src="{{ asset('web/assets/images/newimages/MAP.png') }}" alt="Mapa do Brasil"
                        class="brasil-marketing-map-image">

                    <!-- Location Dots -->

                </div>
            </div>
        </div>
    </div>


    <div class="process-section">
        <h2 class="main-heading">
            <span>
                Doctor,
            </span> keep your schedule full of shifts in just a few clicks…
        </h2>

        <div class="timeline">

            <div class="step">
                <div class="circle">1</div>
                <span class="pill">Sign up on the platform</span>

                <div class="phone shadow-gradient">
                    <img src={{ asset('web/assets/images/newimages/mobile.png') }} alt="Platform registration">
                </div>
            </div>

            <div class="step">
                <div class="circle">2</div>
                <span class="pill">Search by your specialty and region</span>

                <div class="phone shadow-gradient">
                    <img src={{ asset('web/assets/images/newimages/mobile.png') }} alt="Search for shifts">
                </div>
            </div>

            <div class="step">
                <div class="circle">3</div>
                <span class="pill">Secure your shift</span>

                <div class="phone shadow-gradient">
                    <img src={{ asset('web/assets/images/newimages/mobile.png') }} alt="Confirm shift">
                </div>
            </div>

        </div>
    </div>


    <section class="py-5 bg-white">
        <div class="container text-center">

            <!-- Section Title -->
            <h2 class="fw-bold mb-2 display-6">
                What do people say about Repasse?
            </h2>

            <!-- Subtitle -->
            <p class="text-muted mb-5">
                See testimonials from doctors and development partners who use our system…
            </p>

            <!-- Testimonial Cards -->
            <div class="row g-4 justify-content-center">

                <!-- Card 1 -->
                <div class="col-lg-3">
                    <div class="testimonial-card h-100 p-4 rounded-4 text-start">
                        <h6 class="fw-semibold text-white mb-3">
                            “This platform completely transformed how I manage my shifts.”
                        </h6>

                        <p class="text-white mb-4 small">
                            I used to struggle finding reliable opportunities. Now I can
                            choose shifts based on my specialty and availability in just
                            a few clicks. It has simplified my professional life.
                        </p>

                        <div class="d-flex align-items-center gap-3">
                            <img src="https://i.pravatar.cc/48?img=12" alt="JMichael Carter" class="rounded-circle"
                                width="48" height="48">
                            <div>
                                <div class="fw-semibold text-white">Dr. Michael Carter</div>
                                {{-- <div class="small text-white-50">@joao_machado</div> --}}
                                <div class="small text-white-50">Emergency Physician</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-lg-3">
                    <div class="testimonial-card h-100 p-4 rounded-4 text-start">
                        <h6 class="fw-semibold text-white mb-3">
                            “Finally, a smart way to connect with hospitals.”
                        </h6>

                        <p class="text-white mb-4 small">
                            The system is intuitive and efficient. I can filter by region,
                            compare opportunities, and confirm shifts quickly. It gives me
                            more control over my schedule and income.
                        </p>

                        <div class="d-flex align-items-center gap-3">
                            <img src="https://i.pravatar.cc/48?img=15" alt="Sarah Williams" class="rounded-circle"
                                width="48" height="48">
                            <div>
                                <div class="fw-semibold text-white">Dr. Sarah Williams</div>
                                {{-- <div class="small text-white-50">@joao_machado</div> --}}
                                <div class="small text-white-50">Cardiologist</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-lg-3">
                    <div class="testimonial-card h-100 p-4 rounded-4 text-start">
                        <h6 class="fw-semibold text-white mb-3">
                            “It helped me organize my finances and grow professionally.”
                        </h6>

                        <p class="text-white mb-4 small">
                            Beyond finding shifts, I now track my payments, reports, and
                            performance in one place. It’s more than a platform — it’s a
                            complete management tool for doctors.
                        </p>

                        <div class="d-flex align-items-center gap-3">
                            <img src="https://i.pravatar.cc/48?img=18" alt="Daniel Oliveira" class="rounded-circle"
                                width="48" height="48">
                            <div>
                                <div class="fw-semibold text-white">Dr. Daniel Oliveira</div>
                                {{-- <div class="small text-white-50">@joao_machado</div> --}}
                                <div class="small text-white-50">General Surgeon</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="care-logistics py-5">
        <div class="container">
            <div class="text-start mb-5">
                <h3 class="fw-bold">Patient Care-Logistics:</h3>
                <h5 class="text-muted">Order, Get Notified, Track and Enjoy Peace of Mind</h5>
            </div>

            <div class="row text-center">

                <!-- STEP ITEM -->
                <div class="col-md-2 col-6 mb-4 step-item">
                    <div class="icon-wrapper">
                        <div class="step-number">01</div>
                        <div class="icon-box">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-3">Order Placement</h6>
                    <p class="small text-muted">
                        Within moments, you can input order details such as pick-up and delivery time frames.
                    </p>
                </div>

                <div class="col-md-2 col-6 mb-4 step-item">
                    <div class="icon-wrapper">
                        <div class="step-number">02</div>
                        <div class="icon-box">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-3">AI-Powered Dispatching</h6>
                    <p class="small text-muted">
                        The most suitable driver will swiftly head to the pick-up point shortly after dispatch.
                    </p>
                </div>

                <div class="col-md-2 col-6 mb-4 step-item">
                    <div class="icon-wrapper">
                        <div class="step-number">03</div>
                        <div class="icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-3">Real-Time Pick-up ETA</h6>
                    <p class="small text-muted">
                        Receive precise updates on the driver's expected arrival time.
                    </p>
                </div>

                <div class="col-md-2 col-6 mb-4 step-item">
                    <div class="icon-wrapper">
                        <div class="step-number">04</div>
                        <div class="icon-box">
                            <i class="fa-regular fa-file-lines"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-3">Pick-up Confirmation</h6>
                    <p class="small text-muted">
                        Drivers adhere to procedures ensuring complete chain of custody.
                    </p>
                </div>

                <div class="col-md-2 col-6 mb-4 step-item">
                    <div class="icon-wrapper">
                        <div class="step-number">05</div>
                        <div class="icon-box">
                            <i class="fa-solid fa-truck-arrow-right"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-3">Real-Time Delivery ETA</h6>
                    <p class="small text-muted">
                        You and the recipients will be informed of exact delivery time.
                    </p>
                </div>

                <div class="col-md-2 col-6 mb-4 step-item">
                    <div class="icon-wrapper">
                        <div class="step-number">06</div>
                        <div class="icon-box">
                         <i class="fa-solid fa-box-open"></i>
                        </div>
                    </div>
                    <h6 class="fw-bold mt-3">Delivery Confirmation</h6>
                    <p class="small text-muted">
                        Secure and dependable delivery completing the full-chain-of-custody.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="section-logos">

    <h2 class="logos-title">Trusted by</h2>

    <div class="logos-slider">

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/northwell-logo.png">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/nybc-logo.png">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/fulgent-logo.png">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/cell-solutions.png">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/alto-pharmacy.png">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/inform-diagnostics-logo.png">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/juno-logo.svg">
        </div>

        <div class="logos-item">
            <img src="https://www.cargo.health/wp-content/uploads/2024/05/bridge-dermpath-logo.png">
        </div>

       

    </div>

</section>

    <section class="saas-hero">
        <div class="saas-hero__header">
            <h1 class="saas-hero__title">
                We count on you to revolutionize healthcare in our country!
            </h1>
            <p class="saas-hero__subtitle">
                This is the best solution for the future of doctors.
            </p>
        </div>
        <div class="saas-hero__container">



            <!-- Content -->
            <div class="saas-hero__content">

                <!-- Laptop -->
                <div class="saas-hero__device">
                    <div class="saas-hero__ripple"></div>
                    <img src="{{ asset('web/assets/images/devices-image/device-image.png') }}" alt="Medical Dashboard"
                        class="saas-hero__image" />
                </div>

                <!-- Features -->
                <div class="saas-hero__features">

                    <div class="saas-hero__feature saas-hero__feature--bubble saas-hero__feature--w1">
                        <span class="saas-hero__icon"><i class="fa-regular fa-hospital"></i></span>
                        <p class="saas-hero__text">
                            The perfect match between hospitals, clinics, and medical practices
                            with on-call doctors across the country
                        </p>
                    </div>



                    <div class="saas-hero__feature saas-hero__feature--bubble saas-hero__feature--w2">
                        <span class="saas-hero__icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
                        <p class="saas-hero__text">
                            Reports, management, and financial control all in one place
                        </p>
                    </div>

                    <div class="saas-hero__feature saas-hero__feature--bubble saas-hero__feature--w3">
                        <span class="saas-hero__icon"><i class="fa-solid fa-bookmark"></i></span>
                        <p class="saas-hero__text">
                            Organized scheduling and streamlined shift management
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

        <section class="cities-section container">
        <h2 style="color: #06a8b8;" class="title">Cities We Serve</h2>
        <div class="row">
            <div class="col-12">
                <div class="locations-wrap">

                    <!-- LEFT SIDE LIST -->
                    <aside class="left-panel">
                        {{-- <h3>Pick a location</h3> --}}
                        <h3>Serving Savannah, GA</h3>

                        <div class="search-box">
                            <input id="searchInput" type="search" placeholder="Search city or state..." />
                        </div>

                        <div class="city-list" id="cityList"></div>
                    </aside>

                    <!-- MAP AREA -->
                    <main class="map-area m-auto">
                        <div class="map-container m-auto" id="mapContainer">
                            <img class="map-img" src="{{asset('web/assets/images/svg-shapes/map.svg')}}" alt="USA Map">
                        </div>
                    </main>
                </div>
            </div>
        </div>

    </section>
    <section class="section-7">
        <div class="container">

            <div class="saas-hero__header">
                <h1 class="saas-hero__title">
                    We count on you to revolutionize healthcare in our country!
                </h1>
                <p class="saas-hero__subtitle">
                    This is the best solution for the future of doctors.
                </p>
            </div>

            <div class="main-section-image">
                <div class="secondary-image_container">

                    <img class="rounded_image" src="{{ asset('web/assets/images/newimages/plusImages.png') }}"
                        alt="Platform Features Overview">


                    <div class="floating-badge floating-badge--one">
                        <i class="fa-solid fa-lock"></i>
                        <span>ecure and protected platform.</span>
                    </div>

                    <div class="floating-badge floating-badge--two">
                        <i class="fa-solid fa-plus"></i>
                        <span>More opportunities every day.</span>
                    </div>

                    <div class="floating-badge floating-badge--three">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        <span>Smart and simple experience.</span>
                    </div>

                    <div class="floating-badge floating-badge--four">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Available across the country.</span>
                    </div>

                </div>
            </div>

        </div>
    </section>


    {{-- <section class="py-5 bg-white">
        <div class="container">

            <div class="row justify-content-center g-4">


                <div class="col-lg-12 saas-hero__header">
                    <h1 class="saas-hero__title">
                        We count on you to revolutionize healthcare in our country!
                    </h1>
                    <p class="saas-hero__subtitle">
                        This is the best solution for the future of doctors.
                    </p>

                </div>

                <!-- Plano Mensal -->
                <div class="col-lg-3 col-md-6">
                    <div class="pricing-card h-100 text-center p-4 rounded-4">
                        <h6 class="fw-semibold text-teal mb-2">Monthly Plan</h6>
                        <div class="divider mx-auto mb-3"></div>

                        <!-- top block -->
                        <div class="placeholder-block-top mx-auto mb-1"></div>
                        <div class="placeholder-block mx-auto mb-1"></div>
                        <div class="placeholder-block-bottom mx-auto mb-4"></div>

                        <!-- feature list -->
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                        </div>

                        <a href="#" class="btns btn-teal rounded-pill px-4">
                            Subscribe Now
                        </a>
                    </div>
                </div>

                <!-- Plano Semestral -->
                <div class="col-lg-3 col-md-6">
                    <div class="pricing-card h-100 text-center p-4 rounded-4">
                        <h6 class="fw-semibold text-teal mb-2">Semiannual Plan</h6>
                        <div class="divider mx-auto mb-3"></div>

                        <!-- top block -->
                        <div class="placeholder-block-top mx-auto mb-1"></div>
                        <div class="placeholder-block mx-auto mb-1"></div>
                        <div class="placeholder-block-bottom mx-auto mb-4"></div>


                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                        </div>

                        <a href="#" class="btns btn-teal rounded-pill px-4">
                            Subscribe Now
                        </a>
                    </div>
                </div>

                <!-- Plano Anual -->
                <div class="col-lg-3 col-md-6">
                    <div class="pricing-card h-100 text-center p-4 rounded-4">
                        <h6 class="fw-semibold text-teal mb-2">Annual Plan</h6>
                        <div class="divider mx-auto mb-3"></div>

                        <!-- top block -->
                        <div class="placeholder-block-top mx-auto mb-1"></div>
                        <div class="placeholder-block mx-auto mb-1"></div>
                        <div class="placeholder-block-bottom mx-auto mb-4"></div>


                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                            <div class="feature-line"></div>
                        </div>

                        <a href="#" class="btns btn-teal rounded-pill px-4">
                            Subscribe Now
                        </a>
                    </div>
                </div>


                <div class="col-lg-12   whatsaap-wrapper">
                    <div class="whatsapp-contact col-lg-8">

                        <div class="whatsapp-message ">
                            <p>
                                All plans come with special pre-launch surprise pricing.
                                Join our WhatsApp group to receive the details.
                            </p>
                        </div>

                        <a href="#" class="btns btn-teal rounded-pill px-4">
                            I Want to Receive the Plans
                            <span><i class="fa-brands fa-whatsapp ms-2"></i></span>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section> --}}
    <section class="support-section ">
        <div class="container">
            <div class="row align-items-center">
                <div class="detailed-conatainer">

                    <!-- Left Content -->
                    <div class="col-lg-7 col-md-7 ">
                        <h2 class="support-title mb-1">
                            Specialized Support
                        </h2>

                        <p class="support-text mb-2">
                            We have an award-winning team of specialists working every day
                            to reach at least <strong>10,000 NEW</strong> shift opportunities
                            per day.
                        </p>

                        <a href="#" class="btns btn-support rounded-pill px-4 py-2">
                            Talk to Support Now
                            <i class="fa-brands fa-whatsapp ms-2"></i>
                        </a>
                    </div>

                    <!-- Right Image -->
                    <div class="col-lg-5 col-md-5 text-end support-image-wrapper">
                        <div class="image-bg-shape">
                            <img src="{{ asset('web/assets/images/newimages/call-center.png') }}"
                                alt="Specialized Support" class="support-image">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="py-5" style="background:linear-gradient(to right, #08aaba, #0bd3e7);">
        <div class="container">

            <!-- Centered Title -->
            <div class="text-center mb-5">
                <h2 class="text-white fw-light display-6">
                    Frequently Asked Questions
                </h2>
                <div class="mx-auto mt-3" style="width:120px;height:3px;background:#0bd3e7;"></div>
            </div>

            <!-- Centered FAQ Content -->
            <div class="row justify-content-center">

                <div class="col-lg-10">

                    <div class="row">
                        @foreach ($faqs->chunk(ceil($faqs->count() / 2)) as $chunk)
                            <div class="col-lg-6">

                                @foreach ($chunk as $faq)
                                    <div class="faq-item border-bottom border-info py-3">

                                        <!-- Question -->
                                        <div class="d-flex justify-content-between align-items-center faq-question"
                                            style="cursor:pointer;" onclick="toggleFaq({{ $faq->id }})">

                                            <h6 class="text-white mb-0">
                                                {{ $faq->question }}
                                            </h6>

                                            <span class="text-info fs-4" id="icon-{{ $faq->id }}">
                                                +
                                            </span>
                                        </div>

                                        <!-- Answer -->
                                        <div class="faq-answer mt-3 text-white-50" id="answer-{{ $faq->id }}"
                                            style="display:none;">
                                            {!! $faq->answer !!}
                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @endforeach
                    </div>

                </div>

            </div>

        </div>
    </section>

    <script>
        function toggleFaq(id) {
            let answer = document.getElementById('answer-' + id);
            let icon = document.getElementById('icon-' + id);

            if (answer.style.display === "none") {
                answer.style.display = "block";
                icon.innerHTML = "−";
            } else {
                answer.style.display = "none";
                icon.innerHTML = "+";
            }
        }
    </script>
    <script>
    // List of sample cities + coordinates (percentages relative to the image)
    // You can adjust top/left percentages to better fit your map image.
    const cities = [
                // { id: "newyork", name: "New York, NY", left: 88, top: 34, available: true },
                // { id: "newjersey", name: "New Jersey", left: 88, top: 38, available: true },
                // { id: "philly", name: "Philadelphia, PA", left: 85.5, top: 37, available: true },
                { id: "MidTown", name: "MidTown", left: 82, top: 35, available: true },
                { id: "ChatHam ParkWay", name: "ChatHam ParkWay", left: 88, top: 32, available: true },
                { id: "White Bluff", name: "White Bluff", left: 90, top: 29, available: true },
                { id: "Windsor Forest", name: "Windsor Forest", left: 87, top: 25, available: true },

                // Coming Soon
                { id: "Georgetown", name: "Georgetown", left: 82, top: 90, coming: true },
                // { id: "chicago", name: "Chicago, IL", left: 64, top: 34, coming: true },
                // { id: "atlanta", name: "Atlanta, GA", left: 74, top: 64, coming: true },
        {
        id: "savannah",
        name: "Savannah, GA",
        left: 78,   // Adjust slightly if needed
        top: 72,    // Adjust slightly if needed
        available: true
    }
    ];

    const mapContainer = document.getElementById("mapContainer");
    const cityListEl = document.getElementById("cityList");
    const searchInput = document.getElementById("searchInput");

    cities.forEach(city => {
        const li = document.createElement("div");
        li.className = "city-item";
        li.dataset.id = city.id;

        li.innerHTML = `
        <span class="city-name">${city.name}</span>
        ${city.coming
                ? '<span class="tag coming">Coming Soon</span>'
                : '<span class="tag available">Available</span>'
            }
    `;

        cityListEl.appendChild(li);

        const marker = document.createElement("div");
        marker.className = "marker";
        marker.dataset.id = city.id;
        marker.style.left = city.left + "%";
        marker.style.top = city.top + "%";

        marker.innerHTML = `<div class="dot"></div>`;
        mapContainer.appendChild(marker);

        li.addEventListener("click", () => selectCity(city.id));
        marker.addEventListener("click", () => selectCity(city.id));
    });

    function selectCity(id) {
        document.querySelectorAll(".city-item").forEach(i => i.classList.remove("active"));
        document.querySelector(`.city-item[data-id="${id}"]`).classList.add("active");

        document.querySelectorAll(".marker").forEach(m => m.classList.remove("active"));
        document.querySelector(`.marker[data-id="${id}"]`).classList.add("active");
    }

    searchInput.addEventListener("input", function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll(".city-item").forEach(i => {
            i.style.display = i.textContent.toLowerCase().includes(q) ? "" : "none";
        });
    });


    // initial: show first city
    // selectCity(cities[0].id);
</script>


<script>
  $('.logos-slider').slick({
    slidesToShow:5,
    slidesToScroll:1,
    autoplay:true,
    autoplaySpeed:2000,
    arrows:false,
    dots:true,
    infinite:true,

    responsive:[
        {
            breakpoint:1024,
            settings:{
                slidesToShow:4
            }
        },
        {
            breakpoint:768,
            settings:{
                slidesToShow:3
            }
        },
        {
            breakpoint:480,
            settings:{
                slidesToShow:2
            }
        }
    ]
});
</script>


    <script src="{{ asset('web/assets/js/gsap.js') }}"></script>
    <script src="{{ asset('web/assets/js/index.js') }}"></script>
    @endsection @section('jscontent')
@endsection
