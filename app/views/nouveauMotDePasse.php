<?php
$tokenValue = is_string($token ?? null) ? $token : '';
$errors = is_array($errors ?? null) ? $errors : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fa">
    <title>Choisir un nouveau mot de passe | Resto</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #1f2937;
            --muted: #64748b;
            --accent: #0f766e;
            --accent-dark: #115e59;
            --line: #dbe3ea;
            --paper: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 32px 20px;
            color: var(--ink);
            background: #f5f7fa;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .reset-card {
            width: min(100%, 520px);
            padding: 38px;
            background: var(--paper);
            border: 1px solid rgba(31, 41, 55, 0.08);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }

        .back-link {
            color: var(--accent-dark);
            font-size: 0.84rem;
            font-weight: 650;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .heading {
            margin: 28px 0 24px;
        }

        .heading p {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 0.72rem;
            font-weight: 750;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .heading h1 {
            margin: 0;
            font-size: clamp(1.8rem, 5vw, 2.35rem);
            line-height: 1.1;
            letter-spacing: -0.04em;
        }

        .description {
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 0.91rem;
            line-height: 1.55;
        }

        .form-message {
            margin-bottom: 18px;
            padding: 12px 14px;
            color: #922f25;
            background: #fff1ef;
            border: 1px solid #f2d0cb;
            border-radius: 8px;
            font-size: 0.85rem;
            line-height: 1.45;
        }

        .form-message ul {
            margin: 0;
            padding-left: 18px;
        }

        .reset-form {
            display: grid;
            gap: 20px;
        }

        .form-field {
            display: grid;
            gap: 8px;
        }

        .form-field label {
            color: #334155;
            font-size: 0.82rem;
            font-weight: 650;
        }

        .form-field input {
            width: 100%;
            min-height: 51px;
            padding: 0 14px;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 9px;
            outline: none;
            font: inherit;
            font-size: 0.88rem;
        }

        .form-field input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
        }

        .field-error {
            color: #b91c1c;
            font-size: 0.78rem;
            line-height: 1.35;
        }

        .field-hint {
            color: var(--muted);
            font-size: 0.78rem;
        }

        .submit-button {
            min-height: 53px;
            margin-top: 5px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fffaf3;
            background: var(--accent);
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font: inherit;
            font-size: 0.92rem;
            font-weight: 650;
        }

        .submit-button:hover {
            background: var(--accent-dark);
        }

        .submit-button:focus-visible {
            outline: 3px solid rgba(15, 118, 110, 0.3);
            outline-offset: 3px;
        }

        @media (max-width: 400px) {
            body {
                padding: 0;
                background: var(--paper);
            }

            .reset-card {
                min-height: 100vh;
                padding: 24px 20px;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <main class="reset-card">
        <a class="back-link" href="/mot-de-passe-oublie">
            <span aria-hidden="true">&larr;</span> Nouvelle demande de réinitialisation
        </a>

        <header class="heading">
            <p>Compte Resto</p>
            <h1>Choisir un nouveau mot de passe</h1>
        </header>

        <p class="description">
            Saisissez votre nouveau mot de passe, puis confirmez-le pour éviter toute erreur.
        </p>

        <?php if ($errors !== []): ?>
            <div class="form-message" role="alert">
                <ul>
                    <?php foreach ($errors as $fieldErrors): ?>
                        <?php foreach ((array) $fieldErrors as $fieldError): ?>
                            <?php if (is_scalar($fieldError)): ?>
                                <li><?= htmlspecialchars((string) $fieldError, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="reset-form" action="/nouveau-mot-de-passe" method="post">
            <input
                type="hidden"
                name="token"
                value="<?= htmlspecialchars($tokenValue, ENT_QUOTES, 'UTF-8') ?>"
            >

            <div class="form-field">
                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                <input
                    id="nouveau_mot_de_passe"
                    name="nouveau_mot_de_passe"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    aria-invalid="<?= !empty($errors['nouveau_mot_de_passe']) ? 'true' : 'false' ?>"
                    <?= !empty($errors['nouveau_mot_de_passe']) ? 'aria-describedby="nouveau-mot-de-passe-error"' : '' ?>
                    required
                >
                <span class="field-hint">Choisissez au moins 8 caractères.</span>
                <?php if (!empty($errors['nouveau_mot_de_passe'])): ?>
                    <span class="field-error" id="nouveau-mot-de-passe-error" role="alert">
                        <?= htmlspecialchars(implode(' ', $errors['nouveau_mot_de_passe']), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-field">
                <label for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
                <input
                    id="confirmation_mot_de_passe"
                    name="confirmation_mot_de_passe"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    aria-invalid="<?= !empty($errors['confirmation_mot_de_passe']) ? 'true' : 'false' ?>"
                    <?= !empty($errors['confirmation_mot_de_passe']) ? 'aria-describedby="confirmation-mot-de-passe-error"' : '' ?>
                    required
                >
                <?php if (!empty($errors['confirmation_mot_de_passe'])): ?>
                    <span class="field-error" id="confirmation-mot-de-passe-error" role="alert">
                        <?= htmlspecialchars(implode(' ', $errors['confirmation_mot_de_passe']), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                <?php endif; ?>
            </div>

            <button class="submit-button" type="submit">
                Enregistrer le nouveau mot de passe <span aria-hidden="true">&rarr;</span>
            </button>
        </form>
    </main>
</body>
</html>
