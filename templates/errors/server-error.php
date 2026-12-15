<h1>Server error</h1>
<p class="muted">Something went wrong.</p>
<?php if (!empty($detail)): ?>
    <pre class="muted" style="white-space:pre-wrap;"><?= App\Http\View::e($detail) ?></pre>
<?php endif; ?>
<p><a href="/">Go home</a></p>