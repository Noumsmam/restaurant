<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corbeille | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <!-- <a class="back-link" href="/home">← Retour aux commandes</a> -->
                <h1>Corbeille</h1>
                <p>Les commandes et plats supprimés peuvent être restaurés ici.</p>
            </div>
        </header>

        <?php if ($restauration === 'success'): ?>
            <p class="notice success" role="status">L’élément a été restauré.</p>
        <?php elseif ($restauration === 'indisponible'): ?>
            <p class="notice error" role="alert">Cet élément n’est plus dans la corbeille.</p>
        <?php endif; ?>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Commandes supprimées</h2>
                    <p><?= count($commandes) ?> commande<?= count($commandes) === 1 ? '' : 's' ?></p>
                </div>
            </div>
            <?php if ($commandes === []): ?>
                <p class="empty-state">Aucune commande dans la corbeille.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">N° commande</th>
                                <th scope="col">Table</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Date de commande</th>
                                <th scope="col">Supprimée le</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commandes as $commande): ?>
                                <tr>
                                    <th scope="row">#<?= $escape($commande['id']) ?></th>
                                    <td>Table <?= $escape($commande['id_table']) ?></td>
                                    <td><?= $escape($commande['libelle']) ?></td>
                                    <td><?= $escape($commande['date_commande']) ?></td>
                                    <td><?= $escape($commande['delete_at']) ?></td>
                                    <td>
                                        <form class="action-form" method="post" action="/commande/restaurer/<?= $escape($commande['id']) ?>">
                                            <button class="action-link" type="submit">Restaurer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Plats supprimés</h2>
                    <p><?= count($plats) ?> plat<?= count($plats) === 1 ? '' : 's' ?></p>
                </div>
            </div>
            <?php if ($plats === []): ?>
                <p class="empty-state">Aucun plat dans la corbeille.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Plat</th>
                                <th scope="col">Catégorie</th>
                                <th scope="col">Prix</th>
                                <th scope="col">Supprimé le</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($plats as $plat): ?>
                                <tr>
                                    <th scope="row"><?= $escape($plat['libelle']) ?></th>
                                    <td><?= $escape($plat['categorie']) ?></td>
                                    <td><?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar</td>
                                    <td><?= $escape($plat['delete_at']) ?></td>
                                    <td>
                                        <form class="action-form" method="post" action="/plat/restaurer/<?= $escape($plat['id']) ?>">
                                            <button class="action-link" type="submit">Restaurer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
