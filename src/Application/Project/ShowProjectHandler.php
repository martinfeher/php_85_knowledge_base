<?php

declare(strict_types=1);

namespace App\Application\Project;

use App\Application\Knowledge\NotFoundException;
use App\Domain\Knowledge\Project;

final readonly class ShowProjectHandler
{
    public function __construct(
        private ProjectRepository $projects,
    ) {
    }

    public function bySlug(string $slug): Project
    {
        $project = $this->projects->findBySlug($slug);
        if ($project === null) {
            throw new NotFoundException(sprintf('Project "%s" not found.', $slug));
        }

        return $project;
    }

    public function byId(string $id): Project
    {
        $project = $this->projects->findById($id);
        if ($project === null) {
            throw new NotFoundException(sprintf('Project "%s" not found.', $id));
        }

        return $project;
    }
}