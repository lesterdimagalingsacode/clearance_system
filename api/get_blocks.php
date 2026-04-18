<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/dbConnect.php';

header('Content-Type: application/json');

$year_level = $_GET['year_level'] ?? null;

if (!$year_level) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM blocks WHERE year_level = ? ORDER BY specialization, section');
$stmt->execute([$year_level]);
$blocks = $stmt->fetchAll();

echo json_encode($blocks);