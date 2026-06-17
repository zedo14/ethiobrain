<?php $pageTitle = 'Innovator Dashboard'; include __DIR__ . '/../includes/header.php'; require_role(['innovator']); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Innovator Dashboard</h1>
<div class="grid"><div class="card"><h3>My Innovations</h3><p><?= count_rows($pdo, 'innovations') ?></p></div><div class="card"><h3>Competitions</h3><p><?= count_rows($pdo, 'competitions') ?></p></div></div>
</section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
