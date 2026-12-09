<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

@unlink(__DIR__.'/../bootstrap/cache/config.php');

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$app->useStoragePath('/tmp/storage');

$request = null;

if (getenv('VERCEL') === '1' && getenv('VERCEL_ENV') === 'production') {
    $request = Request::capture();
    $app->instance('request', $request);
    $app->make(Kernel::class)->bootstrap();
    $migrationMarker = $app->storagePath('framework/cache/data/database-migrated');
    $migrationLock = fopen($migrationMarker.'.lock', 'c');

    if ($migrationLock === false || ! flock($migrationLock, LOCK_EX)) {
        throw new RuntimeException('Unable to acquire the serverless database migration lock.');
    }

    try {
        if (! is_file($migrationMarker)) {
            $connection = $app->make('db')->connection();
            $driver = $connection->getDriverName();
            $lockConnection = $connection;
            $databaseLockAcquired = false;
            $defaultConnection = config('database.default');

            try {
                if ($driver === 'pgsql') {
                    if (! config('database.connections.pgsql_migration_lock.url')) {
                        throw new RuntimeException(
                            'DATABASE_URL_UNPOOLED or POSTGRES_URL_NON_POOLING is required for PostgreSQL migrations.'
                        );
                    }

                    config(['database.default' => 'pgsql_migration_lock']);
                    $lockConnection = $app->make('db')->connection('pgsql_migration_lock');
                    $lockConnection->select('SELECT pg_advisory_lock(CAST(? AS bigint))', [493827162]);
                    $databaseLockAcquired = true;
                } elseif ($driver === 'mysql') {
                    $databaseLock = $connection->selectOne(
                        'SELECT GET_LOCK(?, 60) AS acquired',
                        ['laravel_blog_migrations']
                    );

                    if ((int) $databaseLock->acquired !== 1) {
                        throw new RuntimeException('Unable to acquire the database migration lock.');
                    }

                    $databaseLockAcquired = true;
                }

                $consoleKernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
                $exitCode = $consoleKernel->call('migrate', ['--force' => true]);

                if ($exitCode !== 0) {
                    throw new RuntimeException(
                        'Database migrations failed: '.$consoleKernel->output()
                    );
                }

                if (file_put_contents($migrationMarker, 'migrated') === false) {
                    throw new RuntimeException('Unable to record completed database migrations.');
                }
            } finally {
                try {
                    if ($databaseLockAcquired && $driver === 'pgsql') {
                        $lockConnection->select('SELECT pg_advisory_unlock(CAST(? AS bigint))', [493827162]);
                    } elseif ($databaseLockAcquired && $driver === 'mysql') {
                        $connection->selectOne(
                            'SELECT RELEASE_LOCK(?)',
                            ['laravel_blog_migrations']
                        );
                    }
                } finally {
                    if ($driver === 'pgsql') {
                        config(['database.default' => $defaultConnection]);
                    }
                }
            }
        }
    } finally {
        flock($migrationLock, LOCK_UN);
        fclose($migrationLock);
    }
}

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request ?? Request::capture()
)->send();

$kernel->terminate($request, $response);