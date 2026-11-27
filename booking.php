<?php
/**
 * Booking Page - booking.php
 * Book My Car - Academic Project
 */

// Include database configuration
require_once __DIR__ . '/config/db.php';

// Page variables for header
$pageTitle = "Book Your Car - Book My Car";
$currentPage = "booking";

// Check if a car ID was passed via URL query parameter (e.g. from Cars or Details page)
$preselectedCarId = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;

// Variables for form handling and feedback
$errors = [];
$bookingSuccess = false;
$bookingData = [];

// Handle Form Submission via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
    $email         = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone         = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $car_id        = isset($_POST['car_id']) ? intval($_POST['car_id']) : 0;
    $pickup_date   = isset($_POST['pickup_date']) ? trim($_POST['pickup_date']) : '';
    $return_date   = isset($_POST['return_date']) ? trim($_POST['return_date']) : '';
    $message       = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Backend Validation
    if (empty($customer_name)) {
        $errors[] = "Customer name is required.";
    } elseif (strlen($customer_name) < 2) {
        $errors[] = "Customer name must be at least 2 characters.";
    }

    if (empty($email)) {
        $errors[] = "Email address is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } else {
        // Remove non-digit characters to check length
        $digitsOnly = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($digitsOnly) < 10) {
            $errors[] = "Please enter a valid 10-digit phone number.";
        }
    }

    if ($car_id <= 0) {
        $errors[] = "Please select a valid car to rent.";
    }

    if (empty($pickup_date) || empty($return_date)) {
        $errors[] = "Both pickup date and return date are required.";
    } else {
        $pickupTime = strtotime($pickup_date);
        $returnTime = strtotime($return_date);

        if (!$pickupTime || !$returnTime) {
            $errors[] = "Invalid date format submitted.";
        } elseif ($returnTime <= $pickupTime) {
            $errors[] = "Return date must be strictly after the pickup date.";
        }
    }

    // Verify car exists in the database and calculate actual price server-side
    $selectedCar = null;
    if (empty($errors)) {
        $carStmt = mysqli_prepare($conn, "SELECT id, name, brand, category, price_per_day, image FROM cars WHERE id = ? AND availability = 1 LIMIT 1");
        mysqli_stmt_bind_param($carStmt, "i", $car_id);
        mysqli_stmt_execute($carStmt);
        $carResult = mysqli_stmt_get_result($carStmt);

        if ($carResult && mysqli_num_rows($carResult) > 0) {
            $selectedCar = mysqli_fetch_assoc($carResult);
        } else {
            $errors[] = "The selected car is currently not available for booking.";
        }
    }

    // Insert booking into MySQL database if there are no errors
    if (empty($errors) && $selectedCar) {
        // Calculate rental days and total price
        $diffSeconds = strtotime($return_date) - strtotime($pickup_date);
        $total_days = (int)ceil($diffSeconds / (60 * 60 * 24));
        if ($total_days < 1) {
            $total_days = 1;
        }

        $price_per_day = floatval($selectedCar['price_per_day']);
        $total_price = $total_days * $price_per_day;
        $status = 'Pending';

        // Prepared statement for database insertion
        $insertQuery = "INSERT INTO bookings (customer_name, email, phone, car_id, pickup_date, return_date, total_days, total_price, message, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $insertStmt = mysqli_prepare($conn, $insertQuery);

        mysqli_stmt_bind_param(
            $insertStmt, 
            "sssisssdss", 
            $customer_name, 
            $email, 
            $phone, 
            $car_id, 
            $pickup_date, 
            $return_date, 
            $total_days, 
            $total_price, 
            $message, 
            $status
        );

        if (mysqli_stmt_execute($insertStmt)) {
            $newBookingId = mysqli_insert_id($conn);
            $bookingSuccess = true;
            $bookingData = [
                'id' => $newBookingId,
                'customer_name' => $customer_name,
                'email' => $email,
                'phone' => $phone,
                'car_name' => $selectedCar['name'],
                'pickup_date' => $pickup_date,
                'return_date' => $return_date,
                'total_days' => $total_days,
                'total_price' => $total_price,
                'status' => $status
            ];
        } else {
            $errors[] = "Failed to submit booking: " . mysqli_error($conn);
        }
    }
}

