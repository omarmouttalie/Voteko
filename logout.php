<?php
/*
 * logout.php — destroy the session and send the user back to the homepage.
 *
 * Three steps are needed for a complete logout. Skipping any one of them
 * leaves security holes.
 */

// Load helpers so we have access to redirect() and the session is started.
require_once __DIR__ . '/includes/auth_check.php';

/*
 * Step 1 — Empty the session data array.
 *
 * $_SESSION = [] overwrites the session superglobal with an empty array.
 * This immediately removes the stored user data (['id', 'name', 'email', 'role'])
 * so that any code running after this point can no longer read it.
 * Doing this before session_destroy() is the recommended order.
 */
$_SESSION = [];

/*
 * Step 2 — Destroy the server-side session record.
 *
 * session_destroy() deletes the session file (or database record) that PHP
 * was using to store the session data. Without this, an attacker who obtained
 * the old session ID cookie (e.g. from browser history on a shared computer)
 * could potentially start a new request and have PHP load the session again.
 * After session_destroy(), that session ID is permanently invalid.
 *
 * Note: session_destroy() does NOT clear the $_SESSION variable itself —
 * that is why we did $_SESSION = [] first.
 */
session_destroy();

/*
 * Step 3 — Redirect to the public homepage.
 *
 * After destroying the session there is nothing useful to render, so we
 * immediately send the browser to index.php. redirect() calls exit, so
 * no code after this line ever runs.
 */
redirect('index.php');
