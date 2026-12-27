<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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
    <title>Modifier mon mot de passe | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <a class="back-link" href="/profil">← Retour au profil</a>
                <h1>Modifier mon mot de passe</h1>
                <p>Saisissez votre mot de passe actuel et choisissez-en un nouveau.</p>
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

        <form class="order-form" method="POST" action="/nouveau-mot-de-passe">
            <section class="panel" aria-label="Changement du mot de passe">
                <div class="field">
                    <label for="ancien_mot_de_passe">Ancien mot de passe</label>
                    <input
                        type="password"
                        id="ancien_mot_de_passe"
                        name="ancien_mot_de_passe"
                        autocomplete="current-password"
                    >
                </div>

                <div class="field">
                    <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                    <input
                        type="password"
                        id="nouveau_mot_de_passe"
                        name="nouveau_mot_de_passe"
                        autocomplete="new-password"
                    >
                </div>

                <div class="field">
                    <label for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
                    <input
                        type="password"
                        id="confirmation_mot_de_passe"
                        name="confirmation_mot_de_passe"
                        autocomplete="new-password"
                    >
                </div>
            </section>

            <footer class="order-footer">
                <a class="back-link" href="/profil">Annuler</a>
                <button type="submit">Enregistrer le nouveau mot de passe</button>
            </footer>
        </form>
    </main>
</body>
</html>
