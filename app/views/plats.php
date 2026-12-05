<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des plats | Resto</title>
    <link rel="stylesheet" href="/css/topbar.css">
    <link rel="stylesheet" href="/css/commande.css">
    <style>
        .plate-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .plate-edit,
        .plate-delete {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 0;
            border-radius: 7px;
            color: #fff;
            font: inherit;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .plate-edit {
            background: #0f766e;
        }

        .plate-edit:hover {
            background: #115e59;
        }

        .plate-delete {
            background: #b91c1c;
        }

        .plate-delete:hover {
            background: #991b1b;
        }

        .plate-actions form {
            margin: 0;
        }

        @media (max-width: 520px) {
            .plate-actions {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <h1>Gestion des plats</h1>
                <p>Consultez et gérez les plats du restaurant.</p>
            </div>
            <a class="button-link" href="/plats/ajouter">+ Ajouter un plat</a>
        </header>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Plats enregistrés</h2>
                    <p><?= count($plats) ?> plat<?= count($plats) === 1 ? '' : 's' ?></p>
                </div>
            </div>

            <?php if ($plats === []): ?>
                <p class="empty-state">Aucun plat n’est enregistré pour le moment.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Plat</th>
                                <th scope="col">Catégorie</th>
                                <th scope="col">Prix</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($plats as $plat): ?>
                                <?php
                                $categorie = !empty($plat['categorie_mere'])
                                    ? $plat['categorie_mere'] . ' / ' . $plat['categorie']
                                    : $plat['categorie'];
                                ?>
                                <tr>
                                    <th scope="row"><?= $escape($plat['libelle']) ?></th>
                                    <td><?= $escape($categorie) ?></td>
                                    <td><?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <div class="plate-actions">
                                            <a class="plate-edit"
                                                href="/plats/modifier/<?= $escape($plat['id']) ?>">Modifier</a>
                                            <a class="plate-delete"
                                                href="/plat/supprimer/<?= $escape($plat['id']) ?>">Supprimer
                                            </a>
                                        </div>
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
