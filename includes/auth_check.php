<?php
/*
 * Shared helpers for sessions, authentication, validation, uploads, and SVG icons.
 * The code is intentionally simple so students can follow the flow page by page.
 *
 * Every page that needs login protection starts with:
 *   require_once __DIR__ . '/includes/auth_check.php';
 * That one line loads this file, starts the session, and connects to the database.
 */


/*
 * session_status() returns PHP_SESSION_NONE when no session has been started
 * yet for this request. We check first because calling session_start() twice
 * would cause a PHP warning. Any page that includes this file is safe.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
 * Load the database connection ($pdo) from the config file.
 * dirname(__DIR__) means "the folder one level above the folder this file is in",
 * which resolves to the project root — so the path always works regardless of
 * which page included this file.
 */
require_once dirname(__DIR__) . '/config/db.php';


/*
 * e() — escape output to prevent XSS (Cross-Site Scripting).
 *
 * XSS is when an attacker injects malicious HTML or JavaScript into your page
 * by storing it in the database or putting it in a URL. For example, if a
 * team name were: <script>alert('hacked')</script>
 * printing it raw would execute that script in every visitor's browser.
 *
 * htmlspecialchars() converts dangerous characters to safe HTML entities:
 *   <  →  &lt;
 *   >  →  &gt;
 *   "  →  &quot;
 *   '  →  &#039;
 *
 * ENT_QUOTES converts both single and double quotes.
 * 'UTF-8' tells PHP the string is UTF-8 encoded (matches our database charset).
 *
 * Rule of thumb: always wrap any user-supplied value in e() before printing it.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}


/*
 * redirect() — send the browser to a different URL.
 *
 * header('Location: …') sets an HTTP response header that tells the browser
 * "go here instead". It MUST be called before any HTML output is sent,
 * otherwise PHP shows a "headers already sent" warning.
 *
 * exit is CRITICAL here. Without it PHP would keep running the rest of the
 * current script even after sending the redirect header. That means sensitive
 * code below the redirect() call could still execute. exit() stops everything.
 */
function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

/*
 * current_user() — return the logged-in user's data, or null if nobody is logged in.
 *
 * $_SESSION is a special PHP superglobal array that holds session data.
 * We store the user's info in $_SESSION['user'] when they log in (see login.php).
 *
 * The ?? operator is the "null coalescing" operator introduced in PHP 7.
 * It means: "use the left side if it exists and is not null, otherwise use the right side."
 * So $_SESSION['user'] ?? null means: "return $_SESSION['user'] if it exists, else null."
 * This avoids an "undefined index" notice if 'user' was never set.
 */
function current_user()
{
    return $_SESSION['user'] ?? null;
}

/*
 * is_logged_in() — simple boolean check: is there a logged-in user?
 *
 * We call current_user() and check if it returned something (not null).
 * Returns true if logged in, false if not. Used by every page that needs to
 * behave differently for guests vs. authenticated users.
 */
function is_logged_in()
{
    return current_user() !== null;
}


/*
 * role_home() — role-based routing: return the correct dashboard URL for a role.
 *
 * Different users should land on different pages after login:
 *   admin      → admin/projects.php
 *   committee  → committee/dashboard.php
 *   recruiter  → recruiter/dashboard.php
 *
 * By centralising this logic here, every redirect in the app stays consistent.
 * If you add a new role you only change this one function.
 */
function role_home($role)
{
    if ($role === 'admin') {
        return 'admin/projects.php';
    }

    if ($role === 'committee') {
        return 'committee/dashboard.php';
    }

    // Default: any other role (e.g. 'recruiter') goes to the recruiter dashboard.
    return 'recruiter/dashboard.php';
}

/*
 * require_login() — the "guard" pattern: bounce unauthenticated visitors to login.
 *
 * Call this at the top of any page that requires a login. If the user is not
 * logged in they are immediately redirected to login.php and the rest of the
 * page script never runs.
 *
 * $basePath is needed because pages in subdirectories (e.g. admin/) must prefix
 * relative links with '../' to reach files in the project root.
 */
function require_login($basePath = '')
{
    if (!is_logged_in()) {
        redirect($basePath . 'login.php');
    }
}

/*
 * require_role() — layered access control: only allow a specific role.
 *
 * First calls require_login() to ensure there is a logged-in user at all.
 * Then checks whether that user's role matches the required role.
 * If not, they are redirected to their own correct homepage.
 *
 * This two-layer check means:
 *   - Guests → sent to login page
 *   - Wrong role (e.g. a recruiter hitting an admin page) → sent to their own dashboard
 */
function require_role($role, $basePath = '')
{
    require_login($basePath);

    if (current_user()['role'] !== $role) {
        redirect($basePath . role_home(current_user()['role']));
    }
}

