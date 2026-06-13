<?php
/*
 * sidebar.php — the left-hand navigation panel shown inside the app workspace.
 *
 * This file is included by every authenticated dashboard page (admin, committee,
 * recruiter). It reads the current user's role and builds the correct set of
 * nav links for that role — no role sees links they should not use.
 */

// Load session helpers and DB connection (safe to call multiple times thanks to require_once).
require_once __DIR__ . '/auth_check.php';

/*
 * $basePath defaults to '../' because all dashboard pages are in subdirectories
 * (admin/, committee/, recruiter/). The ?? operator provides that default when
 * the parent page didn't explicitly set $basePath.
 */
$basePath   = $basePath   ?? '../';
$activePage = $activePage ?? '';

// Get the currently logged-in user's data from $_SESSION.
$user = current_user();

// Pull the role string out of the user array, or '' if somehow not set.
$role = $user['role'] ?? '';

/*
 * Build the $links array based on the user's role.
 * Each link is an array with four values (used below in the foreach):
 *   [0] page key  — matched against $activePage to highlight the active link
 *   [1] label     — the text shown in the nav
 *   [2] URL       — the href (prefixed with $basePath so it works from subdirectories)
 *   [3] icon name — passed to svg_icon() to render the matching SVG
 *
 * Using an array of arrays like this is called a "data-driven" approach:
 * the HTML generation logic (the foreach below) is separated from the data
 * (which links exist for each role). Adding a new link means adding one array
 * entry, not touching the HTML template.
 */
$links = [];

if ($role === 'admin') {
    $links = [
        ['teams',       'Projects / Teams', $basePath . 'admin/projects.php',   'folder'],
        ['evaluations', 'Evaluations',      $basePath . 'admin/evaluations.php', 'calculator'],
        ['leaderboard', 'Leaderboard',      $basePath . 'leaderboard.php',       'trophy'],
        ['users',       'Users',            $basePath . 'admin/users.php',       'users'],
    ];
} elseif ($role === 'committee') {
    $links = [
        ['evaluate',    'Evaluate Teams',   $basePath . 'committee/dashboard.php', 'calculator'],
        ['leaderboard', 'Leaderboard',      $basePath . 'leaderboard.php',         'trophy'],
    ];
} else {
    // Any other role (recruiter) gets the recruiter navigation.
    $links = [
        ['evaluate',    'Evaluate Teams',   $basePath . 'recruiter/dashboard.php', 'briefcase'],
        ['leaderboard', 'Leaderboard',      $basePath . 'leaderboard.php',         'trophy'],
    ];
}
?>
<aside class="sidebar">
    <!-- Brand logo links back to this role's home dashboard. -->
    <a class="brand sidebar-brand" href="<?= e($basePath . role_home($role)) ?>">
        <img class="brand-logo" src="<?= e($basePath) ?>assets/voteko_logo.svg" alt="Voteko">
    </a>

    <!--
        ucfirst() capitalises the first letter of the role string.
        So 'admin' becomes 'Admin', 'committee' → 'Committee', etc.
        This gives us a nicely formatted label without storing a capitalised
        version in the database.
    -->
    <p class="sidebar-kicker"><?= e(ucfirst($role)) ?> Workspace</p>

    <nav class="sidebar-nav" aria-label="Workspace navigation">
        <!--
            foreach ($links as $link) iterates over the $links array we built above.
            On each iteration $link is one of the four-element sub-arrays.
            We use $link[0], $link[1], etc. to access each piece.

            The ternary $activePage === $link[0] ? 'active' : '' adds the 'active'
            CSS class to the link that matches the current page, so it appears
            highlighted in the sidebar.
        -->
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

        <!-- User chip: shows the user's avatar initial, name, and email. -->
        <div class="user-chip">
            <!--
                Avatar initials: strtoupper() converts to uppercase, substr($str, 0, 1)
                extracts just the first character. So "Alice" → "A".
                The ?? 'U' fallback shows "U" (for "User") if somehow name is missing.
            -->
            <div class="user-avatar"><?= e(strtoupper(substr($user['name'] ?? 'U', 0, 1))) ?></div>
            <div>
                <span><?= e($user['name'] ?? 'User') ?></span>
                <small><?= e($user['email'] ?? '') ?></small>
            </div>
        </div>

        <!-- Logout link navigates to logout.php which destroys the session. -->
        <a class="sidebar-logout" href="<?= e($basePath) ?>logout.php">
            <?= svg_icon('logout') ?>
            <span>Logout</span>
        </a>
    </div>
</aside>
