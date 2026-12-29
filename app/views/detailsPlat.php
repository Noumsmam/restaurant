<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$plat = $plat ?? null;
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $plat ? $escape($plat['libelle']) . ' | Détails du plat' : 'Plat introuvable' ?> | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
    <link rel="stylesheet" href="/css/profil.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="javascript:history.back()">← Retour</a>
                <h1>Détails du plat</h1>
                <?php if ($plat): ?>
                    <p>Informations du plat sélectionné.</p>
                <?php endif; ?>
            </div>
        </header>

        <?php if (!$plat): ?>
            <section class="panel">
                <p class="notice error" role="alert">Le plat demandé est introuvable.</p>
            </section>
        <?php else: ?>
            <section class="panel" aria-labelledby="plat-details-title">
                <div class="section-heading">
                    <div>
                        <h2 id="plat-details-title"><?= $escape($plat['libelle']) ?></h2>
                        <p>Détails enregistrés pour ce plat.</p>
                    </div>
                </div>
                <dl class="profile-details">
                    <div>
                        <dt>Identifiant</dt>
                        <dd><?= $escape($plat['id']) ?></dd>
                    </div>
                    <div>
                        <dt>Catégorie</dt>
                        <dd><?= $escape($categories['libelle'] ?? 'Catégorie inconnue') ?></dd>
                    </div>
                    <div>
                        <dt>Description</dt>
                        <dd><?= $plat['description'] !== '' ? nl2br($escape($plat['description'])) : 'Aucune description renseignée.' ?></dd>
                    </div>
                    <div>
                        <dt>Prix</dt>
                        <dd><?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar</dd>
                    </div>
                    <div>
                        <dt>Ingrédients</dt>
                        <dd>
                            <?php if (!empty($ingredients)): ?>
                                <ul>
                                    <?php foreach ($ingredients as $ingredient): ?>
                                        <li><?= $escape($ingredient['libelle']) ?> - <?= $escape($ingredient['quantite']) ?> <?= $escape($ingredient['unite']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                Aucun ingrédient associé à ce plat.
                            <?php endif; ?>
                        </dd>
                </dl>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
