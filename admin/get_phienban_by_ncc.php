<?php
require_once __DIR__ . "/../myFunction.php";

header('Content-Type: application/json; charset=utf-8');

$mancc = trim($_GET['mancc'] ?? '');

if (empty($mancc)) {
    http_response_code(400);
    echo json_encode(['error' => 'Thiếu mã nhà cung cấp']);
    exit;
}

try {
    $conn = connectDB();
    
    // Lấy danh mục được phép cho NCC từ database
    $stmtMapping = runQuery(
        "SELECT MADM FROM NCC_DANHMUC_MAPPING WHERE MANCC = :mancc",
        $conn,
        [':mancc' => $mancc]
    );
    $allowedDanhMuc = $stmtMapping->fetchAll();
    $allowedDanhMucArray = array_column($allowedDanhMuc, 'MADM');
    
    // Lấy danh sách phiên bản sản phẩm
    if (empty($allowedDanhMucArray)) {
        // Nếu NCC không có mapping, cho phép tất cả SP của NCC đó
        $stmt = runQuery(
            "SELECT pb.MAPB, pb.KICHCO, pb.MAUSAC, pb.SOLUONGTONKHO, sp.TENSP, sp.MASP, sp.MANCC
             FROM PHIENBANSP pb 
             JOIN SANPHAM sp ON pb.MASP=sp.MASP
             WHERE sp.MANCC = :mancc
             ORDER BY sp.TENSP, pb.KICHCO",
            $conn,
            [':mancc' => $mancc]
        );
    } else {
        // Nếu có mapping, chỉ cho phép SP của các danh mục được phép
        // Tạo tất cả placeholder với tên
        $params = [':mancc' => $mancc];
        $madmPlaceholders = [];
        foreach ($allowedDanhMucArray as $index => $madm) {
            $key = ':madm' . $index;
            $madmPlaceholders[] = $key;
            $params[$key] = $madm;
        }
        
        $madmIn = implode(',', $madmPlaceholders);
        $query = "SELECT pb.MAPB, pb.KICHCO, pb.MAUSAC, pb.SOLUONGTONKHO, sp.TENSP, sp.MASP, sp.MANCC
                 FROM PHIENBANSP pb 
                 JOIN SANPHAM sp ON pb.MASP=sp.MASP
                 WHERE sp.MANCC = :mancc AND sp.MADM IN ($madmIn)
                 ORDER BY sp.TENSP, pb.KICHCO";
        
        $stmt = runQuery($query, $conn, $params);
    }
    
    $phienBanList = $stmt->fetchAll();
    
    // Trả về JSON
    echo json_encode($phienBanList);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
