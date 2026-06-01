<?php
// public/index.php — front controller (SaaS edition)

define('SCHOOL_ROOT', dirname(__DIR__));

require SCHOOL_ROOT . '/config/config.php';

// Autoloader: core → models → controllers
spl_autoload_register(function (string $class): void {
    $dirs = [
        SCHOOL_ROOT . '/app/core/',
        SCHOOL_ROOT . '/app/models/',
        SCHOOL_ROOT . '/app/controllers/',
    ];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) { require_once $file; return; }
    }
});

// Boot session and tenant context
Session::start();
Tenant::initialize();   // reads school_id from session on every request

(new App())->run();
