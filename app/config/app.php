<?php

/**
 * Application-wide configuration constants.
 *
 * Centralizes all global settings including paths, URLs,
 * tax rates, and upload directories used throughout the application.
 * Configurable values are read from environment variables.
 */

define('APP_NAME', 'PesanInAja');
define('APP_VERSION', '1.0.0');

/** @var string Current environment (local, production) */
define('APP_ENV', env('APP_ENV', 'local'));

/** @var bool Debug mode flag */
define('APP_DEBUG', env('APP_DEBUG', 'true') === 'true');

/** @var string Auto-detected base URL without trailing slash */
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$baseUrl = rtrim(str_replace('/public', '', $scriptDir), '/');
define('BASE_URL', $baseUrl);

/** @var string Absolute path to the application root */
define('APP_ROOT', dirname(__DIR__));

/** @var string Absolute path to the public directory */
define('PUBLIC_ROOT', APP_ROOT . '/../public');

/** @var float Tax rate applied to orders (11% PPN) */
define('TAX_RATE', (float) env('TAX_RATE', '0.11'));

/** @var string Upload path for menu images */
define('MENU_UPLOAD_DIR', PUBLIC_ROOT . '/uploads/menus/');

/** @var string Upload path for payment proof images */
define('PAYMENT_UPLOAD_DIR', PUBLIC_ROOT . '/uploads/payments/');

/** @var string Web-accessible path for menu images */
define('MENU_UPLOAD_URL', BASE_URL . '/uploads/menus/');

/** @var string Web-accessible path for payment proof images */
define('PAYMENT_UPLOAD_URL', BASE_URL . '/uploads/payments/');

/** @var int Maximum upload file size in bytes (5MB) */
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

/** @var array Allowed image MIME types for uploads */
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

/** @var int Items per page for pagination */
define('ITEMS_PER_PAGE', 12);
