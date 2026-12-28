<?php
$sidebarUser = $_SESSION['user'] ?? null;
$sidebarPrenom = htmlspecialchars((string) ($sidebarUser['prenom'] ?? ''), ENT_QUOTES, 'UTF-8');
$sidebarPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$sidebarPath = is_string($sidebarPath) ? $sidebarPath : '/';
$sidebarIsAdmin = (int) ($sidebarUser['id_role'] ?? 0) === 1;
$sidebarLinks = $sidebarUser === null
    ? [['/', 'M', 'Menu']]
    : [['/home', 'C', 'Commandes'], ['/commande', '+', 'Créer une commande'], ['/profil', 'P', 'Mon profil']];

if ($sidebarIsAdmin) {
    $sidebarLinks = array_merge($sidebarLinks, [
        ['/dashboard', 'T', 'Tableau de bord'],
        ['/plat', 'D', 'Gérer les plats'],
        ['/stock', 'S', 'Stock'],
        ['/historique-mouvements-stock', 'M', 'Mouvements de stock'],
        ['/corbeille', 'C', 'Corbeille'],
        ['/historique-actions-sensibles', 'A', 'Historique des actions'],
        ['/historique-changements-commandes', 'H', 'Historique des commandes'],
    ]);
}
?>
<aside class="sidebar" aria-label="Navigation principale">
    <a class="sidebar-brand" href="<?= $sidebarUser === null ? '/menu' : '/home' ?>" aria-label="Resto, accueil">
        <span class="sidebar-logo" aria-hidden="true">R</span>
        <span>Resto</span>
    </a>
    <nav class="sidebar-nav">
        <?php foreach ($sidebarLinks as [$sidebarHref, $sidebarIcon, $sidebarLabel]): ?>
            <a class="sidebar-link" href="<?= htmlspecialchars($sidebarHref, ENT_QUOTES, 'UTF-8') ?>"
                aria-label="<?= htmlspecialchars($sidebarLabel, ENT_QUOTES, 'UTF-8') ?>"
                title="<?= htmlspecialchars($sidebarLabel, ENT_QUOTES, 'UTF-8') ?>"
                <?= $sidebarPath === $sidebarHref ? 'aria-current="page"' : '' ?>>
                <span class="sidebar-icon" aria-hidden="true"><?= htmlspecialchars($sidebarIcon, ENT_QUOTES, 'UTF-8') ?></span>
                <span class="sidebar-label"><?= htmlspecialchars($sidebarLabel, ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endforeach; ?>
        <?php if ($sidebarUser === null): ?>
            <a class="sidebar-link" href="/login" aria-label="Se connecter" title="Se connecter">
                <span class="sidebar-icon" aria-hidden="true">→</span>
                <span class="sidebar-label">Se connecter</span>
            </a>
        <?php endif; ?>
    </nav>
    <?php if ($sidebarUser !== null): ?>
        <div class="sidebar-account">
            <a class="sidebar-profile" href="/profil">
                <span>Bonjour,</span>
                <strong><?= $sidebarPrenom ?></strong>
            </a>
            <a class="sidebar-logout" href="/logout">Se déconnecter</a>
        </div>
    <?php endif; ?>
</aside>
