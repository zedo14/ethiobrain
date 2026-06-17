<?php $pageTitle = 'Innovations'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); $rows = $pdo->query('SELECT innovations.*, users.name AS owner FROM innovations JOIN users ON users.id = innovations.user_id ORDER BY innovations.created_at DESC')->fetchAll(); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Innovations</h1>
<table><tr><th>Title</th><th>Owner</th><th>Category</th><th>Status</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['title']) ?></td><td><?= e($row['owner']) ?></td><td><?= e($row['category']) ?></td><td><?= e($row['status']) ?></td></tr><?php endforeach; ?>
</table></section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
