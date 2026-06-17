<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$rows = $pdo->query('SELECT startups.*, users.name AS owner FROM startups JOIN users ON users.id = startups.user_id ORDER BY startups.created_at DESC')->fetchAll();
echo json_encode(['ok' => true, 'data' => $rows]);
