<?php $pageTitle = 'Statistics'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); ?>
<section><h1>Statistics</h1><table><tr><th>Metric</th><th>Total</th></tr><tr><td>Users</td><td><?= count_rows($pdo, 'users') ?></td></tr><tr><td>Innovations</td><td><?= count_rows($pdo, 'innovations') ?></td></tr><tr><td>Startups</td><td><?= count_rows($pdo, 'startups') ?></td></tr><tr><td>Competitions</td><td><?= count_rows($pdo, 'competitions') ?></td></tr></table></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
