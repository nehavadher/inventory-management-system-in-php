<?php
// Application configuration

// Update these constants with your local MySQL credentials
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ims_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// App settings
define('APP_NAME', 'Inventory Management');
define('BASE_URL', '/TY_PHP_61/ims'); // Adjust if your path differs

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


