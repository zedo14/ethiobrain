<?php $pageTitle = 'Research'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); $rows = $pdo->query('SELECT research_papers.*, users.name AS author FROM research_papers JOIN users ON users.id = research_papers.user_id ORDER BY research_papers.created_at DESC')->fetchAll(); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Research</h1>
<table><tr><th>Title</th><th>Author</th><th>Category</th><th>Date</th></tr>
<?php foreach ($rows as $row): ?><tr><td><?= e($row['title']) ?></td><td><?= e($row['author']) ?></td><td><?= e($row['category']) ?></td><td><?= e($row['created_at']) ?></td></tr><?php endforeach; ?>
</table></section></div><?php include __DIR__ . '/../includes/footer.php'; ?>
