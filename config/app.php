<?php
/**
 * config/app.php
 * Global application settings.
 */

define('APP_NAME',    'DelphianLogic in Action');
define('APP_VERSION', '1.0.0');
define('APP_ENV',     getenv('APP_ENV') ?: 'development'); // 'production' | 'development'

// Base URL — trailing slash
define('BASE_URL',    '/');

// Paths (resolved from project root)
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__) . '/');
}
define('UPLOAD_PATH', ROOT_PATH . 'uploads/');
define('ASSET_PATH',  BASE_URL . 'assets/');

// Image size constraints
define('IMG_MAX_WIDTH',  1400);
define('IMG_MAX_HEIGHT',  642);
define('IMG_MAX_SIZE',   5 * 1024 * 1024); // 5 MB

// Display errors only in dev
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
