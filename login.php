<?php
require_once __DIR__ . '/includes/auth_check.php';

if (is_logged_in()) {
    redirect(role_home(current_user()['role']));
}

$pageTitle = 'Login | Voteko';
$basePath = '';
$activePage = 'login';
$bodyClass = 'auth-page';
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean_text($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        $statement = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $statement->execute([$email]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];

            redirect(role_home($user['role']));
        }

        $errors[] = 'Invalid email or password.';
    }
}

include __DIR__ . '/includes/header.php';
?>

<main class="auth-shell">
    <section class="auth-card">
        <h1>Welcome Back</h1>
        <p class="muted">Sign in to continue to your Voteko workspace.</p>

        <?php if ($errors): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="form-grid" style="margin-bottom: 25px;">
            <div class="form-group full">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="<?= e($email) ?>" placeholder="admin@voteko.local" required>
            </div>
            <div class="form-group full">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="password123" required>
            </div>
            <div class="form-group full">
                <button class="btn btn-primary full" type="submit">Login</button>
            </div>
        </form>

        <div class="demo-credentials" style="display: none;">
            <strong>Demo accounts</strong><br>
            admin@voteko.local, committee@voteko.local, recruiter@voteko.local<br>
            Password: password123
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
