<?php
/** @var App\Domain\Knowledge\Article|null $article */
/** @var list<App\Domain\Knowledge\Project> $projects */
/** @var array<string, string>|null $form */
$val = static function (string $key, string $default = '') use ($article, $form): string {
    if (is_array($form) && array_key_exists($key, $form)) {
        return $form[$key];
    }
    if ($article !== null) {
        return match ($key) {
            'title' => $article->title,
            'slug' => $article->slug,
            'summary' => $article->summary,
            'body' => $article->body,
            'project_id' => $article->projectId ?? '',
            default => $default,
        };
    }

    return $default;
};
$published = is_array($form)
    ? (($form['publish'] ?? '') === '1')
    : ($article !== null && $article->isPublished());
?>
<h1><?= $article === null ? 'New article' : 'Edit article' ?></h1>
<?php if (!empty($error)): ?>
    <div class="error"><?= App\Http\View::e($error) ?></div>
<?php endif; ?>
<form method="post" action="<?= $article === null ? '/admin/articles/new' : '/admin/articles/' . App\Http\View::e($article->id) . '/edit' ?>">
    <?php require dirname(__DIR__, 2) . '/partials/csrf.php'; ?>
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= App\Http\View::e($val('title')) ?>" required>
    <label for="slug">Slug (optional)</label>
    <input type="text" id="slug" name="slug" value="<?= App\Http\View::e($val('slug')) ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*">
    <label for="summary">Summary</label>
    <input type="text" id="summary" name="summary" value="<?= App\Http\View::e($val('summary')) ?>">
    <label for="project_id">Project (optional)</label>
    <select id="project_id" name="project_id">
        <option value="">— None —</option>
        <?php foreach ($projects as $project): ?>
            <option value="<?= App\Http\View::e($project->id) ?>" <?= $val('project_id') === $project->id ? 'selected' : '' ?>>
                <?= App\Http\View::e($project->title) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label for="body">Body</label>
    <textarea id="body" name="body"><?= App\Http\View::e($val('body')) ?></textarea>
    <label style="display:flex;align-items:center;gap:0.5rem;font-weight:400;">
        <input type="checkbox" name="publish" value="1" <?= $published ? 'checked' : '' ?>>
        Published (visible on public site)
    </label>
    <button class="btn btn-primary" type="submit">Save</button>
</form>
<?php if ($article !== null && $article->isPublished()): ?>
    <p style="margin-top: 1.5rem;"><a href="/articles/<?= App\Http\View::e($article->slug) ?>">View public page</a></p>
<?php endif; ?>
<p class="muted"><a href="/admin/articles">← Articles</a></p>