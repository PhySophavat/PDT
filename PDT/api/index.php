<?php

// 0. Set CORS headers so API and assets can be accessed across domains
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With, X-CSRF-TOKEN');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 1. Prepare writable /tmp directories on Vercel serverless environment
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/cache',
    '/tmp/storage/logs',
    '/tmp/storage/certs',
    '/tmp/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

// Clear old compiled blade views across new deployments on Vercel.
// Use a hash of the Vite manifest as the cache key: whenever built assets
// change (new CSS/JS filenames), the view cache is invalidated so the HTML
// always references the current fingerprinted asset URLs.
$manifestPath = __DIR__ . '/../public/build/manifest.json';
$manifestHash = @file_exists($manifestPath) ? md5_file($manifestPath) : 'no-manifest';
$deployId = getenv('VERCEL_DEPLOYMENT_ID') ?: (getenv('VERCEL_GIT_COMMIT_SHA') ?: $manifestHash);
$versionMarker = '/tmp/deploy_ver_' . substr(md5($deployId . '|' . $manifestHash), 0, 16);
$markerChanged = !file_exists($versionMarker);
if ($markerChanged) {
    $oldViews = glob('/tmp/storage/framework/views/*.php');
    if ($oldViews) {
        foreach ($oldViews as $f) {
            @unlink($f);
        }
    }
}

// Copy SSL CA certificate to /tmp for TiDB Cloud MySQL connection
$caSrc = __DIR__ . '/../storage/certs/ca.pem';
$caDest = '/tmp/storage/certs/ca.pem';
if (file_exists($caSrc) && !file_exists($caDest)) {
    @copy($caSrc, $caDest);
}

// Warm up package discovery caches for ultra-fast serverless boots
if (file_exists(__DIR__ . '/../bootstrap/cache/packages.php') && !file_exists('/tmp/bootstrap/cache/packages.php')) {
    @copy(__DIR__ . '/../bootstrap/cache/packages.php', '/tmp/bootstrap/cache/packages.php');
}
if (file_exists(__DIR__ . '/../bootstrap/cache/services.php') && !file_exists('/tmp/bootstrap/cache/services.php')) {
    @copy(__DIR__ . '/../bootstrap/cache/services.php', '/tmp/bootstrap/cache/services.php');
}

// 2. Set environment variables for serverless runtime
putenv('VERCEL=1');
$_ENV['VERCEL'] = '1';

putenv('VIEW_COMPILED_PATH=/tmp/storage/framework/views');
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/storage/framework/views';

putenv('APP_SERVICES_CACHE=/tmp/bootstrap/cache/services.php');
$_ENV['APP_SERVICES_CACHE'] = '/tmp/bootstrap/cache/services.php';

putenv('APP_PACKAGES_CACHE=/tmp/bootstrap/cache/packages.php');
$_ENV['APP_PACKAGES_CACHE'] = '/tmp/bootstrap/cache/packages.php';

putenv('APP_CONFIG_CACHE=/tmp/bootstrap/cache/config.php');
$_ENV['APP_CONFIG_CACHE'] = '/tmp/bootstrap/cache/config.php';

putenv('APP_ROUTES_CACHE=/tmp/bootstrap/cache/routes.php');
$_ENV['APP_ROUTES_CACHE'] = '/tmp/bootstrap/cache/routes.php';

putenv('APP_EVENTS_CACHE=/tmp/bootstrap/cache/events.php');
$_ENV['APP_EVENTS_CACHE'] = '/tmp/bootstrap/cache/events.php';

// Fallback APP_KEY if not configured in Vercel project settings
if (!getenv('APP_KEY')) {
    http_response_code(500);
    die('APP_KEY environment variable is required');
}

putenv('SESSION_LIFETIME=525600');
$_ENV['SESSION_LIFETIME'] = '525600';
$_SERVER['SESSION_LIFETIME'] = '525600';

putenv('SESSION_EXPIRE_ON_CLOSE=false');
$_ENV['SESSION_EXPIRE_ON_CLOSE'] = 'false';
$_SERVER['SESSION_EXPIRE_ON_CLOSE'] = 'false';

