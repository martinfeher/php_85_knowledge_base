<h1>Projects</h1>
<?php if ($projects === []): ?>
    <p class="muted">No projects yet.</p>
<?php else: ?>
    <?php foreach ($projects as $project): ?>
        <div class="card">
            <h2><a href="/projects/<?= App\Http\View::e($project->slug) ?>"><?= App\Http\View::e($project->title) ?></a></h2>
            <p class="muted"><?= App\Http\View::e($project->summary) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>