<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer une commande</title>
    <link rel="stylesheet" href="/css/topbar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/topbar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/home">← Retour aux commandes</a>
                <h1>Creer une commande</h1>
            </div>
        </header>

        <?php if ($success): ?>
            <p class="notice success" role="status">La commande a bien été créée.</p>
        <?php endif; ?>
        <?php if ($errorMessage !== null): ?>
            <p class="notice error" role="alert"><?= $escape($errorMessage) ?></p>
        <?php endif; ?>

        <form action="/commande" method="post" id="commande-form">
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
                            <?php
                            $categoryLabel = $categorie['categorie_mere']
                                ? $categorie['categorie_mere'] . ' / ' . $categorie['libelle']
                                : $categorie['libelle'];
                            ?>
                            <option value="<?= $escape($categorie['id']) ?>"><?= $escape($categoryLabel) ?></option>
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
                    <p class="hint">Laissez la quantité à 0 pour ne pas ajouter le plat.</p>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Plat</th>
                                <th scope="col">Catégorie</th>
                                <th scope="col">Prix unitaire</th>
                                <th scope="col">Quantité</th>
                                <th scope="col">Sous-total</th>
                            </tr>
                        </thead>
                        <tbody id="plats-list">
                            <?php foreach ($plats as $plat): ?>
                                <?php
                                $categoryLabel = $plat['categorie_mere']
                                    ? $plat['categorie_mere'] . ' / ' . $plat['categorie']
                                    : $plat['categorie'];
                                $quantity = $quantites[(int) $plat['id']] ?? 0;
                                ?>
                                <tr data-category="<?= $escape($plat['id_categorie']) ?>"
                                    data-search="<?= $escape($plat['libelle'] . ' ' . $categoryLabel) ?>">
                                    <th scope="row"><?= $escape($plat['libelle']) ?></th>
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
            </section>

            <footer class="order-footer">
                <p>Total de la commande <strong id="grand-total">0 Ar</strong></p>
                <button type="submit">Créer la commande</button>
            </footer>
        </form>
    </main>

    <script>
        const searchInput = document.getElementById('recherche');
        const categoryInput = document.getElementById('categorie');
        const rows = [...document.querySelectorAll('#plats-list tr')];
        const quantityInputs = [...document.querySelectorAll('.quantity')];
        const resultCount = document.getElementById('result-count');
        const emptyState = document.getElementById('empty-state');
        const grandTotal = document.getElementById('grand-total');
        const formatPrice = amount => `${new Intl.NumberFormat('fr-FR').format(amount)} Ar`;
        const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();

        function updateTotals() {
            let total = 0;
            for (const row of rows) {
                const price = Number(row.querySelector('.price').textContent.replace(/[^\d]/g, ''));
                const quantity = Math.max(0, Number(row.querySelector('.quantity').value) || 0);
                const lineTotal = price * quantity;
                total += lineTotal;
                row.querySelector('.line-total').textContent = formatPrice(lineTotal);
            }
            grandTotal.textContent = formatPrice(total);
        }

        function filterPlats() {
            const search = normalize(searchInput.value.trim());
            const categoryId = categoryInput.value;
            let visible = 0;

            for (const row of rows) {
                const matchesSearch = normalize(row.dataset.search).includes(search);
                const matchesCategory = !categoryId || row.dataset.category === categoryId;
                row.hidden = !(matchesSearch && matchesCategory);
                if (!row.hidden) visible += 1;
            }

            resultCount.textContent = `${visible} plat${visible === 1 ? '' : 's'}`;
            emptyState.hidden = visible > 0;
        }

        searchInput.addEventListener('input', filterPlats);
        categoryInput.addEventListener('change', filterPlats);
        quantityInputs.forEach(input => input.addEventListener('input', updateTotals));
        updateTotals();
    </script>
</body>
</html>
