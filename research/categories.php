<?php $pageTitle = 'Research Categories'; include __DIR__ . '/../includes/header.php'; $rows = $pdo->query('SELECT category, COUNT(*) AS total FROM research_papers GROUP BY category ORDER BY category')->fetchAll(); ?>
<section><h1>Categories</h1><div class="grid"><?php foreach ($rows as $row): ?><div class="card"><h3><?= e($row['category']) ?></h3><p><?= (int)$row['total'] ?> papers</p></div><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
