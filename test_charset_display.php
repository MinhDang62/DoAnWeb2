<?php
session_start();
require_once __DIR__ . "/myFunction.php";

$conn = connectDB();

// Get some sample data to test encoding
$products = runQuery("SELECT TENSP FROM SANPHAM LIMIT 5", $conn)->fetchAll();
$customers = runQuery("SELECT HOTEN FROM KHACHHANG LIMIT 5", $conn)->fetchAll();

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Font Test</title>
<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
</head>
<body>
<div class="container p-5">
<h1>✓ FontTest - Kiểm tra charset UTF-8</h1>

<h2>Sản phẩm (từ DB):</h2>
<ul>
<?php foreach ($products as $p): ?>
<li><?php echo $p['TENSP']; ?></li>
<?php endforeach; ?>
</ul>

<h2>Khách hàng (từ DB):</h2>
<ul>
<?php foreach ($customers as $c): ?>
<li><?php echo $c['HOTEN']; ?></li>
<?php endforeach; ?>
</ul>

<hr>
<p><strong>Nếu text trên hiển thị đúng tiếng Việt (không phải ???... hoặc ??? chữ lạ), thì charset đã được fix!</strong></p>
</div>
</body>
</html>
