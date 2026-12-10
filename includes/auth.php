<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Check if the current session is a guest session
|--------------------------------------------------------------------------
*/
function is_guest(): bool
{
    return !empty($_SESSION['guest']) && empty($_SESSION['user']);
}

/*
|--------------------------------------------------------------------------
| Start a guest session
|--------------------------------------------------------------------------
*/
function start_guest_session(): void
{
    session_regenerate_id(true);

    // Clear any previous authenticated session data.
    $_SESSION = [];

    $_SESSION['guest'] = true;
}

/*
|--------------------------------------------------------------------------
| Require an authenticated admin/staff account
|--------------------------------------------------------------------------
*/
function require_login(): void
{
    if (is_guest()) {
        header('Location: guest/index.php');
        exit;
    }

    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Require a guest session
|--------------------------------------------------------------------------
*/
function require_guest(): void
{
    // Authenticated users should use the existing dashboard.
    if (!empty($_SESSION['user'])) {
        header('Location: ../index.php');
        exit;
    }

    // Visitors without a guest session must go through login.
    if (!is_guest()) {
        header('Location: ../login.php');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Get current authenticated user
|--------------------------------------------------------------------------
*/
function current_user(): array
{
    return $_SESSION['user'] ?? [
        'name' => 'Guest',
        'role' => 'guest',
        'email' => ''
    ];
}