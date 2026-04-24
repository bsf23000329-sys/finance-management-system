<?php
/**
 * Application Configuration File
 * Update these settings for your environment
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');                    // Leave empty if no password
define('DB_NAME', 'management_project');

// ============================================
// APPLICATION SETTINGS
// ============================================

// Site URL (adjust based on your environment)
define('SITE_URL', 'http://localhost/p1');

// Application Name
define('APP_NAME', 'Personal Finance Management System');

// Application Version
define('APP_VERSION', '1.0.0');

// Default timezone
define('TIMEZONE', 'UTC');
date_default_timezone_set(TIMEZONE);

// ============================================
// SECURITY SETTINGS
// ============================================

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Password hash algorithm
define('PASSWORD_ALGORITHM', PASSWORD_BCRYPT);

// Password hash cost (higher = more secure but slower)
define('PASSWORD_COST', 12);

// Maximum file upload size in bytes (5MB)
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

// Allowed upload file types
define('ALLOWED_FILE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// ============================================
// ERROR HANDLING
// ============================================

// Display errors (set to false in production)
define('DEBUG_MODE', true);

// Log errors
define('LOG_ERRORS', true);

// Log file path
define('LOG_FILE', 'logs/errors.log');

// ============================================
// ROLE DEFINITIONS
// ============================================

define('ROLE_ADMIN', 1);
define('ROLE_USER', 2);

// ============================================
// FILE PATHS
// ============================================

define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

?>
