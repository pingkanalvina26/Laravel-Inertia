<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Memeriksa file maintenance dan menghentikan request jika aplikasi sedang maintenance.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Memuat autoloader Composer agar class aplikasi dan dependensi dapat ditemukan.
require __DIR__.'/../vendor/autoload.php';

// Membuat aplikasi Laravel lalu meneruskan request HTTP yang diterima.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
