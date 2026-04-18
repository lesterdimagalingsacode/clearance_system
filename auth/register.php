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
  .fade-up:nth-child(7) { animation-delay: 0.65s; }
  .fade-up:nth-child(8) { animation-delay: 0.75s; }

  @keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
  }
</style>
<body class="min-h-dvh bg-white flex flex-col md:flex-row">

  <!-- ── Left Panel (desktop only) ── -->
  <div class="hidden md:flex md:w-2/5 bg-blue-700 flex-col justify-between p-10 relative overflow-hidden flex-shrink-0">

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
        Join the<br>digital<br>clearance.
      </h1>
      <p class="text-white/60 text-sm leading-relaxed max-w-xs">
        Create your student account to start submitting clearance requests and track approvals online.
      </p>

      <!-- What you'll get -->
      <div class="flex flex-col gap-3 mt-2">
        <div class="flex items-center gap-3">
          <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <span class="text-white/70 text-sm">Submit clearance requests online</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <span class="text-white/70 text-sm">Track every signatory in real time</span>
        </div>
        <div class="flex items-center gap-3">
          <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <span class="text-white/70 text-sm">Get notified when cleared</span>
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
  <div class="flex-1 flex flex-col items-center justify-center px-6 py-12 bg-gray-50 overflow-y-auto">

    <!-- Mobile-only logo -->
    <div class="flex md:hidden items-center gap-2 mb-8">
      <div class="w-8 h-8 bg-blue-700 rounded-lg"></div>
      <span class="text-gray-800 font-semibold text-sm"><?= APP_NAME ?></span>
    </div>

    <div class="w-full max-w-lg flex flex-col gap-2">

      <!-- Success popup overlay -->
      <div id="success-overlay" class="hidden fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm bg-black/40">
        <div class="bg-white rounded-2xl shadow-xl px-10 py-8 flex flex-col items-center gap-3 max-w-sm w-full mx-4">
          <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <h3 class="text-gray-800 font-semibold text-base">Account Created!</h3>
          <p class="text-gray-500 text-sm text-center">Your account has been created successfully. Redirecting to login...</p>
          <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1">
            <div id="progress-bar" class="bg-green-500 h-1.5 rounded-full w-0 transition-all duration-[2000ms]"></div>
          </div>
        </div>
      </div>

      <!-- Form card -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex flex-col gap-5">

        <!-- Header -->
        <div class="fade-up flex flex-col gap-1">
          <h2 class="text-gray-900 font-bold text-xl">Create your account</h2>
          <p class="text-gray-400 text-sm">Fill in your student details below</p>
        </div>

        <!-- Error message -->
        <div id="error-msg" class="fade-up hidden bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg px-4 py-3">
          <span id="error-text"></span>
        </div>

        <!-- Row 1: First Name + Middle Name + Last Name -->
        <div class="fade-up grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">First Name</label>
            <input type="text" id="firstName" placeholder="Juan"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300">
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
              Middle Name <span class="normal-case text-gray-300 font-normal">(optional)</span>
            </label>
            <input type="text" id="middleName" placeholder="Santos"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300">
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Last Name</label>
            <input type="text" id="lastName" placeholder="Dela Cruz"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300">
          </div>
        </div>

        <!-- Row 2: Student ID + Email -->
        <div class="fade-up grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Student ID</label>
            <input type="text" id="studentId" placeholder="2024-01-0001"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300">
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Email Address</label>
            <input type="email" id="email" placeholder="you@ascot.edu.ph"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300">
          </div>
        </div>

        <!-- Row 3: Password + Confirm Password -->
        <div class="fade-up grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Password</label>
            <input type="password" id="password" placeholder="••••••••"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300">
            <div class="flex flex-row gap-1.5 ml-2.5">
              <input type="checkbox" name="showPass" id="showPass">Show Password
            </div>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Confirm Password</label>
            <input type="password" id="confirmPassword" placeholder="••••••••"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 placeholder:text-gray-300" >
            <div class="flex flex-row gap-1.5 ml-2.5">
              <input type="checkbox" name="showPass" id="confirmShowPass">Show Password
            </div>
          </div>
        </div>

        <!-- Row 4: Course + Year Level + Block -->
        <div class="fade-up grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Course</label>
            <select id="course"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-gray-700">
              <option value="">Select</option>
              <option value="BSIT">BSIT</option>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Year Level</label>
            <select id="yearLevel"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-gray-700">
              <option value="">Select</option>
              <option value="1">1st Year</option>
              <option value="2">2nd Year</option>
              <option value="3">3rd Year</option>
              <option value="4">4th Year</option>
            </select>
          </div>
          <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Block</label>
            <select id="blockId"
              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 text-gray-700">
              <option value="">Select year level first</option>
            </select>
          </div>
        </div>

        <!-- Submit button -->
        <div class="fade-up">
          <button id="registerBtn" onclick="handleRegister()"
            class="w-full bg-blue-700 text-white rounded-xl py-2.5 text-sm font-semibold hover:bg-blue-800 active:scale-95 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:active:scale-100 shadow-md shadow-blue-100">
            Create account
          </button>
        </div>

      </div>

      <!-- Sign in link -->
      <div class="fade-up text-center py-3">
        <p class="text-sm text-gray-400">
          Already have an account?
          <a href="<?= BASE_URL ?>/auth/login.php" class="text-blue-600 font-semibold hover:underline">Sign in</a>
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
    const firstName       = document.getElementById("firstName");
    const middleName      = document.getElementById("middleName");
    const lastName        = document.getElementById("lastName");
    const studentId       = document.getElementById("studentId");
    const email           = document.getElementById("email");
    const password        = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword");
    const course          = document.getElementById("course");
    const yearLevel       = document.getElementById("yearLevel");
    const blockId         = document.getElementById("blockId");
    const errorDiv        = document.getElementById("error-msg");
    const errorText       = document.getElementById("error-text");
    const registerBtn     = document.getElementById("registerBtn"); 
    const showPass        = document.getElementById("showPass");
    const confirmShowPass = document.getElementById("confirmShowPass");

    showPass.addEventListener("click", (e) => {
      password.type = e.target.checked ? 'text' : 'password';
    });

    confirmShowPass.addEventListener("click", (e) => {
      confirmPassword.type = e.target.checked ? 'text' : 'password';
    });


    function showError(message) {
      errorDiv.classList.remove('hidden');
      errorText.textContent = message;
    }

    function hideError() {
      errorDiv.classList.add('hidden');
      errorText.textContent = '';
    }

    // ── Student ID live validation ── (outside handleRegister!)
    studentId.addEventListener("input", (e) => {
      const value = e.target.value;

      // Strip invalid characters immediately
      e.target.value = value.replace(/[^0-9-]/g, '');

      // Show error if invalid characters were detected
      if (/[^0-9-]/.test(value)) {
        showError("Student ID must contain numbers and hyphens only.");
      } else {
        hideError();
      }
    });

    // ── Dynamic block loading based on year level ──
    yearLevel.addEventListener('change', async () => {
      const year = yearLevel.value;

      blockId.innerHTML = '<option value="">Loading...</option>';

      if (!year) {
        blockId.innerHTML = '<option value="">Select year level first</option>';
        return;
      }

      try {
        const response = await fetch(`../api/get_blocks.php?year_level=${year}`);
        const blocks = await response.json();

        if (blocks.length === 0) {
          blockId.innerHTML = '<option value="">No blocks available</option>';
          return;
        }

        blockId.innerHTML = '<option value="">Select block</option>';

        blocks.forEach(block => {
          const label = block.specialization
            ? `${block.specialization} - Section ${block.section}`
            : `Section ${block.section}`;

          blockId.innerHTML += `<option value="${block.block_id}">${label}</option>`;
        });

      } catch (err) {
        blockId.innerHTML = '<option value="">Failed to load blocks</option>';
      }
    });

    async function handleRegister() {
      const firstNameInput   = firstName.value.trim();
      const middleNameInput  = middleName.value.trim(); // optional
      const lastNameInput    = lastName.value.trim();
      const studentIdInput   = studentId.value.trim();
      const emailInput       = email.value.trim();
      const passInput        = password.value.trim();
      const confirmPassInput = confirmPassword.value.trim();
      const courseInput      = course.value.trim();
      const yearLevelInput   = yearLevel.value.trim();
      const blockIdInput     = blockId.value.trim();

      hideError();

      // Required fields check
      if (!firstNameInput || !lastNameInput || !studentIdInput || !emailInput || !passInput || !confirmPassInput || !courseInput || !yearLevelInput || !blockIdInput) {
        showError("Please fill in all required fields.");
        return;
      }

      // Student ID format check
      const studentIdPattern = /^\d{4}-\d{2}-\d{4}$/;
      if (!studentIdPattern.test(studentIdInput)) {
        showError("Student ID format must be: 2024-01-0001");
        return;
      }

      // Password match check
      if (passInput !== confirmPassInput) {
        showError("Passwords do not match. Try again.");
        return;
      }

      registerBtn.disabled = true;
      registerBtn.textContent = "Registering...";

      try {
        const response = await fetch('../api/register.php', {
          method: 'POST',
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            first_name:       firstNameInput,
            middle_name:      middleNameInput,
            last_name:        lastNameInput,
            student_id:       studentIdInput,
            email:            emailInput,
            password:         passInput,
            confirm_password: confirmPassInput,
            course:           courseInput,
            year_level:       yearLevelInput,
            block_id:         blockIdInput
          })
        });

        const result = await response.json();

        if (result.status === 'success') {
          const overlay = document.getElementById('success-overlay');
          const bar     = document.getElementById('progress-bar');
          overlay.classList.remove('hidden');
          registerBtn.textContent = 'Redirecting...';
          setTimeout(() => bar.style.width = '100%', 50);
          setTimeout(() => {
            window.location.href = '<?= BASE_URL ?>/auth/login.php';
          }, 2000);

        } else {
          showError(result.message);
          registerBtn.disabled = false;
          registerBtn.textContent = 'Create account';
        }

      } catch (err) {
        showError('Something went wrong. Please try again.');
        registerBtn.disabled = false;
        registerBtn.textContent = 'Create account';
      }
    }
  </script>

</body>
</html>