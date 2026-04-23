<?php
// Simulate admin login POST
$_POST['username'] = 'admin';
$_POST['password'] = 'admin123';
$_SERVER['REQUEST_METHOD'] = 'POST';

// Now include loginAdmin.php
include __DIR__ . "/loginAdmin.php";
?>
