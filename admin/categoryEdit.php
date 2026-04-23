<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$madm = $_GET["MADM"] ?? "";
$madm = htmlspecialchars($madm);

if (empty($madm)) { header("Location: categoriesAdmin.php"); exit(); }

$cat = runQuery("SELECT * FROM DANHMUC WHERE MADM = :madm", $conn, [':madm' => $madm])->fetch();
if (!$cat) { header("Location: categoriesAdmin.php"); exit(); }

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tendm    = htmlspecialchars(trim($_POST['TENDM'] ?? ''));
    $thongtin = htmlspecialchars(trim($_POST['THONGTINDM'] ?? ''));
    if (!empty($tendm)) {
        runQuery("UPDATE DANHMUC SET TENDM=:tendm, THONGTINDM=:thongtin WHERE MADM=:madm",
                 $conn, [':tendm'=>$tendm,':thongtin'=>$thongtin,':madm'=>$madm]);
        $success = true;
        $cat = runQuery("SELECT * FROM DANHMUC WHERE MADM = :madm", $conn, [':madm' => $madm])->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sửa danh mục - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-edit"></i> Sửa danh mục
        </h4>
        <a href="categoriesAdmin.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>
    <?php if ($success): ?>
    <div class="alert-success-hippie"><i class="fa fa-check-circle"></i> Cập nhật thành công!</div>
    <?php endif; ?>
    <div class="admin-card" style="max-width:500px;">
        <div class="card-header"><i class="fa fa-list"></i> Thông tin danh mục</div>
        <div class="card-body">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '?MADM=' . urlencode($madm); ?>">
                <div class="form-group">
                    <label style="font-size:13px; font-weight:600;">Mã danh mục</label>
                    <input class="form-control form-control-sm" type="text"
                           value="<?php echo htmlspecialchars($cat['MADM']); ?>" disabled>
                </div>
                <div class="form-group">
                    <label style="font-size:13px; font-weight:600;">Tên danh mục <span class="text-danger">*</span></label>
                    <input class="form-control form-control-sm" type="text" name="TENDM"
                           value="<?php echo htmlspecialchars($cat['TENDM']); ?>" required>
                </div>
                <div class="form-group">
                    <label style="font-size:13px; font-weight:600;">Mô tả</label>
                    <textarea class="form-control form-control-sm" name="THONGTINDM" rows="3">
<?php echo htmlspecialchars($cat['THONGTINDM'] ?? ''); ?>
                    </textarea>
                </div>
                <button type="submit" class="btn-hippie"><i class="fa fa-save"></i> Lưu thay đổi</button>
                <a href="categoriesAdmin.php" class="btn btn-outline-secondary ml-2">Hủy</a>
            </form>
        </div>
    </div>
</div>
</div>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

