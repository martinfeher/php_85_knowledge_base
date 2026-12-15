<?php
/** @var array<string, string> $registerErrors */
/** @var array<string, string> $registerForm */

$registerErrors ??= [];
$registerForm ??= [];
$loginUsername ??= '';

$registerFieldError = static function (string $field) use ($registerErrors): string {
    $message = $registerErrors[$field] ?? '';

    return $message === '' ? '' : '<p class="field-error" id="register-' . App\Http\View::e($field) . '-error">' . App\Http\View::e($message) . '</p>';
};
$registerVal = static function (string $key, string $default = '') use ($registerForm): string {
    return $registerForm[$key] ?? $default;
};
?>
<h1>Admin</h1>
<p class="muted">Sign in with an existing account or register a new admin user.</p>

<div class="auth-grid">
    <section class="card">
        <h2>Sign in</h2>
        <?php if (!empty($loginError)): ?>
            <div class="error" role="alert"><?= App\Http\View::e($loginError) ?></div>
        <?php endif; ?>
        <form method="post" action="/admin/login">
            <?php require dirname(__DIR__) . '/partials/csrf.php'; ?>
            <label for="login-username">Username</label>
            <input
                type="text"
                id="login-username"
                name="username"
                value="<?= App\Http\View::e($loginUsername) ?>"
                autocomplete="username"
                required
                minlength="3"
                maxlength="50"
                pattern="[a-zA-Z0-9_]+"
            >
            <label for="login-password">Password</label>
            <input
                type="password"
                id="login-password"
                name="password"
                required
                autocomplete="current-password"
            >
            <button class="btn btn-primary" type="submit">Sign in</button>
        </form>
    </section>

    <section class="card" id="register">
        <h2>Register</h2>
        <?php if (!empty($registerError)): ?>
            <div class="error" role="alert"><?= App\Http\View::e($registerError) ?></div>
        <?php endif; ?>
        <form method="post" action="/admin/register" novalidate>
            <?php require dirname(__DIR__) . '/partials/csrf.php'; ?>
            <label for="register-username">Username</label>
            <?= $registerFieldError('username') ?>
            <input
                type="text"
                id="register-username"
                name="username"
                value="<?= App\Http\View::e($registerVal('username')) ?>"
                autocomplete="username"
                required
                minlength="3"
                maxlength="50"
                pattern="[a-zA-Z0-9_]+"
                aria-invalid="<?= isset($registerErrors['username']) ? 'true' : 'false' ?>"
            >
            <label for="register-password">Password</label>
            <?= $registerFieldError('password') ?>
            <input
                type="password"
                id="register-password"
                name="password"
                required
                minlength="8"
                autocomplete="new-password"
                aria-invalid="<?= isset($registerErrors['password']) ? 'true' : 'false' ?>"
            >
            <label for="register-password-confirm">Confirm password</label>
            <?= $registerFieldError('password_confirm') ?>
            <input
                type="password"
                id="register-password-confirm"
                name="password_confirm"
                required
                minlength="8"
                autocomplete="new-password"
                aria-invalid="<?= isset($registerErrors['password_confirm']) ? 'true' : 'false' ?>"
            >
            <button class="btn btn-primary" type="submit">Create account</button>
        </form>
    </section>
</div>