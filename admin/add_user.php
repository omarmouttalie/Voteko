<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$pageTitle = 'Add User | Voteko';
$basePath = '../';
$activePage = 'users';
$showPublicHeader = false;
$bodyClass = 'app-body';
$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'role' => 'committee',
];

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

    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if ($password !== $passwordConfirmation) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (!$errors) {
        $emailCheck = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $emailCheck->execute([$values['email']]);

        if ($emailCheck->fetch()) {
            $errors[] = 'That email address is already in use.';
        }
    }

    if (!$errors) {
        $statement = $pdo->prepare('
            INSERT INTO users (name, email, password, role)
            VALUES (?, ?, ?, ?)
        ');
        $statement->execute([
            $values['name'],
            $values['email'],
            password_hash($password, PASSWORD_DEFAULT),
            $values['role'],
        ]);

        redirect('users.php');
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Add User</h1>
            <a class="btn btn-ghost compact" href="users.php">Back to users</a>
        </header>

        <div class="dashboard-content">
            <div class="form-page-title">
                <span class="badge"><?= svg_icon('plus') ?> New Account</span>
                <h1>Add Evaluator</h1>
                <p class="muted">Create a committee or recruiter account for the scoring workspace.</p>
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

                    <form method="POST" action="add_user.php" class="form-grid">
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
                            <label for="password">Password</label>
                            <input id="password" name="password" type="password" minlength="8" required>
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required>
                        </div>
                        <div class="form-group full">
                            <button class="btn btn-primary" type="submit">Create User</button>
                        </div>
                    </form>
                </section>

                <aside class="side-note">
                    <h3>Protected Admin Account</h3>
                    <p>New accounts can only be committee or recruiter users. Admin credentials remain locked.</p>
                </aside>
            </div>
        </div>
    </main>
</div>

</body>
</html>
