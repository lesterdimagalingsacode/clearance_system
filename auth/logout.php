<?php
require_once __DIR__ . '/../config/session.php';
session_destroy();
header('Location: /clearance_system/auth/login.php');
exit;