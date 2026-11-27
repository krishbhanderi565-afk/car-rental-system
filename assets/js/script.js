/**
 * Car Rental System - Client-side Script
 * Academic College Project
 * Handles:
 * 1. Mobile navigation toggle
 * 2. Car category filtering
 * 3. Booking duration and price calculation
 * 4. Date validation (min dates, return date > pickup date)
 * 5. Client-side form validation
 */

document.addEventListener('DOMContentLoaded', function () {
    // ----------------------------------------------------
    // 1. Mobile Navigation Toggle
    // ----------------------------------------------------
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            navMenu.classList.toggle('show');
            const isExpanded = navMenu.classList.contains('show');
            navToggle.setAttribute('aria-expanded', isExpanded);
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (event) {
            if (!navToggle.contains(event.target) && !navMenu.contains(event.target)) {
                navMenu.classList.remove('show');
            }
        });
    }

    // ----------------------------------------------------
    // 2. Car Category Filtering (cars.php)
    // ----------------------------------------------------
    const filterButtons = document.querySelectorAll('.filter-btn');
    const carCards = document.querySelectorAll('.car-item-card');
    const noCarsMessage = document.getElementById('noCarsFilterMsg');

    if (filterButtons.length > 0 && carCards.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                const selectedCategory = this.getAttribute('data-category').toLowerCase();
                let visibleCount = 0;

                carCards.forEach(card => {
                    const cardCategory = (card.getAttribute('data-category') || '').toLowerCase();

                    if (selectedCategory === 'all' || cardCategory === selectedCategory) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Display empty message if no cars match filter
                if (noCarsMessage) {
                    noCarsMessage.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });
        });
    }

    // ----------------------------------------------------
    // 3. Booking Price & Duration Calculation (booking.php)
    // ----------------------------------------------------
    const carSelect = document.getElementById('car_id');
    const pickupDateInput = document.getElementById('pickup_date');
    const returnDateInput = document.getElementById('return_date');

    const summaryCarName = document.getElementById('summaryCarName');
    const summaryCarCategory = document.getElementById('summaryCarCategory');
    const summaryDailyPrice = document.getElementById('summaryDailyPrice');
    const summaryDays = document.getElementById('summaryDays');
    const summaryTotalPrice = document.getElementById('summaryTotalPrice');
    const summaryCarImg = document.getElementById('summaryCarImg');

    if (carSelect && pickupDateInput && returnDateInput) {
        // Set minimum pickup date to today
        const today = new Date().toISOString().split('T')[0];
        pickupDateInput.setAttribute('min', today);

        // When pickup date changes, update return date minimum (at least 1 day after pickup)
        pickupDateInput.addEventListener('change', function () {
            if (this.value) {
                const pickupDate = new Date(this.value);
                const nextDay = new Date(pickupDate);
                nextDay.setDate(pickupDate.getDate() + 1);
                const minReturn = nextDay.toISOString().split('T')[0];
                returnDateInput.setAttribute('min', minReturn);

                // If current return date is earlier or same as pickup date, reset it
                if (returnDateInput.value && returnDateInput.value <= this.value) {
                    returnDateInput.value = minReturn;
                }
            }
            calculateBooking();
        });

        // When return date changes, recalculate
        returnDateInput.addEventListener('change', calculateBooking);

        // When car selection changes, recalculate
        carSelect.addEventListener('change', calculateBooking);

        // Run calculation once on page load (in case car was pre-selected via query string)
        calculateBooking();
    }

    function calculateBooking() {
        if (!carSelect || !pickupDateInput || !returnDateInput) return;

        const selectedOption = carSelect.options[carSelect.selectedIndex];
        const dailyPrice = parseFloat(selectedOption?.getAttribute('data-price')) || 0;
        const carName = selectedOption?.getAttribute('data-name') || 'No car selected';
        const carCategory = selectedOption?.getAttribute('data-category') || '-';
        const carImg = selectedOption?.getAttribute('data-image') || 'swift.jpg';

        // Update Car Info in Summary
        if (summaryCarName) summaryCarName.textContent = carName;
        if (summaryCarCategory) summaryCarCategory.textContent = carCategory;
        if (summaryDailyPrice) summaryDailyPrice.textContent = '₹ ' + dailyPrice.toLocaleString('en-IN') + ' / day';
        if (summaryCarImg) summaryCarImg.src = 'assets/images/' + carImg;

        const pickupVal = pickupDateInput.value;
        const returnVal = returnDateInput.value;

        if (pickupVal && returnVal && dailyPrice > 0) {
            const startDate = new Date(pickupVal);
            const endDate = new Date(returnVal);

            // Calculate difference in milliseconds
            const diffTime = endDate.getTime() - startDate.getTime();
            // Convert to total days
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (diffDays > 0) {
                const totalPrice = diffDays * dailyPrice;

                if (summaryDays) summaryDays.textContent = diffDays + (diffDays === 1 ? ' Day' : ' Days');
                if (summaryTotalPrice) summaryTotalPrice.textContent = '₹ ' + totalPrice.toLocaleString('en-IN', { minimumFractionDigits: 2 });
            } else {
                if (summaryDays) summaryDays.textContent = 'Invalid dates';
                if (summaryTotalPrice) summaryTotalPrice.textContent = '₹ 0.00';
            }
        } else {
            if (summaryDays) summaryDays.textContent = '0 Days';
            if (summaryTotalPrice) summaryTotalPrice.textContent = '₹ 0.00';
        }
    }

    // ----------------------------------------------------
    // 4. Form Validation Helper
    // ----------------------------------------------------
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            const customerName = document.getElementById('customer_name')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const phone = document.getElementById('phone')?.value.trim();
            const carId = document.getElementById('car_id')?.value;
            const pickup = document.getElementById('pickup_date')?.value;
            const retDate = document.getElementById('return_date')?.value;

            if (!customerName || !email || !phone || !carId || !pickup || !retDate) {
                alert('Please fill in all required fields marked with *');
                e.preventDefault();
                return false;
            }

            // Date validation check
            if (new Date(retDate) <= new Date(pickup)) {
                alert('Return date must be strictly after the pickup date.');
                e.preventDefault();
                return false;
            }

            // Phone format check (must be at least 10 digits)
            const cleanPhone = phone.replace(/[^0-9]/g, '');
            if (cleanPhone.length < 10) {
                alert('Please enter a valid 10-digit phone number.');
                e.preventDefault();
                return false;
            }
        });
    }

    // Contact Form Validation
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            const name = document.getElementById('contact_name')?.value.trim();
            const email = document.getElementById('contact_email')?.value.trim();
            const subject = document.getElementById('contact_subject')?.value.trim();
            const message = document.getElementById('contact_message')?.value.trim();

            if (!name || !email || !subject || !message) {
                alert('Please fill out all fields in the contact form.');
                e.preventDefault();
                return false;
            }
        });
    }
});
