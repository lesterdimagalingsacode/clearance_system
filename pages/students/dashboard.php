<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth_check.php';
checkAuth(ROLE_STUDENT);
?>

<div class=" max-w-7xl mx-auto py-8 px-4s">
  <div class=" mb-6">
    <h1 class=" text-4xl font-bold text-gray-800">Hello, <?= htmlspecialchars($_SESSION['first_name'])?></h1>
    <p class=" text-lg text-gray-800 mt-1">Welcome to your student clearance dashboard</p>
  </div>
  <div class="bg-white rounded-2xl px-5 py-5 shadow-lg mb-6">
    <h2 class="text-2xl text-gray-800">Clearance Status</h2>
    <p>You have no active clearance taena yet</p>
  </div>

  <a href="<?= BASE_URL ?>/pages/students/submit_clearance.php"
    class="inline-block bg-blue-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-800 transition">
    Apply for Clearance
  </a>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>