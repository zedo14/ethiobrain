<?php $pageTitle = 'Admin Dashboard'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section>
<h1>Admin Dashboard</h1>
<div class="grid">
    <div class="card admin-stat"><h3>Users</h3><p><?= count_rows($pdo, 'users') ?></p></div>
    <div class="card admin-stat"><h3>Innovations</h3><p><?= count_rows($pdo, 'innovations') ?></p></div>
    <div class="card admin-stat"><h3>Startups</h3><p><?= count_rows($pdo, 'startups') ?></p></div>
    <div class="card admin-stat"><h3>Research</h3><p><?= count_rows($pdo, 'research_papers') ?></p></div>
</div>
</section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
