<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$teamId = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);

if ($teamId <= 0) {
    redirect('projects.php');
}

$statement = $pdo->prepare('SELECT * FROM teams WHERE id = ?');
$statement->execute([$teamId]);
$team = $statement->fetch();

if (!$team) {
    redirect('projects.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete = $pdo->prepare('DELETE FROM teams WHERE id = ?');
    $delete->execute([$teamId]);
    redirect('projects.php');
}

$pageTitle = 'Delete Team | Voteko';
$basePath = '../';
$showPublicHeader = false;
$bodyClass = 'app-body';

include __DIR__ . '/../includes/header.php';
?>

<main class="page-main">
    <section class="delete-panel">
        <div class="language-switcher delete-language-switcher" aria-label="Language switcher">
            <?= svg_icon('language') ?>
            <button type="button" data-language="en">EN</button>
            <span>/</span>
            <button type="button" data-language="fr">FR</button>
        </div>
        <span class="badge"><?= svg_icon('trash') ?> Delete Team</span>
        <h1>Delete <?= e($team['team_name']) ?>?</h1>
        <p class="muted">This removes the team and all committee and recruiter evaluations linked to it.</p>
        <form method="POST" action="delete_team.php" class="button-row">
            <input type="hidden" name="id" value="<?= $teamId ?>">
            <button class="btn btn-danger" type="submit">Delete Team</button>
            <a class="btn btn-ghost" href="projects.php">Cancel</a>
        </form>
    </section>
</main>

</body>
</html>
