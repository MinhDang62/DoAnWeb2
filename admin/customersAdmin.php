<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();

// Handle edit customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit_customer') {
    $makh       = htmlspecialchars(trim($_POST['MAKH'] ?? ''));
    $hoten      = htmlspecialchars(trim($_POST['HOTEN'] ?? ''));
    $email      = htmlspecialchars(trim($_POST['EMAIL'] ?? ''));
    $dienthoai  = htmlspecialchars(trim($_POST['DIENTHOAI'] ?? ''));
    $diachi     = htmlspecialchars(trim($_POST['DIACHI'] ?? ''));
    $hang       = htmlspecialchars(trim($_POST['HANGTHANHVIEN'] ?? ''));
    $diem       = (int)($_POST['DIEMTICHLUY'] ?? 0);
    $allowedHang = ['Thường', 'Bạc', 'Vàng', 'Kim cương'];

    if (!empty($makh) && !empty($hoten) && in_array($hang, $allowedHang)) {
        runQuery(
            "UPDATE KHACHHANG SET HOTEN=:ht, EMAIL=:em, DIENTHOAI=:dt, DIACHI=:dc, HANGTHANHVIEN=:hang, DIEMTICHLUY=:diem WHERE MAKH=:makh AND VAITRO='user'",
            $conn,
            [':ht'=>$hoten,':em'=>$email,':dt'=>$dienthoai,':dc'=>$diachi,':hang'=>$hang,':diem'=>$diem,':makh'=>$makh]
        );
        $editSuccess = "Cập nhật thông tin khách hàng thành công!";
    } else {
        $editError = "Dữ liệu không hợp lệ!";
    }
    header("Location: " . $_SERVER['REQUEST_URI'] . (strpos($_SERVER['REQUEST_URI'],'?')!==false ? '&' : '?') . "msg=edited");
    exit();
}

// Handle delete customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_customer') {
    $makh = htmlspecialchars(trim($_POST['MAKH'] ?? ''));
    if (!empty($makh)) {
        $hasOrders = runQuery("SELECT COUNT(*) as c FROM HOADON WHERE MAKH=:makh", $conn, [':makh'=>$makh])->fetch()['c'];
        if ($hasOrders > 0) {
            $deleteError = "Không thể xóa vì khách hàng này còn đơn hàng!";
        } else {
            runQuery("DELETE FROM KHACHHANG WHERE MAKH=:makh AND VAITRO='user'", $conn, [':makh'=>$makh]);
            header("Location: customersAdmin.php?msg=deleted");
            exit();
        }
    }
}

// Handle lock customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'lock_customer') {
    $makh = htmlspecialchars(trim($_POST['MAKH'] ?? ''));
    if (!empty($makh)) {
        runQuery(
            "UPDATE KHACHHANG SET TRANGTHAI='khóa' WHERE MAKH=:makh AND VAITRO='user'",
            $conn,
            [':makh'=>$makh]
        );
        header("Location: customersAdmin.php?msg=locked");
        exit();
    }
}

// Handle unlock customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'unlock_customer') {
    $makh = htmlspecialchars(trim($_POST['MAKH'] ?? ''));
    if (!empty($makh)) {
        runQuery(
            "UPDATE KHACHHANG SET TRANGTHAI='hoạt động' WHERE MAKH=:makh AND VAITRO='user'",
            $conn,
            [':makh'=>$makh]
        );
        header("Location: customersAdmin.php?msg=unlocked");
        exit();
    }
}

// Handle reset password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reset_password') {
    $makh = htmlspecialchars(trim($_POST['MAKH'] ?? ''));
    if (!empty($makh)) {
        // Generate random password
        $newPassword = bin2hex(random_bytes(4)); // 8 ký tự ngẫu nhiên
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        
        runQuery(
            "UPDATE KHACHHANG SET MATKHAU=:pwd WHERE MAKH=:makh AND VAITRO='user'",
            $conn,
            [':pwd'=>$hashedPassword, ':makh'=>$makh]
        );
        
        // Save temp password for display
        $_SESSION['reset_password_'.$makh] = $newPassword;
        header("Location: customersAdmin.php?msg=reset_pwd&id=".urlencode($makh));
        exit();
    }
}

$page = (int)($_GET["pageNumber"] ?? 1);
$keyword = trim($_GET['keyword'] ?? '');

