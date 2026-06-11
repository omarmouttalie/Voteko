<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('users.php');
}

$userId = (int) ($_POST['id'] ?? 0);

if ($userId > 0) {
    $delete = $pdo->prepare("DELETE FROM users WHERE id = ? AND role <> 'admin'");
    $delete->execute([$userId]);
}

redirect('users.php');
