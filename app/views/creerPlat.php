<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$libelle = $libelle ?? '';
$description = $description ?? '';
$categorieSelectionnee = (string) ($categorieSelectionnee ?? '');
$prix = $prix ?? '';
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
            </section>

            <footer class="order-footer">
                <a class="back-link" href="/plat">Annuler</a>
                <button type="submit">Enregistrer le plat</button>
            </footer>
        </form>
    </main>
</body>
</html>
