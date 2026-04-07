<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 👇 move this to the top before everything
if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
    $_SERVER['Authorization'] = $_SERVER['HTTP_AUTHORIZATION'];
} elseif (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
    $_SERVER['Authorization'] = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
