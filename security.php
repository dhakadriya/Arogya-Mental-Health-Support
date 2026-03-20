<?php
// Initialize Environment
require_once __DIR__ . '/env_loader.php';
loadEnv(__DIR__ . '/../.env');

// App Environment
$app_env = env('APP_ENV', 'development');
$app_debug = env('APP_DEBUG', true);
$force_https = env('FORCE_HTTPS', false);

// Protocol Detection
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";

// Error Reporting Configuration
if ($app_env === 'production') {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
} else {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

// Base URL Configuration
if (!defined('BASE_URL')) {
    $base = env('BASE_URL', '/Arogya');
    // If it's a relative path, we can keep it as is. 
    // If we want to ensure it's used correctly with protocol in some cases, we handle it here.
    define('BASE_URL', $base);
}

// Full App URL (useful for emails/absolute links)
if (!defined('APP_URL')) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    define('APP_URL', $protocol . "://" . $host . BASE_URL);
}

// App Name
if (!defined('APP_NAME')) {
    define('APP_NAME', env('APP_NAME', 'Arogya'));
}
?>