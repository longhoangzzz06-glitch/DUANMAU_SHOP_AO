<?php
/**
 * Router cho PHP Built-in Server
 * Chạy: php -S localhost:8080 router.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve static files (ảnh, css, js...) trực tiếp
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Tất cả request còn lại → index.php
require_once __DIR__ . '/index.php';
