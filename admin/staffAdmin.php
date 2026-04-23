<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';
$editData = null;

// Xử lý thêm nhân viên + admin account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_staff') {
    $manv = 'NV' . date('Ymd') . substr(uniqid(), -4);
    $hoten = htmlspecialchars(trim($_POST['HOTEN'] ?? ''));
    $chucvu = htmlspecialchars(trim($_POST['CHUCVU'] ?? ''));
    $email = htmlspecialchars(trim($_POST['EMAIL'] ?? ''));
    $dienthoai = htmlspecialchars(trim($_POST['DIENTHOAI'] ?? ''));
    $tendangnhap = htmlspecialchars(trim($_POST['TENDANGNHAP'] ?? ''));
    
    if (empty($hoten) || empty($chucvu) || empty($tendangnhap)) {
        $msg = '<div class="alert alert-danger">Vui lòng điền đủ thông tin (Tên, chức vụ, tên đăng nhập)!</div>';
    } else {
        // Check duplicate username
        $check = runQuery("SELECT MAKH FROM KHACHHANG WHERE TENDANGNHAP=:user", $conn, [':user'=>$tendangnhap])->fetch();
        if ($check) {
            $msg = '<div class="alert alert-danger">Tên đăng nhập đã tồn tại!</div>';
        } else {
            // Default password = admin123 (hashed)
            $matkhau = password_hash('admin123', PASSWORD_DEFAULT);
            
            // Insert vào NHANVIEN
            runQuery(
                "INSERT INTO NHANVIEN (MANV, HOTEN, CHUCVU, EMAIL, DIENTHOAI, NGAYVAOLAM, TRANGTHAI) 
                 VALUES (:manv, :hoten, :chucvu, :email, :dienthoai, :ngay, 'Dang lam')",
                $conn,
                [':manv'=>$manv, ':hoten'=>$hoten, ':chucvu'=>$chucvu, ':email'=>$email, ':dienthoai'=>$dienthoai, ':ngay'=>date('Y-m-d')]
            );
            
            // Insert vào KHACHHANG (với VAITRO='admin')
            $makh = 'ADMIN' . substr(uniqid(), -6);
            runQuery(
                "INSERT INTO KHACHHANG (MAKH, HOTEN, TENDANGNHAP, MATKHAU, EMAIL, DIENTHOAI, VAITRO, HANGTHANHVIEN, LOAIKHACH, DIEMTICHLUY) 
                 VALUES (:makh, :hoten, :user, :pass, :email, :dienthoai, 'admin', 'Admin', 'admin', 0)",
                $conn,
                [':makh'=>$makh, ':hoten'=>$hoten, ':user'=>$tendangnhap, ':pass'=>$matkhau, ':email'=>$email, ':dienthoai'=>$dienthoai]
            );
            
            $msg = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Thêm nhân viên thành công! Mật khẩu mặc định: admin123</div>';
        }
    }
}

// Xử lý thay đổi mật khẩu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset_password') {
    $makh = trim($_POST['MAKH'] ?? '');
    $newpass = 'admin123';
    $hashed = password_hash($newpass, PASSWORD_DEFAULT);
    
    runQuery("UPDATE KHACHHANG SET MATKHAU=:pass WHERE MAKH=:makh", 
        $conn, [':pass'=>$hashed, ':makh'=>$makh]);
    
    $msg = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Đặt lại mật khẩu thành công. Mật khẩu mới: admin123</div>';
}

// Xử lý khoá tài khoản
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'lock_account') {
    $makh = trim($_POST['MAKH'] ?? '');
    $newstatus = ($_POST['trangthai'] ?? '') === 'lock' ? 'Nghi phep' : 'Dang lam';
    
    runQuery("UPDATE NHANVIEN SET TRANGTHAI=:status WHERE HOTEN IN (SELECT HOTEN FROM KHACHHANG WHERE MAKH=:makh)",
        $conn, [':status'=>$newstatus, ':makh'=>$makh]);
    runQuery("UPDATE KHACHHANG SET HANGTHANHVIEN=:status WHERE MAKH=:makh",
        $conn, [':status'=>$newstatus === 'Nghi phep' ? 'Inactive' : 'Admin', ':makh'=>$makh]);
    
    $msg = '<div class="alert alert-success">Cập nhật trạng thái thành công!</div>';
}

// Load danh sách nhân viên admin
$staffList = runQuery(
    "SELECT kh.*, nv.MANV, nv.CHUCVU, nv.NGAYVAOLAM, nv.TRANGTHAI as nv_trangthai
     FROM KHACHHANG kh
     LEFT JOIN NHANVIEN nv ON kh.HOTEN = nv.HOTEN
     WHERE kh.VAITRO = 'admin'
     ORDER BY kh.HOTEN ASC",
    $conn
)->fetchAll();

// Old code for regular staff (keep for backward compatibility)
$editData = null;

// Load edit
if (!empty($_GET['edit'])) {
    $editData = runQuery("SELECT * FROM NHANVIEN WHERE MANV=:manv", $conn,
                         [':manv' => htmlspecialchars($_GET['edit'])])->fetch();
}

