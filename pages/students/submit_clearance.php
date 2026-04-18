<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth_check.php';
checkAuth(ROLE_STUDENT);
?>



<?php require_once __DIR__ . '/../../includes/footer.php'; ?>