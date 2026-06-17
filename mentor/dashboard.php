<?php $pageTitle = 'Mentor Dashboard'; include __DIR__ . '/../includes/header.php'; require_role(['mentor']); ?>
<div class="layout"><?php include __DIR__ . '/../includes/sidebar.php'; ?><section><h1>Mentor Dashboard</h1><div class="grid"><div class="card"><h3>Mentees</h3><p><?= count_rows($pdo, 'mentor_requests') ?></p></div><div class="card"><h3>Feedback</h3><p>Share structured guidance.</p></div></div></section></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
