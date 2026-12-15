<?php

declare(strict_types=1);

namespace App\Application\Validation;

final class ValidationException extends \InvalidArgumentException
{
    /**
     * @param array<string, string> $fieldErrors
     */
    public function __construct(
        private readonly array $fieldErrors,
        string $message = 'Please fix the highlighted fields.',
    ) {
        parent::__construct($message);
    }

    /**
     * @return array<string, string>
     */
    public function fieldErrors(): array
    {
        return $this->fieldErrors;
    }
}