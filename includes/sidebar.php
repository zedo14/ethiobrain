<?php $role = current_user()['role'] ?? ''; ?>
<aside class="sidebar">
    <a href="<?= BASE_URL ?>/dashboard.php">Overview</a>
    <?php if ($role === 'admin'): ?>
        <a href="<?= BASE_URL ?>/admin/users.php">Users</a>
        <a href="<?= BASE_URL ?>/admin/innovations.php">Innovations</a>
        <a href="<?= BASE_URL ?>/admin/startups.php">Startups</a>
        <a href="<?= BASE_URL ?>/admin/research.php">Research</a>
        <a href="<?= BASE_URL ?>/admin/reports.php">Reports</a>
    <?php elseif ($role === 'innovator'): ?>
        <a href="<?= BASE_URL ?>/innovator/my_projects.php">My Projects</a>
        <a href="<?= BASE_URL ?>/innovator/add_innovation.php">Add Innovation</a>
    <?php elseif ($role === 'startup'): ?>
        <a href="<?= BASE_URL ?>/startup/add_startup.php">Add Startup</a>
        <a href="<?= BASE_URL ?>/startup/funding_requests.php">Funding</a>
    <?php elseif ($role === 'investor'): ?>
        <a href="<?= BASE_URL ?>/investor/startups.php">Startups</a>
        <a href="<?= BASE_URL ?>/investor/investments.php">Investments</a>
    <?php elseif ($role === 'mentor'): ?>
        <a href="<?= BASE_URL ?>/mentor/mentees.php">Mentees</a>
        <a href="<?= BASE_URL ?>/mentor/requests.php">Requests</a>
    <?php endif; ?>
</aside>
