<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$pageTitle = 'Add Team | Voteko';
$basePath = '../';
$activePage = 'teams';
$showPublicHeader = false;
$bodyClass = 'app-body';
$errors = [];
$values = [
    'team_name' => '',
    'project_name' => '',
    'description' => '',
    'demo_link' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['team_name'] = clean_text($_POST['team_name'] ?? '');
    $values['project_name'] = clean_text($_POST['project_name'] ?? '');
    $values['description'] = clean_text($_POST['description'] ?? '');
    $values['demo_link'] = normalize_url($_POST['demo_link'] ?? '');

    if ($values['team_name'] === '') {
        $errors[] = 'Team name is required.';
    }

    if ($values['project_name'] === '') {
        $errors[] = 'Project name is required.';
    }

    if ($values['description'] === '') {
        $errors[] = 'Description is required.';
    }

    validate_url_or_empty($values['demo_link'], $errors);

    $image = '';

    if (!$errors) {
        $image = handle_project_image_upload('image', $errors);
    }

    if (!$errors) {
        $statement = $pdo->prepare('
            INSERT INTO teams (team_name, project_name, description, image, demo_link)
            VALUES (?, ?, ?, ?, ?)
        ');
        $statement->execute([
            $values['team_name'],
            $values['project_name'],
            $values['description'],
            $image,
            $values['demo_link'],
        ]);

        redirect('projects.php');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Add Team</h1>
            <a class="btn btn-ghost compact" href="projects.php">Back to projects</a>
        </header>

        <div class="dashboard-content">
            <div class="form-page-title">
                <span class="badge"><?= svg_icon('plus') ?> New Submission</span>
                <h1>Add Team & Project</h1>
                <p class="muted">Create the team card used by judges during both evaluation phases.</p>
            </div>

            <div class="form-page">
                <section class="form-card">
                    <?php if ($errors): ?>
                        <div class="alert error">
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="add_team.php" enctype="multipart/form-data" class="form-grid">
                        <div class="form-group">
                            <label for="team_name">Team Name</label>
                            <input id="team_name" name="team_name" value="<?= e($values['team_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="project_name">Project Name</label>
                            <input id="project_name" name="project_name" value="<?= e($values['project_name']) ?>" required>
                        </div>
                        <div class="form-group full">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" required><?= e($values['description']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">Project Image</label>
                            <input id="image" name="image" type="file" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label for="demo_link">Demo Link</label>
                            <input id="demo_link" name="demo_link" type="url" value="<?= e($values['demo_link']) ?>" placeholder="https://example.com">
                        </div>
                        <div class="form-group full">
                            <button class="btn btn-primary" type="submit">Save Team</button>
                        </div>
                    </form>
                </section>

                <aside class="side-note">
                    <h3>Team Card</h3>
                    <p>Each team card stores project details, image, demo link, and score summary. Judges will use this information before submitting evaluations.</p>
                </aside>
            </div>
        </div>
    </main>
</div>

</body>
</html>
