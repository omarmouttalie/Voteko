<?php

// setting 
$pageTitle = 'Leaderboard | Voteko';
$basePath = '';
$activePage = 'leaderboard';
include __DIR__ . '/includes/header.php';


// creating query and preparing it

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
    ORDER BY final_score DESC, teams.created_at ASC
");
// fetching the data returned from the database

$teams = $statement->fetchAll();
?>

<main class="page-main section">
    <div class="section-heading">
        <div>
            <span class="badge"><?= svg_icon('trophy') ?> Live Ranking</span>
            <h2>Leaderboard</h2>
        </div>

        <?php
        if (is_logged_in()):
            $dashboardUrl = $basePath . role_home(current_user()['role']);
        ?>
            <a class="btn btn-dark compact" href="<?= e($dashboardUrl) ?>">
                <?= svg_icon('dashboard') ?>
                Go to Dashboard
            </a>
        <?php endif; ?>
    </div>

    <?php if (!$teams): ?>
        <div class="empty-state">No teams are registered yet.</div>
    <?php else: ?>
        <div class="leaderboard-board">
            <div class="leaderboard-head" aria-hidden="true">
                <span>Rank</span>
                <span>Team &amp; project</span>
                <span>Committee</span>
                <span>Recruiter</span>
                <span>Overall score</span>
            </div>

            <div class="leaderboard-list">
                <?php foreach ($teams as $index => $team): ?>
                    <?php
                    $rank = $index + 1;
                    $rankClass = $rank <= 3 ? ' rank-' . $rank : '';
                    $finalScore = (float) $team['final_score'];
                    ?>
                    <article class="leaderboard-row<?= $rankClass ?>">
                        <div class="leaderboard-rank">
                            <span class="rank-marker" aria-label="Rank <?= $rank ?>"><?= $rank ?></span>
                        </div>

                        <div class="leaderboard-team">
                            <strong><?= e($team['team_name']) ?></strong>
                            <span><?= e($team['project_name']) ?></span>
                        </div>

                        <div class="phase-score committee-score">
                            <span>Committee</span>
                            <div><strong><?= number_format((float) $team['committee_score'], 2) ?></strong><small>/45</small></div>
                        </div>

                        <div class="phase-score recruiter-score">
                            <span>Recruiter</span>
                            <div><strong><?= number_format((float) $team['recruiter_score'], 2) ?></strong><small>/55</small></div>
                        </div>

                        <div class="leaderboard-result">
                            <div class="leaderboard-score">
                                <strong><?= number_format($finalScore, 2) ?></strong>
                                <span>/100</span>
                            </div>
                            <progress
                                class="leaderboard-progress"
                                max="100"
                                value="<?= e((string) min(100, max(0, $finalScore))) ?>"
                                aria-label="<?= e($team['team_name']) ?> overall score"
                            ><?= number_format($finalScore, 2) ?></progress>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
