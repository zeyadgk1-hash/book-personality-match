<?php
/**
 * Loaded by every entry script. Sets up configuration, session,
 * error handling and loads the application layers.
 */

define('ROOT_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/config/config.php';

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}

if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

// ---- Session (secure defaults) ----
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('BMSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

// ---- Application layers ----
require_once ROOT_PATH . '/includes/helpers.php';
require_once ROOT_PATH . '/includes/validation.php';
require_once ROOT_PATH . '/includes/db.php';
require_once ROOT_PATH . '/includes/models/users.php';
require_once ROOT_PATH . '/includes/models/taxonomy.php';
require_once ROOT_PATH . '/includes/models/books.php';
require_once ROOT_PATH . '/includes/models/reviews.php';
require_once ROOT_PATH . '/includes/models/preferences.php';
require_once ROOT_PATH . '/includes/auth.php';
require_once ROOT_PATH . '/includes/recommender.php';

// ---- Friendly error page for anything uncaught ----
set_exception_handler(function ($e) {
    error_log((string) $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    $message = APP_DEBUG ? $e->getMessage() : '';
    $hint = '';
    if ($e instanceof PDOException) {
        $hint = 'Could not talk to the database. Make sure MySQL is running, that you imported '
              . 'database/schema.sql and database/seed.sql, and that config/config.php has the right credentials.';
    }
    $cssUrl = url('assets/css/style.css');
    require ROOT_PATH . '/views/errors/500.php';
});
