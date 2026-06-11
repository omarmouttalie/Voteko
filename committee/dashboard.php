<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('committee', '../');

$pageTitle = 'Evaluate Teams | Voteko';
$basePath = '../';
$activePage = 'evaluate';
$showPublicHeader = false;
$bodyClass = 'app-body';
$evaluatorId = current_user()['id'];

$statement = $pdo->prepare("
    SELECT
        teams.*,
        committee_scores.total_score AS my_score,
        COALESCE(recruiter.average_score, 0) AS recruiter_score
    FROM teams
    LEFT JOIN committee_scores
        ON committee_scores.team_id = teams.id
        AND committee_scores.evaluator_id = ?
    LEFT JOIN (
        SELECT team_id, AVG(total_score) AS average_score
        FROM recruiter_scores
        GROUP BY team_id
    ) AS recruiter ON recruiter.team_id = teams.id
    ORDER BY teams.created_at DESC
");
$statement->execute([$evaluatorId]);
$teams = $statement->fetchAll();

$evaluatedCount = 0;
foreach ($teams as $team) {
    if ($team['my_score'] !== null) {
        $evaluatedCount++;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Committee Evaluation</h1>
            <div class="topbar-actions">
                <div class="search-box">
                    <?= svg_icon('search') ?>
                    <input type="search" placeholder="Search projects..." data-table-search="committee-teams">
                </div>
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                    <?= svg_icon('sun') ?><?= svg_icon('moon') ?>
                </button>
            </div>
        </header>

        <div class="dashboard-content">
            <div class="dashboard-title">
                <div>
                    <span class="badge"><?= svg_icon('calculator') ?> Phase 1 /45</span>
                    <h1>Evaluate Projects</h1>
                </div>
            </div>

            <section class="stats-grid">
                <article class="stat-card dark-stat">
                    <p>Assigned Teams</p>
                    <strong><?= count($teams) ?></strong>
                </article>
                <article class="stat-card">
                    <p>Evaluated</p>
                    <strong><?= $evaluatedCount ?></strong>
                </article>
                <article class="stat-card">
                    <p>Remaining</p>
                    <strong><?= max(0, count($teams) - $evaluatedCount) ?></strong>
                </article>
            </section>

            <?php if (!$teams): ?>
                <div class="empty-state">No teams are available for evaluation yet.</div>
            <?php else: ?>
                <section class="team-grid">
                    <?php foreach ($teams as $team): ?>
                        <article class="team-card" data-search-row="committee-teams">
                            <div class="team-card-media">
                                <?php if ($team['image']): ?>
                                    <img src="../<?= e($team['image']) ?>" alt="<?= e($team['project_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="team-card-body">
                                <span class="badge-status <?= $team['my_score'] === null ? 'badge-muted' : '' ?>">
                                    <?= $team['my_score'] === null ? 'Pending' : 'Saved' ?>
                                </span>
                                <h3><?= e($team['project_name']) ?></h3>
                                <p><?= e($team['description']) ?></p>
                                <strong><?= e($team['team_name']) ?></strong>
                                <div class="score-summary">
                                    <div>
                                        <span>My Phase 1</span>
                                        <strong><?= $team['my_score'] === null ? '-' : number_format((float) $team['my_score'], 2) ?></strong>
                                    </div>
                                    <div>
                                        <span>Recruiter</span>
                                        <strong><?= number_format((float) $team['recruiter_score'], 2) ?></strong>
                                    </div>
                                    <div>
                                        <span>Max</span>
                                        <strong>45</strong>
                                    </div>
                                </div>
                                <a class="btn btn-primary full" href="evaluate.php?team_id=<?= (int) $team['id'] ?>">
                                    <?= $team['my_score'] === null ? 'Evaluate' : 'Edit Score' ?>
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>
    </main>
</div>

</body>
</html>
