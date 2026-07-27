
<?php
/**
 * Master Configuration File
 * Website E-Commerce Tanaman Hias Premium
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'plant_store_db');

// Base URL (Configure this based on your XAMPP setup)
define('BASEURL', 'http://localhost/plant-store');

// PHPMailer Configuration (Mock/Real credentials)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your_email@gmail.com');
define('SMTP_PASS', 'your_app_password');
define('SMTP_FROM', 'noreply@florapremium.com');
define('SMTP_FROM_NAME', 'FloraPremium Store');

// Default App Settings
define('DEFAULT_ADMIN_RECIPIENT', 'Siti Nurbayanti');
define('DEFAULT_ADMIN_BCA', '8920194812');
define('DEFAULT_ADMIN_EWALLET', '081298765432');

// Security Key (for CSRF Protection and encrypting sensitive sessions)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
define('CSRF_TOKEN', $_SESSION['csrf_token']);
