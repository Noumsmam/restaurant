<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$plat = $plat ?? null;
$categories = $categories ?? [];
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un plat | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/plat">← Retour aux plats</a>
                <h1>Modifier un plat</h1>
                <p>Mettez à jour les informations du plat.</p>
            </div>
        </header>

        <?php if (is_string($error) && $error !== ''): ?>
            <p class="notice error" role="alert"><?= $escape($error) ?></p>
        <?php endif; ?>

        <?php if (!$plat): ?>
            <section class="panel">
                <p class="notice error" role="alert">Le plat demandé est introuvable.</p>
                <a class="button-link" href="/plat">Retour à la liste des plats</a>
            </section>
        <?php else: ?>
            <form action="/plats/modifier/<?= $escape($plat['id']) ?>" method="post">
                <section class="panel" aria-label="Informations du plat">
                    <div class="field">
                        <label for="libelle">Libellé</label>
                        <input
                            type="text"
                            id="libelle"
                            name="libelle"
                            value="<?= $escape($plat['libelle']) ?>"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3"><?= $escape($plat['description'] ?? '') ?></textarea>
                    </div>

                    <div class="field">
                        <label for="categorie">Catégorie</label>
                        <select id="categorie" name="id_categorie" required>
                            <option value="">Choisir une catégorie</option>
                            <?php foreach ($categories as $categorie): ?>
                                <option value="<?= $escape($categorie['id']) ?>"
                                    <?= (string) $categorie['id'] === (string) $plat['id_categorie'] ? 'selected' : '' ?>>
                                    <?= $escape($categorie['libelle']) ?>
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
                            value="<?= $escape($plat['prix']) ?>"
                            required
                        >
                    </div>
                </section>

                <footer class="order-footer">
                    <a class="back-link" href="/plat">Annuler</a>
                    <button type="submit">Enregistrer les modifications</button>
                </footer>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>
