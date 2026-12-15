<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Support;

use App\Infrastructure\Support\Slugger;
use PHPUnit\Framework\TestCase;

final class SluggerTest extends TestCase
{
    public function test_from_title_normalizes_text(): void
    {
        self::assertSame('hello-world', Slugger::fromTitle(' Hello  World! '));
        self::assertTrue(Slugger::isValid('hello-world'));
        self::assertFalse(Slugger::isValid('Hello-World'));
    }
}