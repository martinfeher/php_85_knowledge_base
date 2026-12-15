<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use Throwable;

final class LogContextNormalizer
{
    /**
     * @param array<string, mixed> $context
     *
     * @return array<string, mixed>
     */
    public static function normalize(array $context): array
    {
        $normalized = [];

        foreach ($context as $key => $value) {
            if ($value instanceof Throwable) {
                $normalized[$key] = self::exceptionToArray($value);

                continue;
            }

            if (is_array($value)) {
                $normalized[$key] = self::normalize($value);

                continue;
            }

            if (is_object($value)) {
                $normalized[$key] = '[' . $value::class . ']';

                continue;
            }

            $normalized[$key] = $value;
        }

        return $normalized;
    }

    /**
     * @return array<string, mixed>
     */
    private static function exceptionToArray(Throwable $exception): array
    {
        $data = [
            'class' => $exception::class,
            'message' => $exception->getMessage(),
            'code' => $exception->getCode(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
        ];

        $previous = $exception->getPrevious();
        if ($previous instanceof Throwable) {
            $data['previous'] = self::exceptionToArray($previous);
        }

        return $data;
    }
}