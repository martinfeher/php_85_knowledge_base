<h1>Articles</h1>
<?php if ($articles === []): ?>
    <p class="muted">No published articles yet.</p>
<?php else: ?>
    <?php foreach ($articles as $article): ?>
        <div class="card">
            <h2><a href="/articles/<?= App\Http\View::e($article->slug) ?>"><?= App\Http\View::e($article->title) ?></a></h2>
            <p class="muted"><?= App\Http\View::e($article->summary) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>