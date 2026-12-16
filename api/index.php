<?php

/**
 * Punto de entrada para Vercel (runtime PHP comunitario). En Hostinger NO se usa: allí el webroot es public_html/index.php.
 * Vercel solo permite escribir en /tmp, así que el almacenamiento temporal de Laravel (vistas compiladas, caché
 * de paquetes, logs) se mueve allí. Los datos reales viven en la base MySQL externa y en el bucket (ver MIGRACION_VERCEL.md).
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));
$_ENV['VERCEL'] = $_SERVER['VERCEL'] = '1';
putenv('VERCEL=1');

$tmp = '/tmp/laravel';
foreach (['framework/views', 'framework/cache/data', 'framework/sessions', 'logs', 'app/public', 'app/private', 'fonts', 'bootstrap'] as $dir) {
    if (! is_dir("$tmp/$dir")) {
        @mkdir("$tmp/$dir", 0775, true);
    }
}

// Cachés de arranque de Laravel en /tmp (el resto del proyecto es de solo lectura).
foreach ([
    'APP_CONFIG_CACHE' => "$tmp/bootstrap/config.php",
    'APP_EVENTS_CACHE' => "$tmp/bootstrap/events.php",
    'APP_PACKAGES_CACHE' => "$tmp/bootstrap/packages.php",
    'APP_ROUTES_CACHE' => "$tmp/bootstrap/routes.php",
    'APP_SERVICES_CACHE' => "$tmp/bootstrap/services.php",
    'VIEW_COMPILED_PATH' => "$tmp/framework/views",
    'LOG_CHANNEL' => getenv('LOG_CHANNEL') ?: 'stderr',
] as $key => $value) {
    $_ENV[$key] = $_SERVER[$key] = $value;
    putenv("$key=$value");
}

require __DIR__.'/../laravel_app/vendor/autoload.php';

$app = require_once __DIR__.'/../laravel_app/bootstrap/app.php';
$app->useStoragePath($tmp);

$app->handleRequest(Request::capture());
