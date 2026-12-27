<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <h1>Catégories</h1>
                <p>Consultez les catégories de plats.</p>
            </div>
        </header>
        <section class="panel" data-pagination-container>
            <?php if ($liste === []): ?>
                <p class="empty-state">Aucune catégorie enregistrée.</p>
            <?php else: ?>
                <ul class="category-list" data-pagination-list>
                    <?php foreach ($liste as $categorie): ?>
                        <li data-pagination-item><?= htmlspecialchars((string) $categorie['libelle'], ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
                <nav class="pagination" data-pagination-controls aria-label="Pagination des catégories"></nav>
            <?php endif; ?>
        </section>
    </main>
    <script src="/js/table-pagination.js" defer></script>
</body>
</html>