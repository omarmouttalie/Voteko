<?php
/*
 * header.php — the top of every HTML page.
 *
 * Every page sets its own $pageTitle and $basePath BEFORE including this file.
 * That "set variable, then include" pattern is sometimes called variable hoisting:
 * the variable is declared in the parent script before the included file runs,
 * so the included file can read it as if it were local.
 *
 * require_once loads auth_check.php (sessions, DB, helper functions).
 * require_once vs include:
 *   include      — inserts the file; shows a WARNING if the file is missing but keeps running.
 *   require_once — inserts the file; shows a FATAL ERROR if missing AND skips it if already loaded.
 * We use require_once here because this app cannot function without auth_check.php.
 */
require_once __DIR__ . '/auth_check.php';

/*
 * The ?? operator (null coalescing) gives a default value when a variable is
 * not set or is null. This makes header.php safe to include from any page —
 * even one that forgot to declare $pageTitle — without a PHP "undefined variable" notice.
 */
$pageTitle        = $pageTitle        ?? 'Voteko';
$basePath         = $basePath         ?? '';
$activePage       = $activePage       ?? '';
$showPublicHeader = $showPublicHeader ?? true;
$bodyClass        = $bodyClass        ?? '';

/*
 * Cache busting with filemtime().
 *
 * Browsers cache CSS and JS files aggressively. If you update style.css the
 * visitor's browser may keep using the old cached version for days.
 * filemtime() returns the file's last-modified timestamp as a Unix integer
 * (seconds since 1970). We append it as a query string (?v=1234567890).
 * When you save the file, the timestamp changes, the URL changes, and the
 * browser fetches the fresh version. Zero config, always up to date.
 */
$styleVersion  = (string) filemtime(__DIR__ . '/../css/style.css');
$scriptVersion = (string) filemtime(__DIR__ . '/../js/main.js');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <!--
        The viewport meta tag is essential for responsive design.
        Without it, mobile browsers pretend the page is ~980 px wide and
        shrink everything. width=device-width tells the browser to use the
        actual screen width. initial-scale=1.0 sets the starting zoom to 100%.
    -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Page title shown in the browser tab and bookmarks. e() escapes any special characters. -->
    <title><?= e($pageTitle) ?></title>

    <!-- The ?v= query string is the cache-busting version stamp explained above. -->
    <link rel="stylesheet" href="<?= e($basePath) ?>css/style.css?v=<?= e($styleVersion) ?>">

    <!--
        The "defer" attribute on <script> tells the browser: download the JS file
        in parallel with parsing the HTML, but don't RUN it until the whole HTML
        document is parsed. This prevents JS from blocking page rendering and means
        the script can safely query DOM elements that appear later in the HTML.
    -->
    <script src="<?= e($basePath) ?>js/main.js?v=<?= e($scriptVersion) ?>" defer></script>
</head>
<!-- $bodyClass lets individual pages add a CSS class to <body> for page-specific styles. -->
<body class="<?= e($bodyClass) ?>">
<?php if ($showPublicHeader): ?>
    <!-- The public header is shown on landing/leaderboard pages but hidden inside the app. -->
    <header class="site-header">
        <nav class="site-nav">
            <a class="brand" href="<?= e($basePath) ?>index.php" aria-label="Voteko home">
                <img class="brand-logo" src="<?= e($basePath) ?>assets/voteko_logo.svg" alt="Voteko">
            </a>

            <!-- data-nav-toggle is a "hook" attribute that main.js listens to.
                 We use data-* attributes instead of classes as JS selectors so that
                 renaming a CSS class never accidentally breaks JS behaviour. -->
            <button class="nav-toggle" type="button" data-nav-toggle aria-label="Open navigation">
                <?= svg_icon('menu') ?>
            </button>

            <div class="nav-links" data-nav-menu>
                <!--
                    The ternary operator condition ? 'value_if_true' : 'value_if_false'
                    is a compact one-line if/else. Here it adds the 'active' CSS class
                    to the current page's nav link so it appears highlighted.
                -->
                <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e($basePath) ?>index.php#home" data-section-link="home" data-i18n="nav_home">Home</a>
                <a href="<?= e($basePath) ?>index.php#features" data-section-link="features" data-i18n="nav_features">Features</a>
                <a href="<?= e($basePath) ?>index.php#how-it-works" data-section-link="how-it-works" data-i18n="nav_how">How It Works</a>
                <a class="<?= $activePage === 'leaderboard' ? 'active' : '' ?>" href="<?= e($basePath) ?>leaderboard.php" data-i18n="nav_leaderboard">Leaderboard</a>
            </div>

            <div class="header-actions">
                <div class="language-switcher" aria-label="Language switcher">
                    <?= svg_icon('language') ?>
                    <!-- data-language is a JS hook; main.js reads this value to switch translations. -->
                    <button type="button" data-language="en">EN</button>
                    <span>/</span>
                    <button type="button" data-language="fr">FR</button>
                </div>

                <!-- data-theme-toggle is the JS hook for the dark/light mode button. -->
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                    <?= svg_icon('sun') ?>
                    <?= svg_icon('moon') ?>
                </button>

                <?php if (is_logged_in()): ?>
                    <!-- Show a "go to dashboard" button for logged-in users. -->
                    <a class="btn btn-ghost compact" href="<?= e($basePath . role_home(current_user()['role'])) ?>">
                        <?= current_user()['role'] === 'admin' ? 'Projects / Teams' : 'Evaluate Teams' ?>
                    </a>
                <?php else: ?>
                    <!-- Guests see the Login button. data-i18n is the JS translation key. -->
                    <a class="btn btn-dark compact" href="<?= e($basePath) ?>login.php" data-i18n="login">Login</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>
<?php endif; ?>
