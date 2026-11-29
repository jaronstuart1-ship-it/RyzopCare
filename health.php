<?php
require_once __DIR__ . '/includes/db.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    db()->query('SELECT 1');
    echo "ok";
} catch (Throwable $error) {
    error_log('Health check failed: ' . $error->getMessage());
    http_response_code(503);
    echo "unavailable";
}
