<?php $pageTitle = 'Competitions'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); $rows = $pdo->query('SELECT * FROM competitions ORDER BY deadline ASC')->fetchAll(); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Competitions</h1>
<table><tr><th>Title</th><th>Type</th><th>Deadline</th><th>Prize</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['title']) ?></td><td><?= e($row['type']) ?></td><td><?= e($row['deadline']) ?></td><td><?= e($row['prize']) ?></td></tr><?php endforeach; ?>
</table></section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
