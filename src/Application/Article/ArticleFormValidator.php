<?php

declare(strict_types=1);

namespace App\Application\Article;

use App\Application\Validation\ValidationException;
use App\Domain\Knowledge\ArticleStatus;
use App\Infrastructure\Support\Slugger;

final readonly class ArticleFormValidator
{
    private const int TITLE_MAX_LENGTH = 255;
    private const int SUMMARY_MAX_LENGTH = 500;
    private const int CONTENT_MAX_LENGTH = 50_000;

    public function validate(ArticleFormInput $input): ArticleStatus
    {
        $errors = [];

        $title = trim($input->title);
        if ($title === '') {
            $errors['title'] = 'Title is required.';
        } elseif (mb_strlen($title) > self::TITLE_MAX_LENGTH) {
            $errors['title'] = sprintf('Title must be at most %d characters.', self::TITLE_MAX_LENGTH);
        }

        $content = trim($input->content);
        if ($content === '') {
            $errors['content'] = 'Content is required.';
        } elseif (mb_strlen($content) > self::CONTENT_MAX_LENGTH) {
            $errors['content'] = sprintf('Content must be at most %d characters.', self::CONTENT_MAX_LENGTH);
        }

        $status = ArticleStatus::tryFromString($input->status);
        if ($status === null) {
            $errors['status'] = 'Status must be draft or published.';
        }

        $summary = trim($input->summary);
        if (mb_strlen($summary) > self::SUMMARY_MAX_LENGTH) {
            $errors['summary'] = sprintf('Summary must be at most %d characters.', self::SUMMARY_MAX_LENGTH);
        }

        if ($input->slug !== null && $input->slug !== '' && !Slugger::isValid($input->slug)) {
            $errors['slug'] = 'Slug must contain lowercase letters, numbers, and hyphens only.';
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return $status;
    }
}