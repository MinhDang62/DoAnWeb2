<?php
// Set UTF-8 header
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . "/myFunction.php";

$conn = connectDB();

// Test encoding
echo "<h1>✓ Kiểm tra Encoding</h1>";

// Check database charset
$result = $conn->query("SELECT @@character_set_connection, @@character_set_client, @@character_set_results")->fetch(PDO::FETCH_ASSOC);
echo "<h3>Database Connection Charset:</h3>";
echo "<pre>";
print_r($result);
echo "</pre>";

// Get sample Vietnamese data from SANPHAM
$result = $conn->query("SELECT TENSP FROM SANPHAM LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
echo "<h3>Sample Vietnamese Data từ SANPHAM:</h3>";
echo "<ul>";
foreach ($result as $row) {
    echo "<li>" . htmlspecialchars($row['TENSP']) . "</li>";
}
echo "</ul>";

// Get sample from KHACHHANG
$result = $conn->query("SELECT HOTEN FROM KHACHHANG LIMIT 2")->fetchAll(PDO::FETCH_ASSOC);
echo "<h3>Sample Vietnamese Data từ KHACHHANG:</h3>";
echo "<ul>";
foreach ($result as $row) {
    echo "<li>" . htmlspecialchars($row['HOTEN']) . "</li>";
}
echo "</ul>";

echo "<h2>Nếu bạn thấy chữ Việt ở trên hiển thị đúng (không phải ???) → Encoding đã được fix!</h2>";
echo "<p><a href='javascript:location.reload()'>Refresh trang</a> hoặc truy cập <a href='admin/dashboard.php'>Admin Dashboard</a></p>";
?>
