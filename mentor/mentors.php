<?php $pageTitle = 'Mentors'; include __DIR__ . '/../includes/header.php'; $rows = $pdo->query("SELECT * FROM users WHERE role = 'mentor' ORDER BY created_at DESC")->fetchAll(); ?>
<section><h1>Mentors</h1><div class="grid"><?php foreach ($rows as $row): ?><article class="card"><h3><?= e($row['name']) ?></h3><p><?= e($row['bio']) ?></p></article><?php endforeach; ?></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
