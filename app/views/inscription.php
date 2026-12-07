<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Créer un compte | Resto</title>
    <link rel="stylesheet" href="/css/inscription.css">
</head>
<body>
    <main class="inscription-page">
        <section class="inscription-card" aria-labelledby="inscription-title">
            <div class="inscription-intro">
                <a class="brand" href="/" aria-label="Resto, accueil">
                    <span class="brand-mark" aria-hidden="true">R</span>
                    <span>resto<span class="brand-dot">.</span></span>
                </a>

                <div class="intro-copy">
                    <p class="eyebrow">Bienvenue chez Resto</p>
                    <h1>Les bons moments commencent autour d’une table.</h1>
                    <p>Créez votre compte pour rejoindre notre espace et profiter pleinement de votre expérience.</p>
                </div>

                <div class="plate-art" aria-hidden="true">
                    <span class="plate plate-outer"></span>
                    <span class="plate plate-inner"></span>
                    <span class="plate plate-center"></span>
                    <span class="plate-leaf leaf-one"></span>
                    <span class="plate-leaf leaf-two"></span>
                </div>

                <p class="intro-footnote">Une expérience simple, chaleureuse et à votre image.</p>
            </div>

            <div class="inscription-form-panel">
                <a class="back-link" href="/">
                    <span aria-hidden="true">&larr;</span> Retour à l’accueil
                </a>

                <div class="form-heading">
                    <p class="eyebrow">Créer un compte</p>
                    <h2 id="inscription-title">Inscrivez-vous</h2>
                    <p>Quelques informations et vous êtes prêt à commencer.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="form-message form-message-error" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="form-message form-message-success" role="status">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form class="inscription-form" action="/inscription" method="post">
                    <div class="name-fields">
                        <div class="form-field">
                            <label for="nom">Nom</label>
                            <input
                                id="nom"
                                name="nom"
                                type="text"
                                autocomplete="family-name"
                                placeholder="Ex. Dupont"
                                minlength="2"
                                maxlength="100"
                                value="<?= htmlspecialchars($values['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                aria-invalid="<?= !empty($errors['nom']) ? 'true' : 'false' ?>"
                                <?= !empty($errors['nom']) ? 'aria-describedby="nom-error"' : '' ?>
                                required
                            >
                            <?php if (!empty($errors['nom'])): ?>
                                <span class="field-error" id="nom-error" role="alert">
                                    <?= htmlspecialchars(implode(' ', $errors['nom']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="form-field">
                            <label for="prenom">Prénom</label>
                            <input
                                id="prenom"
                                name="prenom"
                                type="text"
                                autocomplete="given-name"
                                placeholder="Ex. Camille"
                                minlength="2"
                                maxlength="100"
                                value="<?= htmlspecialchars($values['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                aria-invalid="<?= !empty($errors['prenom']) ? 'true' : 'false' ?>"
                                <?= !empty($errors['prenom']) ? 'aria-describedby="prenom-error"' : '' ?>
                                required
                            >
                            <?php if (!empty($errors['prenom'])): ?>
                                <span class="field-error" id="prenom-error" role="alert">
                                    <?= htmlspecialchars(implode(' ', $errors['prenom']), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="email">Adresse e-mail</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            placeholder="vous@exemple.com"
                            value="<?= htmlspecialchars($values['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            aria-invalid="<?= !empty($errors['email']) ? 'true' : 'false' ?>"
                            <?= !empty($errors['email']) ? 'aria-describedby="email-error"' : '' ?>
                            required
                        >
                        <?php if (!empty($errors['email'])): ?>
                            <span class="field-error" id="email-error" role="alert">
                                <?= htmlspecialchars(implode(' ', $errors['email']), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="mot_de_passe">Mot de passe</label>
                        <input
                            id="mot_de_passe"
                            name="mot_de_passe"
                            type="password"
                            autocomplete="new-password"
                            minlength="8"
                            placeholder="8 caractères minimum"
                            aria-invalid="<?= !empty($errors['mot_de_passe']) ? 'true' : 'false' ?>"
                            <?= !empty($errors['mot_de_passe']) ? 'aria-describedby="mot-de-passe-error"' : '' ?>
                            required
                        >
                        <span class="field-hint">Choisissez au moins 8 caractères.</span>
                        <?php if (!empty($errors['mot_de_passe'])): ?>
                            <span class="field-error" id="mot-de-passe-error" role="alert">
                                <?= htmlspecialchars(implode(' ', $errors['mot_de_passe']), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <button class="submit-button" type="submit">
                        Créer mon compte <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <p class="privacy-note">
                    Vos informations sont utilisées uniquement pour créer votre compte.
                </p>
            </div>
        </section>
    </main>
</body>
</html>