<?php
declare(strict_types=1);

require_once __DIR__ . '/postgresql.php';
require_once dirname(__DIR__) . '/includes/auth.php';

require_login();

$user = current_user();

$role = $user['role'] ?? '';
$userId = (int) ($user['id'] ?? 0);

if (
    $userId <= 0 ||
    !in_array($role, ['admin', 'health_worker'], true)
) {
    http_response_code(403);
    exit('Unauthorized staff access.');
}

if (
    ($_SESSION['user']['auth_backend'] ?? '')
    !== 'postgresql'
) {
    http_response_code(403);
    exit('Please sign in using a PostgreSQL account.');
}

try {
    $pdo = pg_db($role);
} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    exit('Database connection failed.');
}