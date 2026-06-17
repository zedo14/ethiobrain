<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$rows = $pdo->query('SELECT research_papers.*, users.name AS author FROM research_papers JOIN users ON users.id = research_papers.user_id ORDER BY research_papers.created_at DESC')->fetchAll();
echo json_encode(['ok' => true, 'data' => $rows]);
