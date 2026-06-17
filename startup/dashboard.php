<?php $pageTitle = 'Startup Dashboard'; include __DIR__ . '/../includes/header.php'; require_role(['startup']); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Startup Dashboard</h1><div class="grid"><div class="card"><h3>My Startups</h3><p><?= count_rows($pdo, 'startups') ?></p></div><div class="card"><h3>Funding Requests</h3><p><?= count_rows($pdo, 'investments') ?></p></div></div></section></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
