<h1>Projects</h1>
<p><a href="/admin/projects/new">+ New project</a></p>
<?php if ($projects === []): ?>
    <p class="muted">No projects yet.</p>
<?php else: ?>
    <ul class="list">
        <?php foreach ($projects as $project): ?>
            <li>
                <a href="/admin/projects/<?= App\Http\View::e($project->id) ?>/edit"><?= App\Http\View::e($project->title) ?></a>
                <span class="muted"> (<?= App\Http\View::e($project->slug) ?>)</span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<p style="margin-top: 1.5rem;"><a href="/admin">← Admin</a></p>