<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$root = dirname(__DIR__, 2);

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $root.'/01-Architecture-Database/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $root.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $root.'/01-Architecture-Database/bootstrap/app.php';

$app->handleRequest(Request::capture());
