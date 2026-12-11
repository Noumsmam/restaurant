<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$nombreCommandes = (int) ($stats['nombreCommandes'] ?? 0);
$chiffreAffaires = (float) ($stats['chiffreAffaires'] ?? 0);
$periode = $dateDebut === $dateFin ? $dateDebut : $dateDebut . ' au ' . $dateFin;
$paginationUrl = static fn(int $targetPage): string => '/dashboard?' . http_build_query([
    'date_debut' => $dateDebut,
    'date_fin' => $dateFin,
    'page' => $targetPage,
]);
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
                <a class="back-link" href="/home">← Retour à l’accueil</a>
                <h1>Tableau de bord</h1>
                <p class="dashboard-subtitle">Suivez l’activité de votre restaurant sur une période.</p>
                <p class="eyebrow">Vue d’ensemble · <?= $escape($periode) ?></p>
            </div>
            <div class="dashboard-actions">
                <a class="button button-primary" href="/commande">+ Nouvelle commande</a>
                <?php if (($user['id_role'] ?? null) === 1): ?>
                    <a class="button button-secondary" href="/plat">Gérer les plats</a>
                    <a class="button button-secondary" href="/corbeille">Corbeille</a>
                    <a class="button button-secondary" href="/historique-actions-sensibles">Historique des actions</a>
                    <a class="button button-secondary" href="/historique-changements-commandes">Historique des commandes</a>
                <?php endif; ?>
            </div>
        </header>

        <section class="date-filter" aria-label="Filtrer par période">
            <form method="get" action="/dashboard" class="date-filter-form">
                <div class="date-filter-field">
                    <label for="date-debut">Du</label>
                    <input id="date-debut" name="date_debut" type="date" value="<?= $escape($dateDebut) ?>" required>
                </div>
                <div class="date-filter-field">
                    <label for="date-fin">Au</label>
                    <input id="date-fin" name="date_fin" type="date" value="<?= $escape($dateFin) ?>" required>
                </div>
                <button class="button button-primary" type="submit">Afficher</button>
                <a class="button button-secondary" href="/dashboard">Aujourd’hui</a>
            </form>
            <?php if ($erreurDate !== null): ?>
                <p class="date-filter-error" role="alert"><?= $escape($erreurDate) ?></p>
            <?php endif; ?>
        </section>

        <section class="summary-grid" aria-label="Indicateurs de la période">
            <article class="summary-card revenue-card">
                <div class="summary-card-heading">
                    <span class="summary-icon revenue-icon" aria-hidden="true">Ar</span>
                    <span class="summary-period"><?= $escape($periode) ?></span>
                </div>
                <p class="summary-label">Chiffre d’affaires</p>
                <p class="summary-value"><?= number_format($chiffreAffaires, 0, ',', ' ') ?> <span>Ar</span></p>
                <p class="summary-caption">Calculé à partir des commandes de la période sélectionnée</p>
            </article>

            <article class="summary-card orders-card">
                <div class="summary-card-heading">
                    <span class="summary-icon orders-icon" aria-hidden="true">#</span>
                    <span class="summary-period"><?= $escape($periode) ?></span>
                </div>
                <p class="summary-label">Commandes reçues</p>
                <p class="summary-value"><?= number_format($nombreCommandes, 0, ',', ' ') ?></p>
                <p class="summary-caption">Commande<?= $nombreCommandes === 1 ? '' : 's' ?> enregistrée<?= $nombreCommandes === 1 ? '' : 's' ?> sur cette période</p>
            </article>
        </section>

        <section class="orders-panel" aria-labelledby="orders-title">
            <div class="orders-heading">
                <div>
                    <p class="eyebrow">Suivi des ventes</p>
                    <h2 id="orders-title">Commandes enregistrées</h2>
                </div>
                <span class="orders-count"><?= number_format($totalCommandes, 0, ',', ' ') ?> au total</span>
            </div>

            <?php if ($listeCommande === [] && $erreurDate === null): ?>
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">—</span>
                    <p>Aucune commande sur cette période.</p>
                </div>
            <?php elseif ($listeCommande !== []): ?>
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
                        <tbody>
                            <?php foreach ($listeCommande as $row): ?>
                                <tr>
                                    <th scope="row"><a class="order-number" href="/commande/<?= $escape($row['id']) ?>">#<?= $escape($row['id']) ?></a></th>
                                    <td>Table <?= $escape($row['id_table']) ?></td>
                                    <td><span class="status-badge"><?= $escape($row['libelle']) ?></span></td>
                                    <td><?= $escape($row['date_commande']) ?></td>
                                    <td>
                                        <?php if (($user['id_role'] ?? null) === 1): ?>
                                            <form class="action-form" method="post" action="/commande/supprimer/<?= $escape($row['id']) ?>"
                                                onsubmit="return confirm('Déplacer cette commande dans la corbeille ?');">
                                                <button class="action-link action-link-danger" type="submit">Supprimer</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($nombrePages > 1): ?>
                    <nav class="pagination" aria-label="Pagination des commandes">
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
