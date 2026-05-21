<?php
session_start();
header('Content-Type: application/json');
require_once '../db_config.php';

$data     = json_decode(file_get_contents('php://input'), true) ?? [];
$email    = trim($data['email']    ?? '');
$password = $data['password'] ?? '';

if (!$email || !$password) {
    http_response_code(400);
    echo json_encode(['error' => 'Email and password are required.']);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password.']);
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['role']    = $user['role'];

$extra = [];
if ($user['role'] === 'doctor') {
    $s = $pdo->prepare('SELECT specialty, clinic FROM doctors WHERE user_id = ?');
    $s->execute([$user['id']]);
    $extra = $s->fetch() ?: [];
} elseif ($user['role'] === 'patient') {
    $s = $pdo->prepare('SELECT loyalty_points, phone FROM patients WHERE user_id = ?');
    $s->execute([$user['id']]);
    $extra = $s->fetch() ?: [];
}

echo json_encode([
    'success' => true,
    'user'    => array_merge([
        'id'    => $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ], $extra),
]);
