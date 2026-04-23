<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';
$editData = null;

// Xử lý thêm / sửa / xóa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mancc     = strtoupper(trim($_POST['MANCC'] ?? ''));
    $tenncc    = trim($_POST['TENNCC'] ?? '');
    $dienthoai = trim($_POST['DIENTHOAI'] ?? '');
    $email     = trim($_POST['EMAIL'] ?? '');
    $diachi    = trim($_POST['DIACHI'] ?? '');
    $ghichu    = trim($_POST['GHICHU'] ?? '');
    $action    = $_POST['action'] ?? '';

    if (empty($mancc) || empty($tenncc)) {
        $msg = '<div class="alert alert-danger">Mã NCC và Tên nhà cung cấp không được để trống.</div>';
    } elseif ($action === 'add') {
        $exist = runQuery("SELECT MANCC FROM NHACUNGCAP WHERE MANCC=:mancc", $conn, [':mancc'=>$mancc])->fetch();
        if ($exist) {
            $msg = '<div class="alert alert-danger">Mã nhà cung cấp đã tồn tại.</div>';
        } else {
            runQuery("INSERT INTO NHACUNGCAP (MANCC,TENNCC,DIENTHOAI,EMAIL,DIACHI,GHICHU)
                      VALUES (:mancc,:tenncc,:dienthoai,:email,:diachi,:ghichu)",
                $conn, [':mancc'=>$mancc,':tenncc'=>$tenncc,':dienthoai'=>$dienthoai,
                        ':email'=>$email,':diachi'=>$diachi,':ghichu'=>$ghichu]);
            header("Location: supplierAdmin.php?success=add"); exit();
        }
    } elseif ($action === 'edit') {
        runQuery("UPDATE NHACUNGCAP SET TENNCC=:tenncc,DIENTHOAI=:dienthoai,EMAIL=:email,
                  DIACHI=:diachi,GHICHU=:ghichu WHERE MANCC=:mancc",
            $conn, [':tenncc'=>$tenncc,':dienthoai'=>$dienthoai,':email'=>$email,
                    ':diachi'=>$diachi,':ghichu'=>$ghichu,':mancc'=>$mancc]);
        header("Location: supplierAdmin.php?success=edit"); exit();
    } elseif ($action === 'delete') {
        $used = runQuery("SELECT COUNT(*) as c FROM PHIEUNHAP WHERE MANCC=:mancc", $conn, [':mancc'=>$mancc])->fetch()['c'];
        if ($used > 0) {
            $msg = '<div class="alert alert-danger">Không thể xóa: Nhà cung cấp này đã có phiếu nhập hàng.</div>';
        } else {
            runQuery("DELETE FROM NHACUNGCAP WHERE MANCC=:mancc", $conn, [':mancc'=>$mancc]);
            header("Location: supplierAdmin.php?success=delete"); exit();
        }
    }
}

// Load edit
if (!empty($_GET['edit'])) {
    $editData = runQuery("SELECT * FROM NHACUNGCAP WHERE MANCC=:mancc", $conn,
                         [':mancc' => htmlspecialchars($_GET['edit'])])->fetch();
}

if (isset($_GET['success'])) {
    $msgs = ['add'=>'Thêm nhà cung cấp thành công!','edit'=>'Cập nhật thành công!','delete'=>'Đã xóa nhà cung cấp.'];
    $msg = '<div class="alert alert-success">' . ($msgs[$_GET['success']] ?? '') . '</div>';
}

