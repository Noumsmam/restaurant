<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$user = $user ?? ($_SESSION['user'] ?? []);
$errors = is_array($errors ?? null) ? $errors : [];
$errorMessage = $error ?? ($_GET['error'] ?? null);
if (!is_scalar($errorMessage)) {
    $errorMessage = null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/profil">← Retour au profil</a>
                <h1>Modifier mon profil</h1>
                <p>Mettez à jour les informations de votre compte.</p>
            </div>
        </header>

        <?php if ($errorMessage !== null || $errors !== []): ?>
            <div class="notice error" role="alert">
                <?php if ($errorMessage !== null && $errorMessage !== ''): ?>
                    <p><?= $escape($errorMessage) ?></p>
                <?php endif; ?>
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ((array) $fieldErrors as $fieldError): ?>
                        <?php if (is_scalar($fieldError)): ?>
                            <p><?= $escape($fieldError) ?></p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="/modifier-profil" method="post" class="panel profile-form" aria-labelledby="profile-form-title">
            <section class="panel" aria-label="Informations personnelles">
                <div class="field">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= $escape($user['nom'] ?? '') ?>" autocomplete="family-name">
                </div>

                <div class="field">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= $escape($user['prenom'] ?? '') ?>" autocomplete="given-name">
                </div>

                <div class="field">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email" value="<?= $escape($user['email'] ?? '') ?>" autocomplete="email">
                </div>
            </section>

            <footer class="order-footer">
                <a class="back-link" href="/profil">Annuler</a>
                <button type="submit">Enregistrer les modifications</button>
            </footer>
        </form>

        <section class="panel" aria-labelledby="password-title">
            <div class="section-heading">
                <div>
                    <h2 id="password-title">Mot de passe</h2>
                    <p>Vous pourrez modifier le mot de passe de votre compte.</p>
                </div>
            </div>
            <button type="button" onclick="window.location.href='/nouveau-mot-de-passe'">Modifier le mot de passe</button>
        </section>
    </main>
</body>
</html>
