<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <!-- <a class="back-link" href="/dashboard">← Retour au tableau de bord</a> -->
                <h1>Stock</h1>
                <p>Consultez les quantités d’ingrédients disponibles.</p>
            </div>
        </header>

        <section class="panel" aria-labelledby="stock-title" data-pagination-container>
            <div class="section-heading">
                <div>
                    <h2 id="stock-title">Ingrédients en stock</h2>
                    <p>Les quantités tiennent compte des approvisionnements et des commandes payées.</p>
                </div>
                <div class="page-actions">
                    <a class="button-link button-link-secondary" href="/historique-mouvements-stock">Historique des mouvements</a>
                    <a class="button-link" href="/stock/charger">Charger le stock</a>
                </div>
            </div>

            <?php if ($stocks !== []): ?>
                <div class="panel order-settings" aria-label="Recherche dans le stock">
                    <div class="field">
                        <label for="recherche-stock">Rechercher un ingrédient</label>
                        <input type="search" id="recherche-stock" placeholder="Nom de l’ingrédient">
                    </div>
                </div>
            <?php endif; ?>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Ingrédients</th>
                            <th scope="col">Quantité</th>
                            <th scope="col">Unité</th>
                        </tr>
                    </thead>
                    <tbody data-pagination-list>
                        <?php foreach ($stocks as $stock): ?>
                            <?php $stockAlerte = (float) $stock['total_quantite'] <= (float) $stock['alerte_stock']; ?>
                            <tr class="<?= $stockAlerte ? 'stock-alert' : '' ?>" data-pagination-item
                                data-search="<?= htmlspecialchars($stock['libelle'], ENT_QUOTES, 'UTF-8') ?>">
                                <th scope="row">
                                    <?= htmlspecialchars($stock['libelle']) ?>
                                    <?php if ($stockAlerte): ?>
                                        <span class="stock-alert-label">— Stock bas</span>
                                    <?php endif; ?>
                                </th>
                                <td><?= htmlspecialchars($stock['total_quantite']) ?></td>
                                <td><?= htmlspecialchars($stock['unite']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="empty-state" id="stock-empty-state" hidden>Aucun ingrédient ne correspond à votre recherche.</p>
            </div>
            <?php if ($stocks !== []): ?>
                <nav class="pagination" data-pagination-controls aria-label="Pagination des stocks"></nav>
            <?php endif; ?>
        </section>
    </main>
    <script src="/js/stock.js" defer></script>
</body>
</html>
