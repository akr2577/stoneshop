<?php
/**
 * General Configuration
 * Sacred Stone Inventory Management System
 */

// Application settings
define('APP_NAME', 'Sacred Stone Inventory');
define('APP_VERSION', '1.0');
define('BASE_URL', 'http://localhost/stoneshop/');

// File upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/stones/');
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Image processing settings
define('IMAGE_MAX_WIDTH', 800);
define('IMAGE_MAX_HEIGHT', 800);
define('IMAGE_QUALITY', 85);

// System limits
define('MAX_INVENTORY_ITEMS', 3000);

// Timezone
date_default_timezone_set('UTC');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create upload directory if it doesn't exist
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