// Fetch all active cars for the dropdown list
$carsListQuery = "SELECT id, name, brand, category, price_per_day, image FROM cars WHERE availability = 1 ORDER BY FIELD(category, 'SUV', 'Sedan', 'Hatchback', 'MUV'), name ASC";
$carsListResult = mysqli_query($conn, $carsListQuery);

// Include Header
include_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 30px; padding-bottom: 70px;">
    <!-- Section Title -->
    <div class="section-header" style="margin-bottom: 30px;">
        <span class="section-tag">Quick Reservation</span>
        <h1 class="section-title">Rent Your Car in Minutes</h1>
        <p class="section-desc">Fill out the simple form below. No advance deposit required; pay upon vehicle pickup.</p>
    </div>

    <!-- Booking Confirmation Banner if Form Submitted Successfully -->
    <?php if ($bookingSuccess): ?>
        <div class="booking-success-box">
            <div class="success-check-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <h2>Booking Request Received Successfully!</h2>
            <p>Thank you, <strong><?= htmlspecialchars($bookingData['customer_name']) ?></strong>. Your reservation has been recorded.</p>
            <div class="booking-id-badge">
                Booking ID: #CRB-<?= str_pad($bookingData['id'], 4, '0', STR_PAD_LEFT) ?>
            </div>

            <div class="booking-success-details">
                <div>
                    <span>Selected Vehicle:</span>
                    <strong><?= htmlspecialchars($bookingData['car_name']) ?></strong>
                </div>
                <div>
                    <span>Customer Email:</span>
                    <strong><?= htmlspecialchars($bookingData['email']) ?></strong>
                </div>
                <div>
                    <span>Contact Phone:</span>
                    <strong><?= htmlspecialchars($bookingData['phone']) ?></strong>
                </div>
                <div>
                    <span>Pickup Date:</span>
                    <strong><?= date('d M Y', strtotime($bookingData['pickup_date'])) ?></strong>
                </div>
                <div>
                    <span>Return Date:</span>
                    <strong><?= date('d M Y', strtotime($bookingData['return_date'])) ?></strong>
                </div>
                <div>
                    <span>Duration:</span>
                    <strong><?= $bookingData['total_days'] ?> <?= ($bookingData['total_days'] == 1) ? 'Day' : 'Days' ?></strong>
                </div>
                <div>
                    <span>Total Estimated Cost:</span>
                    <strong style="color: #09090b; font-size: 16px;">₹ <?= number_format($bookingData['total_price'], 2) ?></strong>
                </div>
                <div>
                    <span>Booking Status:</span>
                    <strong style="color: #52525b;"><?= htmlspecialchars($bookingData['status']) ?></strong>
                </div>
            </div>

            <div style="display: flex; justify-content: center; gap: 15px;">
                <a href="booking.php" class="btn btn-outline">Make Another Booking</a>
                <a href="cars.php" class="btn btn-primary">Browse More Cars</a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Error Messages Alert -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
            <div>
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 6px 0 0 20px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Two-column Layout: Booking Form & Real-time Live Summary -->
    <div class="booking-grid">
        <!-- Left: Booking Form -->
        <div class="booking-form-card">
            <h2 class="form-title">Customer &amp; Trip Details</h2>
            <p class="form-subtitle">Enter your details and select your rental duration.</p>

            <form action="booking.php" method="POST" id="bookingForm" novalidate>
                <!-- Customer Name -->
                <div class="form-group">
                    <label for="customer_name">Full Name <span class="required">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="e.g. Rahul Sharma" value="<?= isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : '' ?>" required>
                </div>

                <!-- Email & Phone -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="name@example.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" name="phone" id="phone" class="form-control" placeholder="10-digit mobile number" value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>" required>
                    </div>
                </div>

                <!-- Select Car -->
                <div class="form-group">
                    <label for="car_id">Select Car <span class="required">*</span></label>
                    <select name="car_id" id="car_id" class="form-control" required>
                        <option value="" data-price="0" data-name="None selected" data-category="-" data-image="baleno.jpg">-- Choose a vehicle from our fleet --</option>
                        <?php 
                        if ($carsListResult && mysqli_num_rows($carsListResult) > 0): 
                            while ($c = mysqli_fetch_assoc($carsListResult)): 
                                $isSelected = false;
                                if (isset($_POST['car_id']) && $_POST['car_id'] == $c['id']) {
                                    $isSelected = true;
                                } elseif (!isset($_POST['car_id']) && $preselectedCarId == $c['id']) {
                                    $isSelected = true;
                                }
                        ?>
                            <option value="<?= $c['id'] ?>" 
                                    data-price="<?= $c['price_per_day'] ?>" 
                                    data-name="<?= htmlspecialchars($c['name']) ?>" 
                                    data-category="<?= htmlspecialchars($c['category']) ?>" 
                                    data-image="<?= htmlspecialchars($c['image']) ?>"
                                    <?= $isSelected ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?> (<?= htmlspecialchars($c['category']) ?>) - ₹ <?= number_format($c['price_per_day'], 0) ?>/day
                            </option>
                        <?php 
                            endwhile; 
                        endif; 
                        ?>
                    </select>
                </div>

                <!-- Pickup & Return Dates -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="pickup_date">Pickup Date <span class="required">*</span></label>
                        <input type="date" name="pickup_date" id="pickup_date" class="form-control" value="<?= isset($_POST['pickup_date']) ? htmlspecialchars($_POST['pickup_date']) : '' ?>" required>
                        <span class="form-helper">Pick up available from 9:00 AM</span>
                    </div>
                    <div class="form-group">
                        <label for="return_date">Return Date <span class="required">*</span></label>
                        <input type="date" name="return_date" id="return_date" class="form-control" value="<?= isset($_POST['return_date']) ? htmlspecialchars($_POST['return_date']) : '' ?>" required>
                        <span class="form-helper">Must be after pickup date</span>
                    </div>
                </div>

                <!-- Additional Message -->
                <div class="form-group">
                    <label for="message">Special Requests or Message (Optional)</label>
                    <textarea name="message" id="message" class="form-control" placeholder="Any additional requirements (e.g. child seat, airport delivery time, etc.)"><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block" style="padding: 14px; font-size: 15px;">
                    Confirm &amp; Book Vehicle Now
                </button>
            </form>
        </div>

        <!-- Right: Real-time Live Fare Summary -->
        <div class="booking-summary-card">
            <h3 class="summary-title">Booking Summary</h3>

            <div class="summary-car-preview">
                <img src="assets/images/baleno.jpg" alt="Selected Car Preview" id="summaryCarImg" class="summary-car-img" onerror="this.src='assets/images/baleno.jpg';">
                <div class="summary-car-info">
                    <h4 id="summaryCarName">Select a Car</h4>
                    <p id="summaryCarCategory">Category: -</p>
                </div>
            </div>

            <ul class="summary-list">
                <li class="summary-item">
                    <span>Daily Rate:</span>
                    <span id="summaryDailyPrice">₹ 0 / day</span>
                </li>
                <li class="summary-item">
                    <span>Rental Duration:</span>
                    <span id="summaryDays">0 Days</span>
                </li>
                <li class="summary-item">
                    <span>Taxes &amp; Insurance:</span>
                    <span>Included</span>
                </li>
                <li class="summary-item">
                    <span>Cancellation Fee:</span>
                    <span style="font-weight: 700; color: #09090b;">₹ 0 (Free)</span>
                </li>
            </ul>

            <div class="summary-total">
                <span>Estimated Total:</span>
                <span class="total-price-val" id="summaryTotalPrice">₹ 0.00</span>
            </div>

            <div class="security-note">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#09090b">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/>
                </svg>
                <span>Zero advance deposit needed. Free cancellation up to 6 hours before pickup.</span>
            </div>
        </div>
    </div>
</div>

<?php
// Include Footer
include_once __DIR__ . '/includes/footer.php';
?>
