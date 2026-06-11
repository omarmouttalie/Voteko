<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$pageTitle = 'Evaluations | Voteko';
$basePath = '../';
$activePage = 'evaluations';
$showPublicHeader = false;
$bodyClass = 'app-body';

$committeeScores = $pdo->query("
    SELECT committee_scores.*, teams.team_name, teams.project_name, users.name AS evaluator_name
    FROM committee_scores
    JOIN teams ON teams.id = committee_scores.team_id
    JOIN users ON users.id = committee_scores.evaluator_id
    ORDER BY committee_scores.created_at DESC
")->fetchAll();

$recruiterScores = $pdo->query("
    SELECT recruiter_scores.*, teams.team_name, teams.project_name, users.name AS evaluator_name
    FROM recruiter_scores
    JOIN teams ON teams.id = recruiter_scores.team_id
    JOIN users ON users.id = recruiter_scores.evaluator_id
    ORDER BY recruiter_scores.created_at DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Evaluations</h1>
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                <?= svg_icon('sun') ?><?= svg_icon('moon') ?>
            </button>
        </header>

        <div class="dashboard-content">
            <div class="dashboard-title">
                <div>
                    <span class="badge"><?= svg_icon('calculator') ?> Score Audit</span>
                    <h1>Saved Evaluations</h1>
                </div>
            </div>

            <section class="data-panel">
                <div class="panel-header"><h2>Committee Scores - Phase 1 /45</h2></div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Team</th>
                                <th>Project</th>
                                <th>Evaluator</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($committeeScores as $score): ?>
                                <tr>
                                    <td><?= e($score['team_name']) ?></td>
                                    <td><?= e($score['project_name']) ?></td>
                                    <td><?= e($score['evaluator_name']) ?></td>
                                    <td><span class="badge-status"><?= number_format((float) $score['total_score'], 2) ?>/45</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="data-panel panel-spaced">
                <div class="panel-header"><h2>Recruiter Scores - Phase 2 /55</h2></div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Team</th>
                                <th>Project</th>
                                <th>Evaluator</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recruiterScores as $score): ?>
                                <tr>
                                    <td><?= e($score['team_name']) ?></td>
                                    <td><?= e($score['project_name']) ?></td>
                                    <td><?= e($score['evaluator_name']) ?></td>
                                    <td><span class="badge-status"><?= number_format((float) $score['total_score'], 2) ?>/55</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

</body>
</html>
