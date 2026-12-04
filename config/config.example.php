<?php
/**
 * Brezzo — application configuration template.
 *
 * Copy this file to config/config.php (git-ignored) and fill in your values.
 * Never commit config/config.php.
 */

// Environment: 'development' or 'production'
define('APP_ENV', 'production');

// Paths and URLs
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'https://www.brezzo.co');

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');
define('DB_CHARSET', 'utf8mb4');
// Optional: local XAMPP socket (ignored if the file does not exist)
define('DB_SOCKET', '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');

// Security
define('CSRF_TOKEN_KEY', 'csrf_token');

// Contact form email
define('MAIL_FROM', 'no-reply@brezzo.co');
define('MAIL_TO', 'info@brezzo.co');

// Uploads (bytes)
define('MAX_FILE_SIZE', 5 * 1024 * 1024);
