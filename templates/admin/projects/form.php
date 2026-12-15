<?php
/** @var App\Domain\Knowledge\Project|null $project */
/** @var array<string, string>|null $form */
$val = static function (string $key, string $default = '') use ($project, $form): string {
    if (is_array($form) && array_key_exists($key, $form)) {
        return $form[$key];
    }
    if ($project !== null) {
        return match ($key) {
            'title' => $project->title,
            'slug' => $project->slug,
            'summary' => $project->summary,
            'body' => $project->body,
            default => $default,
        };
    }

    return $default;
};
?>
<h1><?= $project === null ? 'New project' : 'Edit project' ?></h1>
<?php if (!empty($error)): ?>
    <div class="error"><?= App\Http\View::e($error) ?></div>
<?php endif; ?>
<form method="post" action="<?= $project === null ? '/admin/projects/new' : '/admin/projects/' . App\Http\View::e($project->id) . '/edit' ?>">
    <?php require dirname(__DIR__, 2) . '/partials/csrf.php'; ?>
    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= App\Http\View::e($val('title')) ?>" required>
    <label for="slug">Slug (optional)</label>
    <input type="text" id="slug" name="slug" value="<?= App\Http\View::e($val('slug')) ?>" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="auto-generated from title">
    <label for="summary">Summary</label>
    <input type="text" id="summary" name="summary" value="<?= App\Http\View::e($val('summary')) ?>">
    <label for="body">Body</label>
    <textarea id="body" name="body"><?= App\Http\View::e($val('body')) ?></textarea>
    <button class="btn btn-primary" type="submit">Save</button>
</form>
<?php if ($project !== null): ?>
    <p style="margin-top: 1.5rem;"><a href="/projects/<?= App\Http\View::e($project->slug) ?>">View public page</a></p>
<?php endif; ?>
<p class="muted"><a href="/admin/projects">← Projects</a></p>