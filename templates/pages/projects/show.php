<p class="muted"><a href="/projects">← Projects</a></p>
<h1><?= App\Http\View::e($project->title) ?></h1>
<?php if ($project->summary !== ''): ?>
    <p class="muted"><?= App\Http\View::e($project->summary) ?></p>
<?php endif; ?>
<div class="body-text" style="margin-top: 1.5rem;"><?= App\Http\View::textBody($project->body) ?></div>

<?php if ($articles !== []): ?>
    <section style="margin-top: 2.5rem;">
        <h2 style="font-size: 1.15rem;">Related articles</h2>
        <ul class="list">
            <?php foreach ($articles as $article): ?>
                <li>
                    <a href="/articles/<?= App\Http\View::e($article->slug) ?>"><?= App\Http\View::e($article->title) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>