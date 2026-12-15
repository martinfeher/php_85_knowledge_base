<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$_ENV['APP_DEBUG'] = '1';
$_ENV['DB_DRIVER'] = 'sqlite';
$_ENV['DB_PATH'] = ':memory:';
$_ENV['ADMIN_PASSWORD_HASH'] = '$2y$12$cwMAd8W8u5OKeBsQK3AP1OmdHV4ytgrlzu2NixvC2g1JJxlM3/jeO';