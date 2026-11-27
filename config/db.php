<?php
/**
 * Database Configuration File
 * Book My Car - College Academic Project
 * 
 * Default XAMPP MySQL Settings:
 * Host: localhost
 * Username: root
 * Password: (empty)
 * Database: car_rental_db
 */

// Database connection constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'car_rental_db');

// Establish connection to MySQL database using MySQLi
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Fallback to 127.0.0.1 if localhost resolution has Windows delay
if (!$conn) {
    $conn = @mysqli_connect('127.0.0.1', DB_USER, DB_PASS, DB_NAME);
}

// Check database connection
if (!$conn) {
    die("<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 25px; border: 1px solid #f87171; background: #fef2f2; border-radius: 8px; color: #991b1b;'>
            <h2 style='margin-top:0;'>Database Connection Failed</h2>
            <p><strong>Could not connect to database 'car_rental_db'.</strong></p>
            <p>Please check the following steps:</p>
            <ol>
                <li>Make sure the <strong>MySQL</strong> service is started in the <strong>XAMPP Control Panel</strong>.</li>
                <li>Import <code>database.sql</code> into <a href='http://localhost/phpmyadmin/' target='_blank'>phpMyAdmin</a> under the database name <code>car_rental_db</code>.</li>
            </ol>
            <p><em>Error: " . htmlspecialchars(mysqli_connect_error()) . "</em></p>
         </div>");
}

// Set character set to utf8mb4 for universal character support
mysqli_set_charset($conn, "utf8mb4");
?>
