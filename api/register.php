<?php
require_once __DIR__. "/../config/dbConnect.php";
require_once __DIR__."/../config/session.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$firstName  = $data['first_name'];
$middleName = $data['middle_name'] ?? ''; // optional
$lastName   = $data['last_name'];
$email = $data["email"];
$studentId = $data["student_id"];
$password = $data["password"];
$confirmPass = $data['confirm_password'];
$course = $data["course"];
$yearLevel = $data["year_level"];
$blockId = $data["block_id"];

if (empty($firstName) || empty($lastName) || empty($email) || empty($studentId) || empty($password) || empty($course) || empty($yearLevel) || empty($blockId)) {
  echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
  exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
  echo json_encode(['status' => 'error', 'message' => 'Email already registered']);
  exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE student_id = ?');
$stmt->execute([$studentId]);
if ($stmt->fetch()) {
  echo json_encode(['status' => 'error', 'message' => 'Student ID already registered']);
  exit;
}

$stmt = $pdo->prepare('SELECT block_id FROM blocks WHERE year_level = ? AND section = ?');
$stmt->execute([$yearLevel, $blockId]);
$block = $stmt->fetch();

if (!$block) {
  echo json_encode(['status' => 'error', 'message' => 'Invalid block selected']);
  exit;
}
$actualBlockId = $block['block_id'];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO users (first_name, middle_name, last_name, student_id, email, password, role, course, year_level, block_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$firstName, $middleName, $lastName, $studentId, $email, $hashedPassword, 'student', $course, $yearLevel, $actualBlockId]);

echo json_encode(['status' => 'success', 'message' => 'Account created successfully']);
exit;


?>