<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/language.php';
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="<?= e($activeLang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <?php if (str_contains($_SERVER['REQUEST_URI'], '/admin/')): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <?php endif; ?>
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
<main class="container">
<?php if ($msg = flash()): ?>
    <div class="alert <?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
<?php endif; ?>
