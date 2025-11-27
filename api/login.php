<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

if (!$email || strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Valid credentials are required.']);
    exit;
}

$stmt = db()->prepare('SELECT id, full_name, email_id, password, is_active FROM assdt_users WHERE email_id = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || $user['password'] !== md5($password)) {
    echo json_encode(['success' => false, 'message' => 'Incorrect email or password.']);
    exit;
}

if ($user['is_active'] !== 'ACTIVE') {
    echo json_encode(['success' => false, 'message' => 'Account is blocked.']);
    exit;
}

$_SESSION['user'] = [
    'id' => $user['id'],
    'full_name' => $user['full_name'],
    'email' => $user['email_id'],
];

$ip = $_SERVER['REMOTE_ADDR'] ?? null;
if ($ip) {
    $update = db()->prepare('UPDATE assdt_users SET last_login_ip = ? WHERE id = ?');
    $update->bind_param('si', $ip, $user['id']);
    $update->execute();
}

echo json_encode([
    'success' => true,
    'redirect' => asset('dashboard.php'),
]);

