<?php
/**
 * Home Page - index.php
 * Book My Car - Academic Project
 */

// Include database configuration
require_once __DIR__ . '/config/db.php';

// Page variables for header
$pageTitle = "Book My Car - Find Your Perfect Ride | Premium Car Rental";
$currentPage = "home";

// Fetch 4 featured cars dynamically from MySQL database across different categories
$featuredCarsQuery = "SELECT * FROM cars WHERE availability = 1 ORDER BY FIELD(category, 'SUV', 'Sedan', 'Hatchback', 'MUV'), id ASC LIMIT 4";
$featuredCarsResult = mysqli_query($conn, $featuredCarsQuery);

// Include Header
include_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <h1>Find Your <span>Perfect Ride</span> Today</h1>
                <p class="hero-subtitle">
                    Affordable, reliable, and comfortable self-drive car rentals with <strong>Book My Car</strong>. From fuel-efficient city hatchbacks to commanding 4x4 luxury SUVs.
                </p>
                <div class="hero-buttons">
                    <a href="cars.php" class="btn btn-primary">Explore Fleet</a>
                    <a href="booking.php" class="btn btn-outline">Book Now</a>
                </div>
                <div class="hero-badges">
                    <div class="badge-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        <span>Verified Vehicles</span>
                    </div>
                    <div class="badge-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z"/>
                        </svg>
                        <span>No Hidden Fees</span>
                    </div>
                    <div class="badge-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                        </svg>
                        <span>24/7 Roadside Support</span>
                    </div>
                </div>
            </div>
            <div class="hero-image-wrapper">
                <img src="assets/images/hero-illustration.jpg" alt="Book My Car - Find Your Perfect Ride" class="hero-image" onerror="this.src='assets/images/hero-car.png';">
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars Section -->
<section class="section section-light">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Featured Fleet</span>
            <h2 class="section-title">Popular Cars Available</h2>
            <p class="section-desc">Choose from our top-rated, sanitized, and customer-preferred rental vehicles.</p>
        </div>

        <div class="cars-grid">
            <?php 
            if ($featuredCarsResult && mysqli_num_rows($featuredCarsResult) > 0): 
                while ($car = mysqli_fetch_assoc($featuredCarsResult)): 
            ?>
                <!-- Car Card -->
                <div class="car-card">
                    <div class="car-image-container">
                        <span class="car-category-badge"><?= htmlspecialchars($car['category']) ?></span>
                        <img src="assets/images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" onerror="this.src='assets/images/baleno.jpg';">
                    </div>
                    <div class="car-body">
                        <div class="car-header">
                            <h3 class="car-title"><?= htmlspecialchars($car['name']) ?></h3>
                        </div>
                        <div class="car-brand"><?= htmlspecialchars($car['brand']) ?></div>

                        <div class="car-specs">
                            <div class="spec-item">
                                <span>Fuel</span>
                                <span class="spec-val"><?= htmlspecialchars($car['fuel_type']) ?></span>
                            </div>
                            <div class="spec-item">
                                <span>Gearbox</span>
                                <span class="spec-val"><?= htmlspecialchars($car['transmission']) ?></span>
                            </div>
                            <div class="spec-item">
                                <span>Capacity</span>
                                <span class="spec-val"><?= htmlspecialchars($car['seats']) ?> Seats</span>
                            </div>
                        </div>

                        <div class="car-footer">
                            <div class="car-price">
                                <span class="price-amount">₹ <?= number_format($car['price_per_day'], 0) ?></span>
                                <span class="price-period">per day</span>
                            </div>
                            <div class="car-actions">
                                <a href="car-details.php?id=<?= $car['id'] ?>" class="btn btn-outline btn-sm">View Details</a>
                                <a href="booking.php?car_id=<?= $car['id'] ?>" class="btn btn-primary btn-sm">Book Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php 
                endwhile; 
            else: 
            ?>
                <div class="no-cars-message">
                    <h3>No Featured Cars Available</h3>
                    <p>Please check back soon or browse our full vehicle fleet.</p>
                </div>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 45px;">
            <a href="cars.php" class="btn btn-primary">Browse All Cars (13) &rarr;</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Why Book My Car</span>
            <h2 class="section-title">The Better Way to Rent</h2>
            <p class="section-desc">We prioritize your comfort, transparent pricing, and instant vehicle reservations.</p>
        </div>

        <div class="features-grid">
            <!-- Box 1 -->
            <div class="feature-box">
                <div class="feature-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/>
                    </svg>
                </div>
                <h3>Affordable &amp; Transparent</h3>
                <p>Upfront daily rates with zero hidden charges. Best value for students, families, and business travelers.</p>
            </div>

            <!-- Box 2 -->
            <div class="feature-box">
                <div class="feature-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                    </svg>
                </div>
                <h3>Easy 2-Minute Booking</h3>
                <p>Reserve your car in seconds without mandatory registration or prepayment. Simply choose your dates and book.</p>
            </div>

            <!-- Box 3 -->
            <div class="feature-box">
                <div class="feature-icon-wrapper">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z"/>
                        <circle cx="7.5" cy="14.5" r="1.5"/>
                        <circle cx="16.5" cy="14.5" r="1.5"/>
                    </svg>
                </div>
                <h3>Diverse Premium Fleet</h3>
                <p>From fuel-saving hatchbacks and luxury hybrid sedans to off-road 4x4 SUVs and 7-seater executive VIP vans.</p>
            </div>
        </div>
    </div>
</section>

<?php
// Include Footer
include_once __DIR__ . '/includes/footer.php';
?>
