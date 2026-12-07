<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes du restaurant</title>
    <link rel="stylesheet" href="/css/topbar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <h1>Gestion des commandes</h1>
                <p>Consultez les commandes du restaurant et leur statut.</p>
            </div>
                <a class="button-link" href="/commande">+ Créer une commande</a>
            <?php if ($user['id_role'] === 1) { ?>
                <a class="button-link" href="/dashboard">Tableau de bord</a>
                <a class="button-link" href="/plat">Gérer les plats</a>
            <?php } ?>
        </header>

        <section class="panel">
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
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">N° commande</th>
                                <th scope="col">Table</th>
                                <th scope="col">Statut</th>
                                <th scope="col">Date</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listeCommande as $row): ?>
                                <tr>
                                    <th scope="row"><a href="/commande/<?= $row['id'] ?>"><?= $escape($row['id']) ?></a></th>
                                    <td>Table <?= $escape($row['id_table']) ?></td>
                                    <td><span class="status-badge"><?= $escape($row['libelle']) ?></span></td>
                                    <td><?= $escape($row['date_commande']) ?></td>
                                    <td>
                                        <?php if ($user['id_role'] === 1){ ?>
                                            <a class="action-link" href="/commande/supprimer/<?= $escape($row['id']) ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">Supprimer</a>
                                        <?php } ?>
                                        <?php if ($user['id_role'] === 2){ ?>
                                            <a class="action-link" href="/payer?id=<?= $escape($row['id']) ?>">Payer</a>
                                        <?php } ?>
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
