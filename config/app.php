<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Application Configuration
|--------------------------------------------------------------------------
*/

define('APP_NAME', 'Student Management System');

define('APP_URL', 'http://localhost/Student%20Management%20System');

define('APP_VERSION', '1.0.0');

define('APP_ENV', 'development');

define('APP_DEBUG', true);

date_default_timezone_set('Africa/Addis_Ababa');

/*
|--------------------------------------------------------------------------
| Session Configuration
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    session_start();
}