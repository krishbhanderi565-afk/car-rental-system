<?php
/**
 * Contact Page - contact.php
 * Book My Car - Academic Project
 */

// Include database configuration
require_once __DIR__ . '/config/db.php';

// Page variables for header
$pageTitle = "Contact Us - Book My Car";
$currentPage = "contact";

$errors = [];
$successMessage = "";

// Handle Contact Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email   = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Backend Validation
    if (empty($name)) {
        $errors[] = "Please provide your full name.";
    }
    if (empty($email)) {
        $errors[] = "Please provide your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email format.";
    }
    if (empty($subject)) {
        $errors[] = "Please provide a subject line.";
    }
    if (empty($message)) {
        $errors[] = "Please type your message or inquiry.";
    }

    // Insert into contact_messages table using prepared statement
    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);

        if (mysqli_stmt_execute($stmt)) {
            $successMessage = "Thank you, " . htmlspecialchars($name) . "! Your message has been sent successfully. Our team will contact you shortly.";
            // Clear inputs on success
            $name = $email = $subject = $message = "";
        } else {
            $errors[] = "Could not save your message: " . mysqli_error($conn);
        }
    }
}

// Include Header
include_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding-top: 40px; padding-bottom: 70px;">
    <!-- Section Header -->
    <div class="section-header" style="margin-bottom: 35px;">
        <span class="section-tag">Get in Touch</span>
        <h1 class="section-title">Contact Book My Car</h1>
        <p class="section-desc">Have questions regarding rental rates, fleet availability, or special requests? Drop us a note!</p>
    </div>

    <!-- Feedback Alerts -->
    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success">
            <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
            <div>
                <strong>Message Sent!</strong>
                <p style="margin: 4px 0 0 0;"><?= $successMessage ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <svg class="alert-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
            <div>
                <strong>Please fix the errors below:</strong>
                <ul style="margin: 6px 0 0 20px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Contact Grid -->
    <div class="contact-grid">
        <!-- Contact Information -->
        <div class="contact-info-card">
            <h2 style="font-size: 22px; margin-bottom: 8px;">Our Office</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 30px;">Feel free to visit our local rental hub or reach out directly.</p>

            <div class="contact-info-item">
                <div class="contact-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                </div>
                <div class="contact-text">
                    <h4>Location Address</h4>
                    <p>College Campus Road, Navrangpura, Ahmedabad, Gujarat - 380015</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                    </svg>
                </div>
                <div class="contact-text">
                    <h4>Helpline Numbers</h4>
                    <p>+91 98765 43210 / +91 91234 56789</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                </div>
                <div class="contact-text">
                    <h4>Email Support</h4>
                    <p>support@bookmycar.local / info@bookmycar.local</p>
                </div>
            </div>

            <div class="contact-info-item">
                <div class="contact-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                    </svg>
                </div>
                <div class="contact-text">
                    <h4>Working Hours</h4>
                    <p>Monday - Sunday: 8:00 AM - 10:00 PM (Everyday)</p>
                </div>
            </div>
        </div>

        <!-- Contact Form Card -->
        <div class="booking-form-card">
            <h2 class="form-title">Send a Message</h2>
            <p class="form-subtitle">We will respond via email within 2-4 working hours.</p>

            <form action="contact.php" method="POST" id="contactForm" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_name">Your Name <span class="required">*</span></label>
                        <input type="text" name="name" id="contact_name" class="form-control" placeholder="e.g. Anjali Patel" value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="contact_email">Email Address <span class="required">*</span></label>
                        <input type="email" name="email" id="contact_email" class="form-control" placeholder="anjali@example.com" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="contact_subject">Subject <span class="required">*</span></label>
                    <input type="text" name="subject" id="contact_subject" class="form-control" placeholder="e.g. Weekend rental inquiry for Fortuner" value="<?= isset($subject) ? htmlspecialchars($subject) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="contact_message">Your Message <span class="required">*</span></label>
                    <textarea name="message" id="contact_message" class="form-control" rows="5" placeholder="Write your questions or notes here..." required><?= isset($message) ? htmlspecialchars($message) : '' ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="padding: 12px 28px;">
                    Send Message &rarr;
                </button>
            </form>
        </div>
    </div>
</div>

<?php
// Include Footer
include_once __DIR__ . '/includes/footer.php';
?>
