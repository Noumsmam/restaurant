<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes du restaurant</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <h1>Gestion des commandes</h1>
                <p>Consultez les commandes du restaurant et leur statut.</p>
            </div>
            <nav class="page-actions" aria-label="Actions principales">
                <a class="button-link" href="/commande">+ Créer une commande</a>
                <!-- <?php if ($user['id_role'] === 1) { ?>
                    <a class="button-link button-link-secondary" href="/dashboard">Tableau de bord</a>
                    <a class="button-link button-link-secondary" href="/plat">Gérer les plats</a>
                    <a class="button-link button-link-secondary" href="/corbeille">Corbeille</a>
                <?php } ?> -->
            </nav>
        </header>

        <?php if (($_GET['paiement'] ?? '') === 'success'): ?>
            <p class="notice success" role="status">La commande a été marquée comme payée.</p>
        <?php elseif (($_GET['paiement'] ?? '') === 'recette_manquante'): ?>
            <p class="notice error" role="alert">Paiement impossible : la recette d’au moins un plat de la commande n’est pas configurée.</p>
        <?php elseif (($_GET['paiement'] ?? '') === 'indisponible'): ?>
            <p class="notice error" role="alert">Cette commande n’existe pas ou n’est plus en attente.</p>
        <?php endif; ?>
        <?php if (($_GET['modification'] ?? '') === 'success'): ?>
            <p class="notice success" role="status">La commande a bien été modifiée.</p>
        <?php elseif (($_GET['modification'] ?? '') === 'indisponible'): ?>
            <p class="notice error" role="alert">Cette commande est introuvable ou n’a pas pu être modifiée.</p>
        <?php endif; ?>

        <section class="panel" data-pagination-container>
            <div class="section-heading">
                <div>
                    <h2>Commandes enregistrées</h2>
                    <p><?= count($listeCommande) ?> commande<?= count($listeCommande) === 1 ? '' : 's' ?></p>
                </div>
            </div>

            <?php if ($listeCommande === []): ?>
                <p class="empty-state">Aucune commande pour le moment. Créez votre première commande.</p>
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
                                    <th scope="row"><a href="/commande/<?= $row['id'] ?>"><?= $escape($row['id']) ?></a></th>
                                    <td>Table <?= $escape($row['id_table']) ?></td>
                                    <td><span class="status-badge"><?= $escape($row['libelle']) ?></span></td>
                                    <td><?= $escape($row['date_commande']) ?></td>
                                    <td>
                                        <a class="action-link" href="/commande/modifier/<?= $escape($row['id']) ?>">Modifier</a>
                                        <?php if ($user['id_role'] === 1): ?>
                                            <form class="action-form" method="post" action="/commande/supprimer/<?= $escape($row['id']) ?>"
                                                onsubmit="return confirm('Déplacer cette commande dans la corbeille ?');">
                                                <button class="action-link action-link-danger" type="submit">Supprimer</button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($row['libelle'] === 'En attente'): ?>
                                            <form class="payment-form" method="post" action="/payer">
                                                <input type="hidden" name="id" value="<?= $escape($row['id']) ?>">
                                                <button class="action-link" type="submit">Payer</button>
                                            </form>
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
