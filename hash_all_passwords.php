<?php
require_once __DIR__ . "/myFunction.php";

$conn = connectDB();

// Get all users from KHACHHANG
$users = runQuery(
    "SELECT MAKH, TENDANGNHAP, MATKHAU FROM KHACHHANG WHERE TENDANGNHAP IS NOT NULL",
    $conn
)->fetchAll();

echo "Hashing passwords for " . count($users) . " users...\n\n";

$updates = 0;
foreach ($users as $user) {
    // Check if password is already hashed (starts with $2y$)
    if (strpos($user['MATKHAU'], '$2y$') === 0 || strpos($user['MATKHAU'], '$2a$') === 0) {
        echo "[SKIP] {$user['TENDANGNHAP']}: Already hashed\n";
        continue;
    }
    
    // Hash the password
    $plainPassword = $user['MATKHAU'];
    $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT);
    
    // Update database
    $stmt = $conn->prepare("UPDATE KHACHHANG SET MATKHAU = :hash WHERE MAKH = :id");
    $stmt->execute([
        ':hash' => $hashedPassword,
        ':id' => $user['MAKH']
    ]);
    
    echo "[OK] {$user['TENDANGNHAP']}: '$plainPassword' -> " . substr($hashedPassword, 0, 30) . "...\n";
    $updates++;
}

echo "\nUpdated $updates passwords.\n";
?>