/*
 * clean_text() — strip leading and trailing whitespace from a string.
 *
 * Users often accidentally add spaces when typing into form fields.
 * trim() removes those invisible characters so " admin " becomes "admin".
 * (string) casts the value first in case PHP receives something that is not
 * already a string (e.g. null from a missing form field).
 */
function clean_text($value)
{
    return trim((string) $value);
}

/*
 * normalize_url() — make sure a URL starts with http:// or https://.
 *
 * If a user types "example.com" instead of "https://example.com", we add the
 * protocol so the link works. An empty string is returned as-is (the field
 * is optional).
 *
 * preg_match() tests the URL against a regular expression:
 *   /^https?:\/\//i
 *   ^       — must start here (beginning of string)
 *   https?  — "http" followed by an optional "s"
 *   :\/\/   — a literal "://" (slashes are escaped because / ends the regex)
 *   i       — case-insensitive flag (matches HTTP:// and HTTPS:// too)
 *
 * If the URL does NOT match that pattern, we prepend 'https://'.
 */
function normalize_url($url)
{
    $url = trim((string) $url);

    if ($url === '') {
        return '';
    }

    if (!preg_match('/^https?:\/\//i', $url)) {
        $url = 'https://' . $url;
    }

    return $url;
}

/*
 * validate_url_or_empty() — validate a URL only if one was provided.
 *
 * The demo link is optional, so an empty string is always accepted.
 * If a non-empty value was given, PHP's built-in filter_var() checks
 * whether it is a properly formed URL (contains a scheme, a host, etc.).
 * FILTER_VALIDATE_URL returns false for invalid URLs.
 *
 * &$errors — the & passes the $errors array BY REFERENCE, meaning any
 * $errors[] = '…' inside this function modifies the original array in the
 * calling script, not a local copy. Without & we would lose the error message.
 */
function validate_url_or_empty($url, &$errors, $label = 'Demo link')
{
    if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = $label . ' must be a valid URL.';
    }
}

/*
 * handle_project_image_upload() — validate and save an uploaded image file.
 *
 * When a browser submits a form with enctype="multipart/form-data" and a file
 * input, PHP populates the $_FILES superglobal. For a field named "image" it
 * looks like:
 *   $_FILES['image']['name']     — original filename from the user's computer
 *   $_FILES['image']['tmp_name'] — temporary path where PHP stored the upload
 *   $_FILES['image']['size']     — file size in bytes
 *   $_FILES['image']['error']    — error code (0 = no error)
 *
 * Returns the relative path to the saved file, or the existing path if no new
 * file was uploaded (useful for "edit" forms that keep the old image).
 *
 * &$errors — passed by reference so errors bubble up to the calling page.
 */
function handle_project_image_upload($fieldName, &$errors, $existingImage = '')
{
    // UPLOAD_ERR_NO_FILE means the user left the file input empty.
    // That is fine — just keep the existing image path (or '' for new teams).
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existingImage;
    }

    // Any other non-zero error code means something went wrong during upload
    // (file too large for php.ini, network issue, etc.).
    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed. Please try again.';
        return $existingImage;
    }

    // 3 * 1024 * 1024 = 3,145,728 bytes = 3 MB.
    // We check size on the server even though HTML has accept= because the
    // browser check can be bypassed. Server-side validation is the real gate.
    if ($_FILES[$fieldName]['size'] > 3 * 1024 * 1024) {
        $errors[] = 'Project image must be smaller than 3 MB.';
        return $existingImage;
    }

    /*
     * Extension whitelist — only allow known image types.
     * We check the file extension rather than the Content-Type header because
     * a malicious user can spoof the MIME type (lie about the header) but
     * cannot easily change the extension without failing the whitelist.
     * pathinfo() extracts the extension; strtolower() normalises it so '.JPG'
     * and '.jpg' are treated the same.
     *
     * NOTE: For production apps you should also check the actual file contents
     * (e.g. using finfo_file()) because an attacker could rename a PHP file to
     * 'exploit.jpg'. The extension check here is a reasonable first layer.
     */
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $originalName = $_FILES[$fieldName]['name'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        $errors[] = 'Project image must be JPG, PNG, GIF, or WEBP.';
        return $existingImage;
    }

    // Make sure the uploads/ directory exists; create it if not.
    $uploadDirectory = dirname(__DIR__) . '/uploads';

    if (!is_dir($uploadDirectory)) {
        // 0777 = full permissions; true = create parent directories too.
        mkdir($uploadDirectory, 0777, true);
    }

    /*
     * uniqid('team_', true) generates a unique filename like "team_6a27e656214eb1.15349635".
     * The second argument (true) adds extra entropy from the system clock to
     * make collisions even less likely. We append the original extension so
     * servers and browsers still know the file type.
     *
     * Never use the original filename from $_FILES — it could contain spaces,
     * special characters, or be crafted to overwrite an existing file.
     */
    $fileName = uniqid('team_', true) . '.' . $extension;
    $targetPath = $uploadDirectory . '/' . $fileName;

    /*
     * move_uploaded_file() moves the temporary file to our uploads folder.
     * It is safer than rename() or copy() because it verifies the file was
     * actually uploaded via HTTP POST, preventing attackers from moving
     * arbitrary files on the server.
     */
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        $errors[] = 'Could not save the uploaded image.';
        return $existingImage;
    }

    // Return the relative path so it can be stored in the database.
    return 'uploads/' . $fileName;
}


