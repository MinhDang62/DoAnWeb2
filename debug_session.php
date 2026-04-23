<?php
session_start();
require_once __DIR__ . "/myFunction.php";

echo "=== SESSION DEBUG ===\n";
echo "User Session Vars:\n";
var_dump($_SESSION);
echo "\nAdmin check: " . (isAdmin() ? "TRUE" : "FALSE") . "\n";
echo "Logged in check: " . (isLoggedIn() ? "TRUE" : "FALSE") . "\n";
?>
