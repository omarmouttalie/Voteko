<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('recruiter', '../');

$criteria = [
    'innovation' => ['label' => 'Innovation', 'max' => 10],
    'functionalities' => ['label' => 'Functionalities', 'max' => 10],
    'technical_quality' => ['label' => 'Technical Quality', 'max' => 10],
    'ux_ui' => ['label' => 'UX/UI', 'max' => 10],
    'presentation_quality' => ['label' => 'Presentation Quality', 'max' => 10],
    'presentation_duration' => ['label' => 'Presentation Duration', 'max' => 3],
    'documentation' => ['label' => 'Documentation', 'max' => 2],
];

$teamId = (int) ($_GET['team_id'] ?? 0);
$teamStatement = $pdo->prepare('SELECT * FROM teams WHERE id = ?');
$teamStatement->execute([$teamId]);
$team = $teamStatement->fetch();

if (!$team) {
    redirect('dashboard.php');
}

$evaluatorId = current_user()['id'];
$scoreStatement = $pdo->prepare('SELECT * FROM recruiter_scores WHERE team_id = ? AND evaluator_id = ?');
$scoreStatement->execute([$teamId, $evaluatorId]);
$existingScore = $scoreStatement->fetch();

$errors = [];
$fieldErrors = [];
$success = '';
$formValues = $existingScore ?: [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validate_scores($_POST, $criteria, $_POST['score_completed'] ?? []);
    $errors = $validation['errors'];
    $fieldErrors = $validation['field_errors'];
    $formValues = $_POST;

    if ($validation['valid']) {
        $scores = $validation['scores'];
        $total = $validation['total'];

        if ($existingScore) {
            $statement = $pdo->prepare('
                UPDATE recruiter_scores
                SET innovation = ?, functionalities = ?, technical_quality = ?, ux_ui = ?,
                    presentation_quality = ?, presentation_duration = ?, documentation = ?, total_score = ?
                WHERE team_id = ? AND evaluator_id = ?
            ');
            $statement->execute([
                $scores['innovation'],
                $scores['functionalities'],
                $scores['technical_quality'],
                $scores['ux_ui'],
                $scores['presentation_quality'],
                $scores['presentation_duration'],
                $scores['documentation'],
                $total,
                $teamId,
                $evaluatorId,
            ]);
        } else {
            $statement = $pdo->prepare('
                INSERT INTO recruiter_scores
                (team_id, evaluator_id, innovation, functionalities, technical_quality, ux_ui,
                 presentation_quality, presentation_duration, documentation, total_score)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $statement->execute([
                $teamId,
                $evaluatorId,
                $scores['innovation'],
                $scores['functionalities'],
                $scores['technical_quality'],
                $scores['ux_ui'],
                $scores['presentation_quality'],
                $scores['presentation_duration'],
                $scores['documentation'],
                $total,
            ]);
        }

        $success = 'Evaluation saved successfully.';
        $scoreStatement->execute([$teamId, $evaluatorId]);
        $existingScore = $scoreStatement->fetch();
        $formValues = $existingScore;
    }
}

$pageTitle = 'Recruiter Evaluation | Voteko';
$basePath = '../';
$activePage = 'evaluate';
$showPublicHeader = false;
$bodyClass = 'app-body';

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Phase 2 Evaluation</h1>
            <a class="btn btn-ghost compact" href="dashboard.php">Back to teams</a>
        </header>

        <div class="dashboard-content">
            <div class="form-page-title">
                <span class="badge"><?= svg_icon('briefcase') ?> Recruiter /55</span>
                <h1><?= e($team['project_name']) ?></h1>
                <p class="muted"><?= e($team['team_name']) ?> - <?= e($team['description']) ?></p>
            </div>

            <?php if ($success): ?>
                <div class="alert success"><?= e($success) ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="score-form-layout">
                <form method="POST" class="form-card" data-score-form="recruiter" data-max-total="55">
                    <div class="alert error" hidden data-form-error></div>
                    <div class="criteria-grid">
                        <?php foreach ($criteria as $field => $details): ?>
                            <?php $fieldValue = isset($formValues[$field]) && $formValues[$field] !== '' ? $formValues[$field] : 0; ?>
                            <?php
                            $fieldCompleted = $existingScore
                                || (($_POST['score_completed'][$field] ?? '') === '1');
                            ?>
                            <div class="score-slider<?= isset($fieldErrors[$field]) ? ' has-error' : '' ?>" data-score-field>
                                <div class="score-slider-heading">
                                    <label for="<?= e($field) ?>"><?= e($details['label']) ?></label>
                                    <output for="<?= e($field) ?>" data-score-value>
                                        <strong><?= number_format((float) $fieldValue, 1) ?></strong>
                                        <span>/<?= e($details['max']) ?></span>
                                    </output>
                                </div>
                                <input
                                    id="<?= e($field) ?>"
                                    name="<?= e($field) ?>"
                                    type="range"
                                    min="0"
                                    max="<?= e($details['max']) ?>"
                                    step="0.5"
                                    value="<?= e($fieldValue) ?>"
                                    data-score-input
                                    data-label="<?= e($details['label']) ?>"
                                    aria-invalid="<?= isset($fieldErrors[$field]) ? 'true' : 'false' ?>"
                                    required
                                >
                                <input
                                    type="hidden"
                                    name="score_completed[<?= e($field) ?>]"
                                    value="<?= $fieldCompleted ? '1' : '0' ?>"
                                    data-score-completed
                                >
                                <div class="score-slider-scale" aria-hidden="true">
                                    <span>0</span>
                                    <span><?= e($details['max']) ?></span>
                                </div>
                                <span class="score-field-error" data-score-field-error<?= isset($fieldErrors[$field]) ? '' : ' hidden' ?>>
                                    <?= isset($fieldErrors[$field]) ? e($fieldErrors[$field]) : '' ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="button-row">
                        <button class="btn btn-primary" type="submit">Save Evaluation</button>
                        <a class="btn btn-ghost" href="dashboard.php">Cancel</a>
                    </div>
                </form>

                <aside class="score-total-card">
                    <span>Total Score</span>
                    <strong data-score-total="recruiter">0.00 / 55</strong>
                    <p>All criteria must be completed before PHP saves this evaluation.</p>
                </aside>
            </div>
        </div>
    </main>
</div>

</body>
</html>
