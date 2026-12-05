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
    <link rel="stylesheet" href="/css/topbar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/home">← Retour aux commandes</a>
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
            <section class="panel">
                <div class="section-heading">
                    <div>
                        <h2>Commande #<?= $escape($commande['id']) ?></h2>
                        <p><?= $escape($commande['date_commande']) ?></p>
                    </div>
                    <p>Table <?= $escape($commande['id_table']) ?></p>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Plat</th>
                                <th scope="col">Quantité</th>
                                <th scope="col">Prix unitaire</th>
                                <th scope="col">Sous-total</th>
                            </tr>
                        </thead>
                        <tbody>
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
                                    <tr>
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
            </section>

            <footer class="order-footer">
                <p>Total de la commande <strong><?= number_format($total, 0, ',', ' ') ?> Ar</strong></p>
            </footer>
        <?php endif; ?>
    </main>
</body>
</html>
