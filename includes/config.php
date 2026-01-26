<?php
/**
 * Selah Apartment - Configuration File
 * Production-ready configuration with security best practices
 */

// Start session with secure settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 1); // Enable in production with HTTPS
session_start();

// Error reporting - CHANGE TO 0 IN PRODUCTION
error_reporting(E_ALL);
ini_set('display_errors', 1); // SET TO 0 IN PRODUCTION
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/../logs/php-error.log');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'your_database_user');     // CHANGE THIS
define('DB_PASS', 'your_database_password'); // CHANGE THIS
define('DB_NAME', 'selah_apartment');        // CHANGE THIS IF NEEDED
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'Selah Apartment');
define('SITE_URL', 'https://www.selahapartment.com'); // CHANGE THIS
define('SITE_EMAIL', 'info@selahapartment.com');      // CHANGE THIS
define('CONTACT_PHONE', '+250 788 123 456');          // CHANGE THIS
define('WHATSAPP_NUMBER', '250788123456');            // CHANGE THIS (no + or spaces)

// Paths
define('ROOT_PATH', dirname(dirname(__FILE__)));
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads');
define('UPLOAD_URL', SITE_URL . '/uploads');

// Security
define('ADMIN_SESSION_NAME', 'selah_admin_session');
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// File Upload Settings
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Email Configuration (SMTP)
define('SMTP_ENABLED', false); // SET TO true TO USE SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');    // CHANGE THIS
define('SMTP_PASS', 'your-app-password');       // CHANGE THIS
define('SMTP_ENCRYPTION', 'tls');
define('SMTP_FROM_NAME', 'Selah Apartment');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Google Services
define('GOOGLE_MAPS_API_KEY', ''); // ADD YOUR API KEY
define('GOOGLE_ANALYTICS_ID', ''); // ADD YOUR GA ID

// Social Media
define('FACEBOOK_URL', '');
define('INSTAGRAM_URL', '');
define('TWITTER_URL', '');

// Business Information
define('BUSINESS_ADDRESS', 'Nyarugunga, Kigali, Rwanda');
define('BUSINESS_HOURS', 'Monday - Sunday: 8:00 AM - 8:00 PM');
define('CURRENCY_SYMBOL', 'RWF');
define('CURRENCY_CODE', 'RWF');

// Feature Flags
define('ENABLE_BOOKINGS', true);
define('ENABLE_CONTACT_FORM', true);
define('ENABLE_GALLERY', true);
define('ENABLE_REVIEWS', false); // Future feature

// Rate Limiting
define('CONTACT_FORM_RATE_LIMIT', 3); // Max submissions per hour
define('BOOKING_FORM_RATE_LIMIT', 5); // Max submissions per hour

// SEO Settings
define('META_DESCRIPTION', 'Selah Apartment offers modern, fully-furnished apartments in Nyarugunga, Kigali. Perfect for short and long-term stays with premium amenities.');
define('META_KEYWORDS', 'apartment, rental, Kigali, Nyarugunga, accommodation, furnished apartment, short term rental');
define('META_AUTHOR', 'Selah Apartment');

// Timezone
date_default_timezone_set('Africa/Kigali');

// Database Initialization with Fallback
try {
    // Attempt to test the connection before loading the real DB class
    $test_dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $test_conn = new PDO($test_dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 2 // Short timeout for the test
    ]);
    
    // Connection successful, use the real Database class
    require_once INCLUDES_PATH . '/db.php';
    define('USING_MOCK_DB', false);
} catch (PDOException $e) {
    // Connection failed, fallback to the Mock Database for demo purposes
    require_once INCLUDES_PATH . '/db-mock.php';
    define('USING_MOCK_DB', true);
}

require_once INCLUDES_PATH . '/functions.php';

// Initialize singleton instance
try {
    $db = Database::getInstance();
} catch (Exception $e) {
    die("Critical Error: Database system could not be initialized.");
}

// CSRF Token Generation
if (empty($_SESSION[CSRF_TOKEN_NAME])) {
    $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
}

/**
 * Get CSRF token
 */
function get_csrf_token() {
    return $_SESSION[CSRF_TOKEN_NAME] ?? '';
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return !empty($token) && hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $token);
}

/**
 * Regenerate CSRF token
 */
function regenerate_csrf_token() {
    $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
}

/**
 * Check if user is logged in as admin
 */
function is_admin_logged_in() {
    return isset($_SESSION[ADMIN_SESSION_NAME]) && 
           isset($_SESSION['admin_id']) && 
           isset($_SESSION['admin_username']);
}

/**
 * Require admin login
 */
function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
    
    // Check session timeout
    if (isset($_SESSION['last_activity']) && 
        (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_destroy();
        header('Location: /admin/login.php?timeout=1');
        exit;
    }
    
    $_SESSION['last_activity'] = time();
}

/**
 * Production mode check
 */
function is_production() {
    return !ini_get('display_errors');
}

/**
 * Generate secure random string
 */
function generate_random_string($length = 32) {
    return bin2hex(random_bytes($length / 2));
}
