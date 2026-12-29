<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$paginationUrl = static fn(int $targetPage): string => '/historique-changements-commandes?' . http_build_query([
    'page' => $targetPage,
]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des commandes | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="dashboard-page">
        <header class="dashboard-header">
            <div>
                <!-- <a class="back-link" href="/dashboard">← Retour au tableau de bord</a>
                <p class="eyebrow">Administration</p> -->
                <h1>Historique des changements de commande</h1>
                <p class="dashboard-subtitle">Consultez les changements de statut, leur date et l’utilisateur associé.</p>
            </div>
        </header>

        <section class="orders-panel" aria-labelledby="history-title">
            <div class="orders-heading">
                <div>
                    <p class="eyebrow">Suivi des commandes</p>
                    <h2 id="history-title">Changements enregistrés</h2>
                </div>
                <span class="orders-count"><?= number_format($totalChangements, 0, ',', ' ') ?> au total</span>
            </div>

            <?php if ($changements === []): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">—</span>
                    <p>Aucun changement de statut n’a encore été enregistré.</p>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table data-sortable>
                        <thead>
                            <tr>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">N° commande</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Table</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Statut</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Utilisateur</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="date">Date et heure</button></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($changements as $changement): ?>
                                <tr>
                                    <th scope="row"><a href="/commande/<?= $escape($changement['id_commande']) ?>">#<?= $escape($changement['id_commande']) ?></a></th>
                                    <td><?= $escape($changement['table_libelle']) ?></td>
                                    <td><span class="status-badge"><?= $escape($changement['statut']) ?></span></td>
                                    <td><?= $escape($changement['prenom'] . ' ' . $changement['nom']) ?></td>
                                    <td><?= $escape($changement['date_changement']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($nombrePages > 1): ?>
                    <nav class="pagination" aria-label="Pagination de l’historique des commandes">
                        <?php if ($page > 1): ?>
                            <a class="pagination-link" href="<?= $escape($paginationUrl($page - 1)) ?>">Précédent</a>
                        <?php endif; ?>
                        <span>Page <?= $page ?> sur <?= $nombrePages ?></span>
                        <?php if ($page < $nombrePages): ?>
                            <a class="pagination-link" href="<?= $escape($paginationUrl($page + 1)) ?>">Suivant</a>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
    <script src="/js/table-sort.js" defer></script>
</body>
</html>
