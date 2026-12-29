<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$libelle = $libelle ?? '';
$description = $description ?? '';
$categorieSelectionnee = (string) ($categorieSelectionnee ?? '');
$prix = $prix ?? '';
$values = $values ?? [];
$libelle = $values['libelle'] ?? $libelle;
$description = $values['description'] ?? $description;
$categorieSelectionnee = (string) ($values['id_categorie'] ?? $categorieSelectionnee);
$prix = $values['prix'] ?? $prix;
$ingredientValues = $values['ingredients'] ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un plat | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/plat">← Retour aux plats</a>
                <h1>Ajouter un plat</h1>
                <p>Renseignez les informations du nouveau plat.</p>
            </div>
        </header>

        <?php if (!empty($error)): ?>
            <p class="notice error" role="alert"><?= $escape($error) ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <p class="notice error" role="alert"><?= $escape($_GET['error']) ?></p>
        <?php endif; ?>

        <form action="/plats/ajouter" method="post">
            <section class="panel" aria-label="Informations du plat">
                <div class="field">
                    <label for="libelle">Libellé</label>
                    <input
                        type="text"
                        id="libelle"
                        name="libelle"
                        value="<?= $escape($libelle) ?>"
                        required
                    >
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= $escape($description) ?></textarea>
                </div>

                <div class="field">
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="id_categorie" required>
                        <option value="">Choisir une catégorie</option>
                        <?php foreach ($categories as $categorie): ?>
                            <?php
                            $categoryLabel = !empty($categorie['categorie_mere'])
                                ? $categorie['categorie_mere'] . ' / ' . $categorie['libelle']
                                : $categorie['libelle'];
                            ?>
                            <option value="<?= $escape($categorie['id']) ?>"
                                <?= (string) $categorie['id'] === $categorieSelectionnee ? 'selected' : '' ?>>
                                <?= $escape($categoryLabel) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="prix">Prix (Ar)</label>
                    <input
                        type="number"
                        id="prix"
                        name="prix"
                        min="0"
                        step="0.01"
                        value="<?= $escape($prix) ?>"
                        required
                    >
                </div>

                <fieldset class="field">
                    <legend>Ingrédients du plat</legend>
                    <div id="ingredients-plat" aria-live="polite"></div>
                </fieldset>
            </section>

            <template id="ingredient-row-template">
                <div class="ingredient-row">
                    <div class="field">
                        <label data-label="ingredient">Ingrédient</label>
                        <select data-name="id_ingredient" required>
                            <option value="">Choisir un ingrédient</option>
                            <?php foreach ($ingredients as $ingredient): ?>
                                <option
                                    value="<?= $escape($ingredient['id']) ?>"
                                >
                                    <?= $escape($ingredient['libelle']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label data-label="quantite">Quantité <span data-unite aria-live="polite"></span></label>
                        <input data-name="quantite" type="number" min="0.001" step="any" required>
                        <span class="field-error" data-unit-error role="alert" hidden></span>
                    </div>
                    <div class="ingredient-row-actions">
                        <button
                            type="button"
                            class="ingredient-add-button"
                            data-action="add"
                            aria-label="Ajouter un ingrédient"
                            title="Ajouter un ingrédient"
                        >+</button>
                        <button
                            type="button"
                            class="ingredient-remove-button"
                            data-action="remove"
                            aria-label="Retirer cet ingrédient"
                            title="Retirer cet ingrédient"
                        >−</button>
                    </div>
                </div>
            </template>
            <script type="application/json" id="ingredients-initiaux"><?= json_encode(
                $ingredientValues,
                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            ) ?></script>

            <footer class="order-footer">
                <a class="back-link" href="/plat">Annuler</a>
                <button type="submit">Enregistrer le plat</button>
            </footer>
        </form>
    </main>
    <script src="/js/creer-plat.js" defer></script>
</body>
</html>
