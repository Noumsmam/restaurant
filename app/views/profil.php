<?php
$escape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$initiales = strtoupper(substr((string) ($user['prenom'] ?? ''), 0, 1) . substr((string) ($user['nom'] ?? ''), 0, 1));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil | Resto</title>
    <link rel="stylesheet" href="/css/sidebar.css">
    <link rel="stylesheet" href="/css/commande.css">
    <link rel="stylesheet" href="/css/profil.css">
</head>
<body>
    <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <main class="page">
        <header class="page-header">
            <div>
                <!-- <a class="back-link" href="/home">← Retour à l’accueil</a> -->
                <h1>Mon profil</h1>
                <p>Consultez les informations de votre compte.</p>
            </div>
            <button class="button-link" type="button" onclick="window.location.href='/modifier-profil'">Modifier mon profil</button>
        </header>

        <section class="panel profile-card" aria-labelledby="profile-identity">
            <div class="profile-avatar" aria-hidden="true"><?= $escape($initiales) ?></div>
            <div>
                <h2 id="profile-identity"><?= $escape($user['prenom'] ?? '') ?> <?= $escape($user['nom'] ?? '') ?></h2>
                <p><?= $escape($user['email'] ?? '') ?></p>
            </div>
            <span class="profile-role"><?= $escape($role) ?></span>
        </section>

        <section class="panel" aria-labelledby="profile-details">
            <div class="section-heading">
                <div>
                    <h2 id="profile-details">Informations personnelles</h2>
                    <p>Détails associés à votre compte.</p>
                </div>
            </div>
            <dl class="profile-details">
                <div>
                    <dt>Identifiant du compte</dt>
                    <dd><?= $escape($user['id'] ?? '') ?></dd>
                </div>
                <div>
                    <dt>Prénom</dt>
                    <dd><?= $escape($user['prenom'] ?? '') ?></dd>
                </div>
                <div>
                    <dt>Nom</dt>
                    <dd><?= $escape($user['nom'] ?? '') ?></dd>
                </div>
                <div>
                    <dt>Adresse e-mail</dt>
                    <dd><?= $escape($user['email'] ?? '') ?></dd>
                </div>
                <div>
                    <dt>Rôle</dt>
                    <dd><?= $escape($role) ?></dd>
                </div>
            </dl>
        </section>
    </main>
</body>
</html>
