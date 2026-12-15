<?php

declare(strict_types=1);

namespace App\Tests\Unit\Application\Article;

use App\Application\Article\ArticleFormInput;
use App\Application\Article\ArticleFormValidator;
use App\Application\Validation\ValidationException;
use App\Domain\Knowledge\ArticleStatus;
use PHPUnit\Framework\TestCase;

final class ArticleFormValidatorTest extends TestCase
{
    private ArticleFormValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new ArticleFormValidator();
    }

    public function test_accepts_valid_input(): void
    {
        $input = new ArticleFormInput(
            title: 'Hello',
            content: 'Body text',
            status: 'draft',
            summary: '',
            projectId: null,
            slug: null,
        );

        $status = $this->validator->validate($input);

        self::assertSame(ArticleStatus::Draft, $status);
    }

    public function test_rejects_missing_title_and_content(): void
    {
        $input = new ArticleFormInput('', '   ', 'published', '', null, null);

        try {
            $this->validator->validate($input);
            self::fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            self::assertArrayHasKey('title', $e->fieldErrors());
            self::assertArrayHasKey('content', $e->fieldErrors());
        }
    }

    public function test_rejects_invalid_status(): void
    {
        $input = new ArticleFormInput('Title', 'Content', 'archived', '', null, null);

        try {
            $this->validator->validate($input);
            self::fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            self::assertArrayHasKey('status', $e->fieldErrors());
        }
    }

    public function test_rejects_invalid_slug(): void
    {
        $input = new ArticleFormInput('Title', 'Content', 'draft', '', null, 'Bad Slug!');

        try {
            $this->validator->validate($input);
            self::fail('Expected ValidationException.');
        } catch (ValidationException $e) {
            self::assertArrayHasKey('slug', $e->fieldErrors());
        }
    }
}