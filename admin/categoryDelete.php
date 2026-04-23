<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$madm = htmlspecialchars(trim($_POST['MADM'] ?? ''));
if (!empty($madm)) {
    $conn = connectDB();
    // Check if has products
    $count = runQuery("SELECT COUNT(*) as c FROM SANPHAM WHERE MADM = :madm", $conn, [':madm' => $madm])->fetch()['c'];
    if ($count == 0) {
        runQuery("DELETE FROM DANHMUC WHERE MADM = :madm", $conn, [':madm' => $madm]);
    }
}
header("Location: categoriesAdmin.php");
exit();
