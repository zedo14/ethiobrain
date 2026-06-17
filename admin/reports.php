<?php $pageTitle = 'Reports'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Reports</h1>
<div class="grid">
<div class="card"><h3>Innovation Pipeline</h3><p><?= count_rows($pdo, 'innovations') ?> submitted projects.</p></div>
<div class="card"><h3>Startup Funding</h3><p><?= count_rows($pdo, 'investments') ?> investment records.</p></div>
<div class="card"><h3>Mentorship</h3><p><?= count_rows($pdo, 'mentor_requests') ?> mentor requests.</p></div>
</div></section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
