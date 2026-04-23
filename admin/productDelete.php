<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$masp = htmlspecialchars(trim($_POST['MASP'] ?? ''));
if (!empty($masp)) {
    $conn = connectDB();
    
    // Check if product has been imported (has CHITIETNHAP records)
    $importCount = runQuery(
        "SELECT COUNT(*) as cnt FROM CHITIETNHAP ct 
         JOIN PHIENBANSP pb ON ct.MAPB=pb.MAPB 
         WHERE pb.MASP=:masp",
        $conn, [':masp'=>$masp]
    )->fetch()['cnt'];
    
    if ($importCount > 0) {
        // Product has been imported - hide instead of delete
        runQuery("UPDATE SANPHAM SET HIENTRANG=0 WHERE MASP=:masp", $conn, [':masp'=>$masp]);
        $msg = "Sản phẩm đã nhập hàng. Đã ẩn khỏi website thay vì xoá.";
    } else {
        // Product has NOT been imported - safe to delete completely
        // Delete dependents first
        $pbs = runQuery("SELECT MAPB FROM PHIENBANSP WHERE MASP = :masp", $conn, [':masp' => $masp])->fetchAll();
        foreach ($pbs as $pb) {
            runQuery("DELETE FROM HINHPB WHERE MAPB = :mapb", $conn, [':mapb' => $pb['MAPB']]);
            runQuery("DELETE FROM CHITIETHOADON WHERE MAPB = :mapb", $conn, [':mapb' => $pb['MAPB']]);
        }
        runQuery("DELETE FROM PHIENBANSP WHERE MASP = :masp", $conn, [':masp' => $masp]);
        runQuery("DELETE FROM HINHSP WHERE MASP = :masp", $conn, [':masp' => $masp]);
        runQuery("DELETE FROM SANPHAM WHERE MASP = :masp", $conn, [':masp' => $masp]);
        $msg = "Sản phẩm chưa nhập hàng. Đã xoá hoàn toàn.";
    }
}
header("Location: productsAdmin.php?success=" . urlencode($msg ?? ""));
exit();
