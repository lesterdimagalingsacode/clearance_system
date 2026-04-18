<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth_check.php';
checkAuth(ROLE_STUDENT);
?>

<main class="  ">
  <div>
    <h1>Hello, <?php $_SESSION['first_name'] ?></h1>  
  </div>
  
  div







<?php require_once __DIR__ . '/../../includes/footer.php'; ?>