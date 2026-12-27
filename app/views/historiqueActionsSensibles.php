<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$paginationUrl = static fn(int $targetPage): string => '/historique-actions-sensibles?' . http_build_query([
    'page' => $targetPage,
]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des actions | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="dashboard-page">
        <header class="dashboard-header">
            <div>
                <a class="back-link" href="/dashboard">← Retour au tableau de bord</a>
                <p class="eyebrow">Administration</p>
                <h1>Historique des actions sensibles</h1>
                <p class="dashboard-subtitle">Connexions et suppressions effectuées dans l’application.</p>
            </div>
        </header>

        <section class="orders-panel" aria-labelledby="history-title">
            <div class="orders-heading">
                <div>
                    <p class="eyebrow">Journal d’audit</p>
                    <h2 id="history-title">Actions enregistrées</h2>
                </div>
                <span class="orders-count"><?= number_format($totalActions, 0, ',', ' ') ?> au total</span>
            </div>

            <?php if ($actions === []): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">—</span>
                    <p>Aucune action sensible n’a encore été enregistrée.</p>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table data-sortable>
                        <thead>
                            <tr>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Utilisateur</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">E-mail</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Type d’action</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="date">Date et heure</button></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($actions as $action): ?>
                                <tr>
                                    <td><?= $escape($action['prenom'] . ' ' . $action['nom']) ?></td>
                                    <td><?= $escape($action['email']) ?></td>
                                    <td><span class="status-badge"><?= $escape($action['type_action'] ?? 'Inconnu') ?></span></td>
                                    <td><?= $escape($action['date_action']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($nombrePages > 1): ?>
                    <nav class="pagination" aria-label="Pagination de l’historique">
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