// Load list
$keyword = trim($_GET['keyword'] ?? '');
if (!empty($keyword)) {
    $kw = $conn->quote('%' . $keyword . '%');
    $sql = "SELECT ncc.*, COUNT(pn.MAPN) as SOPHIEUNHAP, COUNT(DISTINCT pb.MASP) as SOSANPHAM
            FROM NHACUNGCAP ncc 
            LEFT JOIN PHIEUNHAP pn ON ncc.MANCC=pn.MANCC
            LEFT JOIN CHITIETNHAP ct ON pn.MAPN=ct.MAPN
            LEFT JOIN PHIENBANSP pb ON ct.MAPB=pb.MAPB
            WHERE ncc.TENNCC LIKE $kw OR ncc.MANCC LIKE $kw OR ncc.DIENTHOAI LIKE $kw
            GROUP BY ncc.MANCC ORDER BY ncc.MANCC";
} else {
    $sql = "SELECT ncc.*, COUNT(pn.MAPN) as SOPHIEUNHAP, COUNT(DISTINCT pb.MASP) as SOSANPHAM
            FROM NHACUNGCAP ncc 
            LEFT JOIN PHIEUNHAP pn ON ncc.MANCC=pn.MANCC
            LEFT JOIN CHITIETNHAP ct ON pn.MAPN=ct.MAPN
            LEFT JOIN PHIENBANSP pb ON ct.MAPB=pb.MAPB
            GROUP BY ncc.MANCC ORDER BY ncc.MANCC";
}
$list = runQuery($sql, $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý nhà cung cấp - Admin</title>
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
        <i class="fa fa-truck"></i> Quản lý nhà cung cấp
    </h4>

    <?php echo $msg; ?>

    <div class="row">
        <!-- Form thêm/sửa -->
        <div class="col-md-4">
            <div class="admin-card">
                <div class="card-header">
                    <i class="fa fa-<?php echo $editData ? 'edit' : 'plus'; ?>"></i>
                    <?php echo $editData ? 'Cập nhật nhà cung cấp' : 'Thêm nhà cung cấp'; ?>
                </div>
                <div class="card-body">
                    <form method="post" action="supplierAdmin.php">
                        <input type="hidden" name="action" value="<?php echo $editData ? 'edit' : 'add'; ?>">
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Mã nhà cung cấp *</label>
                            <input type="text" name="MANCC" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['MANCC'] ?? ''); ?>"
                                   <?php echo $editData ? 'readonly' : ''; ?> required
                                   placeholder="VD: NCC004">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Tên nhà cung cấp *</label>
                            <input type="text" name="TENNCC" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['TENNCC'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Điện thoại</label>
                            <input type="text" name="DIENTHOAI" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['DIENTHOAI'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Email</label>
                            <input type="email" name="EMAIL" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['EMAIL'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Địa chỉ</label>
                            <input type="text" name="DIACHI" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['DIACHI'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ghi chú</label>
                            <textarea name="GHICHU" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($editData['GHICHU'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" class="btn-hippie w-100">
                            <i class="fa fa-save"></i>
                            <?php echo $editData ? 'Lưu thay đổi' : 'Thêm nhà cung cấp'; ?>
                        </button>
                        <?php if ($editData): ?>
                        <a href="supplierAdmin.php" class="btn btn-outline-secondary btn-sm w-100 mt-2">Hủy</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Danh sách -->
        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-list"></i> Danh sách nhà cung cấp (<?php echo count($list); ?>)</span>
                    <form method="get" action="supplierAdmin.php" class="mb-0">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" name="keyword"
                                   placeholder="Tìm theo tên / mã / số điện thoại..."
                                   value="<?php echo htmlspecialchars($keyword); ?>" style="width:200px;">
                            <div class="input-group-append">
                                <button class="btn" style="background:var(--hippie-brown);color:#fff;" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                                <?php if (!empty($keyword)): ?>
                                <a href="supplierAdmin.php" class="btn btn-outline-secondary">X</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:13px;">
                            <thead>
                                <tr>
                                    <th>Mã NCC</th>
                                    <th>Tên nhà cung cấp</th>
                                    <th>Điện thoại</th>
                                    <th>Địa chỉ</th>
                                    <th>Phiếu nhập</th>
                                    <th style="width:100px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($list)): ?>
                                <tr><td colspan="6" class="text-center py-4 text-muted">Không có nhà cung cấp nào.</td></tr>
                            <?php else: foreach ($list as $ncc): ?>
                                <tr>
                                    <td style="font-weight:700;color:var(--hippie-brown);">
                                        <?php echo htmlspecialchars($ncc['MANCC']); ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($ncc['TENNCC']); ?></strong>
                                        <?php if ($ncc['GHICHU']): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($ncc['GHICHU']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($ncc['DIENTHOAI']); ?></td>
                                    <td style="font-size:12px;"><?php echo htmlspecialchars($ncc['DIACHI']); ?></td>
                                    <td>
                                        <a href="warehouseAdmin.php?mancc=<?php echo urlencode($ncc['MANCC']); ?>"
                                           style="font-weight:700;color:var(--hippie-orange);">
                                            <?php echo (int)$ncc['SOPHIEUNHAP']; ?> phiếu
                                        </a>
                                    </td>
                                    <td>
                                        <a href="supplierAdmin.php?edit=<?php echo urlencode($ncc['MANCC']); ?>"
                                           class="btn btn-sm btn-outline-primary" title="Sửa">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="post" action="supplierAdmin.php" style="display:inline;"
                                              onsubmit="return confirm('Xóa nhà cung cấp này?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="MANCC" value="<?php echo htmlspecialchars($ncc['MANCC']); ?>">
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

