<?php
require_once __DIR__ . '/../../config/session.php';
?>
<!DOCTYPE html>
<html>
<body>
  <h1>Welcome, <?= $_SESSION['full_name'] ?>!</h1>
  <p>Role: <?= $_SESSION['role'] ?></p>
  <a href="/clearance_system/auth/logout.php">Logout</a>


  
</body>
</html>