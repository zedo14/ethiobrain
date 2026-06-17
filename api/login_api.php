<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([trim($data['email'] ?? '')]);
$user = $stmt->fetch();

if ($user && password_verify($data['password'] ?? '', $user['password_hash'])) {
    echo json_encode(['ok' => true, 'user' => ['id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']]]);
    exit;
}

http_response_code(401);
echo json_encode(['ok' => false, 'message' => 'Invalid credentials']);
