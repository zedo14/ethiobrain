<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/includes/header.php';
require_login();
$user = current_user();
if ($user['role'] !== 'researcher') {
    redirect(role_dashboard($user['role']));
}
?>
<div class="layout">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <section>
        <h1><?= t('dashboard') ?></h1>
        <div class="grid">
            <div class="card"><h3>Research Papers</h3><p><?= count_rows($pdo, 'research_papers') ?></p></div>
            <div class="card"><h3>Competitions</h3><p><?= count_rows($pdo, 'competitions') ?></p></div>
        </div>
    </section>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
