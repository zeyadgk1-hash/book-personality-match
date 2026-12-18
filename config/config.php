<?php
/**
 * Application settings.
 * Defaults match a fresh XAMPP / WAMP install (user "root", empty password).
 * Change the values below if your MySQL setup is different.
 */

defined('DB_HOST') || define('DB_HOST', '127.0.0.1');
defined('DB_PORT') || define('DB_PORT', 3306);
defined('DB_NAME') || define('DB_NAME', 'book_match');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');

defined('APP_NAME')       || define('APP_NAME', 'Book Personality Match');
defined('APP_DEBUG')      || define('APP_DEBUG', true);   // set to false before publishing the site
defined('BOOKS_PER_PAGE') || define('BOOKS_PER_PAGE', 12);
defined('RECS_LIMIT')     || define('RECS_LIMIT', 18);
