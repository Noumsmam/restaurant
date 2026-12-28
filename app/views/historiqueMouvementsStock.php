<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formatQuantity = static function (float $quantity): string {
    return rtrim(rtrim(number_format($quantity, 3, ',', ' '), '0'), ',');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des mouvements de stock | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/stock">← Retour au stock</a>
                <h1>Historique des mouvements de stock</h1>
                <p>Consultez les approvisionnements et les sorties liées aux commandes payées.</p>
            </div>
        </header>

        <section class="panel" aria-labelledby="stock-movements-title" data-pagination-container>
            <div class="section-heading">
                <div>
                    <h2 id="stock-movements-title">Mouvements enregistrés</h2>
                </div>
            </div>

            <?php if ($mouvements === []): ?>
                <p class="empty-state">Aucun mouvement de stock n’a encore été enregistré.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Date</th>
                                <th scope="col">Ingrédient</th>
                                <th scope="col">Type</th>
                                <th scope="col">Quantité</th>
                                <th scope="col">Montant</th>
                            </tr>
                        </thead>
                        <tbody data-pagination-list>
                            <?php foreach ($mouvements as $mouvement): ?>
                                <?php
                                $quantite = (float) $mouvement['quantite'];
                                $estSortie = $quantite < 0;
                                ?>
                                <tr data-pagination-item>
                                    <td><?= $escape($mouvement['date']) ?></td>
                                    <th scope="row"><?= $escape($mouvement['ingredient_libelle']) ?></th>
                                    <td class="<?= $estSortie ? 'stock-movement-exit' : 'stock-movement-entry' ?>">
                                        <?= $estSortie ? 'Sortie' : 'Approvisionnement' ?>
                                    </td>
                                    <td><?= $escape($formatQuantity($quantite)) ?></td>
                                    <td>
                                        <?= $mouvement['montant'] === null
                                            ? '—'
                                            : $escape(number_format((float) $mouvement['montant'], 0, ',', ' ') . ' Ar') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <nav class="pagination" data-pagination-controls aria-label="Pagination des mouvements de stock"></nav>
            <?php endif; ?>
        </section>
    </main>
    <?php if ($mouvements !== []): ?>
        <script src="/js/table-pagination.js" defer></script>
    <?php endif; ?>
</body>
</html>
