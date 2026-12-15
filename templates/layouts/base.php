<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Http\View::e($title ?? 'Knowledge base') ?></title>
    <style>
        :root {
            color-scheme: light;
            --text: #1a1a1a;
            --muted: #5c5c5c;
            --border: #e4e4e4;
            --accent: #1d4ed8;
            --bg: #fafafa;
        }
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            line-height: 1.55;
            margin: 0;
            color: var(--text);
            background: var(--bg);
        }
        a { color: var(--accent); text-decoration: none; }
        a:hover { text-decoration: underline; }
        header {
            background: #fff;
            border-bottom: 1px solid var(--border);
        }
        .wrap {
            max-width: 48rem;
            margin: 0 auto;
            padding: 0 1.25rem;
        }
        nav {
            display: flex;
            gap: 1rem;
            align-items: center;
            min-height: 3.25rem;
            font-size: 0.95rem;
        }
        nav .brand { font-weight: 600; margin-right: auto; color: var(--text); }
        main { padding: 2rem 0 3rem; }
        h1 { font-size: 1.75rem; margin: 0 0 0.75rem; }
        .muted { color: var(--muted); font-size: 0.9rem; }
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1rem 1.1rem;
            margin-bottom: 0.75rem;
        }
        .card h2 { font-size: 1.1rem; margin: 0 0 0.35rem; }
        .list { list-style: none; padding: 0; margin: 0; }
        .list li { margin-bottom: 0.5rem; }
        .body-text { white-space: pre-wrap; }
        form label { display: block; font-weight: 500; margin: 1rem 0 0.35rem; }
        input[type=text], input[type=password], textarea, select {
            width: 100%;
            font: inherit;
            padding: 0.5rem 0.6rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: #fff;
        }
        textarea { min-height: 8rem; resize: vertical; }
        .btn {
            display: inline-block;
            margin-top: 1.25rem;
            padding: 0.45rem 0.9rem;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: #fff;
            font: inherit;
            cursor: pointer;
        }
        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .error {
            color: #b91c1c;
            background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 0.6rem 0.75rem;
            border-radius: 6px;
            margin-top: 1rem;
        }
        .field-error {
            color: #b91c1c;
            font-size: 0.85rem;
            margin: 0.25rem 0 0;
            font-weight: 400;
        }
        input[aria-invalid=true], textarea[aria-invalid=true], select[aria-invalid=true] {
            border-color: #f87171;
        }
        .badge {
            display: inline-block;
            font-size: 0.75rem;
            padding: 0.1rem 0.45rem;
            border-radius: 999px;
            background: #e5e7eb;
            color: #374151;
        }
        .badge-published { background: #dcfce7; color: #166534; }
        .auth-grid {
            display: grid;
            gap: 1rem;
            margin-top: 1.25rem;
        }
        @media (min-width: 40rem) {
            .auth-grid { grid-template-columns: 1fr 1fr; }
        }
        .auth-grid .card h2 {
            font-size: 1.15rem;
            margin: 0 0 0.75rem;
        }
        .auth-grid form label:first-of-type { margin-top: 0; }
    </style>
</head>
<body>
<header>
    <div class="wrap">
        <nav>
            <a class="brand" href="/">Knowledge base</a>
            <a href="/projects">Projects</a>
            <a href="/articles">Articles</a>
            <a href="/admin">Admin</a>
        </nav>
    </div>
</header>
<main>
    <div class="wrap">
        <?= $content ?? '' ?>
    </div>
</main>
</body>
</html>