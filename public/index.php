<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

// Bootstrap the application
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Run the application - uncaught exceptions go to the framework error handler (errors.404 / errors.500 views)
$app->run();
