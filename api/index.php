<?php

// Entrypoint para Vercel (no afecta la ejecución local con php artisan serve)
if (getenv('VERCEL')) {
    $dbPath = '/tmp/database.sqlite';
    $viewsPath = '/tmp/views';

    if (!is_dir($viewsPath)) {
        mkdir($viewsPath, 0777, true);
    }

    putenv('APP_PACKAGES_CACHE=/tmp/packages.php');
    putenv('APP_SERVICES_CACHE=/tmp/services.php');
    putenv('APP_CONFIG_CACHE=/tmp/config.php');
    putenv('APP_ROUTES_CACHE=/tmp/routes.php');
    putenv('APP_EVENTS_CACHE=/tmp/events.php');
    putenv("VIEW_COMPILED_PATH={$viewsPath}");
    putenv('SESSION_DRIVER=cookie');
    putenv('CACHE_DRIVER=array');
    putenv('LOG_CHANNEL=stderr');
    putenv('DB_CONNECTION=sqlite');
    putenv("DB_DATABASE={$dbPath}");
    putenv('APP_KEY=base64:2fG8kL9mN0pQ1rS2tU3vW4xY5zA6bC7dE8fG9hI0jK1=');
    putenv('APP_DEBUG=true');

    if (!file_exists($dbPath)) {
        touch($dbPath);
        require __DIR__ . '/../vendor/autoload.php';
        $app = require __DIR__ . '/../bootstrap/app.php';
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->call('migrate:fresh', ['--seed' => true, '--force' => true]);
    }
}

require __DIR__ . '/../public/index.php';
