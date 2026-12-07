<?php
$topbarPrenom = htmlspecialchars((string) ($_SESSION['user']['prenom'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<header class="topbar">
    <a class="topbar-brand" href="/home" aria-label="Resto, accueil">
        <span class="topbar-logo" aria-hidden="true">R</span>
        <span>Resto</span>
    </a>
    <div class="topbar-account">
        <a class="topbar-profile" href="/profil">Bonjour, <strong><?= $topbarPrenom ?></strong></a>
        <a class="topbar-logout" href="/logout">Se déconnecter</a>
    </div>
</header>
