@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Playfair+Display:ital,wght@1,700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary-orange: #FF7A00;
        --deep-charcoal: #1a1a1a;
        --pure-white: #ffffff;
        --ui-accent: #f8f9fa;
        --light-gray: #f5f5f5;
        --cream: #fffbf7;
        --accent-light: #FFE8D6;
    }

    html {
        scroll-behavior: smooth;
    }

    body { 
        background-color: var(--pure-white); 
        font-family: 'Inter', sans-serif;
        color: var(--deep-charcoal);
        line-height: 1.6;
    }

    /* --- Hero Section --- */
    .hero-section {
        padding: clamp(2rem, 5vw, 4rem) 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
    }

    .hero-title-main {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.8rem, 5vw, 3rem);
        font-weight: 900;
        line-height: 1.2;
        letter-spacing: -1px;
        text-transform: uppercase;
        margin-bottom: 0.8rem;
    }

    .hero-title-main-primary {
        display: block;
        font-size: 1em;
        margin-bottom: 0.2em;
    }

    .hero-title-italic {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-weight: 700;
        color: var(--primary-orange);
        text-transform: none;
        letter-spacing: 0;
    }

    .hero-subtitle {
        font-size: clamp(0.9rem, 2vw, 1.05rem);
        color: #555;
        line-height: 1.7;
        margin-bottom: 2rem;
        max-width: 500px;
        font-weight: 500;
    }

    .hero-img-box {
        position: relative;
        border-radius: clamp(24px, 4vw, 36px);
        overflow: hidden;
        box-shadow: clamp(15px, 3vw, 25px) clamp(15px, 3vw, 25px) 0px var(--deep-charcoal);
        background-color: var(--ui-accent);
        animation: slideInRight 0.8s ease-out;
        height: clamp(300px, 50vw, 450px);
    }

    .hero-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .hero-img-box::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 122, 0, 0.15) 0%, transparent 70%);
        pointer-events: none;
    }

    /* --- Search Card (Smart Finder) --- */
    .search-card-under {
        background: var(--pure-white);
        border: 2px solid var(--deep-charcoal);
        border-radius: 20px;
        padding: clamp(2rem, 4vw, 2.8rem);
        margin-top: 2rem;
        max-width: 100%;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
    }

    .form-label-small {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--deep-charcoal);
        margin-bottom: 8px;
        display: block;
    }

    .form-control-custom {
        background-color: var(--light-gray);
        border: 2px solid transparent;
        border-radius: 12px;
        padding: clamp(12px, 2vw, 16px) clamp(14px, 2vw, 18px);
        font-size: clamp(0.85rem, 1.5vw, 0.95rem);
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        font-weight: 500;
    }

    .form-control-custom::placeholder {
        color: #999;
        font-weight: 400;
    }

    .form-control-custom:focus {
        background-color: #fff;
        border-color: var(--primary-orange);
        box-shadow: 0 4px 12px rgba(255, 122, 0, 0.15);
        outline: none;
    }

    .btn-match-orange {
        background: var(--primary-orange);
        color: white;
        font-weight: 800;
        text-transform: uppercase;
        border-radius: 12px;
        border: none;
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        letter-spacing: 1px;
        font-size: clamp(0.75rem, 1.5vw, 0.9rem);
        padding: clamp(12px, 2vw, 16px) clamp(16px, 3vw, 24px);
        box-shadow: 0 6px 20px rgba(255, 122, 0, 0.3);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .btn-match-orange:hover {
        background: var(--deep-charcoal);
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(26, 26, 26, 0.2);
    }

    /* --- Testimonials Section --- */
    .testimonials-section {
        background: linear-gradient(135deg, rgba(255, 122, 0, 0.05) 0%, rgba(255, 122, 0, 0.02) 100%);
        padding: 60px 0;
        margin-top: 80px;
    }

    .testimonial-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary-orange);
        height: 100%;
    }

    .testimonial-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(255, 122, 0, 0.12);
    }

    .testimonial-stars {
        color: var(--primary-orange);
        font-size: 0.95rem;
        margin-bottom: 12px;
    }

    .testimonial-quote {
        font-size: 0.95rem;
        color: #333;
        font-weight: 500;
        margin-bottom: 16px;
        line-height: 1.6;
        font-style: italic;
    }

    .testimonial-author {
        font-weight: 700;
        color: var(--deep-charcoal);
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .testimonial-role {
        font-size: 0.75rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* --- Event Types Section --- */
    .event-types-section {
        padding: 80px 0;
        background: white;
    }

    .event-type-card {
        background: white;
        border: 2px solid #eee;
        border-radius: 18px;
        padding: clamp(25px, 4vw, 35px);
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
    }

    .event-type-card:hover {
        border-color: var(--primary-orange);
        transform: translateY(-10px);
        box-shadow: 0 12px 35px rgba(255, 122, 0, 0.12);
    }

    .event-type-icon {
        font-size: clamp(2rem, 5vw, 2.5rem);
        margin-bottom: 16px;
        display: block;
    }

    .event-type-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 10px;
        color: var(--deep-charcoal);
    }

    /* --- Stats Bar --- */
    .stats-bar-dark {
        background: linear-gradient(135deg, var(--deep-charcoal) 0%, #2a2a2a 100%);
        color: var(--pure-white);
        padding: 70px 0;
        margin-top: 100px;
        position: relative;
        overflow: hidden;
    }

    .stats-bar-dark::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 122, 0, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .stat-column {
        transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        text-align: center;
    }

    .stat-column:hover {
        transform: translateY(-6px);
    }

    .stat-visual-lead {
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 15px;
    }

    .stat-visual-lead h2 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        font-size: clamp(2.2rem, 5vw, 3rem);
        color: var(--primary-orange);
        margin: 0;
        text-shadow: 0 4px 12px rgba(255, 122, 0, 0.2);
    }

    .stat-icon-lead {
        font-size: clamp(2.2rem, 5vw, 3rem);
        color: var(--primary-orange);
        text-shadow: 0 4px 12px rgba(255, 122, 0, 0.2);
    }

    .stat-label-formal {
        font-size: clamp(0.8rem, 1.5vw, 0.9rem);
        font-weight: 600;
        letter-spacing: 0.5px;
        margin: 0;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.5;
    }

    /* --- Trust Section --- */
    .trust-section {
        background: linear-gradient(135deg, var(--cream) 0%, rgba(255, 250, 245, 0.5) 100%);
        padding: 70px 0;
        margin-top: 80px;
    }

    .trust-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .trust-card {
        text-align: center;
        padding: clamp(25px, 4vw, 32px);
        border-radius: 18px;
        background: white;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .trust-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
    }

    .trust-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
        display: block;
    }

    .trust-metric {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.5rem, 3vw, 1.8rem);
        font-weight: 900;
        color: var(--primary-orange);
        margin-bottom: 6px;
    }

    .trust-label {
        font-size: clamp(0.8rem, 1.5vw, 0.9rem);
        color: #666;
        font-weight: 600;
        line-height: 1.5;
    }

    /* --- How It Works --- */
    .how-it-works {
        padding: 80px 0;
        background: white;
    }

    .process-step {
        position: relative;
        text-align: center;
        padding: 30px 20px;
    }

    .step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: clamp(60px, 12vw, 75px);
        height: clamp(60px, 12vw, 75px);
        border-radius: 50%;
        background: var(--primary-orange);
        color: white;
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.8rem, 4vw, 2rem);
        font-weight: 900;
        margin-bottom: 16px;
        box-shadow: 0 6px 20px rgba(255, 122, 0, 0.25);
    }

    .step-icon {
        font-size: clamp(2rem, 4vw, 2.3rem);
        color: var(--primary-orange);
        margin-bottom: 16px;
        display: block;
    }

    .step-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.1rem;
        font-weight: 800;
        margin-bottom: 10px;
        color: var(--deep-charcoal);
    }

    .step-description {
        font-size: 0.9rem;
        color: #666;
        line-height: 1.5;
    }

    .process-connector {
        position: absolute;
        top: 60px;
        right: -50px;
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary-orange) 0%, transparent 100%);
        display: none;
    }

    @media (min-width: 992px) {
        .process-connector {
            display: block;
        }

        .process-step:last-child .process-connector {
            display: none;
        }
    }

    /* --- Caterer Cards --- */
    .section-label {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: -1px;
        font-size: clamp(1.2rem, 4vw, 1.8rem);
    }

    .caterer-card-premium {
        border: 2px solid #eee;
        border-radius: 22px;
        background: var(--pure-white);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .caterer-card-premium:hover {
        border-color: var(--primary-orange);
        transform: translateY(-12px);
        box-shadow: 0 16px 40px rgba(255, 122, 0, 0.12);
    }

    .price-text {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        color: var(--primary-orange);
        font-size: clamp(1.2rem, 3vw, 1.4rem);
    }

    .card-img-container {
        height: clamp(200px, 35vw, 280px);
        width: 100%;
        background: linear-gradient(135deg, #f0f0f0 0%, #e8e8e8 100%);
        position: relative;
        overflow: hidden;
    }

    .card-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .caterer-card-premium:hover .card-img-container img {
        transform: scale(1.06);
    }

    .card-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        padding: clamp(1rem, 3vw, 1.5rem);
    }

    .card-footer-section {
        margin-top: auto;
        padding-top: 15px;
        border-top: 2px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    /* --- CTA Section --- */
    .cta-section {
        background: linear-gradient(135deg, var(--deep-charcoal) 0%, #2a2a2a 100%);
        color: white;
        padding: 60px 0;
        margin-top: 80px;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 122, 0, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .cta-content {
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .cta-content h2 {
        font-size: clamp(1.5rem, 4vw, 2rem);
        margin-bottom: 1.5rem;
    }

    .cta-content p {
        font-size: clamp(0.95rem, 2vw, 1.1rem);
        margin-bottom: 2rem;
        opacity: 0.9;
        max-width: 550px;
        margin-left: auto;
        margin-right: auto;
    }

    /* --- Animations --- */
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(40px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .fade-in-section {
        animation: slideInUp 0.6s ease-out forwards;
    }

    /* --- Responsive --- */
    @media (max-width: 768px) {
        .hero-section {
            padding: 2rem 0;
        }

        .search-card-under {
            padding: 1.5rem;
        }

        .process-connector {
            display: none !important;
        }

        .stats-bar-dark {
            padding: 50px 0;
        }

        .trust-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .btn-match-orange {
            width: 100%;
        }

        .testimonial-card {
            padding: 24px;
        }

        .event-type-card {
            padding: 20px 16px;
        }
    }

    @media (max-width: 576px) {
        .hero-section {
            padding: 1.5rem 0;
        }

        .trust-grid {
            grid-template-columns: 1fr;
        }

        .testimonial-card {
            padding: 20px;
        }
    }
</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="hero-title-main">
                    <span class="hero-title-main-primary">Book the</span>
                    <span class="hero-title-italic">Perfect</span>
                </h1>
                <h2 class="hero-title-main" style="margin-top: 0;">Caterer in Minutes</h2>
                
                <p class="hero-subtitle">Find trusted catering experts for weddings, corporate events, birthdays, and celebrations. Compare menus, pricing, and reviews—all in one place.</p>

                <!-- Smart Finder Card -->
                <div class="search-card-under">
                    <form id="searchForm">
                        <div class="row g-2 g-md-3">
                            <div class="col-md-6">
                                <label class="form-label-small"><i class="bi bi-calendar-event"></i> Event Type</label>
                                <input type="text" name="specialty" class="form-control form-control-custom" placeholder="Wedding, Corporate...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-small"><i class="bi bi-geo-alt-fill"></i> Location</label>
                                <input type="text" name="location" class="form-control form-control-custom" placeholder="Cebu area">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-small"><i class="bi bi-people-fill"></i> Guest Count</label>
                                <input type="number" name="pax" class="form-control form-control-custom" placeholder="Guests">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-small"><i class="bi bi-wallet2"></i> Max Budget</label>
                                <input type="number" name="budget" class="form-control form-control-custom" placeholder="₱ Amount">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-small"><i class="bi bi-calendar2-check"></i> Event Date</label>
                                <input type="date" name="event_date" class="form-control form-control-custom">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-match-orange w-100" id="findCaterersBtn">
                                    <i class="bi bi-search"></i> Find Caterers
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="col-lg-6">
                <div class="hero-img-box">
                    <img src="{{ asset('images/bg-cater.avif') }}" alt="Professional Catering Services in Cebu">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<div class="testimonials-section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase fw-bold text-muted" style="letter-spacing: 1.5px; font-size: 0.8rem;">What Our Clients Say</p>
            <h2 class="section-label">Real Stories from <span class="hero-title-italic">Happy Clients</span></h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="testimonial-quote">"CaterConnect made it so easy to find and compare caterers for our wedding. We saved time and found the perfect match!"</p>
                    <p class="testimonial-author"><i class="bi bi-check-circle-fill" style="color: var(--primary-orange); margin-right: 4px;"></i>Kristel Ann Tapdasan</p>
                    <p class="testimonial-role">Wedding, 150 guests</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="testimonial-quote">"The platform is transparent and hassle-free. We got quotes from multiple caterers in minutes and booked within 24 hours!"</p>
                    <p class="testimonial-author"><i class="bi bi-check-circle-fill" style="color: var(--primary-orange); margin-right: 4px;"></i>John Clyde Villarico</p>
                    <p class="testimonial-role">Corporate Event, 200 guests</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="testimonial-quote">"As a busy event planner, CaterConnect saves me hours. Everything I need is here!"</p>
                    <p class="testimonial-author"><i class="bi bi-check-circle-fill" style="color: var(--primary-orange); margin-right: 4px;"></i>Nice Labajo</p>
                    <p class="testimonial-role">Event Planner</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trust & Credibility Section -->
<div class="trust-section">
    <div class="container">
        <div class="text-center mb-4">
            <p class="text-uppercase fw-bold text-muted" style="letter-spacing: 1.5px; font-size: 0.8rem;">Why Choose CaterConnect</p>
            <h2 class="section-label">Trusted by Cebu's <span class="hero-title-italic">Event Experts</span></h2>
        </div>

        <div class="trust-grid">
            <div class="trust-card">
                <span class="trust-icon"><i class="bi bi-star-fill" style="color: var(--primary-orange);"></i></span>
                <div class="trust-metric">4.9/5</div>
                <div class="trust-label">Average Rating from 1,200+ Events</div>
            </div>
            <div class="trust-card">
                <span class="trust-icon"><i class="bi bi-patch-check-fill" style="color: var(--primary-orange);"></i></span>
                <div class="trust-metric">100%</div>
                <div class="trust-label">Verified Catering Experts</div>
            </div>
            <div class="trust-card">
                <span class="trust-icon"><i class="bi bi-shield-check" style="color: var(--primary-orange);"></i></span>
                <div class="trust-metric">50+</div>
                <div class="trust-label">Cuisine Types Available</div>
            </div>
            <div class="trust-card">
                <span class="trust-icon"><i class="bi bi-geo-alt-fill" style="color: var(--primary-orange);"></i></span>
                <div class="trust-metric">Cebu-Wide</div>
                <div class="trust-label">Coverage Across the Island</div>
            </div>
        </div>
    </div>
</div>

<!-- Event Types Section -->
<div class="event-types-section">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase fw-bold text-muted" style="letter-spacing: 1.5px; font-size: 0.8rem;">Catering for Every Occasion</p>
            <h2 class="section-label">Event Types We <span class="hero-title-italic">Specialize</span> In</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4 col-sm-6">
                <div class="event-type-card">
                    <span class="event-type-icon"><i class="bi bi-heart-fill"></i></span>
                    <h5 class="event-type-title">Wedding</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Premium catering for your special day with elegant menus.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="event-type-card">
                    <span class="event-type-icon"><i class="bi bi-briefcase-fill"></i></span>
                    <h5 class="event-type-title">Corporate Events</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Professional catering for meetings and conferences.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="event-type-card">
                    <span class="event-type-icon"><i class="bi bi-cake2-fill"></i></span>
                    <h5 class="event-type-title">Birthday Parties</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Fun catering options for birthday celebrations.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="event-type-card">
                    <span class="event-type-icon"><i class="bi bi-balloon-fill"></i></span>
                    <h5 class="event-type-title">Party Catering</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">All types of celebrations from intimate to large.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="event-type-card">
                    <span class="event-type-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    <h5 class="event-type-title">Graduation</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Celebrate achievements with memorable catering.</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="event-type-card">
                    <span class="event-type-icon"><i class="bi bi-gift-fill"></i></span>
                    <h5 class="event-type-title">Special Events</h5>
                    <p class="text-muted" style="font-size: 0.85rem;">Anniversaries, debuts, reunions, and more.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- How It Works Section -->
<div class="how-it-works">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase fw-bold text-muted" style="letter-spacing: 1.5px; font-size: 0.8rem;">Simple Process</p>
            <h2 class="section-label">How <span class="hero-title-italic">CaterConnect</span> Works</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="process-step">
                    <span class="step-icon"><i class="bi bi-search"></i></span>
                    <div class="step-number">1</div>
                    <div class="step-title">Search & Filter</div>
                    <div class="step-description">Tell us your event details and our platform instantly matches you with perfect caterers.</div>
                    <div class="process-connector"></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-step">
                    <span class="step-icon"><i class="bi bi-bar-chart"></i></span>
                    <div class="step-number">2</div>
                    <div class="step-title">Compare Options</div>
                    <div class="step-description">View verified profiles, menus, pricing, and customer reviews with complete transparency.</div>
                    <div class="process-connector"></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="process-step">
                    <span class="step-icon"><i class="bi bi-calendar-check"></i></span>
                    <div class="step-number">3</div>
                    <div class="step-title">Book & Celebrate</div>
                    <div class="step-description">Connect with caterers, finalize details, and enjoy your perfectly catered event.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Bar -->
<div class="stats-bar-dark">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-column">
                    <div class="stat-visual-lead"><h2>1.2K</h2></div>
                    <p class="stat-label-formal">Events Successfully Catered</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-column">
                    <div class="stat-visual-lead"><h2>150+</h2></div>
                    <p class="stat-label-formal">Verified Professional Caterers</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-column">
                    <div class="stat-visual-lead"><h2>98%</h2></div>
                    <p class="stat-label-formal">Customer Satisfaction Rate</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-column">
                    <div class="stat-visual-lead"><i class="bi bi-lightning-fill stat-icon-lead"></i></div>
                    <p class="stat-label-formal">24-Hour Response Time</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Available Caterers Section -->
<section class="container py-5 mt-4" id="featuredCaterers">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5 gap-3">
        <div>
            <h2 class="section-label mb-2">Featured <span class="hero-title-italic">Caterers</span></h2>
            <p class="text-muted small text-uppercase fw-bold" style="letter-spacing: 1.2px; margin: 0; font-size: 0.75rem;">Verified Professionals Ready to Serve</p>
        </div>
        <a href="{{ url('/caterers') }}" class="btn btn-view-all rounded-pill px-4" style="background: var(--primary-orange); color: white; text-decoration: none; font-weight: 600;">
            <i class="bi bi-arrow-right"></i> View All
        </a>
    </div>

    <div class="row g-4">
        @forelse($caterers as $caterer)
            <div class="col-md-6 col-lg-4">
                <div class="caterer-card-premium p-3">
                    <div class="card-img-container rounded-3 overflow-hidden mb-3">
                        @if($caterer->profile_picture)
                            <img src="{{ asset('storage/' . $caterer->profile_picture) }}" alt="{{ $caterer->business_name }}">
                        @else
                            <img src="{{ asset('images/logo-placeholder.png') }}" class="opacity-25 p-5" style="object-fit: contain;">
                        @endif
                        <span class="badge bg-dark position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">{{ $caterer->specialty }}</span>
                    </div>

                    <div class="card-body">
                        <h5 class="fw-900 text-uppercase mb-2" style="font-family: 'Montserrat'; letter-spacing: -0.5px; font-size: 0.95rem;">{{ $caterer->business_name }}</h5>
                        
                        <div class="mb-3">
                            <p class="text-muted small mb-2" style="font-size: 0.8rem;"><i class="bi bi-geo-alt-fill" style="color: var(--primary-orange);"></i> {{ $caterer->location }}</p>
                            @if(isset($caterer->average_rating))
                                <div style="font-size: 0.8rem;">
                                    <span style="color: var(--primary-orange);">
                                        <i class="bi bi-star-fill"></i>
                                        {{ number_format((float)$caterer->average_rating, 1) }}
                                    </span>
                                    <span class="text-muted">({{ $caterer->reviews_count ?? 0 }})</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-footer-section">
                            <div>
                                <span class="price-text">₱{{ number_format($caterer->price_per_guest, 0) }}</span>
                                <small class="text-muted d-block" style="font-size: 0.6rem; font-weight: 700; letter-spacing: 0.5px;">PER GUEST</small>
                            </div>
                            <a href="{{ url('/caterer/' . $caterer->id) }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold" style="white-space: nowrap; font-size: 0.8rem;">DETAILS</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-search fs-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3 fw-bold">No catering matches found.</p>
                    <p class="text-muted small">Try adjusting your filters or browse all available caterers.</p>
                </div>
            </div>
        @endforelse
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2 class="section-label text-white mb-3">Ready to Find Your Perfect Caterer?</h2>
            <p>Join hundreds of event organizers across Cebu who trust CaterConnect for their celebrations.</p>
            <a href="#featuredCaterers" class="btn btn-match-orange btn-lg px-4"><i class="bi bi-rocket-fill"></i> Start Your Search Now</a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const findCaterersBtn = document.getElementById('findCaterersBtn');
        const searchForm = document.getElementById('searchForm');
        
        if (findCaterersBtn && searchForm) {
            findCaterersBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Get form values
                const specialty = document.querySelector('input[name="specialty"]').value;
                const location = document.querySelector('input[name="location"]').value;
                const pax = document.querySelector('input[name="pax"]').value;
                const budget = document.querySelector('input[name="budget"]').value;
                const eventDate = document.querySelector('input[name="event_date"]').value;
                
                // Build query string
                let queryParams = new URLSearchParams();
                if (specialty) queryParams.append('specialty', specialty);
                if (location) queryParams.append('location', location);
                if (pax) queryParams.append('pax', pax);
                if (budget) queryParams.append('budget', budget);
                if (eventDate) queryParams.append('event_date', eventDate);
                
                // Redirect to homepage with filters
                const queryString = queryParams.toString();
                if (queryString) {
                    window.location.href = '/??' + queryString;
                } else {
                    // If no filters, redirect to all caterers
                    window.location.href = '/caterers';
                }
            });
        }
    });
</script>

@endsection