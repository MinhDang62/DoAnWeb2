<?php
require_once __DIR__ . "/../myFunction.php";
$conn = connectDB();

// Fix encoding data - Update từng sản phẩm
$fixes = [
    'AK001' => 'Áo khoác Bomber - Đen',
    'AK002' => 'Áo khoác Varsity - Trắng Đen',
    'AK003' => 'Áo khoác Polo - Xanh Navy',
    'AK004' => 'Áo khoác Puffer - Đen',
    'AL001' => 'Áo len cardigan Basic - Kem',
    'AL002' => 'Áo len sweater Cozy - Xám',
    'AL003' => 'Áo hoodie basic fleece - Đen',
    'AL004' => 'Áo hoodie basic fleece - Đen',
    'AP001' => 'Áo polo Oxford - Trắng',
    'AP002' => 'Áo polo Stretch - Xanh Lá',
    'AS001' => 'Áo sơ mi cotton - Trắng',
    'AS002' => 'Áo sơ mi Flannel - Đỏ Caro',
    'AS003' => 'Áo sơ mi Linen - Kem',
    'AT001' => 'Áo thun cotton - Trắng',
    'AT002' => 'Áo thun Oversized - Đen',
    'AT003' => 'Áo thun In Logo - Xanh Dương',
    'AT004' => 'Áo thun Stripe - Xám Trắng',
    'BD001' => 'Bộ đồ mặc nhà - Ghi Xám',
    'BD002' => 'Bộ đồ thể thao - Đen Xanh',
    'BD003' => 'Bộ đồ ngủ cotton - Xanh Lạnh',
    'BD004' => 'Bộ áo thun chân váy - Hồng',
    'QD001' => 'Quần chino khaki',
    'QD002' => 'Quần chino olive',
    'QJ001' => 'Quần jeans slim fit - Xanh Đậm',
    'QJ002' => 'Quần jeans straight - Xanh Nhạt',
    'QS001' => 'Quần short denim - Xanh',
    'QS002' => 'Quần short kaki - Kem',
    'PK001' => 'Phụ kiện thắt lưng - Đen',
    'PK002' => 'Phụ kiện túi xách - Nâu',
];

$updated = 0;
$failed = 0;

foreach ($fixes as $masp => $tensp) {
    try {
        runQuery(
            "UPDATE SANPHAM SET TENSP = :tensp WHERE MASP = :masp",
            $conn,
            [':tensp' => $tensp, ':masp' => $masp]
        );
        $updated++;
        echo "✅ $masp: {$tensp}\n";
    } catch (Exception $e) {
        $failed++;
        echo "❌ $masp: Lỗi - " . $e->getMessage() . "\n";
    }
}

echo "\n=== KẾT QUẢ ===\n";
echo "Cập nhật thành công: $updated\n";
echo "Lỗi: $failed\n";

// Verify
echo "\n=== VERIFY ===\n";
$result = runQuery(
    "SELECT MASP, TENSP FROM SANPHAM WHERE MASP IN ('AK001','AK002','AL001') ORDER BY MASP",
    $conn
)->fetchAll();

foreach ($result as $row) {
    echo $row['MASP'] . ": " . $row['TENSP'] . "\n";
}
?>
