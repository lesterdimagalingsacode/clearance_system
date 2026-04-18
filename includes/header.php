<?php
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session.php';

$role = $_SESSION['role'] ?? null;
$name = $_SESSION['full_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($page_title) ? $page_title . ' — ' . APP_NAME : APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
  <link href="<?php echo BASE_URL ?>/src/output.css" rel="stylesheet">
</head>
<style>
  *{
    font-family: 'Manrope', sans-serif;
  }
</style>
<body class="bg-gray-50 min-h-screen flex flex-col">

<nav class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between h-20 ">

  <span class="font-semibold text-blue-700 text-2xl"><?= APP_NAME ?></span>

  <?php if ($role): ?>
  <div class="flex items-center gap-6 text-sm text-gray-600">

    <?php if ($role === ROLE_STUDENT): ?>
      <a href="<?= BASE_URL ?>/pages/student/dashboard.php" class="hover:text-blue-600">Dashboard</a>
      <a href="<?= BASE_URL ?>/pages/student/submit_clearance.php" class="hover:text-blue-600">Apply</a>
      <a href="<?= BASE_URL ?>/pages/student/tracker.php" class="hover:text-blue-600">Tracker</a>
      <a href="<?= BASE_URL ?>/pages/student/history.php" class="hover:text-blue-600">History</a>

    <?php elseif ($role === ROLE_SIGNATORY): ?>
      <a href="<?= BASE_URL ?>/pages/signatory/dashboard.php" class="hover:text-blue-600">Dashboard</a>
      <a href="<?= BASE_URL ?>/pages/signatory/pending_list.php" class="hover:text-blue-600">Pending</a>

    <?php elseif ($role === ROLE_REGISTRAR): ?>
      <a href="<?= BASE_URL ?>/pages/signatory/dashboard.php" class="hover:text-blue-600">Dashboard</a>
      <a href="<?= BASE_URL ?>/pages/signatory/pending_list.php" class="hover:text-blue-600">For Review</a>

    <?php elseif ($role === ROLE_ADMIN): ?>
      <a href="<?= BASE_URL ?>/pages/admin/dashboard.php" class="hover:text-blue-600">Dashboard</a>
      <a href="<?= BASE_URL ?>/pages/admin/manage_users.php" class="hover:text-blue-600">Users</a>
      <a href="<?= BASE_URL ?>/pages/admin/manage_semesters.php" class="hover:text-blue-600">Semesters</a>
      <a href="<?= BASE_URL ?>/pages/admin/reports.php" class="hover:text-blue-600">Reports</a>
    <?php endif; ?>

    <span class="text-gray-300">|</span>
    <span class="text-gray-500 text-xs"><?= htmlspecialchars($name) ?></span>
    <a href="<?= BASE_URL ?>/auth/logout.php" class="text-red-500 hover:text-red-700 text-xs">Logout</a>

  </div>
  <?php endif; ?>

</nav>

<main class="px-6 py-6 flex-1">