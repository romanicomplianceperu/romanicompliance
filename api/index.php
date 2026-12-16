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

// Sin base MySQL configurada (DB_HOST) el sitio arranca en modo demostración: copia de solo contenido en SQLite dentro
// de /tmp (se pierde al reiniciar la instancia) y sesiones en cookie. Al definir DB_HOST pasa solo a MySQL.
// Base PostgreSQL de Vercel/Neon (DATABASE_URL o POSTGRES_URL): sesiones y caché también en base de datos.
// Conexión directa (sin pool): el pool de Neon deja transacciones abortadas con las sentencias que usa Laravel.
$pgUrl = getenv('DATABASE_URL_UNPOOLED') ?: getenv('POSTGRES_URL_NON_POOLING') ?: getenv('DATABASE_URL') ?: getenv('POSTGRES_URL');
if (! getenv('DB_HOST') && ! getenv('DB_URL') && $pgUrl) {
    foreach ([
        'DB_CONNECTION' => 'pgsql',
        'DB_URL' => $pgUrl,
        'DB_SSLMODE' => getenv('DB_SSLMODE') ?: 'require',
        'SESSION_DRIVER' => getenv('SESSION_DRIVER') ?: 'database',
        'CACHE_STORE' => getenv('CACHE_STORE') ?: 'database',
        'QUEUE_CONNECTION' => 'sync',
    ] as $key => $value) {
        $_ENV[$key] = $_SERVER[$key] = $value;
        putenv("$key=$value");
    }
} elseif (! getenv('DB_HOST')) {
    $demoDb = "$tmp/database.sqlite";
    if (! is_file($demoDb)) {
        @copy(__DIR__.'/../laravel_app/database/vercel-demo.sqlite', $demoDb);
    }
    foreach ([
        'DB_CONNECTION' => 'sqlite',
        'DB_DATABASE' => $demoDb,
        'SESSION_DRIVER' => getenv('SESSION_DRIVER') ?: 'cookie',
        'CACHE_STORE' => getenv('CACHE_STORE') ?: 'file', // el SQLite de Vercel es antiguo y no admite el upsert del driver database
        'QUEUE_CONNECTION' => 'sync',
    ] as $key => $value) {
        $_ENV[$key] = $_SERVER[$key] = $value;
        putenv("$key=$value");
    }
}

// La ruta de preparación de la base (/_setup/...) corre antes de que existan las tablas de sesión y caché.
if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/_setup/')) {
    foreach (['SESSION_DRIVER' => 'array', 'CACHE_STORE' => 'array'] as $key => $value) {
        $_ENV[$key] = $_SERVER[$key] = $value;
        putenv("$key=$value");
    }
}

require __DIR__.'/../laravel_app/vendor/autoload.php';

$app = require_once __DIR__.'/../laravel_app/bootstrap/app.php';
$app->useStoragePath($tmp);

$app->handleRequest(Request::capture());
