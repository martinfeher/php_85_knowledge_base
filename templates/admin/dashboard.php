<h1>Admin</h1>
<p class="muted">
    <?= (int) $counts['projects'] ?> projects ·
    <?= (int) $counts['publishedArticles'] ?> published /
    <?= (int) $counts['articles'] ?> total articles
</p>
<ul class="list" style="margin-top: 1.5rem;">
    <li><a href="/admin/projects">Manage projects</a></li>
    <li><a href="/admin/articles">Manage articles</a></li>
</ul>
<form method="post" action="/admin/logout" style="margin-top: 2rem;">
    <?php require dirname(__DIR__, 2) . '/partials/csrf.php'; ?>
    <button class="btn" type="submit">Sign out</button>
</form>