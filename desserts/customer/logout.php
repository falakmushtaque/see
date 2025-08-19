<?php
session_start();

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to login or home page
header("Location: ../admin/login.php"); // Change path if needed (e.g., "user/login.php" or "admin/login.php")
exit();
