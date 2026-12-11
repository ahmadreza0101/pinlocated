<?php

define('LARAVEL_START', microtime(true));

if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

$dirs = [
    '/tmp/bootstrap/cache',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/app/public',
    '/tmp/storage/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

$originalCache = __DIR__ . '/../bootstrap/cache';
if (is_dir($originalCache)) {
    foreach (glob($originalCache . '/*.php') as $file) {
        $dest = '/tmp/bootstrap/cache/' . basename($file);
        if (!file_exists($dest)) {
            copy($file, $dest);
        }
    }
}

if (getenv('LOG_CHANNEL') === false) {
    putenv('LOG_CHANNEL=stderr');
    $_SERVER['LOG_CHANNEL'] = $_ENV['LOG_CHANNEL'] = 'stderr';
}

// DEBUG SEMENTARA - hapus setelah masalah ditemukan
if (getenv('APP_DEBUG') === false) {
    putenv('APP_DEBUG=true');
    $_SERVER['APP_DEBUG'] = $_ENV['APP_DEBUG'] = 'true';
}
ini_set('display_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

use Illuminate\Foundation\Application;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function ($middleware) {
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function ($exceptions) {})
    ->create();

$app->useStoragePath('/tmp/storage');

$app->handleRequest(Illuminate\Http\Request::capture());
