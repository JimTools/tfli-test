<?php

declare(strict_types=1);

use App\Application;
use App\Handlers\ShutdownHandler;

require __DIR__ . '/../vendor/autoload.php';

register_shutdown_function(new ShutdownHandler());

$mode = App\Mode::tryFrom($_ENV['APP_MODE'] ?? 'prod');
(new Application($mode))->run();
