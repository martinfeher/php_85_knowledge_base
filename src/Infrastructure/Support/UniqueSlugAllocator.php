<?php

declare(strict_types=1);

namespace App\Infrastructure\Support;

final class UniqueSlugAllocator
{
    /**
     * @param callable(string): bool $exists
     */
    public function allocate(string $title, callable $exists): string
    {
        $base = Slugger::fromTitle($title);
        if (!$exists($base)) {
            return $base;
        }

        for ($suffix = 2; $suffix < 1000; ++$suffix) {
            $candidate = $base . '-' . $suffix;
            if (!$exists($candidate)) {
                return $candidate;
            }
        }

        return $base . '-' . bin2hex(random_bytes(4));
    }
}