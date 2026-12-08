<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$nombreCommandes = (int) ($stats['nombreCommandes'] ?? 0);
$chiffreAffaires = (float) ($stats['chiffreAffaires'] ?? 0);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord | Resto</title>
    <link rel="stylesheet" href="/css/topbar.css">
    <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="dashboard-page">
        <header class="dashboard-header">
            <div>
                <p class="eyebrow">Vue d’ensemble · <?= date('d/m/Y') ?></p>
                <h1>Tableau de bord</h1>
                <p class="dashboard-subtitle">Suivez l’activité de votre restaurant aujourd’hui.</p>
            </div>
            <div class="dashboard-actions">
                <a class="button button-primary" href="/commande">+ Nouvelle commande</a>
                <?php if (($user['id_role'] ?? null) === 1): ?>
                    <a class="button button-secondary" href="/plat">Gérer les plats</a>
                <?php endif; ?>
            </div>
        </header>

        <section class="summary-grid" aria-label="Indicateurs du jour">
            <article class="summary-card revenue-card">
                <div class="summary-card-heading">
                    <span class="summary-icon revenue-icon" aria-hidden="true">Ar</span>
                    <span class="summary-period">Aujourd’hui</span>
                </div>
                <p class="summary-label">Chiffre d’affaires du jour</p>
                <p class="summary-value"><?= number_format($chiffreAffaires, 0, ',', ' ') ?> <span>Ar</span></p>
                <p class="summary-caption">Calculé à partir des plats commandés aujourd’hui</p>
            </article>

            <article class="summary-card orders-card">
                <div class="summary-card-heading">
                    <span class="summary-icon orders-icon" aria-hidden="true">#</span>
                    <span class="summary-period">Aujourd’hui</span>
                </div>
                <p class="summary-label">Commandes reçues</p>
                <p class="summary-value"><?= number_format($nombreCommandes, 0, ',', ' ') ?></p>
                <p class="summary-caption">Commande<?= $nombreCommandes === 1 ? '' : 's' ?> enregistrée<?= $nombreCommandes === 1 ? '' : 's' ?> aujourd’hui</p>
            </article>
        </section>

        <section class="orders-panel" aria-labelledby="orders-title" data-pagination-container>
            <div class="orders-heading">
                <div>
                    <p class="eyebrow">Suivi des ventes</p>
                    <h2 id="orders-title">Commandes enregistrées</h2>
                </div>
                <span class="orders-count"><?= count($listeCommande) ?> au total</span>
            </div>

            <?php if ($listeCommande === []): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">—</span>
                    <p>Aucune commande pour le moment.</p>
                    <a class="text-link" href="/commande">Créer la première commande</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table data-sortable>
                        <thead>
                            <tr>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">N° commande</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Table</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Statut</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="date">Date</button></th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody data-pagination-list>
                            <?php foreach ($listeCommande as $row): ?>
                                <tr data-pagination-item>
                                    <th scope="row"><a class="order-number" href="/commande/<?= $escape($row['id']) ?>">#<?= $escape($row['id']) ?></a></th>
                                    <td>Table <?= $escape($row['id_table']) ?></td>
                                    <td><span class="status-badge"><?= $escape($row['libelle']) ?></span></td>
                                    <td><?= $escape($row['date_commande']) ?></td>
                                    <td>
                                        <?php if (($user['id_role'] ?? null) === 1): ?>
                                            <a class="action-link action-link-danger" href="/commande/supprimer/<?= $escape($row['id']) ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">Supprimer</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <nav class="pagination" data-pagination-controls aria-label="Pagination des commandes"></nav>
            <?php endif; ?>
        </section>
    </main>
    <script src="/js/table-sort.js" defer></script>
    <script src="/js/table-pagination.js" defer></script>
</body>
</html>
