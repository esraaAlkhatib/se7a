<?php
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['user_id'])) {
    echo json_encode(['authenticated' => false]);
    exit;
}

require_once '../db_config.php';

$stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    echo json_encode(['authenticated' => false]);
    exit;
}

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
    'authenticated' => true,
    'user'          => array_merge($user, $extra),
]);
