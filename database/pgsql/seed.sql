INSERT INTO admin_users (id, username, password_hash, created_at) VALUES
    ('u11111111111111111111111111111111', 'admin', '$2y$12$cwMAd8W8u5OKeBsQK3AP1OmdHV4ytgrlzu2NixvC2g1JJxlM3/jeO', '2025-01-01 00:00:00+00');

INSERT INTO projects (id, slug, title, summary, body, created_at, updated_at) VALUES
    ('p11111111111111111111111111111111', 'internal-wiki', 'Internal wiki', 'Team documentation and runbooks.', 'This project collects operational guides for our PHP services.', '2025-01-10 09:00:00+00', '2025-01-10 09:00:00+00'),
    ('p22222222222222222222222222222222', 'sample-api', 'Sample API', 'Reference REST API built without a framework.', 'Endpoints, deployment notes, and troubleshooting for the sample API.', '2025-02-01 12:00:00+00', '2025-02-01 12:00:00+00');

INSERT INTO articles (id, slug, title, summary, body, project_id, published_at, created_at, updated_at) VALUES
    ('a11111111111111111111111111111111', 'welcome', 'Welcome to the knowledge base', 'What this sample demonstrates.', 'Browse projects and articles from the public site. Sign in to the admin area to create and edit content.', NULL, '2025-03-01 08:00:00+00', '2025-03-01 08:00:00+00', '2025-03-01 08:00:00+00'),
    ('a22222222222222222222222222222222', 'routing-overview', 'Routing overview', 'Declarative routes and controllers.', 'Routes live in config/routes.php. The router resolves {slug} placeholders and dispatches to container-built controllers.', 'p22222222222222222222222222222222', '2025-03-02 10:00:00+00', '2025-03-02 10:00:00+00', '2025-03-02 10:00:00+00'),
    ('a33333333333333333333333333333333', 'deployment-checklist', 'Deployment checklist', 'Steps before going live.', '1. Run migrations. 2. Set ADMIN_PASSWORD_HASH. 3. Point the web server to public/.', 'p11111111111111111111111111111111', '2025-03-03 11:30:00+00', '2025-03-03 11:30:00+00', '2025-03-03 11:30:00+00'),
    ('a44444444444444444444444444444444', 'draft-article', 'Draft article (admin only)', 'Not visible on the public site.', 'This article has no published_at timestamp.', NULL, NULL, '2025-03-04 14:00:00+00', '2025-03-04 14:00:00+00');