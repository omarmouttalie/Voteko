<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin', '../');

$pageTitle = 'Users | Voteko';
$basePath = '../';
$activePage = 'users';
$showPublicHeader = false;
$bodyClass = 'app-body';

$users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY role, name')->fetchAll();
$committeeCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'committee'")->fetchColumn();
$recruiterCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'recruiter'")->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>

<div class="app-layout">
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <h1>Users</h1>
            <div class="topbar-actions">
                <div class="search-box">
                    <?= svg_icon('search') ?>
                    <input type="search" placeholder="Search users..." data-table-search="users">
                </div>
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Toggle dark mode">
                    <?= svg_icon('sun') ?><?= svg_icon('moon') ?>
                </button>
            </div>
        </header>

        <div class="dashboard-content">
            <div class="dashboard-title">
                <div>
                    <span class="badge"><?= svg_icon('users') ?> Access Control</span>
                    <h1>Manage Evaluators</h1>
                </div>
                <a class="btn btn-primary" href="add_user.php"><?= svg_icon('plus') ?> Add User</a>
            </div>

            <section class="stats-grid">
                <article class="stat-card dark-stat">
                    <p>Total Users</p>
                    <strong><?= count($users) ?></strong>
                </article>
                <article class="stat-card">
                    <p>Committee Members</p>
                    <strong><?= $committeeCount ?></strong>
                </article>
                <article class="stat-card">
                    <p>Recruiters</p>
                    <strong><?= $recruiterCount ?></strong>
                </article>
            </section>

            <section class="data-panel">
                <div class="panel-header"><h2>Platform Accounts</h2></div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $userRow): ?>
                                <tr data-search-row="users">
                                    <td>
                                        <div class="project-cell">
                                            <div class="placeholder-thumb"><?= e(strtoupper(substr($userRow['name'], 0, 1))) ?></div>
                                            <strong><?= e($userRow['name']) ?></strong>
                                        </div>
                                    </td>
                                    <td><?= e($userRow['email']) ?></td>
                                    <td><span class="badge-status <?= $userRow['role'] === 'admin' ? '' : 'badge-muted' ?>"><?= e(ucfirst($userRow['role'])) ?></span></td>
                                    <td><?= e(date('M d, Y', strtotime($userRow['created_at']))) ?></td>
                                    <td class="text-right">
                                        <?php if ($userRow['role'] === 'admin'): ?>
                                            <span class="badge-status badge-muted">Credentials locked</span>
                                        <?php else: ?>
                                            <div class="table-actions">
                                                <a class="icon-button-edit" href="edit_user.php?id=<?= (int) $userRow['id'] ?>" title="Edit user">
                                                    <?= svg_icon('edit') ?>
                                                </a>
                                                <form method="POST" action="delete_user.php">
                                                    <input type="hidden" name="id" value="<?= (int) $userRow['id'] ?>">
                                                    <button class="icon-button-trash" type="submit" title="Delete user" data-confirm="Delete this user and their saved evaluations?">
                                                        <?= svg_icon('trash') ?>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

</body>
</html>
