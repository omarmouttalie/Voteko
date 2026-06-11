<?php
require_once __DIR__ . '/auth_check.php';

$basePath = $basePath ?? '../';
$activePage = $activePage ?? '';
$user = current_user();
$role = $user['role'] ?? '';

$links = [];

if ($role === 'admin') {
    $links = [
        ['teams', 'Projects / Teams', $basePath . 'admin/projects.php', 'folder'],
        ['evaluations', 'Evaluations', $basePath . 'admin/evaluations.php', 'calculator'],
        ['leaderboard', 'Leaderboard', $basePath . 'leaderboard.php', 'trophy'],
        ['users', 'Users', $basePath . 'admin/users.php', 'users'],
    ];
} elseif ($role === 'committee') {
    $links = [
        ['evaluate', 'Evaluate Teams', $basePath . 'committee/dashboard.php', 'calculator'],
        ['leaderboard', 'Leaderboard', $basePath . 'leaderboard.php', 'trophy'],
    ];
} else {
    $links = [
        ['evaluate', 'Evaluate Teams', $basePath . 'recruiter/dashboard.php', 'briefcase'],
        ['leaderboard', 'Leaderboard', $basePath . 'leaderboard.php', 'trophy'],
    ];
}
?>
<aside class="sidebar">
    <a class="brand sidebar-brand" href="<?= e($basePath . role_home($role)) ?>">
        <img class="brand-logo" src="<?= e($basePath) ?>assets/voteko_logo.svg" alt="Voteko">
    </a>

    <p class="sidebar-kicker"><?= e(ucfirst($role)) ?> Workspace</p>

    <nav class="sidebar-nav" aria-label="Workspace navigation">
        <?php foreach ($links as $link): ?>
            <a class="<?= $activePage === $link[0] ? 'active' : '' ?>" href="<?= e($link[2]) ?>">
                <?= svg_icon($link[3]) ?>
                <span><?= e($link[1]) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="language-switcher workspace-language-switcher" aria-label="Language switcher">
            <?= svg_icon('language') ?>
            <button type="button" data-language="en">EN</button>
            <span>/</span>
            <button type="button" data-language="fr">FR</button>
        </div>
        <div class="user-chip">
            <div class="user-avatar"><?= e(strtoupper(substr($user['name'] ?? 'U', 0, 1))) ?></div>
            <div>
                <span><?= e($user['name'] ?? 'User') ?></span>
                <small><?= e($user['email'] ?? '') ?></small>
            </div>
        </div>
        <a class="sidebar-logout" href="<?= e($basePath) ?>logout.php">
            <?= svg_icon('logout') ?>
            <span>Logout</span>
        </a>
    </div>
</aside>
