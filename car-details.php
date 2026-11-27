<?php
/**
 * Car Details Page - car-details.php
 * Book My Car - Academic Project
 */

// Include database configuration
require_once __DIR__ . '/config/db.php';

// Validate and sanitize the Car ID parameter
$carId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$car = null;

if ($carId > 0) {
    // Fetch car details using prepared statements
    $stmt = mysqli_prepare($conn, "SELECT * FROM cars WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $carId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        $car = mysqli_fetch_assoc($result);
    }
}

// Page title
$pageTitle = $car ? htmlspecialchars($car['name']) . " - Details | Book My Car" : "Car Not Found - Book My Car";
$currentPage = "cars";

// Include Header
include_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 30px; padding-bottom: 60px;">
    <!-- Breadcrumb -->
    <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">
        <a href="index.php">Home</a> &nbsp;/&nbsp; <a href="cars.php">Fleet</a> &nbsp;/&nbsp; 
        <span><?= $car ? htmlspecialchars($car['name']) : 'Car Details' ?></span>
    </p>

    <?php if ($car): ?>
        <div class="car-details-grid">
            <!-- Left Column: Car Visual & Details -->
            <div class="car-visual-area">
                <div class="car-gallery">
                    <img src="assets/images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" onerror="this.src='assets/images/baleno.jpg';">
                </div>

                <div class="car-description-box" style="margin-top: 30px; background: #ffffff; padding: 30px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--card-shadow);">
                    <h3>About the <?= htmlspecialchars($car['name']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($car['description'])) ?></p>

                    <h3 style="margin-top: 25px; margin-bottom: 15px;">Key Highlights &amp; Features</h3>
                    <ul class="features-list">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Air Conditioner &amp; Climate Control</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Anti-lock Braking System (ABS)</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Dual Front &amp; Curtain Safety Airbags</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Touchscreen Bluetooth Infotainment</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Power Steering &amp; All Power Windows</span>
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            <span>Sanitized Before Every Rental</span>
                        </li>
                    </ul>

                    <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid var(--border-color); display: flex; gap: 15px;">
                        <a href="cars.php" class="btn btn-outline">&larr; Back to Fleet</a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Specs Card & Booking CTA -->
            <div class="car-booking-sidebar">
                <div class="car-details-card">
                    <div class="details-header">
                        <div class="details-title">
                            <h1><?= htmlspecialchars($car['name']) ?></h1>
                            <p><?= htmlspecialchars($car['brand']) ?> &bull; <?= htmlspecialchars($car['category']) ?></p>
                        </div>
                        <div class="details-price-badge">
                            <div class="price">₹ <?= number_format($car['price_per_day'], 0) ?></div>
                            <div class="subtext">per day</div>
                        </div>
                    </div>

                    <!-- Specifications Grid -->
                    <div class="details-specs-grid">
                        <div class="spec-tile">
                            <div class="spec-tile-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19.77 7.23l.01-.01-3.72-3.72L15 4.56l2.11 2.11c-.94.36-1.61 1.26-1.61 2.33 0 1.38 1.12 2.5 2.5 2.5.36 0 .69-.08 1-.22v5.72c0 .55-.45 1-1 1s-1-.45-1-1V14c0-1.1-.9-2-2-2h-1V5c0-1.1-.9-2-2-2H6c-1.1 0-2 .9-2 2v16h10v-7.5h1.5v5c0 1.38 1.12 2.5 2.5 2.5s2.5-1.12 2.5-2.5V9c0-.69-.28-1.32-.73-1.77zM12 10H6V5h6v5zm6 0c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z"/>
                                </svg>
                            </div>
                            <div class="spec-tile-content">
                                <span class="label">Fuel Type</span>
                                <span class="value"><?= htmlspecialchars($car['fuel_type']) ?></span>
                            </div>
                        </div>

                        <div class="spec-tile">
                            <div class="spec-tile-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M6 2v6h.01L6 8.01 10 12l-4 4 .01.01H6V22h12v-5.99h-.01L18 16l-4-4 4-3.99-.01-.01H18V2H6zm10 14.5V20H8v-3.5l4-4 4 4zm-4-5l-4-4V4h8v3.5l-4 4z"/>
                                </svg>
                            </div>
                            <div class="spec-tile-content">
                                <span class="label">Gearbox</span>
                                <span class="value"><?= htmlspecialchars($car['transmission']) ?></span>
                            </div>
                        </div>

                        <div class="spec-tile">
                            <div class="spec-tile-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M4 18v3h3v-3h10v3h3v-3c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2h-2V4c0-1.1-.9-2-2-2H8c-1.1 0-2 .9-2 2v3H4c-1.1 0-2 .9-2 2v7c0 1.1.9 2 2 2zm4-14h8v3H8V4zm-4 7h16v5H4v-5z"/>
                                </svg>
                            </div>
                            <div class="spec-tile-content">
                                <span class="label">Seating</span>
                                <span class="value"><?= htmlspecialchars($car['seats']) ?> Passengers</span>
                            </div>
                        </div>

                        <div class="spec-tile">
                            <div class="spec-tile-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                            </div>
                            <div class="spec-tile-content">
                                <span class="label">Availability</span>
                                <span class="value" style="color: #09090b; font-weight: 700;">Ready to Rent</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Book CTA -->
                    <a href="booking.php?car_id=<?= $car['id'] ?>" class="btn btn-primary btn-block" style="padding: 14px; font-size: 15px;">
                        Book This Car Now &rarr;
                    </a>

                    <div class="security-note" style="margin-top: 20px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#09090b">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                        </svg>
                        <span>Instant reservation without prepayment. Pay at vehicle pickup.</span>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="no-cars-message" style="margin-top: 40px;">
            <h2>Car Not Found</h2>
            <p>Sorry, the vehicle you are looking for does not exist or has been removed from our fleet.</p>
            <a href="cars.php" class="btn btn-primary" style="margin-top: 15px;">Return to Car Fleet</a>
        </div>
    <?php endif; ?>
</div>

<?php
// Include Footer
include_once __DIR__ . '/includes/footer.php';
?>
