<?php $pageTitle = 'Users'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); $rows = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll(); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Users</h1>
<table><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['role']) ?></td><td><?= e($row['created_at']) ?></td></tr><?php endforeach; ?>
</table></section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
