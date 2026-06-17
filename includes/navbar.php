<?php $user = current_user(); ?>
<nav class="topbar">
    <a class="brand" href="<?= BASE_URL ?>/index.php">EthioBrain</a>
    <button class="menu-toggle" data-menu-toggle aria-label="Menu">☰</button>
    <div class="nav-links" data-menu>
        <a href="<?= BASE_URL ?>/index.php"><?= t('home') ?></a>
        <a href="<?= BASE_URL ?>/research/repository.php"><?= t('research') ?></a>
        <a href="<?= BASE_URL ?>/competition/contests.php">Competitions</a>
        <?php if ($user): ?>
            <a href="<?= BASE_URL ?>/dashboard.php"><?= t('dashboard') ?></a>
            <a href="<?= BASE_URL ?>/profile.php"><?= t('profile') ?></a>
            <a href="<?= BASE_URL ?>/logout.php"><?= t('logout') ?></a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/login.php"><?= t('login') ?></a>
            <a class="btn small" href="<?= BASE_URL ?>/register.php"><?= t('register') ?></a>
        <?php endif; ?>
        <a href="?lang=en">EN</a>
        <a href="?lang=am">አማ</a>
    </div>
</nav>
