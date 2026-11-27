<?php
/**
 * About Page - about.php
 * Book My Car - Academic Project
 */

// Page variables for header
$pageTitle = "About Us - Book My Car Rental";
$currentPage = "about";

// Include Header
include_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 40px; padding-bottom: 70px;">
    <!-- Hero / Intro -->
    <div class="about-hero">
        <span class="section-tag">About Us</span>
        <h1>Reliable &amp; Premium Car Rentals</h1>
        <p class="section-desc">
            <strong>Book My Car</strong> is a modern car rental web platform developed as an academic project to demonstrate full-stack database-driven website architecture using Core PHP and MySQL.
        </p>
    </div>

    <!-- About Content Grid -->
    <div class="about-grid">
        <div class="about-card">
            <h3>About the Project</h3>
            <p>
                <strong>Book My Car</strong> is an intuitive rental web platform created for a college-level academic project demonstration. It addresses real-world rental needs such as real-time fleet cataloging, dynamic vehicle filtering, duration-based price estimation, and persistent booking management without requiring complex external frameworks.
            </p>
            <p>
                The project focuses on code clarity, standard object-relational database design with MySQL, secure server-side form validation using prepared statements, and sleek monochrome responsive styling.
            </p>
        </div>

        <div class="about-card">
            <h3>Our Mission &amp; Standards</h3>
            <p>
                Our mission is to provide customers with an effortless vehicle booking experience with 100% pricing transparency. Whether it is an economical hatchback, an executive hybrid sedan, or an off-road luxury SUV, customers can find and book their ideal car in seconds.
            </p>
            <p>
                All vehicles in our catalog undergo routine multi-point maintenance, strict safety inspections, and complete sanitization before handover.
            </p>
        </div>
    </div>

    <!-- Services Section -->
    <div class="section-header" style="margin-top: 40px; margin-bottom: 30px;">
        <span class="section-tag">What We Offer</span>
        <h2 class="section-title">Our Rental Services</h2>
        <p class="section-desc">Flexible mobility solutions tailored to every travel plan.</p>
    </div>

    <div class="services-grid">
        <div class="service-card">
            <h4>Self-Drive Rentals</h4>
            <p>Enjoy complete privacy and freedom. Drive well-maintained hatchbacks, sedans, and luxury SUVs with flexible daily packages.</p>
        </div>

        <div class="service-card">
            <h4>Outstation Weekend Trips</h4>
            <p>Planning an outstation journey? Rent powerful diesel SUVs or 7-seater vehicles with unlimited kilometer options.</p>
        </div>

        <div class="service-card">
            <h4>Airport Pick &amp; Drop</h4>
            <p>Punctual airport transfer solutions with convenient delivery right to terminal parking lots for hassle-free travel.</p>
        </div>

        <div class="service-card">
            <h4>Executive VIP Travel</h4>
            <p>First-class luxury sedans and premium MPVs suited for visiting business clients, corporate delegates, and VIP events.</p>
        </div>
    </div>

    <!-- Why Choose Us Cards -->
    <div class="section-header" style="margin-top: 60px; margin-bottom: 30px;">
        <span class="section-tag">Core Advantages</span>
        <h2 class="section-title">Why Choose Book My Car?</h2>
    </div>

    <div class="features-grid">
        <div class="feature-box">
            <div class="feature-icon-wrapper">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                </svg>
            </div>
            <h3>100% Inspected Fleet</h3>
            <p>Every car is checked for tyre condition, engine fluids, AC cooling, and brake efficiency before pickup.</p>
        </div>

        <div class="feature-box">
            <div class="feature-icon-wrapper">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                </svg>
            </div>
            <h3>Transparent Pricing</h3>
            <p>What you see is what you pay. No hidden service charges, unexpected fees, or booking cancellation penalties.</p>
        </div>

        <div class="feature-box">
            <div class="feature-icon-wrapper">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                </svg>
            </div>
            <h3>24/7 Roadside Assistance</h3>
            <p>Travel with complete peace of mind. Our support team and roadside assistance partners are on call 24 hours a day.</p>
        </div>
    </div>
</div>

<?php
// Include Footer
include_once __DIR__ . '/includes/footer.php';
?>
