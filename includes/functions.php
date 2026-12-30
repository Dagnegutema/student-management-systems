<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Escape HTML Output
|--------------------------------------------------------------------------
*/

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/*
|--------------------------------------------------------------------------
| Redirect
|--------------------------------------------------------------------------
*/

function redirect(string $path): never
{
    header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
    exit;
}

/*
|--------------------------------------------------------------------------
| Flash Messages
|--------------------------------------------------------------------------
*/

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function get_flash(string $type): ?string
{
    $message = $_SESSION['flash'][$type] ?? null;

    unset($_SESSION['flash'][$type]);

    return $message;
}

/*
|--------------------------------------------------------------------------
| Current Request Method
|--------------------------------------------------------------------------
*/

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

/*
|--------------------------------------------------------------------------
| Application URL Helper
|--------------------------------------------------------------------------
*/

function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}