putenv('SESSION_SECURE_COOKIE=true');
$_ENV['SESSION_SECURE_COOKIE'] = 'true';
$_SERVER['SESSION_SECURE_COOKIE'] = 'true';

putenv('SESSION_SAME_SITE=lax');
$_ENV['SESSION_SAME_SITE'] = 'lax';
$_SERVER['SESSION_SAME_SITE'] = 'lax';

if (!getenv('CACHE_STORE') || getenv('CACHE_STORE') === 'array') {
    putenv('CACHE_STORE=file');
    $_ENV['CACHE_STORE'] = 'file';
}

if (!getenv('LOG_CHANNEL') || getenv('LOG_CHANNEL') === 'stack') {
    putenv('LOG_CHANNEL=stderr');
    $_ENV['LOG_CHANNEL'] = 'stderr';
}

// 3. Database configuration for Vercel
// Production permanently stores data in TiDB Cloud MySQL.
$dbConn = getenv('DB_CONNECTION');
if (!$dbConn || $dbConn === 'mysql') {
    $mysqlVars = [
        'DB_CONNECTION' => 'mysql',
        'DB_HOST' => getenv('DB_HOST') ?: 'gateway01.ap-southeast-1.prod.aws.tidbcloud.com',
        'DB_PORT' => getenv('DB_PORT') ?: '4000',
        'DB_DATABASE' => getenv('DB_DATABASE') ?: 'pdt',
        'DB_USERNAME' => getenv('DB_USERNAME') ?: '3mw5PACCeLp6Wb8.root',
        'DB_PASSWORD' => getenv('DB_PASSWORD'),
        'DB_SSL' => 'true',
        'MYSQL_ATTR_SSL_VERIFY_SERVER_CERT' => 'false',
        'MYSQL_ATTR_SSL_CA' => file_exists($caDest) ? $caDest : (file_exists($caSrc) ? $caSrc : '1'),
    ];
    foreach ($mysqlVars as $k => $v) {
        putenv("{$k}={$v}");
        $_ENV[$k] = $v;
        $_SERVER[$k] = $v;
    }
} elseif ($dbConn === 'sqlite') {
    $sqliteDest = '/tmp/database.sqlite';
    $sqliteSrc = __DIR__ . '/../database/database.sqlite';

    if (file_exists($sqliteSrc)) {
        if (!file_exists($sqliteDest) || filesize($sqliteDest) !== filesize($sqliteSrc)) {
            @copy($sqliteSrc, $sqliteDest);
        }
    } elseif (!file_exists($sqliteDest)) {
        @touch($sqliteDest);
    }

    putenv("DB_SQLITE_PATH={$sqliteDest}");
    $_ENV['DB_SQLITE_PATH'] = $sqliteDest;
    $_SERVER['DB_SQLITE_PATH'] = $sqliteDest;

    putenv("DB_DATABASE={$sqliteDest}");
    $_ENV['DB_DATABASE'] = $sqliteDest;
    $_SERVER['DB_DATABASE'] = $sqliteDest;
}

if (!getenv('APP_DEBUG')) {
    putenv('APP_DEBUG=false');
    $_ENV['APP_DEBUG'] = 'false';
}

// Run pending schema migrations once for each Vercel deployment. Vercel's
// serverless runtime does not execute Laravel's deploy hooks automatically.
if ($markerChanged) {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    $migrationExitCode = $kernel->call('migrate', [
        '--force' => true,
        '--no-interaction' => true,
    ]);

    if ($migrationExitCode !== 0) {
        error_log('Vercel deployment migration failed.');
        http_response_code(500);
        die('Database migration failed');
    }

    @touch($versionMarker);
}

// 4. Normalize server variables so Symfony does NOT treat /api as the base path.
// When index.php is placed inside /api/ on Vercel, Symfony Request computes baseUrl as '/api'
// and strips '/api' from the incoming request path (turning '/api/students' into '/students'
// and returning the HTML SPA page instead of the students JSON API).
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// 5. Forward to public index.php
require __DIR__ . '/../public/index.php';
