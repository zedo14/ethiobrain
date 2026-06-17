<?php $pageTitle = 'Home'; include __DIR__ . '/includes/header.php'; ?>
<section class="hero">
    <div class="hero-panel">
        <h1><?= t('welcome') ?></h1>
        <p><?= t('tagline') ?></p>
        <div class="actions">
            <a class="btn" href="<?= BASE_URL ?>/register.php"><?= t('register') ?></a>
            <a class="btn secondary" href="<?= BASE_URL ?>/research/repository.php">Explore Research</a>
        </div>
    </div>
    <div class="grid">
        <div class="card"><h3>Innovations</h3><p class="muted">Showcase prototypes and inventions.</p></div>
        <div class="card"><h3>Startups</h3><p class="muted">Connect ventures with mentors and investors.</p></div>
        <div class="card"><h3>Research</h3><p class="muted">Publish and discover applied knowledge.</p></div>
        <div class="card"><h3>Competitions</h3><p class="muted">Find hackathons, grants, and challenges.</p></div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