if (!empty($keyword)) {
    $kw = $conn->quote('%' . $keyword . '%');
    $sql = "SELECT * FROM KHACHHANG WHERE VAITRO='user' AND (HOTEN LIKE $kw OR TENDANGNHAP LIKE $kw OR DIENTHOAI LIKE $kw OR EMAIL LIKE $kw) ORDER BY NGAYTHAMGIA DESC";
    $link = "customersAdmin.php?keyword=" . urlencode($keyword) . "&";
    $total = runQuery("SELECT COUNT(*) as c FROM KHACHHANG WHERE VAITRO='user' AND (HOTEN LIKE $kw OR TENDANGNHAP LIKE $kw OR DIENTHOAI LIKE $kw OR EMAIL LIKE $kw)", $conn)->fetch()['c'];
} else {
    $sql  = "SELECT * FROM KHACHHANG WHERE VAITRO='user' ORDER BY NGAYTHAMGIA DESC";
    $link = "customersAdmin.php?";
    $total = runQuery("SELECT COUNT(*) as c FROM KHACHHANG WHERE VAITRO='user'", $conn)->fetch()['c'];
}

$rs = getItemsPaging($sql, $conn, $link, $page, 15);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý khách hàng - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-users"></i> Quản lý khách hàng (<?php echo $total; ?>)
        </h4>
        <a href="customersAddAdmin.php" class="btn btn-lg" style="background:linear-gradient(135deg, #d4a574 0%, #c99458 100%); color:white; border:none; font-weight:600; padding:10px 20px;">
            <i class="fa fa-user-plus"></i> <strong>Thêm khách hàng</strong>
        </a>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'edited'): ?>
    <div class="alert alert-success py-2" style="font-size:13px;"><i class="fa fa-check-circle"></i> Cập nhật thông tin khách hàng thành công!</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
    <div class="alert alert-success py-2" style="font-size:13px;"><i class="fa fa-check-circle"></i> Đã xóa khách hàng!</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'locked'): ?>
    <div class="alert alert-info py-2" style="font-size:13px;"><i class="fa fa-lock"></i> Đã khóa tài khoản khách hàng!</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'unlocked'): ?>
    <div class="alert alert-info py-2" style="font-size:13px;"><i class="fa fa-unlock"></i> Đã mở khóa tài khoản khách hàng!</div>
    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'reset_pwd'): 
        $tempPwd = $_SESSION['reset_password_' . ($_GET['id'] ?? '')] ?? null;
    ?>
    <div class="alert alert-success py-2" style="font-size:13px;">
        <i class="fa fa-key"></i> <strong>Mật khẩu đã được reset!</strong> 
        Mật khẩu tạm thời: <code><?php echo htmlspecialchars($tempPwd ?? ''); ?></code>
        <button type="button" class="btn btn-link btn-sm" id="copyPwdBtn" style="padding:0; margin-left:8px;">Sao chép</button>
        <?php if ($tempPwd) unset($_SESSION['reset_password_' . ($_GET['id'] ?? '')]); ?>
    </div>
    <script>
        document.getElementById('copyPwdBtn').addEventListener('click', function() {
            navigator.clipboard.writeText('<?php echo $tempPwd; ?>');
            this.textContent = '✓ Đã sao chép';
            setTimeout(() => { this.textContent = 'Sao chép'; }, 2000);
        });
    </script>
    <?php endif; ?>
    <?php if (!empty($deleteError)): ?>
    <div class="alert alert-danger py-2" style="font-size:13px;"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($deleteError); ?></div>
    <?php endif; ?>

    <!-- Search -->
    <form method="get" action="customersAdmin.php" class="mb-3">
        <div class="input-group" style="max-width:420px;">
            <input type="text" class="form-control form-control-sm" name="keyword"
                   placeholder="Tìm theo tên, tên đăng nhập, sđt, email..."
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <div class="input-group-append">
                <button class="btn btn-sm" style="background:var(--hippie-brown); color:#fff;" type="submit">
                    <i class="fa fa-search"></i>
                </button>
                <?php if (!empty($keyword)): ?>
                <a href="customersAdmin.php" class="btn btn-sm btn-outline-secondary">Xóa</a>
                <?php endif; ?>
            </div>
        </div>
    </form>

    <div class="admin-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mã KH</th>
                            <th>Họ tên</th>
                            <th>Tên đăng nhập</th>
                            <th>Email</th>
                            <th>Điện thoại</th>
                            <th>Hạng</th>
                            <th>Điểm</th>
                            <th>Trạng thái</th>
                            <th>Ngày tham gia</th>
                            <th style="width:180px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (is_array($rs)): for ($i = 0; $i < count($rs) - 1; $i++):
                            $kh = $rs[$i];
                        ?>
                        <tr>
                            <td style="font-weight:700; color:var(--hippie-brown);"><?php echo htmlspecialchars($kh['MAKH']); ?></td>
                            <td style="font-weight:600;"><?php echo htmlspecialchars($kh['HOTEN']); ?></td>
                            <td><?php echo htmlspecialchars($kh['TENDANGNHAP']); ?></td>
                            <td style="font-size:12px;"><?php echo htmlspecialchars($kh['EMAIL']); ?></td>
                            <td><?php echo htmlspecialchars($kh['DIENTHOAI']); ?></td>
                            <td>
                                <span style="background:#fdf5f0; color:var(--hippie-orange); font-size:11px;
                                             padding:2px 8px; border-radius:10px; font-weight:600;">
                                    <?php echo htmlspecialchars($kh['HANGTHANHVIEN']); ?>
                                </span>
                            </td>
                            <td style="font-weight:700;"><?php echo number_format($kh['DIEMTICHLUY']); ?></td>
                            <td>
                                <?php $status = ($kh['TRANGTHAI'] ?? 'hoạt động'); ?>
                                <span style="background:<?php echo $status === 'khóa' ? '#ffe6e6' : '#e6f7e6'; ?>; 
                                             color:<?php echo $status === 'khóa' ? '#c0392b' : '#27ae60'; ?>; 
                                             font-size:11px; padding:2px 8px; border-radius:10px; font-weight:600;">
                                    <i class="fa <?php echo $status === 'khóa' ? 'fa-lock' : 'fa-check-circle'; ?>"></i>
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </td>
                            <td><?php echo $kh['NGAYTHAMGIA']; ?></td>
                            <td>
                                <div class="d-flex flex-wrap" style="gap:4px;">
                                    <!-- Edit -->
                                    <button type="button" class="btn btn-sm btn-edit-kh"
                                        style="background:var(--hippie-brown); color:#fff; font-size:11px; padding:3px 8px; border:none; border-radius:4px;"
                                        data-toggle="modal" data-target="#modalEditKH"
                                        data-makh="<?php echo htmlspecialchars($kh['MAKH']); ?>"
                                        data-hoten="<?php echo htmlspecialchars($kh['HOTEN']); ?>"
                                        data-email="<?php echo htmlspecialchars($kh['EMAIL'] ?? ''); ?>"
                                        data-dienthoai="<?php echo htmlspecialchars($kh['DIENTHOAI'] ?? ''); ?>"
                                        data-diachi="<?php echo htmlspecialchars($kh['DIACHI'] ?? ''); ?>"
                                        data-hang="<?php echo htmlspecialchars($kh['HANGTHANHVIEN'] ?? 'Thường'); ?>"
                                        data-diem="<?php echo (int)$kh['DIEMTICHLUY']; ?>"
                                        title="Sửa thông tin">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    
                                    <!-- Lock/Unlock -->
                                    <?php if ($status === 'hoạt động'): ?>
                                    <form method="post" action="customersAdmin.php" style="display:inline;">
                                        <input type="hidden" name="action" value="lock_customer">
                                        <input type="hidden" name="MAKH" value="<?php echo htmlspecialchars($kh['MAKH']); ?>">
                                        <button type="submit" class="btn btn-sm"
                                            style="background:#fff3cd; color:#856404; font-size:11px; padding:3px 8px; border:1px solid #ffeaa7; border-radius:4px;"
                                            title="Khóa tài khoản">
                                            <i class="fa fa-lock"></i>
                                        </button>
                                    </form>
                                    <?php else: ?>
                                    <form method="post" action="customersAdmin.php" style="display:inline;">
                                        <input type="hidden" name="action" value="unlock_customer">
                                        <input type="hidden" name="MAKH" value="<?php echo htmlspecialchars($kh['MAKH']); ?>">
                                        <button type="submit" class="btn btn-sm"
                                            style="background:#cfe2ff; color:#084298; font-size:11px; padding:3px 8px; border:1px solid #b6d4fe; border-radius:4px;"
                                            title="Mở khóa tài khoản">
                                            <i class="fa fa-unlock"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    
                                    <!-- Reset Password -->
                                    <form method="post" action="customersAdmin.php" style="display:inline;" onsubmit="return confirm('Reset mật khẩu cho <?php echo addslashes(htmlspecialchars($kh['HOTEN'])); ?>?');">
                                        <input type="hidden" name="action" value="reset_password">
                                        <input type="hidden" name="MAKH" value="<?php echo htmlspecialchars($kh['MAKH']); ?>">
                                        <button type="submit" class="btn btn-sm"
                                            style="background:#e7d5f0; color:#6f42c1; font-size:11px; padding:3px 8px; border:1px solid #d9c5e1; border-radius:4px;"
                                            title="Reset mật khẩu">
                                            <i class="fa fa-key"></i>
                                        </button>
                                    </form>
                                    
                                    <!-- View orders -->
                                    <a href="ordersAdmin.php?keyword=<?php echo urlencode($kh['HOTEN']); ?>"
                                       class="btn btn-sm"
                                       style="background:#e8f4f8; color:#1a7fa8; font-size:11px; padding:3px 8px; border:1px solid #b8dcec; border-radius:4px;"
                                       title="Xem đơn hàng">
                                        <i class="fa fa-file-text-o"></i>
                                    </a>
                                    
                                    <!-- Delete -->
                                    <form method="post" action="customersAdmin.php" style="display:inline;" onsubmit="return confirm('Xóa khách hàng <?php echo addslashes(htmlspecialchars($kh['HOTEN'])); ?>?');">
                                        <input type="hidden" name="action" value="delete_customer">
                                        <input type="hidden" name="MAKH" value="<?php echo htmlspecialchars($kh['MAKH']); ?>">
                                        <button type="submit" class="btn btn-sm"
                                            style="background:#fff0f0; color:#c0392b; font-size:11px; padding:3px 8px; border:1px solid #f5c6cb; border-radius:4px;"
                                            title="Xóa khách hàng">
                                            <i class="fa fa-trash-o"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endfor; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if (is_array($rs) && !empty($rs['page_links'])): ?>
    <div class="d-flex justify-content-center mt-3">
        <?php echo $rs['page_links']; ?>
    </div>
    <?php endif; ?>

