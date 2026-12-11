<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$plats = $plats ?? [];
$categoriesFiltre = [];
foreach ($plats as $plat) {
    $categoriesFiltre[$plat['id_categorie']] = $plat['categorie'];
}
asort($categoriesFiltre, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | Resto</title>
    <link rel="stylesheet" href="/css/topbar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <header class="topbar">
        <a class="topbar-brand" href="/menu" aria-label="Resto, menu">
            <span class="topbar-logo" aria-hidden="true">R</span>
            <span>Resto</span>
        </a>
        <div class="topbar-account">
            <a class="topbar-logout" href="/login">Se connecter</a>
        </div>
    </header>

    <main class="page">
        <header class="page-header">
            <div>
                <h1>Notre menu</h1>
                <p>Découvrez les plats proposés par notre restaurant.</p>
            </div>
        </header>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Les plats</h2>
                    <p id="result-count"><?= count($plats) ?> plat<?= count($plats) === 1 ? '' : 's' ?></p>
                </div>
            </div>

            <?php if ($plats === []): ?>
                <p class="empty-state">Aucun plat n’est disponible pour le moment.</p>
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
                            </tr>
                        </thead>
                        <tbody id="plats-list">
                            <?php foreach ($plats as $plat): ?>
                                <?php $categorie = $plat['categorie']; ?>
                                <tr
                                    data-category="<?= $escape($plat['id_categorie']) ?>"
                                    data-search="<?= $escape($plat['libelle'] . ' ' . $categorie . ' ' . $plat['description']) ?>"
                                >
                                    <th scope="row">
                                        <a href="/plat/<?= $escape($plat['id']) ?>"><?= $escape($plat['libelle']) ?></a>
                                    </th>
                                    <td><?= $escape($categorie) ?></td>
                                    <td><?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar</td>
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
    <?php if ($plats !== []): ?>
        <script src="/js/table-sort.js" defer></script>
        <script src="/js/plats.js" defer></script>
    <?php endif; ?>
</body>
</html>
