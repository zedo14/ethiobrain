<?php $pageTitle = 'Contests'; include __DIR__ . '/../includes/header.php'; $rows = $pdo->query("SELECT * FROM competitions WHERE type = 'Competition' OR type = 'Grant' ORDER BY deadline ASC")->fetchAll(); ?>
<section><h1>Contests</h1><div class="grid"><?php foreach ($rows as $row): ?><article class="card"><h3><?= e($row['title']) ?></h3><p class="muted">Deadline: <?= e($row['deadline']) ?></p><p><?= e($row['description']) ?></p><strong><?= e($row['prize']) ?></strong></article><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
