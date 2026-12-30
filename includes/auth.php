<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/functions.php';

/*
|--------------------------------------------------------------------------
| Check Authentication
|--------------------------------------------------------------------------
*/

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']) &&
        is_numeric($_SESSION['user_id']);
}

/*
|--------------------------------------------------------------------------
| Require Login
|--------------------------------------------------------------------------
*/

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Current User ID
|--------------------------------------------------------------------------
*/

function current_user_id(): ?int
{
    return is_logged_in()
        ? (int) $_SESSION['user_id']
        : null;
}

/*
|--------------------------------------------------------------------------
| Current User Name
|--------------------------------------------------------------------------
*/

function current_user_name(): string
{
    return (string) ($_SESSION['user_name'] ?? 'Guest');
}

/*
|--------------------------------------------------------------------------
| Check User Role
|--------------------------------------------------------------------------
*/

function has_role(string $role): bool
{
    return ($_SESSION['user_role'] ?? '') === $role;
}

/*
|--------------------------------------------------------------------------
| Require Specific Role
|--------------------------------------------------------------------------
*/

function require_role(string $role): void
{
    require_login();

    if (!has_role($role)) {
        http_response_code(403);
        exit('403 - Access Denied');
    }
}

/*
|--------------------------------------------------------------------------
| Logout User
|--------------------------------------------------------------------------
*/

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}