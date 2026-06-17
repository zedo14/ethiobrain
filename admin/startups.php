<?php $pageTitle = 'Startups'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); $rows = $pdo->query('SELECT startups.*, users.name AS owner FROM startups JOIN users ON users.id = startups.user_id ORDER BY startups.created_at DESC')->fetchAll(); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Startups</h1>
<table><tr><th>Name</th><th>Owner</th><th>Sector</th><th>Stage</th><th>Funding</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['owner']) ?></td><td><?= e($row['sector']) ?></td><td><?= e($row['stage']) ?></td><td><?= e($row['funding_needed']) ?></td></tr><?php endforeach; ?>
</table></section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
