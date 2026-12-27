<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la commande #<?= $escape($idCommande) ?></title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/home">← Retour aux commandes</a>
                <h1>Modifier la commande #<?= $escape($idCommande) ?></h1>
            </div>
        </header>

        <?php if ($errorMessage !== null): ?>
            <p class="notice error" role="alert"><?= $escape($errorMessage) ?></p>
        <?php endif; ?>

        <form action="/commande/modifier/<?= $escape($idCommande) ?>" method="post" id="commande-form">
            <section class="panel order-settings" aria-label="Informations de la commande">
                <div class="field">
                    <label for="table">Table</label>
                    <select name="table" id="table" required>
                        <option value="">Choisir une table</option>
                        <?php foreach ($tables as $table): ?>
                            <option value="<?= $escape($table['id']) ?>"
                                <?= (string) $table['id'] === $selectedTable ? 'selected' : '' ?>>
                                <?= $escape($table['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="recherche">Rechercher un plat</label>
                    <input type="search" id="recherche" placeholder="Nom du plat ou catégorie">
                </div>
                <div class="field">
                    <label for="categorie">Filtrer par catégorie</label>
                    <select id="categorie">
                        <option value="">Toutes les catégories</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= $escape($categorie['id']) ?>"><?= $escape($categorie['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </section>

            <section class="panel">
                <div class="section-heading">
                    <div>
                        <h2>Carte</h2>
                        <p id="result-count"><?= count($plats) ?> plats</p>
                    </div>
                    <p class="hint">Ajustez les quantités. Laissez à 0 pour retirer un plat.</p>
                </div>
                <div class="table-wrap">
                    <table data-sortable>
                        <thead>
                            <tr>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Plat</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="text">Catégorie</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Prix unitaire</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Quantité</button></th>
                                <th scope="col"><button class="table-sort-button" type="button" data-sort-type="number">Sous-total</button></th>
                            </tr>
                        </thead>
                        <tbody id="plats-list">
                            <?php foreach ($plats as $plat): ?>
                                <?php
                                $categoryLabel = $plat['categorie'];
                                $quantity = $quantites[(int) $plat['id']] ?? 0;
                                ?>
                                <tr data-category="<?= $escape($plat['id_categorie']) ?>"
                                    data-search="<?= $escape($plat['libelle'] . ' ' . $categoryLabel . ' ' . $plat['description']) ?>">
                                    <th scope="row">
                                        <?= $escape($plat['libelle']) ?>
                                        <?php if ($plat['description'] !== ''): ?>
                                            <small class="plate-description"><?= $escape($plat['description']) ?></small>
                                        <?php endif; ?>
                                    </th>
                                    <td><?= $escape($categoryLabel) ?></td>
                                    <td class="price"><?= number_format((float) $plat['prix'], 0, ',', ' ') ?> Ar</td>
                                    <td>
                                        <input class="quantity" type="number" min="0" step="1"
                                            name="quantites[<?= $escape($plat['id']) ?>]"
                                            value="<?= $escape($quantity) ?>"
                                            aria-label="Quantité de <?= $escape($plat['libelle']) ?>">
                                    </td>
                                    <td class="line-total">0 Ar</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="empty-state" id="empty-state" hidden>Aucun plat ne correspond à votre recherche.</p>
                </div>
                <nav class="pagination" id="pagination" aria-label="Pagination des plats"></nav>
            </section>

            <footer class="order-footer">
                <p>Total de la commande <strong id="grand-total">0 Ar</strong></p>
                <button type="submit">Enregistrer les modifications</button>
            </footer>
        </form>
    </main>

    <script src="/js/table-sort.js" defer></script>
    <script src="/js/commande.js" defer></script>
</body>
</html>
