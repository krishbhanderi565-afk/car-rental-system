<?php
/**
 * Cars Listing Page - cars.php
 * Book My Car - Academic Project
 */

// Include database configuration
require_once __DIR__ . '/config/db.php';

// Page variables for header
$pageTitle = "Explore Our Fleet - Book My Car";
$currentPage = "cars";

// Optional PHP filter via GET parameter
$categoryFilter = isset($_GET['category']) ? trim($_GET['category']) : 'all';

// Query all available cars from database
if ($categoryFilter !== 'all' && !empty($categoryFilter)) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM cars WHERE availability = 1 AND LOWER(category) = LOWER(?) ORDER BY id ASC");
    mysqli_stmt_bind_param($stmt, "s", $categoryFilter);
    mysqli_stmt_execute($stmt);
    $carsResult = mysqli_stmt_get_result($stmt);
} else {
    $query = "SELECT * FROM cars WHERE availability = 1 ORDER BY FIELD(category, 'SUV', 'Sedan', 'Hatchback', 'MUV'), id ASC";
    $carsResult = mysqli_query($conn, $query);
}

// Fetch all distinct categories for dynamic filter pills
$catQuery = "SELECT DISTINCT category FROM cars WHERE availability = 1 ORDER BY category ASC";
$catResult = mysqli_query($conn, $catQuery);
$categories = [];
if ($catResult) {
    while ($row = mysqli_fetch_assoc($catResult)) {
        $categories[] = $row['category'];
    }
}

// Include Header
include_once __DIR__ . '/includes/header.php';
?>

<!-- Cars Catalog Header -->
<section class="section section-light" style="padding: 45px 0 25px 0;">
    <div class="container">
        <div class="section-header" style="margin-bottom: 25px;">
            <span class="section-tag">Rental Fleet</span>
            <h1 class="section-title">Explore All Available Cars</h1>
            <p class="section-desc">Choose from our fleet of clean, certified, and fully insured vehicles ready for self-drive.</p>
        </div>

        <!-- Category Filter Pills (Interactive JS & PHP fallback) -->
        <div class="filter-bar">
            <button class="filter-btn <?= ($categoryFilter === 'all') ? 'active' : '' ?>" data-category="all">
                All Cars
            </button>
            <?php foreach ($categories as $cat): ?>
                <button class="filter-btn <?= (strtolower($categoryFilter) === strtolower($cat)) ? 'active' : '' ?>" data-category="<?= htmlspecialchars($cat) ?>">
                    <?= htmlspecialchars($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Cars Grid Section -->
<section class="section" style="padding-top: 35px;">
    <div class="container">
        <div class="cars-grid" id="carsGrid">
            <?php 
            if ($carsResult && mysqli_num_rows($carsResult) > 0): 
                while ($car = mysqli_fetch_assoc($carsResult)): 
            ?>
                <!-- Individual Car Card -->
                <div class="car-card car-item-card" data-category="<?= htmlspecialchars($car['category']) ?>">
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
                                <span>Seats</span>
                                <span class="spec-val"><?= htmlspecialchars($car['seats']) ?> Seater</span>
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
                <!-- Empty state if database returned no cars -->
                <div class="no-cars-message">
                    <h3>No Cars Available</h3>
                    <p>There are currently no rental cars listed in this category. Please try selecting a different category.</p>
                    <a href="cars.php" class="btn btn-primary btn-sm" style="margin-top: 15px;">View All Cars</a>
                </div>
            <?php endif; ?>

            <!-- Client-side filter dynamic empty state message -->
            <div class="no-cars-message" id="noCarsFilterMsg" style="display: none;">
                <h3>No Matching Cars Found</h3>
                <p>No vehicles found matching the selected filter category.</p>
                <button class="btn btn-outline btn-sm" onclick="document.querySelector('.filter-btn[data-category=\'all\']').click();" style="margin-top: 15px;">Reset Filter</button>
            </div>
        </div>
    </div>
</section>

<?php
// Include Footer
include_once __DIR__ . '/includes/footer.php';
?>
