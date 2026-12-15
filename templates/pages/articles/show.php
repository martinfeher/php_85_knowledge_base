<p class="muted"><a href="/articles">← Articles</a></p>
<h1><?= App\Http\View::e($article->title) ?></h1>
<?php if ($article->summary !== ''): ?>
    <p class="muted"><?= App\Http\View::e($article->summary) ?></p>
<?php endif; ?>
<div class="body-text" style="margin-top: 1.5rem;"><?= App\Http\View::textBody($article->body) ?></div>