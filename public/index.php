<?php

declare(strict_types=1);

use App\Application;
use App\Handlers\ShutdownHandler;

require __DIR__ . '/../vendor/autoload.php';

define('APP_ROOT', dirname(__DIR__));
register_shutdown_function(new ShutdownHandler());
date_default_timezone_set('UTC');

$db = new PDO('sqlite:' . __DIR__ . '/../database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->setAttribute(PDO::ATTR_TIMEOUT, 10);

$mode = App\Mode::tryFrom($_ENV['APP_MODE'] ?? 'prod');
(new Application($mode, $db))->run();
