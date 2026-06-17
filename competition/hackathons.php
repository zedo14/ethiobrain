<?php $pageTitle = 'Hackathons'; include __DIR__ . '/../includes/header.php'; $rows = $pdo->query("SELECT * FROM competitions WHERE type = 'Hackathon' ORDER BY deadline ASC")->fetchAll(); ?>
<section><h1>Hackathons</h1><div class="grid"><?php foreach ($rows as $row): ?><article class="card"><h3><?= e($row['title']) ?></h3><p class="muted">Deadline: <?= e($row['deadline']) ?></p><p><?= e($row['description']) ?></p></article><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
