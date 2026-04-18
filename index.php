<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/constant.php';

// Redirect logged-in users to their dashboard
if (isset($_SESSION['user_id'])) {
  $role = $_SESSION['role'];
  if ($role === ROLE_STUDENT) {
    header('Location: ' . BASE_URL . '/pages/students/dashboard.php');
  } elseif ($role === ROLE_SIGNATORY || $role === ROLE_REGISTRAR) {
    header('Location: ' . BASE_URL . '/pages/signatory/dashboard.php');
  } elseif ($role === ROLE_ADMIN) {
    header('Location: ' . BASE_URL . '/pages/admin/dashboard.php');
  }
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="<?php echo BASE_URL ?>/src/output.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
  <title><?= isset($page_title) ? $page_title . ' — ' . APP_NAME : APP_NAME ?></title>
</head>
<style>
  * {
    font-family: 'Manrope', sans-serif;
  }

  .hero-gradient {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 40%, #1e3a8a 100%);
  }

  .card-float {
    animation: float 4s ease-in-out infinite;
  }

  @keyframes float {
    0%, 100% { transform: translateY(0px); }
    50%       { transform: translateY(-12px); }
  }

  .fade-up {
    opacity: 0;
    transform: translateY(24px);
    animation: fadeUp 0.7s ease forwards;
  }

  .fade-up:nth-child(1) { animation-delay: 0.1s; }
  .fade-up:nth-child(2) { animation-delay: 0.25s; }
  .fade-up:nth-child(3) { animation-delay: 0.4s; }
  .fade-up:nth-child(4) { animation-delay: 0.55s; }

  @keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
  }
</style>
<body class="min-h-dvh bg-white flex flex-col">

  <!-- Navbar -->
  <nav class="px-6 md:px-8 py-4 flex items-center justify-between border-b border-gray-100">
    <div class="flex items-center gap-2">
      <div class="w-7 h-7 hero-gradient rounded-md"></div>
      <span class="text-sm font-semibold text-gray-800 hidden sm:block"><?= APP_NAME ?></span>
    </div>
    <div class="flex items-center gap-3">
      <a href="<?= BASE_URL ?>/auth/login.php"
        class="text-sm text-gray-600 hover:text-blue-700 font-medium transition">
        Sign in
      </a>
      <a href="<?= BASE_URL ?>/auth/register.php"
        class="text-sm bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition font-medium">
        Register
      </a>
    </div>
  </nav>

  <!-- Hero -->
  <main class="flex-1 flex flex-col-reverse md:grid md:grid-cols-2 items-center gap-10 px-6 md:px-16 py-10 md:py-16 max-w-6xl mx-auto w-full">

    <!-- Left: Text -->
    <div class="flex flex-col gap-5 text-center md:text-left items-center md:items-start">

      <div class="fade-up">
        <span class="inline-block text-xs font-semibold text-blue-600 bg-blue-50 border border-blue-100 px-3 py-1 rounded-full tracking-wide uppercase">
          SOIT — Aurora State College of Technology
        </span>
      </div>

      <div class="fade-up">
        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight">
          Student Clearance<br>
          <span class="text-blue-700">Processing System</span>
        </h1>
      </div>

      <div class="fade-up">
        <p class="text-gray-500 text-sm sm:text-base leading-relaxed max-w-md">
          A faster, paperless way to process your end-of-semester clearance.
          Submit online, track every signature in real time, and get cleared — without the runaround.
        </p>
      </div>

      <div class="fade-up flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
        <button id="startBtn"
          class="w-full sm:w-auto bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-blue-800 active:scale-95 transition-all cursor-pointer shadow-md shadow-blue-200">
          Get Started
        </button>
        <a href="<?= BASE_URL ?>/auth/login.php"
          class="text-sm text-gray-500 hover:text-blue-700 font-medium transition">
          Already have an account →
        </a>
      </div>

    </div>

    <!-- Right: Image with floating card -->
    <div class="relative flex items-center justify-center w-full">

      <!-- Decorative background blob -->
      <div class="absolute w-64 h-64 bg-blue-50 rounded-full -z-10 blur-2xl opacity-60"></div>

      <div class="card-float w-full max-w-xs sm:max-w-sm md:max-w-md">
        <img
          src="<?= BASE_URL ?>/public/img/focused-tiny-people-reading-books.png"
          alt="Students"
          class="w-full drop-shadow-xl">
      </div>

      <!-- Floating status card -->
      <div class="absolute bottom-0 left-0 sm:bottom-4 sm:left-2 bg-white rounded-xl shadow-lg border border-gray-100 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center gap-3">
        <div class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse flex-shrink-0"></div>
        <div>
          <p class="text-xs font-semibold text-gray-700">Clearance Approved</p>
          <p class="text-xs text-gray-400">Library · Just now</p>
        </div>
      </div>

    </div>
  </main>

  <!-- Footer -->
  <footer class="border-t border-gray-100 bg-white px-6 md:px-8 py-4">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-1 text-xs text-gray-400 max-w-6xl mx-auto">
      <span><?= APP_NAME ?> &copy; <?= date('Y') ?></span>
      <span>Aurora State College of Technology</span>
      <span>v<?= APP_VERSION ?></span>
    </div>
  </footer>

  <script>
    const startBtn = document.getElementById("startBtn");
    startBtn.addEventListener("click", () => {
      window.location.href = '<?= BASE_URL ?>/auth/register.php';
    });
  </script>

</body>
</html>