</div>
</div>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Modal Edit Customer -->
<div class="modal fade" id="modalEditKH" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background:var(--hippie-brown); color:#fff;">
        <h5 class="modal-title"><i class="fa fa-pencil"></i> Sửa thông tin khách hàng</h5>
        <button type="button" class="close" data-dismiss="modal" style="color:#fff;"><span>&times;</span></button>
      </div>
      <form method="post" action="customersAdmin.php">
        <input type="hidden" name="action" value="edit_customer">
        <input type="hidden" name="MAKH" id="edit_makh">
        <div class="modal-body">
          <div class="form-group">
            <label style="font-size:13px; font-weight:600;">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" class="form-control form-control-sm" name="HOTEN" id="edit_hoten" required>
          </div>
          <div class="form-row">
            <div class="col">
              <div class="form-group">
                <label style="font-size:13px; font-weight:600;">Email</label>
                <input type="email" class="form-control form-control-sm" name="EMAIL" id="edit_email">
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label style="font-size:13px; font-weight:600;">Điện thoại</label>
                <input type="text" class="form-control form-control-sm" name="DIENTHOAI" id="edit_dt">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label style="font-size:13px; font-weight:600;">Địa chỉ</label>
            <input type="text" class="form-control form-control-sm" name="DIACHI" id="edit_dc">
          </div>
          <div class="form-row">
            <div class="col">
              <div class="form-group">
                <label style="font-size:13px; font-weight:600;">Hạng thành viên</label>
                <select class="form-control form-control-sm" name="HANGTHANHVIEN" id="edit_hang">
                  <option value="Thường">Thường</option>
                  <option value="Bạc">Bạc</option>
                  <option value="Vàng">Vàng</option>
                  <option value="Kim cương">Kim cương</option>
                </select>
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label style="font-size:13px; font-weight:600;">Điểm tích lũy</label>
                <input type="number" class="form-control form-control-sm" name="DIEMTICHLUY" id="edit_diem" min="0">
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Hủy</button>
          <button type="submit" class="btn btn-sm" style="background:var(--hippie-brown); color:#fff;">
            <i class="fa fa-save"></i> Lưu thay đổi
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$(document).on('click', '.btn-edit-kh', function () {
    $('#edit_makh').val($(this).data('makh'));
    $('#edit_hoten').val($(this).data('hoten'));
    $('#edit_email').val($(this).data('email'));
    $('#edit_dt').val($(this).data('dienthoai'));
    $('#edit_dc').val($(this).data('diachi'));
    $('#edit_hang').val($(this).data('hang'));
    $('#edit_diem').val($(this).data('diem'));
});
</script>
</body>
</html>

