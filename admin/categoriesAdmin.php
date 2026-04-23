<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$success = "";
$error   = "";

// Add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $madm       = htmlspecialchars(trim($_POST['MADM'] ?? ''));
    $tendm      = htmlspecialchars(trim($_POST['TENDM'] ?? ''));
    $thongtin   = htmlspecialchars(trim($_POST['THONGTINDM'] ?? ''));

    if (empty($madm) || empty($tendm)) {
        $error = "Vui lòng điền mã và tên danh mục!";
    } else {
        $check = runQuery("SELECT MADM FROM DANHMUC WHERE MADM = :madm", $conn, [':madm' => $madm])->fetch();
        if ($check) {
            $error = "Mã danh mục đã tồn tại!";
        } else {
            runQuery(
                "INSERT INTO DANHMUC (MADM, TENDM, THONGTINDM) VALUES (:madm, :tendm, :thongtin)",
                $conn,
                [':madm' => $madm, ':tendm' => $tendm, ':thongtin' => $thongtin]
            );
            $success = "Thêm danh mục thành công!";
        }
    }
}

$allCats = runQuery("SELECT dm.*, COUNT(sp.MASP) as SOLUONGSP FROM DANHMUC dm LEFT JOIN SANPHAM sp ON dm.MADM=sp.MADM GROUP BY dm.MADM ORDER BY dm.MADM", $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý danh mục - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <h4 style="font-weight:800; color:var(--hippie-brown); margin-bottom:24px;">
        <i class="fa fa-list"></i> Quản lý danh mục
    </h4>

    <?php if ($success): ?>
    <div class="alert-success-hippie"><i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="admin-card">
                <div class="card-header"><i class="fa fa-plus"></i> Thêm danh mục mới</div>
                <div class="card-body">
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <input type="hidden" name="action" value="add">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Mã danh mục <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="text" name="MADM"
                                   placeholder="VD: AoThun" required>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Tên danh mục <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="text" name="TENDM"
                                   placeholder="VD: Áo thun" required>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Mô tả</label>
                            <textarea class="form-control form-control-sm" name="THONGTINDM" rows="2"
                                      placeholder="Mô tả danh mục..."></textarea>
                        </div>
                        <button type="submit" class="btn-hippie" style="width:100%;">
                            <i class="fa fa-plus"></i> Thêm danh mục
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header"><i class="fa fa-list"></i> Danh sách danh mục (<?php echo count($allCats); ?>)</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Mã DM</th>
                                <th>Tên danh mục</th>
                                <th>Số SP</th>
                                <th style="width:120px;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allCats as $cat): ?>
                            <tr>
                                <td style="font-weight:700; color:var(--hippie-brown);">
                                    <?php echo htmlspecialchars($cat['MADM']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($cat['TENDM']); ?></td>
                                <td>
                                    <a href="productsAdmin.php?danhmuc=<?php echo urlencode($cat['MADM']); ?>"
                                       style="color:var(--hippie-orange); font-weight:700;">
                                        <?php echo $cat['SOLUONGSP']; ?> SP
                                    </a>
                                </td>
                                <td>
                                    <a href="categoryEdit.php?MADM=<?php echo urlencode($cat['MADM']); ?>"
                                       class="btn btn-sm btn-outline-primary" title="Sửa">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form method="post" action="categoryDelete.php" style="display:inline;"
                                          onsubmit="return confirm('Xóa danh mục này? Các sản phẩm thuộc danh mục sẽ bị ảnh hưởng!');">
                                        <input type="hidden" name="MADM" value="<?php echo htmlspecialchars($cat['MADM']); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

