<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$pageTitle = 'Projects / Teams | Voteko';
$basePath = '../';
$activePage = 'teams';
$showPublicHeader = false;
$bodyClass = 'app-body';

$totalTeams = (int) $pdo->query('SELECT COUNT(*) FROM teams')->fetchColumn();
$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$completedCommittee = (int) $pdo->query('SELECT COUNT(*) FROM committee_scores')->fetchColumn();
$completedRecruiter = (int) $pdo->query('SELECT COUNT(*) FROM recruiter_scores')->fetchColumn();
$totalEvaluations = $completedCommittee + $completedRecruiter;

$statement = $pdo->query("
    SELECT
        teams.*,
        COALESCE(committee.average_score, 0) AS committee_score,
        COALESCE(recruiter.average_score, 0) AS recruiter_score,
        COALESCE(committee.average_score, 0) + COALESCE(recruiter.average_score, 0) AS final_score
    FROM teams
    LEFT JOIN (
        SELECT team_id, AVG(total_score) AS average_score
        FROM committee_scores
        GROUP BY team_id
    ) AS committee ON committee.team_id = teams.id
    LEFT JOIN (
        SELECT team_id, AVG(total_score) AS average_score
        FROM recruiter_scores
        GROUP BY team_id
    ) AS recruiter ON recruiter.team_id = teams.id
    ORDER BY teams.created_at DESC
");
$teams = $statement->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Project Management</h1>
            <div class="topbar-actions">
                <div class="search-box">
                    <?= svg_icon('search') ?>
                    <input type="search" placeholder="Search teams..." data-table-search="teams">
                </div>
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                    <?= svg_icon('sun') ?><?= svg_icon('moon') ?>
                </button>
            </div>
        </header>

        <div class="dashboard-content">
            <div class="dashboard-title">
                <div>
                    <span class="badge"><?= svg_icon('dashboard') ?> Admin Panel</span>
                    <h1>Submissions Directory</h1>
                </div>
                <a class="btn btn-primary" href="add_team.php"><?= svg_icon('plus') ?> Add Team</a>
            </div>

            <section class="stats-grid">
                <article class="stat-card dark-stat">
                    <p>Teams Registered</p>
                    <strong><?= $totalTeams ?></strong>
                    <div class="progress-bar"><span class="progress-fill-72"></span></div>
                </article>
                <article class="stat-card">
                    <p>Total Users</p>
                    <strong><?= $totalUsers ?></strong>
                </article>
                <article class="stat-card">
                    <p>Evaluations Saved</p>
                    <strong><?= $totalEvaluations ?></strong>
                    <div class="progress-bar"><span class="progress-fill-50"></span></div>
                </article>
            </section>

            <section class="data-panel">
                <div class="panel-header">
                    <h2>Projects and Teams</h2>
                    <a class="btn btn-primary compact" href="add_team.php"><?= svg_icon('plus') ?> Add Team/Project</a>
                </div>

                <?php if (!$teams): ?>
                    <div class="empty-state">No teams yet. Add your first project to start evaluation.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Project & Image</th>
                                    <th>Team Name</th>
                                    <th>Score Summary</th>
                                    <th>Demo Link</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($teams as $team): ?>
                                    <tr data-search-row="teams">
                                        <td>
                                            <div class="project-cell">
                                                <?php if ($team['image']): ?>
                                                    <div class="project-thumb">
                                                        <img src="../<?= e($team['image']) ?>" alt="<?= e($team['project_name']) ?>">
                                                    </div>
                                                <?php else: ?>
                                                    <div class="placeholder-thumb"><?= e(strtoupper(substr($team['project_name'], 0, 1))) ?></div>
                                                <?php endif; ?>
                                                <div>
                                                    <span class="cell-title"><?= e($team['project_name']) ?></span>
                                                    <span class="cell-subtitle"><?= e($team['description']) ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td><strong><?= e($team['team_name']) ?></strong></td>
                                        <td>
                                            <span class="badge-status">Total <?= number_format((float) $team['final_score'], 2) ?>/100</span>
                                        </td>
                                        <td>
                                            <?php if ($team['demo_link']): ?>
                                                <a class="inline-link" href="<?= e($team['demo_link']) ?>" target="_blank" rel="noopener">
                                                    <?= svg_icon('external') ?> Open demo
                                                </a>
                                            <?php else: ?>
                                                <span class="muted">No link</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <div class="table-actions">
                                                <a class="icon-button-edit" href="edit_team.php?id=<?= (int) $team['id'] ?>" title="Edit team">
                                                    <?= svg_icon('edit') ?>
                                                </a>
                                                <form method="POST" action="delete_team.php">
                                                    <input type="hidden" name="id" value="<?= (int) $team['id'] ?>">
                                                    <button class="icon-button-trash" type="submit" title="Delete team" data-confirm="Delete this team and its evaluations?">
                                                        <?= svg_icon('trash') ?>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>
</div>

</body>
</html>
