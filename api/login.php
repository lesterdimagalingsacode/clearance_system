<?php
require_once __DIR__ . "/../config/session.php";
require_once __DIR__ . "/../config/dbConnect.php";

header("Content-Type: application/json");

$value = json_decode(file_get_contents('php://input'), true);

$email    = $value['email'] ?? '';
$password = $value['password'] ?? '';

if (empty($email) || empty($password)) {
  echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
  exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
  $_SESSION['user_id']    = $user['id'];        // ← this was missing!
  $_SESSION['first_name'] = $user['first_name'];
  $_SESSION['last_name']  = $user['last_name'];
  $_SESSION['role']       = $user['role'];

  session_write_close(); // force write before redirect

  echo json_encode([
    'status' => 'success',
    'role'   => $user['role']
  ]);
  exit;
} else {
  echo json_encode([
    'status'  => 'error',
    'message' => 'Invalid email or password'
  ]);
  exit;
}
?>