<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$rows = $pdo->query('SELECT innovations.*, users.name AS owner FROM innovations JOIN users ON users.id = innovations.user_id ORDER BY innovations.created_at DESC')->fetchAll();
echo json_encode(['ok' => true, 'data' => $rows]);
