<h1>Articles</h1>
<p><a href="/admin/articles/new">+ New article</a></p>
<?php if ($articles === []): ?>
    <p class="muted">No articles yet.</p>
<?php else: ?>
    <ul class="list">
        <?php foreach ($articles as $article): ?>
            <li>
                <a href="/admin/articles/<?= App\Http\View::e($article->id) ?>/edit"><?= App\Http\View::e($article->title) ?></a>
                <?php if ($article->isPublished()): ?>
                    <span class="badge badge-published">published</span>
                <?php else: ?>
                    <span class="badge">draft</span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<p style="margin-top: 1.5rem;"><a href="/admin">← Admin</a></p>