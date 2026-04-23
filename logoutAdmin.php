<?php
session_start();

// Destroy admin session
$_SESSION = [];
session_destroy();

// Xóa cookies
if (isset($_COOKIE['admin_username'])) {
    setcookie('admin_username', '', time() - 3600, '/');
}

// Redirect to login
header("Location: loginAdmin.php");
exit();
