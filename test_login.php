<?php
require_once __DIR__ . "/myFunction.php";

echo "=== Testing Admin Password Verification ===\n\n";

$conn = connectDB();

// Test admin user from NGUOIDUNG
$stmt = runQuery(
    "SELECT TENDANGNHAP, MATKHAU, QUYENVAITRO FROM NGUOIDUNG WHERE TENDANGNHAP = :user",
    $conn,
    [':user' => 'admin']
);
$result = $stmt->fetch();

echo "Admin found: " . ($result ? "YES" : "NO") . "\n";

if ($result) {
    echo "Username: " . $result['TENDANGNHAP'] . "\n";
    echo "Role: " . $result['QUYENVAITRO'] . "\n";
    echo "Hash: " . substr($result['MATKHAU'], 0, 20) . "...\n\n";
    
    $testPassword = 'admin123';
    $hashMatch = password_verify($testPassword, $result['MATKHAU']);
    
    echo "Testing password 'admin123': " . ($hashMatch ? "✓ MATCHES" : "✗ NO MATCH") . "\n";
        echo "✓ Test 1 PASSED: admin / admin123\n";
        echo "  Hashed: " . substr($hashedPassword, 0, 40) . "...\n";
    } else {
        echo "✗ Test 1 FAILED: password_verify() returned false\n";
        echo "  Hashed: $hashedPassword\n";
        echo "  Test: $testPassword\n";
    }
} else {
    echo "✗ User 'admin' not found\n";
}

echo "\n";

// Test case 2: nguyen.van.a / abc123
$stmt = runQuery(
    "SELECT MATKHAU FROM KHACHHANG WHERE TENDANGNHAP = :user",
    $conn,
    [':user' => 'nguyen.van.a']
);
$result = $stmt->fetch();

if ($result) {
    $hashedPassword = $result['MATKHAU'];
    $testPassword = 'abc123';
    
    if (password_verify($testPassword, $hashedPassword)) {
        echo "✓ Test 2 PASSED: nguyen.van.a / abc123\n";
        echo "  Hashed: " . substr($hashedPassword, 0, 40) . "...\n";
    } else {
        echo "✗ Test 2 FAILED: password_verify() returned false\n";
        echo "  Hashed: $hashedPassword\n";
        echo "  Test: $testPassword\n";
    }
} else {
    echo "✗ User 'nguyen.van.a' not found\n";
}

echo "\n";

// Test case 3: wrong password
$stmt = runQuery(
    "SELECT MATKHAU FROM KHACHHANG WHERE TENDANGNHAP = :user",
    $conn,
    [':user' => 'admin']
);
$result = $stmt->fetch();

if ($result) {
    $hashedPassword = $result['MATKHAU'];
    $testPassword = 'wrongpassword';
    
    if (password_verify($testPassword, $hashedPassword)) {
        echo "✗ Test 3 FAILED: Wrong password was accepted!\n";
    } else {
        echo "✓ Test 3 PASSED: Wrong password correctly rejected\n";
    }
} else {
    echo "✗ User 'admin' not found\n";
}

echo "\n=== All tests completed ===\n";
?>
