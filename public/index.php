<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Ensure SQLite database is writable in read-only or ephemeral WASI environments (e.g. Wasmer Edge)
$bundledDb = dirname(__DIR__) . '/database/database.sqlite';
$snapshotDb = dirname(__DIR__) . '/database/seed_snapshot.db';
$sourceDb = file_exists($bundledDb) ? $bundledDb : (file_exists($snapshotDb) ? $snapshotDb : null);
if ($sourceDb !== null && (!file_exists($bundledDb) || !is_writable($bundledDb) || !is_writable(dirname($bundledDb)))) {
    $runtimeDb = sys_get_temp_dir() . '/skillup_runtime.sqlite';
    if (!file_exists($runtimeDb) || filesize($runtimeDb) === 0) {
        @copy($sourceDb, $runtimeDb);
        @chmod($runtimeDb, 0666);
    }
    if (file_exists($runtimeDb)) {
        $_ENV['DB_DATABASE'] = $runtimeDb;
        $_SERVER['DB_DATABASE'] = $runtimeDb;
        putenv('DB_DATABASE=' . $runtimeDb);
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
