<?php $pageTitle = 'Analytics Dashboard'; include __DIR__ . '/../includes/header.php'; require_role(['admin']); ?>
<section><h1>Analytics</h1><div class="grid" id="analyticsBars"></div></section>
<script src="<?= BASE_URL ?>/assets/js/charts.php"></script>
<script>renderMiniBars('#analyticsBars', [{label:'Users',value:<?= count_rows($pdo, 'users') ?>},{label:'Innovations',value:<?= count_rows($pdo, 'innovations') ?>},{label:'Startups',value:<?= count_rows($pdo, 'startups') ?>},{label:'Research',value:<?= count_rows($pdo, 'research_papers') ?>}]);</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
