<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth_check.php';
checkAuth(ROLE_SIGNATORY);
?>

<div class=" max-w-7xl mx-auto py-8 px-4s">
  <div class=" mb-6">
    <h1 class=" text-4xl font-bold text-gray-800">Hello, <?= htmlspecialchars($_SESSION['first_name'])?></h1>
    <p class=" text-lg text-gray-800 mt-1">Welcome to your student clearance dashboard</p>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>