<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

enum DatabaseDriver: string
{
    case Sqlite = 'sqlite';
    case Mysql = 'mysql';
    case Pgsql = 'pgsql';

    public function pdoExtensionName(): string
    {
        return 'pdo_' . $this->value;
    }
}