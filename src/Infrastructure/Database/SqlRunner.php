<?php

declare(strict_types=1);

namespace App\Infrastructure\Database;

final class SqlRunner
{
    public function executeFile(\PDO $pdo, string $path): void
    {
        if (!is_file($path)) {
            throw new \RuntimeException(sprintf('SQL file not found: %s', $path));
        }

        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new \RuntimeException(sprintf('Could not read SQL file: %s', $path));
        }

        foreach ($this->splitStatements($sql) as $statement) {
            $pdo->exec($statement);
        }
    }

    /**
     * @return list<string>
     */
    private function splitStatements(string $sql): array
    {
        $statements = [];
        $length = strlen($sql);
        $buffer = '';
        $inSingle = false;
        $inDouble = false;

        for ($i = 0; $i < $length; ++$i) {
            $char = $sql[$i];
            $next = $i + 1 < $length ? $sql[$i + 1] : '';

            if ($inSingle) {
                $buffer .= $char;
                if ($char === "'" && $next === "'") {
                    $buffer .= $next;
                    ++$i;
                    continue;
                }
                if ($char === "'") {
                    $inSingle = false;
                }
                continue;
            }

            if ($inDouble) {
                $buffer .= $char;
                if ($char === '"' && $next === '"') {
                    $buffer .= $next;
                    ++$i;
                    continue;
                }
                if ($char === '"') {
                    $inDouble = false;
                }
                continue;
            }

            if ($char === "'") {
                $inSingle = true;
                $buffer .= $char;
                continue;
            }

            if ($char === '"') {
                $inDouble = true;
                $buffer .= $char;
                continue;
            }

            if ($char === '-' && $next === '-') {
                $i += 2;
                while ($i < $length && $sql[$i] !== "\n") {
                    ++$i;
                }
                continue;
            }

            if ($char === ';') {
                $trimmed = trim($buffer);
                if ($trimmed !== '') {
                    $statements[] = $trimmed;
                }
                $buffer = '';
                continue;
            }

            $buffer .= $char;
        }

        $trimmed = trim($buffer);
        if ($trimmed !== '') {
            $statements[] = $trimmed;
        }

        return $statements;
    }
}