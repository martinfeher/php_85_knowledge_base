<?php

declare(strict_types=1);

namespace App\Application\Project;

use App\Domain\Knowledge\Project;

final readonly class ListProjectsHandler
{
    public function __construct(
        private ProjectRepository $projects,
    ) {
    }

    /**
     * @return list<Project>
     */
    public function handle(): array
    {
        return $this->projects->findAll();
    }
}