function validate_scores($source, $criteria, $completionSource = [])
{
    $errors = [];
    $scores = [];
    $fieldErrors = [];

    // Loop over every criterion defined for this evaluation phase.
    foreach ($criteria as $field => $details) {
        $label = $details['label'];
        $max = $details['max'];

        // Get the raw value from the submitted data (or '' if missing).
        $rawValue = $source[$field] ?? '';

        // The hidden input 'score_completed[field]' is set to '1' by JavaScript
        // when the user moves the slider. If it is not '1', the field is untouched.
        $isCompleted = ($completionSource[$field] ?? '') === '1';

        // Require the user to have actually moved the slider AND submitted a value.
        if (!$isCompleted || $rawValue === '') {
            $errors[] = $label . ' is required.';
            $fieldErrors[$field] = $label . ' is required.';
            continue; // Skip the rest of the checks for this field.
        }

        // is_numeric() returns true for "3", "3.5", "-1" etc. but false for "abc".
        if (!is_numeric($rawValue)) {
            $errors[] = $label . ' must be a number.';
            $fieldErrors[$field] = $label . ' must be a number.';
            continue;
        }

        // (float) casts the validated string to a PHP floating-point number
        // so we can do arithmetic comparisons and store it correctly.
        $score = (float) $rawValue;

        // Scores must be between 0 and the criterion's max (inclusive).
        if ($score < 0 || $score > $max) {
            $errors[] = $label . ' must be between 0 and ' . $max . '.';
            $fieldErrors[$field] = $label . ' must be between 0 and ' . $max . '.';
            continue;
        }

        // All checks passed — store the clean float value.
        $scores[$field] = $score;
    }

    return [
        'valid'        => count($errors) === 0,
        'errors'       => $errors,
        'field_errors' => $fieldErrors,
        'scores'       => $scores,
        // array_sum() adds up all the values in the $scores array automatically.
        'total'        => array_sum($scores),
    ];
}

/*
 * svg_icon() — return an inline SVG string for a named icon.
 */
function svg_icon(string $name)
{
    $icons = [
        'logo' => '<svg class="logo-icon" viewBox="0 0 40 40" aria-hidden="true"><rect x="3" y="3" width="34" height="34" rx="6" fill="currentColor"/><path d="M12 21.5l5.2 5.2L29 13.5" fill="none" stroke="var(--accent)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'language' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h12M9 3v2m1 0c-.7 4-3.1 7-6 9m3-6c1.2 2 3 3.9 5.2 5.2M13 19l4-9 4 9m-5.1-3h5.2" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'sun' => '<svg class="svg-icon sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'moon' => '<svg class="svg-icon moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.4 15.2A8.3 8.3 0 0 1 8.8 3.6 8.3 8.3 0 1 0 20.4 15.2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'menu' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'dashboard' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13h7V4H4v9zm9 7h7V4h-7v16zM4 20h7v-5H4v5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'folder' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7.5h7l2 2h9v10H3v-12z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'trophy' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 4h8v4a4 4 0 1 1-8 0V4zm0 2H4v2a4 4 0 0 0 4 4m8-6h4v2a4 4 0 0 1-4 4M12 14v4m-4 2h8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'users' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm8 2c2.8 0 5 1.4 5 3.2V19h-7m-6-5c-2.8 0-5 1.4-5 3.2V19h10v-1.8c0-1.8-2.2-3.2-5-3.2z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'logout' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 5H5v14h5m4-4 4-4-4-4m4 4H9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'plus' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'edit' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19l4.5-1 9.5-9.5-3.5-3.5L6 14.5 5 19zM14.5 5.5 18 9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'trash' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14m-11 0V5h8v2m-9 0 1 14h8l1-14M10 11v6m4-6v6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'external' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6m0-6-9 9m-1-7H5v14h14v-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'search' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15zm5.5-2 5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
        'check' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5 10 17 19 7" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'arrow' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'calculator' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h12v18H6V3zm3 4h6M9 11h.1M12 11h.1M15 11h.1M9 15h.1M12 15h.1M15 15h.1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'shield' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 5 6v5c0 4.8 3 8.5 7 10 4-1.5 7-5.2 7-10V6l-7-3z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>',
        'briefcase' => '<svg class="svg-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 7V5h6v2m-12 3h18v11H3V10zm0 4h18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    ];

    // Return the SVG for the requested name, or the logo SVG as a safe fallback.
    return $icons[$name] ?? $icons['logo'];
}

// svg_icon()
