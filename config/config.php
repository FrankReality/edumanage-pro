<?php
// ============================================================
// config/config.php
// Central configuration file — adjust DB credentials here
// ============================================================

// ── Environment ─────────────────────────────────────────────
define('APP_ENV',  'development');   // 'development' | 'production'
define('APP_NAME', 'EduManage Pro');
define('APP_VERSION', '1.0.0');

// ── Base URL (no trailing slash) ─────────────────────────────
// Project is at: C:\xampp\htdocs\public\school\
// URL:           http://localhost/public/school
define('BASE_URL', 'http://localhost/school/public');

// ── Absolute root path ───────────────────────────────────────
define('ROOT_PATH',   dirname(__DIR__));          // C:\xampp\htdocs\public\school
define('APP_PATH',    ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('VIEW_PATH',   APP_PATH  . '/views');
define('STORAGE_PATH',ROOT_PATH . '/storage');
define('UPLOAD_PATH', STORAGE_PATH . '/uploads');
define('LOG_PATH',    STORAGE_PATH . '/logs');

// ── Database ─────────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_PORT',    '3307');
define('DB_NAME',    'school_db');
define('DB_USER',    'root');
define('DB_PASS',    '');           // XAMPP default = empty password
define('DB_CHARSET', 'utf8mb4');

// ── Session ──────────────────────────────────────────────────
define('SESSION_NAME',     'school_session');
define('SESSION_LIFETIME', 7200);      // 2 hours in seconds

// ── Security ─────────────────────────────────────────────────
define('BCRYPT_COST',   12);
define('TOKEN_LENGTH',  32);

// ── Pagination ───────────────────────────────────────────────
define('RECORDS_PER_PAGE', 15);

// ── Upload Limits ────────────────────────────────────────────
define('MAX_UPLOAD_SIZE',   5242880);   // 5 MB
define('ALLOWED_IMG_TYPES', ['image/jpeg','image/png','image/gif','image/webp']);

// ── Error Display ────────────────────────────────────────────
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ── Timezone ─────────────────────────────────────────────────
date_default_timezone_set('Africa/Accra');  // Adjust to your timezone

// ── Payment Gateway (Paystack) ────────────────────────────────
// Replace with your live keys from https://dashboard.paystack.com
// IMPORTANT: Use environment variables in production!
define('PAYSTACK_SECRET_KEY', getenv('PAYSTACK_SECRET') ?: 'sk_live_YOUR_KEY_HERE');
define('PAYSTACK_PUBLIC_KEY', getenv('PAYSTACK_PUBLIC') ?: 'pk_live_YOUR_KEY_HERE');
define('PAYSTACK_CURRENCY',   'GHS');

// ── Twilio WhatsApp ────────────────────────────────────────────
// IMPORTANT: Use environment variables in production!
define('TWILIO_ACCOUNT_SID',  getenv('TWILIO_SID')   ?: 'YOUR_ACCOUNT_SID');
define('TWILIO_AUTH_TOKEN',   getenv('TWILIO_TOKEN') ?: 'YOUR_AUTH_TOKEN');
define('TWILIO_WHATSAPP_FROM', getenv('TWILIO_FROM') ?: 'whatsapp:+14155238886'); // Twilio sandbox or approved number
