# Book My Car - Simple Car Rental System Website

A sleek, modern, responsive, and functional **Car Rental System** built for college-level academic project presentations.

Designed with a high-contrast **Black & White / Monochrome** aesthetic and powered by **HTML5, CSS3, JavaScript, Core PHP, and MySQL** without external heavy frameworks or complex backend services. It runs directly on **XAMPP** and can be inspected via **phpMyAdmin**.

---

## 1. Project Overview

- **Brand Name:** Book My Car
- **Academic Level:** Diploma / Bachelor's (B.Tech / BCA / B.Sc IT / MCA)
- **Theme:** Clean Monochrome (Black `#09090b` & White `#ffffff`)
- **Architecture:** Procedural / Object-Oriented Core PHP with MySQLi Prepared Statements
- **Target URL:** `http://localhost/car_rental/`
- **Database:** `car_rental_db`

---

## 2. Features

- **Home Page (`index.php`):**
  - Navigation bar with **Book My Car** logo, quick links, and Book Now CTA.
  - Minimalist hero section with title, subtitle, CTA buttons, and featured vehicle image.
  - Dynamically fetched Featured Cars (top 4 vehicles from MySQL across categories).
  - "Why Choose Us" feature cards (Transparent Pricing, 2-Minute Booking, Diverse Fleet).
  - Responsive footer with campus address, phone, and links.

- **Cars Catalog Page (`cars.php`):**
  - Dynamic listing of all rental cars from the MySQL database.
  - Interactive category filtering (**All Cars**, **Hatchback**, **Sedan**, **SUV**, **MUV**) via JavaScript and PHP fallback.
  - Clean car cards showcasing image, brand, name, category, fuel type, transmission, seating capacity, and daily pricing.
  - Direct "View Details" and "Book Now" buttons.

- **Car Details Page (`car-details.php`):**
  - Large car showcase image.
  - Real-time database lookup via secure prepared statement (`$_GET['id']`).
  - Detailed vehicle specifications (Fuel, Transmission, Seats, Availability).
  - Comprehensive feature checklist (AC, ABS, Airbags, Bluetooth, etc.).
  - Direct "Book This Car Now" button pre-populating the booking form.

- **Booking Page (`booking.php`):**
  - Simple customer booking form (No login or registration required).
  - Pre-selected car support when arriving from Car Cards.
  - **Real-time Price Calculation (JavaScript):**
    - `Total Days = Return Date - Pickup Date`
    - `Total Price = Total Days × Car Daily Price`
    - Live fare summary updates automatically as inputs change.
  - **Date Validation:**
    - Pickup date cannot be in the past.
    - Return date must be strictly after the pickup date.
  - **Secure Backend Processing (PHP):**
    - Server-side validation of customer name, email format, phone, and dates.
    - Real-time car verification and server-side price recalculation.
    - MySQL prepared statements to prevent SQL Injection.
    - Stores reservation with default status `Pending`.
    - Generates a confirmation card with a unique Booking ID (`#CRB-XXXX`).

- **About Page (`about.php`):**
  - Academic project background, mission, and fleet quality standards.
  - Overview of services: Self-Drive, Outstation Trips, Airport Transfers, Executive VIP Travel.

- **Contact Page (`contact.php`):**
  - Contact information (Address, Phone, Email, Working Hours).
  - Inquiry contact form with client & server-side validation.
  - Stores incoming inquiries into the MySQL `contact_messages` table.

---

## 3. Technology Stack

| Layer | Technology |
|---|---|
| **Frontend** | HTML5, CSS3, Vanilla JavaScript |
| **Styling** | Custom Black & White CSS with Poppins Typography & CSS Grid / Flexbox |
| **Backend** | Core PHP (8.0+) |
| **Database** | MySQL / MariaDB |
| **Database Connector** | PHP MySQLi with Prepared Statements |
| **Local Server** | XAMPP (Apache + MySQL) |
| **Database Tool** | phpMyAdmin |

---

## 4. Vehicle Fleet (By Category)

| Category | Model | Brand | Fuel | Gearbox | Seats | Price / Day |
|---|---|---|---|---|---|---|
| **Hatchback** | Maruti Suzuki Baleno | Maruti Suzuki | Petrol | Manual | 5 | ₹ 1,600 |
| **Hatchback** | Maruti Baleno Alpha | Maruti Suzuki | Petrol | Automatic | 5 | ₹ 1,800 |
| **Sedan** | Toyota Camry Hybrid | Toyota | Petrol | Automatic | 5 | ₹ 3,500 |
| **SUV** | Honda XR-V | Honda | Petrol | Automatic | 5 | ₹ 2,400 |
| **SUV** | MG HS Trophy | MG Motors | Petrol | Automatic | 5 | ₹ 2,800 |
| **SUV** | Toyota Hilux GR-Sport | Toyota | Diesel | Automatic | 5 | ₹ 4,200 |
| **SUV** | Toyota Fortuner Legender | Toyota | Diesel | Automatic | 7 | ₹ 4,500 |
| **SUV** | Lexus NX 300 | Lexus | Hybrid | Automatic | 5 | ₹ 4,800 |
| **SUV** | Audi Q3 Quattro | Audi | Petrol | Automatic | 5 | ₹ 5,200 |
| **SUV** | Mercedes-Benz GLC AMG | Mercedes-Benz | Petrol | Automatic | 5 | ₹ 6,500 |
| **SUV** | Toyota Land Cruiser 300 | Toyota | Diesel | Automatic | 7 | ₹ 9,500 |
| **SUV** | Mercedes-Benz G-Wagon G63 | Mercedes-Benz | Petrol | Automatic | 5 | ₹ 14,000 |
| **MUV** | Toyota Alphard Executive | Toyota | Hybrid | Automatic | 7 | ₹ 8,000 |

---

## 5. Database Structure (`car_rental_db`)

The database contains 3 relational tables:

1. **`cars`**
   - `id` (Primary Key, Auto Increment)
   - `name`, `brand`, `category` (Hatchback, Sedan, SUV, MUV)
   - `price_per_day`, `fuel_type`, `transmission`, `seats`, `image`, `description`, `availability`

2. **`bookings`**
   - `id` (Primary Key, Auto Increment)
   - `customer_name`, `email`, `phone`, `car_id` (FK to cars.id)
   - `pickup_date`, `return_date`, `total_days`, `total_price`, `message`, `booking_date`, `status`

3. **`contact_messages`**
   - `id` (Primary Key, Auto Increment)
   - `name`, `email`, `subject`, `message`, `created_at`

---

## 6. How to Run Locally in XAMPP

1. Open **XAMPP Control Panel** and ensure **Apache** and **MySQL** are running.
2. In phpMyAdmin ([http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)), import `database.sql` into database `car_rental_db`.
3. Open **[http://localhost/car_rental/](http://localhost/car_rental/)** in your browser.
