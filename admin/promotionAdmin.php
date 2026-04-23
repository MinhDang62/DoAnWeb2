<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';
$editData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $makm        = strtoupper(trim($_POST['MAKM'] ?? ''));
    $tenkm       = trim($_POST['TENKM'] ?? '');
    $mota        = trim($_POST['MOTA'] ?? '');
    $phantramsale= max(0, min(100, (int)($_POST['PHANTRAMSALE'] ?? 0)));
    $ngaybatdau  = trim($_POST['NGAYBATDAU'] ?? '');
    $ngayketthuc = trim($_POST['NGAYKETTHUC'] ?? '');
    $trangthai   = in_array($_POST['TRANGTHAI'] ?? '', ['Hoạt động','Tạm dừng','Kết thúc'])
                   ? $_POST['TRANGTHAI'] : 'Hoạt động';
    $action      = $_POST['action'] ?? '';

    if (empty($makm) || empty($tenkm)) {
        $msg = '<div class="alert alert-danger">Mã KM và Tên chương trình không được để trống.</div>';
    } elseif ($action === 'add') {
        $exist = runQuery("SELECT MAKM FROM KHUYENMAI WHERE MAKM=:makm", $conn, [':makm'=>$makm])->fetch();
        if ($exist) {
            $msg = '<div class="alert alert-danger">Mã khuyến mãi đã tồn tại.</div>';
        } else {
            runQuery("INSERT INTO KHUYENMAI (MAKM,TENKM,MOTA,PHANTRAMSALE,NGAYBATDAU,NGAYKETTHUC,TRANGTHAI)
                      VALUES (:makm,:tenkm,:mota,:sale,:batdau,:ketthuc,:tt)",
                $conn, [':makm'=>$makm,':tenkm'=>$tenkm,':mota'=>$mota,':sale'=>$phantramsale,
                        ':batdau'=>$ngaybatdau,':ketthuc'=>$ngayketthuc,':tt'=>$trangthai]);
            header("Location: promotionAdmin.php?success=add"); exit();
        }
    } elseif ($action === 'edit') {
        runQuery("UPDATE KHUYENMAI SET TENKM=:tenkm,MOTA=:mota,PHANTRAMSALE=:sale,
                  NGAYBATDAU=:batdau,NGAYKETTHUC=:ketthuc,TRANGTHAI=:tt WHERE MAKM=:makm",
            $conn, [':tenkm'=>$tenkm,':mota'=>$mota,':sale'=>$phantramsale,
                    ':batdau'=>$ngaybatdau,':ketthuc'=>$ngayketthuc,':tt'=>$trangthai,':makm'=>$makm]);
        header("Location: promotionAdmin.php?success=edit"); exit();
    } elseif ($action === 'delete') {
        runQuery("DELETE FROM KHUYENMAI WHERE MAKM=:makm", $conn, [':makm'=>$makm]);
        header("Location: promotionAdmin.php?success=delete"); exit();
    } elseif ($action === 'toggle') {
        $cur = runQuery("SELECT TRANGTHAI FROM KHUYENMAI WHERE MAKM=:makm", $conn, [':makm'=>$makm])->fetch();
        $newTT = ($cur['TRANGTHAI'] === 'Hoạt động') ? 'Tạm dừng' : 'Hoạt động';
        runQuery("UPDATE KHUYENMAI SET TRANGTHAI=:tt WHERE MAKM=:makm", $conn, [':tt'=>$newTT,':makm'=>$makm]);
        header("Location: promotionAdmin.php"); exit();
    }
}

if (!empty($_GET['edit'])) {
    $editData = runQuery("SELECT * FROM KHUYENMAI WHERE MAKM=:makm", $conn,
                         [':makm' => htmlspecialchars($_GET['edit'])])->fetch();
}

if (isset($_GET['success'])) {
    $msgs = ['add'=>'Tạo chương trình khuyến mãi thành công!','edit'=>'Cập nhật thành công!','delete'=>'Đã xóa chương trình khuyến mãi.'];
    $msg = '<div class="alert alert-success">' . ($msgs[$_GET['success']] ?? '') . '</div>';
}

