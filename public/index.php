<?php

declare(strict_types=1);

use App\Http\Request;
use App\Infrastructure\Env\Env;
use App\Kernel;

require dirname(__DIR__) . '/vendor/autoload.php';

$projectDir = dirname(__DIR__);
Env::load($projectDir);

$kernel = Kernel::boot($projectDir);
$response = $kernel->handle(Request::fromGlobals());
$response->send();