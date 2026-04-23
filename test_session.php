<?php
session_start();

// Set a test session variable
$_SESSION['test'] = 'Session works!';
$_SESSION['vaitro'] = 'admin';

echo "Session set:\n";
echo "  test: " .$_SESSION['test']. "\n";
echo "  vaitro: " . $_SESSION['vaitro'] . "\n";
echo "\nSession ID: " . session_id() . "\n";
echo "Session save path: " . session_save_path() . "\n";
echo "Session status: " . session_status() . " (PHP_SESSION_ACTIVE=2)\n";
?>