$list = runQuery("SELECT * FROM KHUYENMAI ORDER BY NGAYBATDAU DESC", $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý khuyến mãi - Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <h4 style="font-weight:800;color:var(--hippie-brown);margin-bottom:20px;">
        <i class="fa fa-percent"></i> Quản lý khuyến mãi
    </h4>

    <?php echo $msg; ?>

    <div class="row">
        <!-- Form -->
        <div class="col-md-4">
            <div class="admin-card">
                <div class="card-header">
                    <i class="fa fa-<?php echo $editData ? 'edit' : 'plus'; ?>"></i>
                    <?php echo $editData ? 'Cập nhật khuyến mãi' : 'Tạo khuyến mãi mới'; ?>
                </div>
                <div class="card-body">
                    <form method="post" action="promotionAdmin.php">
                        <input type="hidden" name="action" value="<?php echo $editData ? 'edit' : 'add'; ?>">
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Mã khuyến mãi *</label>
                            <input type="text" name="MAKM" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['MAKM'] ?? ''); ?>"
                                   <?php echo $editData ? 'readonly' : ''; ?> required
                                   placeholder="VD: KM004">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Tên chương trình *</label>
                            <input type="text" name="TENKM" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['TENKM'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Mô tả</label>
                            <textarea name="MOTA" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($editData['MOTA'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Phần trăm giảm giá (%)</label>
                            <input type="number" name="PHANTRAMSALE" class="form-control form-control-sm"
                                   min="0" max="100"
                                   value="<?php echo htmlspecialchars($editData['PHANTRAMSALE'] ?? 0); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ngày bắt đầu</label>
                            <input type="date" name="NGAYBATDAU" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['NGAYBATDAU'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ngày kết thúc</label>
                            <input type="date" name="NGAYKETTHUC" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['NGAYKETTHUC'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Trạng thái</label>
                            <select name="TRANGTHAI" class="form-control form-control-sm">
                                <?php foreach (['Hoạt động','Tạm dừng','Kết thúc'] as $tt): ?>
                                <option value="<?php echo $tt; ?>"
                                    <?php echo (($editData['TRANGTHAI'] ?? 'Hoạt động') == $tt) ? 'selected' : ''; ?>>
                                    <?php echo $tt; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn-hippie w-100">
                            <i class="fa fa-save"></i>
                            <?php echo $editData ? 'Lưu thay đổi' : 'Tạo khuyến mãi'; ?>
                        </button>
                        <?php if ($editData): ?>
                        <a href="promotionAdmin.php" class="btn btn-outline-secondary btn-sm w-100 mt-2">Hủy</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Danh sách -->
        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header">
                    <i class="fa fa-list"></i> Danh sách chương trình khuyến mãi (<?php echo count($list); ?>)
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:13px;">
                            <thead>
                                <tr>
                                    <th>Mã KM</th>
                                    <th>Tên chương trình</th>
                                    <th>Giảm (%)</th>
                                    <th>Thời gian</th>
                                    <th>Trạng thái</th>
                                    <th style="width:110px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($list)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">Chưa có chương trình nào.</td></tr>
                            <?php else: foreach ($list as $km): ?>
                            <?php
                                $today = date('Y-m-d');
                                $isActive = $km['TRANGTHAI'] === 'Hoạt động'
                                            && $km['NGAYBATDAU'] <= $today
                                            && $km['NGAYKETTHUC'] >= $today;
                                $colors = ['Hoạt động'=>'#28a745','Tạm dừng'=>'#fd7e14','Kết thúc'=>'#6c757d'];
                                $c = $colors[$km['TRANGTHAI']] ?? '#6c757d';
                            ?>
                                <tr <?php echo $isActive ? 'style="background:#f0fff4;"' : ''; ?>>
                                    <td style="font-weight:700;color:var(--hippie-brown);">
                                        <?php echo htmlspecialchars($km['MAKM']); ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($km['TENKM']); ?></strong>
                                        <?php if ($km['MOTA']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(mb_substr($km['MOTA'],0,60)); ?>...</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span style="font-size:18px;font-weight:800;color:var(--hippie-orange);">
                                            -<?php echo $km['PHANTRAMSALE']; ?>%
                                        </span>
                                    </td>
                                    <td style="font-size:12px;">
                                        <?php echo $km['NGAYBATDAU']; ?><br>
                                        → <?php echo $km['NGAYKETTHUC']; ?>
                                    </td>
                                    <td>
                                        <span style="background:<?php echo $c; ?>20;color:<?php echo $c; ?>;
                                                     font-size:11px;padding:2px 8px;border-radius:10px;font-weight:600;">
                                            <?php echo htmlspecialchars($km['TRANGTHAI']); ?>
                                        </span>
                                        <?php if ($isActive): ?>
                                        <span style="background:#28a74520;color:#28a745;font-size:10px;
                                                     padding:1px 5px;border-radius:3px;display:block;margin-top:2px;">
                                            Đang chạy
                                        </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="promotionAdmin.php?edit=<?php echo urlencode($km['MAKM']); ?>"
                                           class="btn btn-sm btn-outline-primary" title="Sửa">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="post" action="promotionAdmin.php" style="display:inline;">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="MAKM" value="<?php echo htmlspecialchars($km['MAKM']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-warning" title="Báº­t/Táº¯t">
                                                <i class="fa fa-power-off"></i>
                                            </button>
                                        </form>
                                        <form method="post" action="promotionAdmin.php" style="display:inline;"
                                              onsubmit="return confirm('Xóa chương trình khuyến mãi này?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="MAKM" value="<?php echo htmlspecialchars($km['MAKM']); ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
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

