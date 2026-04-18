<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/constant.php';

function checkAuth($requiredRole = null) {
  if (isset($_SESSION['user_id'])) {
    // Prevent browser caching of protected pages
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    if ($requiredRole !== null && $_SESSION['role'] !== $requiredRole) {
      header('Location: ' . BASE_URL . '/auth/login.php');
      exit;
    }
  } else {
    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
  }
}
?>