if (isset($_GET['success'])) {
    $msgs = ['add'=>'Thêm nhân viên thành công!','edit'=>'Cập nhật thành công!','delete'=>'Đã xóa nhân viên.'];
    $msg = '<div class="alert alert-success">' . ($msgs[$_GET['success']] ?? '') . '</div>';
}

$keyword = trim($_GET['keyword'] ?? '');
if (!empty($keyword)) {
    $kw = $conn->quote('%' . $keyword . '%');
    $sql = "SELECT * FROM NHANVIEN WHERE HOTEN LIKE $kw OR MANV LIKE $kw OR CHUCVU LIKE $kw ORDER BY MANV";
} else {
    $sql = "SELECT * FROM NHANVIEN ORDER BY MANV";
}
$list = runQuery($sql, $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý nhân viên - Admin</title>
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
        <h4 style="font-weight:800;color:var(--hippie-brown);margin:0;">
            <i class="fa fa-id-badge"></i> Quản lý nhân viên & Admin
        </h4>
        <button class="btn btn-sm" style="background:var(--hippie-brown); color:#fff;" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="fa fa-plus"></i> Thêm admin
        </button>
    </div>

    <?php echo $msg; ?>

    <!-- Danh sách tài khoản Admin -->
    <div class="admin-card mb-4">
        <div class="card-header">
            <i class="fa fa-user-lock"></i> Danh sách tài khoản quản trị (<?php echo count($staffList); ?>)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead style="background:#f0e0d0;">
                        <tr>
                            <th>Tên nhân viên</th>
                            <th>Chức vụ</th>
                            <th>Email</th>
                            <th>SĐT</th>
                            <th>Tên đăng nhập</th>
                            <th>Ngày vào làm</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($staffList)): ?>
                        <tr><td colspan="8" class="text-center py-4 text-muted">Chưa có tài khoản admin nào.</td></tr>
                    <?php else: foreach ($staffList as $staff): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($staff['HOTEN']); ?></strong></td>
                            <td><?php echo htmlspecialchars($staff['CHUCVU'] ?? '-'); ?></td>
                            <td style="font-size:12px;"><?php echo htmlspecialchars($staff['EMAIL'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($staff['DIENTHOAI'] ?? '-'); ?></td>
                            <td><code style="font-size:11px;"><?php echo htmlspecialchars($staff['TENDANGNHAP']); ?></code></td>
                            <td style="font-size:12px;"><?php echo $staff['NGAYVAOLAM'] ?? '-'; ?></td>
                            <td>
                                <?php
                                $status = $staff['nv_trangthai'] ?? 'Dang lam';
                                $badge = $status === 'Nghi phep' ? 'bg-danger' : 'bg-success';
                                ?>
                                <span class="badge <?php echo $badge; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;">
                                        <input type="hidden" name="action" value="reset_password">
                                        <input type="hidden" name="MAKH" value="<?php echo htmlspecialchars($staff['MAKH']); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Đặt lại mật khẩu">
                                            <i class="fa fa-key"></i>
                                        </button>
                                    </form>
                                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;">
                                        <input type="hidden" name="action" value="lock_account">
                                        <input type="hidden" name="MAKH" value="<?php echo htmlspecialchars($staff['MAKH']); ?>">
                                        <input type="hidden" name="trangthai" value="<?php echo ($staff['nv_trangthai'] ?? 'Dang lam') === 'Nghi phep' ? 'unlock' : 'lock'; ?>">
                                        <button type="submit" class="btn btn-sm <?php echo ($staff['nv_trangthai'] ?? 'Dang lam') === 'Nghi phep' ? 'btn-outline-success' : 'btn-outline-danger'; ?>" 
                                                title="<?php echo ($staff['nv_trangthai'] ?? 'Dang lam') === 'Nghi phep' ? 'Mở khoá' : 'Khoá tài khoản'; ?>">
                                            <i class="fa <?php echo ($staff['nv_trangthai'] ?? 'Dang lam') === 'Nghi phep' ? 'fa-unlock' : 'fa-lock'; ?>"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <h5 style="font-weight:700; color:var(--hippie-brown); margin-top:30px; margin-bottom:20px;">
        <i class="fa fa-users"></i> Danh sách nhân viên (không phải admin)
    </h5>

    <div class="row">
        <!-- Form thêm/sửa -->
        <div class="col-md-4">
            <div class="admin-card">
                <div class="card-header">
                    <i class="fa fa-<?php echo $editData ? 'edit' : 'plus'; ?>"></i>
                    <?php echo $editData ? 'Cập nhật nhân viên' : 'Thêm nhân viên mới'; ?>
                </div>
                <div class="card-body">
                    <form method="post" action="staffAdmin.php">
                        <input type="hidden" name="action" value="<?php echo $editData ? 'edit' : 'add'; ?>">
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Mã nhân viên *</label>
                            <input type="text" name="MANV" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['MANV'] ?? ''); ?>"
                                   <?php echo $editData ? 'readonly' : ''; ?> required
                                   placeholder="VD: NV005">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Họ và tên *</label>
                            <input type="text" name="HOTEN" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['HOTEN'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Chức vụ</label>
                            <input type="text" name="CHUCVU" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['CHUCVU'] ?? ''); ?>"
                                   placeholder="VD: Nhân viên bán hàng">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Email</label>
                            <input type="email" name="EMAIL" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['EMAIL'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Điện thoại</label>
                            <input type="text" name="DIENTHOAI" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['DIENTHOAI'] ?? ''); ?>"
                                   pattern="0[0-9]{9}" placeholder="Bắt đầu bằng 0, đủ 10 số">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ngày vào làm</label>
                            <input type="date" name="NGAYVAOLAM" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($editData['NGAYVAOLAM'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Trạng thái</label>
                            <select name="TRANGTHAI" class="form-control form-control-sm">
                                <?php foreach (['Đang làm','Nghỉ phép','Đã nghỉ'] as $tt): ?>
                                <option value="<?php echo $tt; ?>" <?php echo (($editData['TRANGTHAI'] ?? 'Đang làm') == $tt) ? 'selected' : ''; ?>>
                                    <?php echo $tt; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn-hippie w-100">
                            <i class="fa fa-save"></i>
                            <?php echo $editData ? 'Lưu thay đổi' : 'Thêm nhân viên'; ?>
                        </button>
                        <?php if ($editData): ?>
                        <a href="staffAdmin.php" class="btn btn-outline-secondary btn-sm w-100 mt-2">Hủy</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Danh sách -->
        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-list"></i> Danh sách nhân viên (<?php echo count($list); ?>)</span>
                    <form method="get" action="staffAdmin.php" class="mb-0">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" name="keyword"
                                   placeholder="Tìm theo tên / mã / chức vụ..."
                                   value="<?php echo htmlspecialchars($keyword); ?>" style="width:200px;">
                            <div class="input-group-append">
                                <button class="btn" style="background:var(--hippie-brown);color:#fff;" type="submit">
                                    <i class="fa fa-search"></i>
                                </button>
                                <?php if (!empty($keyword)): ?>
                                <a href="staffAdmin.php" class="btn btn-outline-secondary">X</a>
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
                                    <th>Mã NV</th>
                                    <th>Họ tên</th>
                                    <th>Chức vụ</th>
                                    <th>Điện thoại</th>
                                    <th>Ngày vào làm</th>
                                    <th>Trạng thái</th>
                                    <th style="width:100px;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($list)): ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">Không có nhân viên nào.</td></tr>
                            <?php else: foreach ($list as $nv): ?>
                                <tr>
                                    <td style="font-weight:700;color:var(--hippie-brown);">
                                        <?php echo htmlspecialchars($nv['MANV']); ?>
                                    </td>
                                    <td style="font-weight:600;"><?php echo htmlspecialchars($nv['HOTEN']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['CHUCVU']); ?></td>
                                    <td><?php echo htmlspecialchars($nv['DIENTHOAI']); ?></td>
                                    <td><?php echo $nv['NGAYVAOLAM']; ?></td>
                                    <td>
                                        <?php
                                        $colors = ['Đang làm'=>'#28a745','Nghỉ phép'=>'#fd7e14','Đã nghỉ'=>'#6c757d'];
                                        $c = $colors[$nv['TRANGTHAI']] ?? '#6c757d';
                                        ?>
                                        <span style="background:<?php echo $c; ?>20;color:<?php echo $c; ?>;
                                                     font-size:11px;padding:2px 8px;border-radius:10px;font-weight:600;">
                                            <?php echo htmlspecialchars($nv['TRANGTHAI']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="staffAdmin.php?edit=<?php echo urlencode($nv['MANV']); ?>"
                                           class="btn btn-sm btn-outline-primary" title="Sửa">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="post" action="staffAdmin.php" style="display:inline;"
                                              onsubmit="return confirm('Xóa nhân viên <?php echo htmlspecialchars(addslashes($nv['HOTEN'])); ?>?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="MANV" value="<?php echo htmlspecialchars($nv['MANV']); ?>">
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

<!-- Modal Thêm admin -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Thêm tài khoản quản trị</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <input type="hidden" name="action" value="add_staff">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Họ và tên *</label>
                        <input type="text" name="HOTEN" class="form-control" required placeholder="Nguyễn Văn A">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Chức vụ *</label>
                        <input type="text" name="CHUCVU" class="form-control" required placeholder="Quản lý, Trưởng ca, ...">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Tên đăng nhập *</label>
                        <input type="text" name="TENDANGNHAP" class="form-control" required placeholder="admin_user1">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="EMAIL" class="form-control" placeholder="email@hippie.vn">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" name="DIENTHOAI" class="form-control" placeholder="0901234567">
                    </div>
                    <div class="alert alert-info" style="font-size:12px;">
                        <strong>ℹ️ Mật khẩu mặc định:</strong> admin123<br>
                        Nhân viên phải đổi mật khẩu sau lần đầu đăng nhập.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Huỷ</button>
                    <button type="submit" class="btn btn-hippie">
                        <i class="fa fa-save"></i> Thêm tài khoản
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

