<?php
require_once __DIR__ . '/auth_check.php';

$pageTitle = $pageTitle ?? 'Voteko';
$basePath = $basePath ?? '';
$activePage = $activePage ?? '';
$showPublicHeader = $showPublicHeader ?? true;
$bodyClass = $bodyClass ?? '';
$styleVersion = (string) filemtime(__DIR__ . '/../css/style.css');
$scriptVersion = (string) filemtime(__DIR__ . '/../js/main.js');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e($basePath) ?>css/style.css?v=<?= e($styleVersion) ?>">
    <script src="<?= e($basePath) ?>js/main.js?v=<?= e($scriptVersion) ?>" defer></script>
</head>
<body class="<?= e($bodyClass) ?>">
<?php if ($showPublicHeader): ?>
    <header class="site-header">
        <nav class="site-nav">
            <a class="brand" href="<?= e($basePath) ?>index.php" aria-label="Voteko home">
                <img class="brand-logo" src="<?= e($basePath) ?>assets/voteko_logo.svg" alt="Voteko">
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-label="Open navigation">
                <?= svg_icon('menu') ?>
            </button>

            <div class="nav-links" data-nav-menu>
                <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e($basePath) ?>index.php#home" data-section-link="home" data-i18n="nav_home">Home</a>
                <a href="<?= e($basePath) ?>index.php#features" data-section-link="features" data-i18n="nav_features">Features</a>
                <a href="<?= e($basePath) ?>index.php#how-it-works" data-section-link="how-it-works" data-i18n="nav_how">How It Works</a>
                <a class="<?= $activePage === 'leaderboard' ? 'active' : '' ?>" href="<?= e($basePath) ?>leaderboard.php" data-i18n="nav_leaderboard">Leaderboard</a>
            </div>

            <div class="header-actions">
                <div class="language-switcher" aria-label="Language switcher">
                    <?= svg_icon('language') ?>
                    <button type="button" data-language="en">EN</button>
                    <span>/</span>
                    <button type="button" data-language="fr">FR</button>
                </div>

                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                    <?= svg_icon('sun') ?>
                    <?= svg_icon('moon') ?>
                </button>

                <?php if (is_logged_in()): ?>
                    <a class="btn btn-ghost compact" href="<?= e($basePath . role_home(current_user()['role'])) ?>">
                        <?= current_user()['role'] === 'admin' ? 'Projects / Teams' : 'Evaluate Teams' ?>
                    </a>
                <?php else: ?>
                    <a class="btn btn-dark compact" href="<?= e($basePath) ?>login.php" data-i18n="login">Login</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
<?php endif; ?>
