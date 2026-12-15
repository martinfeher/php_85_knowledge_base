<?php

declare(strict_types=1);

namespace App\Domain\Knowledge;

enum ArticleStatus: string
{
    case Draft = 'draft';
    case Published = 'published';

    public function isPublished(): bool
    {
        return $this === self::Published;
    }

    public static function tryFromString(string $value): ?self
    {
        $normalized = strtolower(trim($value));

        return match ($normalized) {
            self::Draft->value => self::Draft,
            self::Published->value => self::Published,
            default => null,
        };
    }

    public static function fromPublishedFlag(bool $published): self
    {
        return $published ? self::Published : self::Draft;
    }
}