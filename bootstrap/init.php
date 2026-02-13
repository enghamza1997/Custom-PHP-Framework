<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Logger;
use App\Core\Helpers;

// timezone
date_default_timezone_set('Africa/Cairo');

// load env (.env optional; here we keep it simple using getenv)
Helpers::loadEnv(__DIR__ . '/../.env');

// load config files
Config::load(__DIR__ . '/../config');

// init logger
Logger::init(__DIR__ . '/../storage/logs/app.log');


set_exception_handler(function (Throwable $e) {
    \App\Core\Logger::error("UNCAUGHT: {$e->getMessage()}", [
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => substr($e->getTraceAsString(), 0, 2500),
    ]);

    // Detect CLI
    $isCli = (PHP_SAPI === 'cli');

    if ($isCli) {
        fwrite(STDERR, "❌ ERROR: " . $e->getMessage() . PHP_EOL);
        fwrite(STDERR, "File: " . $e->getFile() . " Line: " . $e->getLine() . PHP_EOL);
        fwrite(STDERR, "Trace:" . PHP_EOL . $e->getTraceAsString() . PHP_EOL);
        exit(1);
    }

    http_response_code(500);
    $viewFile = __DIR__ . '/../app/Views/errors/500.php';
    if (is_file($viewFile)) {
        require $viewFile;
    } else {
        echo "500 Server Error";
    }
    exit;
});
