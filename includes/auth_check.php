<?php
/*
 * Shared helpers for sessions, authentication, validation, uploads, and SVG icons.
 * The code is intentionally simple so students can follow the flow page by page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__) . '/config/db.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in()
{
    return current_user() !== null;
}

function role_home($role)
{
    if ($role === 'admin') {
        return 'admin/projects.php';
    }

    if ($role === 'committee') {
        return 'committee/dashboard.php';
    }

    return 'recruiter/dashboard.php';
}

function require_login($basePath = '')
{
    if (!is_logged_in()) {
        redirect($basePath . 'login.php');
    }
}

function require_role($role, $basePath = '')
{
    require_login($basePath);

    if (current_user()['role'] !== $role) {
        redirect($basePath . role_home(current_user()['role']));
    }
}

function clean_text($value)
{
    return trim((string) $value);
}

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

function validate_url_or_empty($url, &$errors, $label = 'Demo link')
{
    if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
        $errors[] = $label . ' must be a valid URL.';
    }
}

function handle_project_image_upload($fieldName, &$errors, $existingImage = '')
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existingImage;
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed. Please try again.';
        return $existingImage;
    }

    if ($_FILES[$fieldName]['size'] > 3 * 1024 * 1024) {
        $errors[] = 'Project image must be smaller than 3 MB.';
        return $existingImage;
    }

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $originalName = $_FILES[$fieldName]['name'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        $errors[] = 'Project image must be JPG, PNG, GIF, or WEBP.';
        return $existingImage;
    }

    $uploadDirectory = dirname(__DIR__) . '/uploads';

    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $fileName = uniqid('team_', true) . '.' . $extension;
    $targetPath = $uploadDirectory . '/' . $fileName;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        $errors[] = 'Could not save the uploaded image.';
        return $existingImage;
    }

    return 'uploads/' . $fileName;
}

function validate_scores($source, $criteria, $completionSource = [])
{
    $errors = [];
    $scores = [];
    $fieldErrors = [];

    foreach ($criteria as $field => $details) {
        $label = $details['label'];
        $max = $details['max'];
        $rawValue = $source[$field] ?? '';
        $isCompleted = ($completionSource[$field] ?? '') === '1';

        if (!$isCompleted || $rawValue === '') {
            $errors[] = $label . ' is required.';
            $fieldErrors[$field] = $label . ' is required.';
            continue;
        }

        if (!is_numeric($rawValue)) {
            $errors[] = $label . ' must be a number.';
            $fieldErrors[$field] = $label . ' must be a number.';
            continue;
        }

        $score = (float) $rawValue;

        if ($score < 0 || $score > $max) {
            $errors[] = $label . ' must be between 0 and ' . $max . '.';
            $fieldErrors[$field] = $label . ' must be between 0 and ' . $max . '.';
            continue;
        }

        $scores[$field] = $score;
    }

    return [
        'valid' => count($errors) === 0,
        'errors' => $errors,
        'field_errors' => $fieldErrors,
        'scores' => $scores,
        'total' => array_sum($scores),
    ];
}

function svg_icon($name)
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

    return $icons[$name] ?? $icons['logo'];
}
