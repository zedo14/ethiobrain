<?php
require_once __DIR__ . '/../config/constants.php';
header('Content-Type: application/json');
$lang = $_GET['lang'] ?? 'en';
if (!in_array($lang, ['en', 'am'], true)) {
    $lang = 'en';
}
echo json_encode(require APP_ROOT . '/languages/' . $lang . '.php', JSON_UNESCAPED_UNICODE);
