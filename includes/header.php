<?php
/**
 * Shared Header Template
 * Book My Car
 */
if (!isset($pageTitle)) {
    $pageTitle = "Book My Car - Find Your Perfect Ride";
}
if (!isset($currentPage)) {
    $currentPage = "home";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Favicon (Inline Black Car SVG Icon) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23000000'><path d='M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z'/><circle cx='7.5' cy='14.5' r='1.5'/><circle cx='16.5' cy='14.5' r='1.5'/></svg>">
</head>
<body>

    <!-- Header & Navigation -->
    <header class="navbar">
        <div class="container nav-container">
            <!-- Brand Logo: Book My Car -->
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z"/>
                        <circle cx="7.5" cy="14.5" r="1.5"/>
                        <circle cx="16.5" cy="14.5" r="1.5"/>
                    </svg>
                </div>
                <span>BOOK</span> MY CAR
            </a>

            <!-- Mobile Hamburger Toggle -->
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                &#9776;
            </button>

            <!-- Navigation Links -->
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" class="nav-link <?= ($currentPage == 'home') ? 'active' : '' ?>">Home</a></li>
                <li><a href="cars.php" class="nav-link <?= ($currentPage == 'cars') ? 'active' : '' ?>">Cars</a></li>
                <li><a href="about.php" class="nav-link <?= ($currentPage == 'about') ? 'active' : '' ?>">About</a></li>
                <li><a href="contact.php" class="nav-link <?= ($currentPage == 'contact') ? 'active' : '' ?>">Contact</a></li>
            </ul>

            <!-- Header Action Button -->
            <div class="nav-actions">
                <a href="booking.php" class="btn btn-primary btn-sm">Book Now</a>
            </div>
        </div>
    </header>

    <!-- Main Content Area Starts -->
    <main>
