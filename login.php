<?php
/*
 * login.php — the login form and authentication logic.
 *
 * This page handles two scenarios:
 *   GET  request → show the empty login form.
 *   POST request → validate credentials and create a session.
 */

// Load helpers (sessions, DB, e(), redirect(), etc.).
require_once __DIR__ . '/includes/auth_check.php';

/*
 * If the user is already logged in there is nothing to do here.
 * redirect() sends them straight to their role's home page.
 * role_home() and current_user() are defined in auth_check.php.
 */
if (is_logged_in()) {
    redirect(role_home(current_user()['role']));
}

/*
 * $pageTitle is set BEFORE including header.php (the "variable hoisting" pattern).
 * header.php reads $pageTitle with the ?? operator, so setting it here ensures
 * the correct title appears in the browser tab.
 */
$pageTitle  = 'Login | Voteko';
$basePath   = '';       // Root-level page — no prefix needed for asset paths.
$activePage = 'login';
$bodyClass  = 'auth-page'; // CSS class applied to <body> for the full-screen auth layout.
$errors     = [];       // Collect validation error messages here.
$email      = '';       // Preserve the typed email so the field re-populates on error.

/*
 * $_SERVER['REQUEST_METHOD'] tells us how the browser sent this request.
 * 'GET'  = user just opened the page (show form).
 * 'POST' = user submitted the form (process credentials).
 *
 * This pattern — "check the method at the top of the same page" — is called
 * a self-posting form. The form's action="login.php" posts back to this file.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /*
     * $_POST contains data the browser sent in the form body.
     * The ?? '' provides an empty string if the field was missing from the request.
     *
     * clean_text() trims whitespace so " admin@voteko.local " is treated the
     * same as "admin@voteko.local".
     *
     * Password is cast to string but NOT trimmed — some people have passwords
     * that intentionally start or end with a space.
     */
    $email    = clean_text($_POST['email']    ?? '');
    $password = (string) ($_POST['password'] ?? '');

    // Basic presence check — both fields must have content before we query the DB.
    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        /*
         * PDO prepared statement — SQL injection prevention.
         *
         * NEVER build a query by concatenating user input:
         *   "SELECT * FROM users WHERE email = '$email'"   ← DANGEROUS
         * An attacker could submit: admin@x.com' OR '1'='1
         * and log in without a real password.
         *
         * prepare() sends the SQL template to MySQL with a ? placeholder.
         * execute([$email]) sends the value separately; MySQL treats it as
         * pure data, never as SQL code. The placeholder cannot be escaped out of.
         *
         * LIMIT 1 stops MySQL as soon as it finds the first match — slightly faster
         * and good practice for unique-key lookups.
         */
        $statement = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $statement->execute([$email]);

        // fetch() returns one row as an associative array, or false if not found.
        $user = $statement->fetch();

        /*
         * password_verify() compares the plain-text password the user typed
         * against the bcrypt hash stored in the database.
         *
         * WHY NOT store the plain password?
         * If your database is stolen, plain passwords give attackers instant
         * access to every account — including other sites where users reused
         * the same password. A bcrypt hash is computationally expensive to
         * reverse, so stolen hashes buy users time to change passwords.
         *
         * password_hash() (used in add_user.php) creates the hash.
         * password_verify() is the matching function that checks it.
         */
        if ($user && password_verify($password, $user['password'])) {

            /*
             * Store only safe, non-sensitive data in $_SESSION.
             * We deliberately exclude the password hash — there is no reason
             * to carry it around in the session. The session data is stored
             * server-side (in /tmp or a database, depending on configuration)
             * and identified by a cookie. Only the session ID travels to the browser.
             */
            $_SESSION['user'] = [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ];

            /*
             * Post-login redirect: after writing the session, send the user to
             * their dashboard. This is the "Post/Redirect/Get" (PRG) pattern —
             * redirecting after a POST prevents the browser from re-submitting
             * the form if the user refreshes the page.
             */
            redirect(role_home($user['role']));
        }

        // If we reach here, either no user was found or password_verify returned false.
        // We show a single vague error intentionally — revealing which part is wrong
        // (wrong email vs. wrong password) helps attackers enumerate valid accounts.
        $errors[] = 'Invalid email or password.';
    }
}

// Always include header.php last, after all PHP logic, so header() calls work.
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
                        <!-- e() escapes the error message in case it contains HTML characters. -->
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="form-grid" style="margin-bottom: 25px;">
            <div class="form-group full">
                <label for="email">Email Address</label>
                <!--
                    value="<?= e($email) ?>" re-populates the email field after a failed
                    login. The user does not have to retype their email.
                    e() is essential here — without it a crafted email address
                    could inject HTML attributes into the input tag.
                -->
                <input id="email" name="email" type="email" value="<?= e($email) ?>" placeholder="admin@voteko.local" required>
            </div>
            <div class="form-group full">
                <label for="password">Password</label>
                <!-- Password field is never re-populated — never echo passwords back. -->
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
