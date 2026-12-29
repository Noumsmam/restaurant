<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$categoriesFiltre = [];
foreach ($plats as $plat) {
    $categoriesFiltre[$plat['id_categorie']] = !empty($plat['categorie_mere'])
        ?  $plat['categorie']
        : $plat['categorie'];
}
asort($categoriesFiltre, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des plats | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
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
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <!-- <a class="back-link" href="javascript:history.back()">← Retour</a> -->
                <h1>Gestion des plats</h1>
                <p>Consultez et gérez les plats du restaurant.</p>
            </div>
            <a class="button-link" href="/plats/ajouter">+ Ajouter un plat</a>
        </header>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Plats enregistrés</h2>
                    <p id="result-count"><?= count($plats) ?> plat<?= count($plats) === 1 ? '' : 's' ?></p>
                </div>
            </div>

            <?php if ($plats === []): ?>
                <p class="empty-state">Aucun plat n’est enregistré pour le moment.</p>
            <?php else: ?>
                <section class="panel order-settings" aria-label="Recherche et filtres des plats">
                    <div class="field">
                        <label for="recherche-plat">Rechercher un plat</label>
                        <input type="search" id="recherche-plat" placeholder="Nom du plat ou catégorie">
                    </div>
                    <div class="field">
                        <label for="categorie-plat">Filtrer par catégorie</label>
                        <select id="categorie-plat">
                            <option value="">Toutes les catégories</option>
                            <?php foreach ($categoriesFiltre as $idCategorie => $libelleCategorie): ?>
                                <option value="<?= $escape($idCategorie) ?>"><?= $escape($libelleCategorie) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </section>

                <div class="table-wrap">
                    <table data-sortable>
                        <thead>
                            <tr>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Plat</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Catégorie</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Prix</button></th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="plats-list">
                            <?php foreach ($plats as $plat): ?>
                                <?php
                                $categorie = !empty($plat['categorie_mere'])
                                    ?  $plat['categorie']
                                    : $plat['categorie'];
                                ?>
                                <tr data-category="<?= $escape($plat['id_categorie']) ?>"
                                    data-search="<?= $escape($plat['libelle'] . ' ' . $categorie . ' ' . $plat['description']) ?>">
                                    <th scope="row">
                                        <a href="/plat/<?= $escape($plat['id']) ?>">
                                            <?= $escape($plat['libelle']) ?>
                                        </a>
                                        <!-- <?php if ($plat['description'] !== ''): ?>
                                            <small class="plate-description"><?= $escape($plat['description']) ?></small>
                                        <?php endif; ?> -->
                                    </th>
                                    <td><?= $escape($categorie) ?></td>
                                    <td><?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <div class="plate-actions">
                                            <a class="plate-edit"
                                                href="/plats/modifier/<?= $escape($plat['id']) ?>">Modifier</a>
                                            <form class="action-form" method="post" action="/plat/supprimer/<?= $escape($plat['id']) ?>"
                                                onsubmit="return confirm('Déplacer ce plat dans la corbeille ?');">
                                                <button class="plate-delete" type="submit">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="empty-state" id="empty-state" hidden>Aucun plat ne correspond à votre recherche.</p>
                </div>
                <nav class="pagination" id="plats-pagination" aria-label="Pagination des plats"></nav>
            <?php endif; ?>
        </section>
    </main>
    <script src="/js/table-sort.js" defer></script>
    <script src="/js/plats.js" defer></script>
</body>
</html>
