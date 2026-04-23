<?php
session_start();
require_once __DIR__ . "/myFunction.php";

echo "<!DOCTYPE html>\n";
echo "<html>\n<head><meta charset='utf-8'></head>\n<body>\n";

echo "<h2>Session Debug</h2>\n";
echo "<pre>\n";

echo "SESSION vars:\n";
foreach ($_SESSION as $key => $val) {
    echo "  [$key] = " . json_encode($val) . "\n";
}

echo "\n=== CHECKS ===\n";
echo "isLoggedIn(): " . (isLoggedIn() ? "TRUE" : "FALSE") . "\n";
echo "isAdmin(): " . (isAdmin() ? "TRUE" : "FALSE") . "\n";

echo "\nSession ID: " . session_id() . "\n";
echo "\n</pre>\n";

if (isAdmin()) {
    echo "<p style='color:green; font-weight:bold'>✓ Admin session active! Dashboard should work.</p>\n";
    echo "<p><a href='admin/dashboard.php'>Go to Dashboard</a></p>\n";
} else {
    echo "<p style='color:red; font-weight:bold'>✗ Not an admin. Session may be missing requ variables.</p>\n";
    echo "<p><a href='loginAdmin.php'>Back to Login</a></p>\n";
}

echo "</body></html>\n";
?>
