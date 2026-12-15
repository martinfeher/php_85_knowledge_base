<h1>Knowledge base</h1>
<p class="muted">Sample PHP 8.5 site with projects, articles, and a minimal admin area.</p>

<section style="margin-top: 2rem;">
    <h2 style="font-size: 1.2rem;">Recent articles</h2>
    <?php if (($articles ?? []) === []): ?>
        <p class="muted">No published articles yet.</p>
    <?php else: ?>
        <ul class="list">
            <?php foreach ($articles as $article): ?>
                <li>
                    <a href="/articles/<?= App\Http\View::e($article->slug) ?>">
                        <?= App\Http\View::e($article->title) ?>
                    </a>
                    <?php if ($article->summary !== ''): ?>
                        <span class="muted"> — <?= App\Http\View::e($article->summary) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="/articles">All articles →</a></p>
    <?php endif; ?>
</section>

<section style="margin-top: 2rem;">
    <h2 style="font-size: 1.2rem;">Projects</h2>
    <?php if (($projects ?? []) === []): ?>
        <p class="muted">No projects yet.</p>
    <?php else: ?>
        <?php foreach ($projects as $project): ?>
            <div class="card">
                <h2><a href="/projects/<?= App\Http\View::e($project->slug) ?>"><?= App\Http\View::e($project->title) ?></a></h2>
                <p class="muted"><?= App\Http\View::e($project->summary) ?></p>
            </div>
        <?php endforeach; ?>
        <p><a href="/projects">All projects →</a></p>
    <?php endif; ?>
</section>