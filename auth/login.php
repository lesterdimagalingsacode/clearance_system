<?php
require_once __DIR__ . '/../config/constant.php';
require_once __DIR__ . '/../config/session.php';

// Prevent caching
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Redirect if already logged in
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
  * { font-family: 'Manrope', sans-serif; }

  .fade-up {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 0.6s ease forwards;
  }
  .fade-up:nth-child(1) { animation-delay: 0.05s; }
  .fade-up:nth-child(2) { animation-delay: 0.15s; }
  .fade-up:nth-child(3) { animation-delay: 0.25s; }
  .fade-up:nth-child(4) { animation-delay: 0.35s; }
  .fade-up:nth-child(5) { animation-delay: 0.45s; }
  .fade-up:nth-child(6) { animation-delay: 0.55s; }

  @keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
  }
</style>
<body class="min-h-dvh bg-white flex flex-col md:flex-row">

  <!-- ── Left Panel (visible md+) ── -->
  <div class="hidden md:flex md:w-1/2 bg-blue-700 flex-col justify-between p-10 relative overflow-hidden">

    <!-- Decorative circles -->
    <div class="absolute -top-16 -left-16 w-64 h-64 bg-white/5 rounded-full"></div>
    <div class="absolute top-1/3 -right-20 w-80 h-80 bg-white/5 rounded-full"></div>
    <div class="absolute -bottom-20 left-10 w-56 h-56 bg-white/5 rounded-full"></div>

    <!-- Top: logo + name -->
    <div class="relative z-10 flex items-center gap-3">
      <div class="w-9 h-9 bg-white/20 rounded-lg"></div>
      <span class="text-white font-semibold text-sm"><?= APP_NAME ?></span>
    </div>

    <!-- Middle: headline -->
    <div class="relative z-10 flex flex-col gap-4">
      <h1 class="text-white font-bold text-3xl leading-snug">
        Paperless.<br>Trackable.<br>Fast.
      </h1>
      <p class="text-white/60 text-sm leading-relaxed max-w-xs">
        Submit your clearance request online and track every signatory step in real time — no more running around campus.
      </p>

      <!-- Step indicators -->
      <div class="flex flex-col gap-3 mt-4">
        <div class="flex items-center gap-3">
          <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">1</div>
          <span class="text-white/70 text-sm">Submit your clearance request</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">2</div>
          <span class="text-white/70 text-sm">Signatories review and approve</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">3</div>
          <span class="text-white/70 text-sm">Registrar gives final clearance</span>
        </div>
      </div>
    </div>

    <!-- Bottom: school name -->
    <div class="relative z-10">
      <p class="text-white/40 text-xs">Aurora State College of Technology</p>
      <p class="text-white/40 text-xs">School of Information Technology</p>
    </div>

  </div>

  <!-- ── Right Panel (form) ── -->
  <div class="flex-1 flex flex-col items-center justify-center px-6 py-12 bg-gray-50 min-h-dvh md:min-h-0">

    <!-- Mobile-only logo -->
    <div class="flex md:hidden items-center gap-2 mb-8">
      <div class="w-8 h-8 bg-blue-700 rounded-lg"></div>
      <span class="text-gray-800 font-semibold text-sm"><?= APP_NAME ?></span>
    </div>

    <div class="w-full max-w-sm flex flex-col gap-2">

      <!-- Form card -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col gap-5">

        <div class="fade-up flex flex-col gap-1">
          <h2 class="text-gray-900 font-bold text-xl">Welcome back</h2>
          <p class="text-gray-400 text-sm">Sign in to your SOIT account</p>
        </div>

        <!-- Error message -->
        <div id="error-msg" class="fade-up hidden bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg px-4 py-3">
          <span id="error-text"></span>
        </div>

        <!-- Email -->
        <div class="fade-up flex flex-col gap-1.5">
          <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Email address</label>
          <input type="email" id="email" name="email" placeholder="you@ascot.edu.ph"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition placeholder:text-gray-300">
        </div>

        <!-- Password -->
        <div class="fade-up flex flex-col gap-1.5">
          <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Password</label>
          <input type="password" id="password" name="password" placeholder="••••••••"
            class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition placeholder:text-gray-300">
        </div>

        <!-- Button -->
        <div class="fade-up">
          <button id="loginBtn" onclick="handleLogin()"
            class="w-full bg-blue-700 text-white rounded-xl py-2.5 text-sm font-semibold hover:bg-blue-800 active:scale-95 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:active:scale-100 shadow-md shadow-blue-100">
            Sign in
          </button>
        </div>

      </div>

      <!-- Register link -->
      <div class="fade-up text-center py-3">
        <p class="text-sm text-gray-400">
          No account yet?
          <a href="<?= BASE_URL ?>/auth/register.php" class="text-blue-600 font-semibold hover:underline">Register here</a>
        </p>
      </div>

      <!-- Back to home -->
      <div class="fade-up text-center">
        <a href="<?= BASE_URL ?>/index.php" class="text-xs text-gray-300 hover:text-gray-500 transition">
          ← Back to home
        </a>
      </div>

    </div>
  </div>

  <script>
    const emailInput = document.getElementById("email");
    const passwordInput = document.getElementById("password");
    const errorMsg = document.getElementById("error-msg");
    const errorText = document.getElementById("error-text");
    const submitBtn = document.getElementById("loginBtn");

    let isLoading = false;

    function showError(message) {
      errorMsg.classList.remove('hidden');
      errorText.textContent = message;
    }

    function hideError() {
      errorMsg.classList.add('hidden');
      errorText.textContent = '';
    }

    async function handleLogin() {
      if (isLoading) return;

      const email = emailInput.value.trim();
      const password = passwordInput.value.trim();

      hideError();

      if (!email) { showError('Please enter your email address.'); return; }
      if (!password) { showError('Please enter your password.'); return; }

      isLoading = true;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Signing in...';

      try {
        const response = await fetch('../api/login.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password })
        });

        const result = await response.json();

        if (result.status === 'success') {
          submitBtn.textContent = 'Redirecting...';
          if (result.role === 'student') {
            window.location.href = '<?= BASE_URL ?>/pages/students/dashboard.php';
          } else if (result.role === 'signatory' || result.role === 'registrar') {
            window.location.href = '<?= BASE_URL ?>/pages/signatory/dashboard.php';
          } else if (result.role === 'admin') {
            window.location.href = '<?= BASE_URL ?>/pages/admin/dashboard.php';
          }
          return;
        } else {
          showError(result.message || 'Login failed. Please try again.');
        }

      } catch (err) {
        showError('Something went wrong. Please check your connection and try again.');
      } finally {
        isLoading = false;
        submitBtn.disabled = false;
        submitBtn.textContent = 'Sign in';
      }
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') handleLogin();
    });
  </script>

</body>
</html>