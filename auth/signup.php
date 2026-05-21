<?php
session_start();
header('Content-Type: application/json');
require_once '../db_config.php';

$data      = json_decode(file_get_contents('php://input'), true) ?? [];
$name      = trim($data['name']      ?? '');
$email     = trim($data['email']     ?? '');
$password  = $data['password']       ?? '';
$role      = $data['role']           ?? '';
$specialty = trim($data['specialty'] ?? '');
$clinic    = trim($data['clinic']    ?? '');
$phone     = trim($data['phone']     ?? '');

if (!$name || !$email || !$password || !$role) {
    http_response_code(400);
    echo json_encode(['error' => 'Name, email, password and role are required.']);
    exit;
}
if (!in_array($role, ['patient', 'doctor', 'manager'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid role.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email address.']);
    exit;
}
if (strlen($password) < 8) {
    http_response_code(400);
    echo json_encode(['error' => 'Password must be at least 8 characters.']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'An account with this email already exists.']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $email, $hash, $role]);
    $userId = (int) $pdo->lastInsertId();

    if ($role === 'doctor') {
        $pdo->prepare('INSERT INTO doctors (user_id, specialty, clinic) VALUES (?, ?, ?)')
            ->execute([$userId, $specialty, $clinic]);
    } elseif ($role === 'patient') {
        $pdo->prepare('INSERT INTO patients (user_id, phone, loyalty_points) VALUES (?, ?, 0)')
            ->execute([$userId, $phone]);
    }

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Registration failed: ' . $e->getMessage()]);
    exit;
}

$_SESSION['user_id'] = $userId;
$_SESSION['role']    = $role;

$extra = [];
if ($role === 'doctor')  $extra = ['specialty' => $specialty, 'clinic' => $clinic];
if ($role === 'patient') $extra = ['loyalty_points' => 0, 'phone' => $phone];

echo json_encode([
    'success' => true,
    'user'    => array_merge(['id' => $userId, 'name' => $name, 'email' => $email, 'role' => $role], $extra),
]);
