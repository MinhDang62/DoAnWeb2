<?php
require_once __DIR__ . "/myFunction.php";

echo "=== ADMIN LOGIN TEST ===\n\n";

$conn = connectDB();
$stmt = runQuery(
    "SELECT MAND, TENDANGNHAP, MATKHAU, QUYENVAITRO, TEN FROM NGUOIDUNG WHERE TENDANGNHAP=:user",
    $conn, 
    [':user' => 'admin']
);
$admin = $stmt->fetch();

echo "1. Admin found: " . ($admin ? "YES ✓" : "NO ✗") . "\n";

if ($admin) {
    echo "2. Username: " . $admin['TENDANGNHAP'] . "\n";
    echo "3. Role: " . $admin['QUYENVAITRO'] . "\n";
    echo "4. Role match (Admin): " . ($admin['QUYENVAITRO'] === 'Admin' ? "YES ✓" : "NO ✗") . "\n";
    echo "5. Hash: " . substr($admin['MATKHAU'], 0, 40) . "...\n";
    
    $testPass = 'admin123';
    $isValid = password_verify($testPass, $admin['MATKHAU']);
    echo "6. Password verify '$testPass': " . ($isValid ? "YES ✓" : "NO ✗") . "\n";
    
    if ($admin['QUYENVAITRO'] === 'Admin' && $isValid) {
        echo "\n✓✓✓ LOGIN SHOULD WORK ✓✓✓\n";
    }
}
?>
