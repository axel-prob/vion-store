<?php
// ============================================
// VION - Sportswear Store Configuration
// ============================================

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'vion_store');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'VION');
define('SITE_TAGLINE', 'Train Hard. Look Sharp.');
define('SITE_URL', 'https://yourdomain.com');  // No trailing slash
define('CURRENCY', 'ZMW');
define('CURRENCY_SYMBOL', 'K');
define('PHONE', '+260 97 1234567');
define('EMAIL', 'hello@vionsport.com');
define('STORE_HOURS', 'Mon-Sun: 9 AM - 9 PM');
define('INSTAGRAM', '@vionsport');
define('FACEBOOK', 'vionsport');

// Shipping Configuration
define('FREE_SHIPPING_MIN', 200000);  // In ngwee (K2,000)
define('STANDARD_SHIPPING', 15000);   // In ngwee (K150)

// Payment API Configuration
// MTN Mobile Money
define('MTN_MOMO_API_KEY', 'YOUR_MTN_API_KEY');
define('MTN_MOMO_SUBSCRIPTION_KEY', 'YOUR_SUBSCRIPTION_KEY');
define('MTN_MOMO_ENV', 'sandbox');  // Change to 'production' for live
define('MTN_MOMO_BASE_URL', 'https://sandbox.momodeveloper.mtn.com');

// Airtel Money
define('AIRTEL_MONEY_CLIENT_ID', 'YOUR_AIRTEL_CLIENT_ID');
define('AIRTEL_MONEY_SECRET', 'YOUR_AIRTEL_SECRET');
define('AIRTEL_MONEY_ENV', 'sandbox');  // Change to 'production' for live

// Stripe
define('STRIPE_PUBLIC_KEY', 'pk_test_YOUR_STRIPE_PUBLIC_KEY');
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_STRIPE_SECRET_KEY');
define('STRIPE_WEBHOOK_SECRET', 'whsec_YOUR_WEBHOOK_SECRET');

// Admin Configuration
define('ADMIN_EMAIL', 'admin@vionsport.com');

// Security Configuration
define('SESSION_LIFETIME', 3600);
define('CSRF_TOKEN_NAME', 'vion_csrf_token');

// Database Connection Function
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:40px;text-align:center;background:#fff0f0;"><h2>Database Connection Error</h2><p>Check config/database.php</p></div>');
        }
    }
    return $pdo;
}
