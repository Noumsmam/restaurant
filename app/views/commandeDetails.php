<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$commande = $details['commande'] ?? null;
$lignes = $details['lignes'] ?? [];
$total = 0;

foreach ($lignes as $ligne) {
    $total += (float) $ligne['prix_unitaire'] * (int) $ligne['quantite'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $commande ? 'Commande #' . $escape($commande['id']) : 'Commande introuvable' ?> | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="javascript:history.back()">← Retour</a>
                <h1>Détails de la commande</h1>
            </div>
            <?php if ($commande !== null): ?>
                <span class="status-badge"><?= $escape($commande['statut']) ?></span>
            <?php endif; ?>
        </header>

        <?php if ($commande === null): ?>
            <section class="panel">
                <p class="notice error" role="alert">Cette commande est introuvable.</p>
                <a class="button-link" href="/home">Retour à l’accueil</a>
            </section>
        <?php else: ?>
            <section class="panel" data-pagination-container>
                <div class="section-heading">
                    <div>
                        <h2>Commande #<?= $escape($commande['id']) ?></h2>
                        <p><?= $escape($commande['date_commande']) ?></p>
                    </div>
                    <p>Table <?= $escape($commande['id_table']) ?></p>
                </div>

                <div class="table-wrap">
                    <table data-sortable>
                        <thead>
                            <tr>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Plat</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Quantité</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Prix unitaire</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Sous-total</button></th>
                            </tr>
                        </thead>
                        <tbody data-pagination-list>
                            <?php if ($lignes === []): ?>
                                <tr>
                                    <td class="empty-state" colspan="4">Aucun plat dans cette commande.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lignes as $ligne): ?>
                                    <?php
                                    $quantite = (int) $ligne['quantite'];
                                    $prixUnitaire = (float) $ligne['prix_unitaire'];
                                    $sousTotal = $prixUnitaire * $quantite;
                                    ?>
                                    <tr data-pagination-item>
                                        <th scope="row"><?= $escape($ligne['plat']) ?></th>
                                        <td><?= $escape($quantite) ?></td>
                                        <td><?= number_format($prixUnitaire, 0, ',', ' ') ?> Ar</td>
                                        <td><?= number_format($sousTotal, 0, ',', ' ') ?> Ar</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($lignes !== []): ?>
                    <nav class="pagination" data-pagination-controls aria-label="Pagination des articles de la commande"></nav>
                <?php endif; ?>
            </section>

            <footer class="order-footer">
                <p>Total de la commande <strong><?= number_format($total, 0, ',', ' ') ?> Ar</strong></p>
            </footer>
        <?php endif; ?>
    </main>
    <?php if ($commande !== null && $lignes !== []): ?>
        <script src="/js/table-sort.js" defer></script>
        <script src="/js/table-pagination.js" defer></script>
    <?php endif; ?>
</body>
</html>
