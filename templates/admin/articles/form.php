<?php
/** @var App\Domain\Knowledge\Article|null $article */
/** @var list<App\Domain\Knowledge\Project> $projects */
/** @var array<string, string>|null $form */
/** @var array<string, string> $errors */
use App\Domain\Knowledge\ArticleStatus;

$form ??= null;
$errors ??= [];

$fieldError = static function (string $field) use ($errors): string {
    $message = $errors[$field] ?? '';

    return $message === '' ? '' : '<p class="field-error" id="' . App\Http\View::e($field) . '-error">' . App\Http\View::e($message) . '</p>';
};
$val = static function (string $key, string $default = '') use ($article, $form): string {
    if (is_array($form) && array_key_exists($key, $form)) {
        return $form[$key];
    }
    if (is_array($form) && $key === 'content' && array_key_exists('body', $form)) {
        return $form['body'];
    }
    if ($article !== null) {
        return match ($key) {
            'title' => $article->title,
            'slug' => $article->slug,
            'summary' => $article->summary,
            'content', 'body' => $article->body,
            'project_id' => $article->projectId ?? '',
            'status' => ArticleStatus::fromPublishedFlag($article->isPublished())->value,
            default => $default,
        };
    }

    if ($key === 'status') {
        return ArticleStatus::Draft->value;
    }

    return $default;
};
?>
<h1><?= $article === null ? 'New article' : 'Edit article' ?></h1>
<?php if (!empty($error)): ?>
    <div class="error" role="alert"><?= App\Http\View::e($error) ?></div>
<?php endif; ?>
<form method="post" action="<?= $article === null ? '/admin/articles/new' : '/admin/articles/' . App\Http\View::e($article->id) . '/edit' ?>" novalidate>
    <?php require dirname(__DIR__, 2) . '/partials/csrf.php'; ?>
    <label for="title">Title</label>
    <?= $fieldError('title') ?>
    <input
        type="text"
        id="title"
        name="title"
        value="<?= App\Http\View::e($val('title')) ?>"
        maxlength="255"
        required
        aria-invalid="<?= isset($errors['title']) ? 'true' : 'false' ?>"
        <?= isset($errors['title']) ? 'aria-describedby="title-error"' : '' ?>
    >
    <label for="content">Content</label>
    <?= $fieldError('content') ?>
    <textarea
        id="content"
        name="content"
        required
        maxlength="50000"
        aria-invalid="<?= isset($errors['content']) ? 'true' : 'false' ?>"
        <?= isset($errors['content']) ? 'aria-describedby="content-error"' : '' ?>
    ><?= App\Http\View::e($val('content')) ?></textarea>
    <label for="status">Status</label>
    <?= $fieldError('status') ?>
    <select
        id="status"
        name="status"
        required
        aria-invalid="<?= isset($errors['status']) ? 'true' : 'false' ?>"
        <?= isset($errors['status']) ? 'aria-describedby="status-error"' : '' ?>
    >
        <?php foreach (ArticleStatus::cases() as $status): ?>
            <option value="<?= App\Http\View::e($status->value) ?>" <?= $val('status') === $status->value ? 'selected' : '' ?>>
                <?= $status === ArticleStatus::Published ? 'Published (visible on public site)' : 'Draft' ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label for="summary">Summary (optional)</label>
    <?= $fieldError('summary') ?>
    <input type="text" id="summary" name="summary" value="<?= App\Http\View::e($val('summary')) ?>" maxlength="500">
    <label for="slug">Slug (optional)</label>
    <?= $fieldError('slug') ?>
    <input type="text" id="slug" name="slug" value="<?= App\Http\View::e($val('slug')) ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*">
    <label for="project_id">Project (optional)</label>
    <select id="project_id" name="project_id">
        <option value="">— None —</option>
        <?php foreach ($projects as $project): ?>
            <option value="<?= App\Http\View::e($project->id) ?>" <?= $val('project_id') === $project->id ? 'selected' : '' ?>>
                <?= App\Http\View::e($project->title) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Save</button>
</form>
<?php if ($article !== null && $article->isPublished()): ?>
    <p style="margin-top: 1.5rem;"><a href="/articles/<?= App\Http\View::e($article->slug) ?>">View public page</a></p>
<?php endif; ?>
<p class="muted"><a href="/admin/articles">← Articles</a></p>