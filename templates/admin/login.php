<h1>Admin login</h1>
<?php if (!empty($error)): ?>
    <div class="error"><?= App\Http\View::e($error) ?></div>
<?php endif; ?>
<form method="post" action="/admin/login">
    <?php require dirname(__DIR__, 2) . '/partials/csrf.php'; ?>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">
    <button class="btn btn-primary" type="submit">Sign in</button>
</form>