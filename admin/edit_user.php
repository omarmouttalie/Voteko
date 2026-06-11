<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$userId = (int) ($_GET['id'] ?? 0);
$statement = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1');
$statement->execute([$userId]);
$managedUser = $statement->fetch();

if (!$managedUser || $managedUser['role'] === 'admin') {
    redirect('users.php');
}

$pageTitle = 'Edit User | Voteko';
$basePath = '../';
$activePage = 'users';
$showPublicHeader = false;
$bodyClass = 'app-body';
$errors = [];
$values = $managedUser;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['name'] = clean_text($_POST['name'] ?? '');
    $values['email'] = strtolower(clean_text($_POST['email'] ?? ''));
    $values['role'] = clean_text($_POST['role'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($values['name'] === '') {
        $errors[] = 'Name is required.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if (!in_array($values['role'], ['committee', 'recruiter'], true)) {
        $errors[] = 'Choose Committee or Recruiter as the user role.';
    }

    if ($password !== '' && strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if ($password !== $passwordConfirmation) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (!$errors) {
        $emailCheck = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1');
        $emailCheck->execute([$values['email'], $userId]);

        if ($emailCheck->fetch()) {
            $errors[] = 'That email address is already in use.';
        }
    }

    if (!$errors) {
        if ($password === '') {
            $update = $pdo->prepare('
                UPDATE users
                SET name = ?, email = ?, role = ?
                WHERE id = ? AND role <> "admin"
            ');
            $update->execute([$values['name'], $values['email'], $values['role'], $userId]);
        } else {
            $update = $pdo->prepare('
                UPDATE users
                SET name = ?, email = ?, role = ?, password = ?
                WHERE id = ? AND role <> "admin"
            ');
            $update->execute([
                $values['name'],
                $values['email'],
                $values['role'],
                password_hash($password, PASSWORD_DEFAULT),
                $userId,
            ]);
        }

        redirect('users.php');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Edit User</h1>
            <a class="btn btn-ghost compact" href="users.php">Back to users</a>
        </header>

        <div class="dashboard-content">
            <div class="form-page-title">
                <span class="badge"><?= svg_icon('edit') ?> Account Settings</span>
                <h1><?= e($managedUser['name']) ?></h1>
                <p class="muted">Update evaluator access or assign a new password.</p>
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

                    <form method="POST" action="edit_user.php?id=<?= $userId ?>" class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input id="name" name="name" value="<?= e($values['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input id="email" name="email" type="email" value="<?= e($values['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role" required>
                                <option value="committee" <?= $values['role'] === 'committee' ? 'selected' : '' ?>>Committee</option>
                                <option value="recruiter" <?= $values['role'] === 'recruiter' ? 'selected' : '' ?>>Recruiter / Trainer</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="password">New Password</label>
                            <input id="password" name="password" type="password" minlength="8">
                            <small class="muted">Leave blank to keep the current password.</small>
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Confirm New Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8">
                        </div>
                        <div class="form-group full">
                            <button class="btn btn-primary" type="submit">Save Changes</button>
                        </div>
                    </form>
                </section>

                <aside class="side-note">
                    <h3>Evaluation History</h3>
                    <p>Changing an evaluator's role keeps the account, while deleting it also removes evaluations linked to that user.</p>
                </aside>
            </div>
        </div>
    </main>
</div>

</body>
</html>
