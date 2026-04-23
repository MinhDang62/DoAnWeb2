<?php
// Generate bcrypt password hash for testing
$password = "admin";
$hash = password_hash($password, PASSWORD_BCRYPT);
echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n";
?>
