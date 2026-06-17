<?php
require_once __DIR__ . '/session.php';

if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'am'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$activeLang = $_SESSION['lang'] ?? 'en';
$translations = require APP_ROOT . '/languages/' . $activeLang . '.php';

function t(string $key): string
{
    global $translations;
    return $translations[$key] ?? $key;
}
?>
