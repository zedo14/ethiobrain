<?php $pageTitle = 'Analytics Reports'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); ?>
<section><h1>Analytics Reports</h1><div class="grid"><div class="card"><h3>Engagement</h3><p><?= count_rows($pdo, 'users') ?> registered users.</p></div><div class="card"><h3>Knowledge Base</h3><p><?= count_rows($pdo, 'research_papers') ?> research entries.</p></div></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
