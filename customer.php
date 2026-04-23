<?php
require_once "myFunction.php";
requireLogin();

$conn = connectDB();
$user = $_SESSION["username"];
$stmtKH = runQuery("SELECT * FROM KHACHHANG WHERE TENDANGNHAP = :user", $conn, [':user' => $user]);
$kh = $stmtKH->fetch();

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $hoten     = htmlspecialchars(trim($_POST['hoten'] ?? ''));
    $email     = htmlspecialchars(trim($_POST['email'] ?? ''));
    $dienthoai = htmlspecialchars(trim($_POST['dienthoai'] ?? ''));
    $diachi    = htmlspecialchars(trim($_POST['diachi'] ?? ''));
    $matkhau   = trim($_POST['matkhau'] ?? '');

    if (empty($hoten)) {
        $errorMsg = "Họ và tên không được để trống!";
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Địa chỉ email không hợp lệ!";
    } elseif (!empty($dienthoai) && !preg_match('/^0\d{9}$/', $dienthoai)) {
        $errorMsg = "Số điện thoại phải bắt đầu bằng số 0 và đủ 10 chữ số!";
    } else {
        if (!empty($matkhau) && strlen($matkhau) >= 6) {
            runQuery(
                "UPDATE KHACHHANG SET HOTEN=:ht, EMAIL=:em, DIENTHOAI=:dt, DIACHI=:dc, MATKHAU=:mk WHERE MAKH=:makh",
                $conn,
                [':ht'=>$hoten,':em'=>$email,':dt'=>$dienthoai,':dc'=>$diachi,':mk'=>$matkhau,':makh'=>$kh['MAKH']]
            );
        } else {
            runQuery(
                "UPDATE KHACHHANG SET HOTEN=:ht, EMAIL=:em, DIENTHOAI=:dt, DIACHI=:dc WHERE MAKH=:makh",
                $conn,
                [':ht'=>$hoten,':em'=>$email,':dt'=>$dienthoai,':dc'=>$diachi,':makh'=>$kh['MAKH']]
            );
        }
        $_SESSION['hoten'] = $hoten;
        $successMsg = "Cập nhật thông tin thành công!";
        $stmtKH = runQuery("SELECT * FROM KHACHHANG WHERE TENDANGNHAP = :user", $conn, [':user' => $user]);
        $kh = $stmtKH->fetch();
    }
}

// Cancel order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel_order') {
    $mahd = htmlspecialchars(trim($_POST['mahd'] ?? ''));
    if (!empty($mahd)) {
        $orderCheck = runQuery(
            "SELECT TRANGTHAI FROM HOADON WHERE MAHD=:mahd AND MAKH=:makh",
            $conn, [':mahd'=>$mahd, ':makh'=>$kh['MAKH']]
        )->fetch();
        if ($orderCheck && $orderCheck['TRANGTHAI'] === 'Chờ xử lý') {
            runQuery("UPDATE HOADON SET TRANGTHAI='Đã hủy' WHERE MAHD=:mahd AND MAKH=:makh",
                     $conn, [':mahd'=>$mahd, ':makh'=>$kh['MAKH']]);
            $successMsg = "Đã hủy đơn hàng #" . htmlspecialchars($mahd) . "!";
        } else {
            $errorMsg = "Không thể hủy đơn hàng này!";
        }
    }
}

// Load orders
$stmtHD = runQuery(
    "SELECT hd.*, COUNT(ct.MAPB) as SOLUONGSANPHAM
     FROM HOADON hd
     LEFT JOIN CHITIETHOADON ct ON hd.MAHD = ct.MAHD
     WHERE hd.MAKH = :makh
     GROUP BY hd.MAHD
     ORDER BY hd.NGAYMUA DESC",
    $conn, [':makh' => $kh['MAKH']]
);
$orders = $stmtHD->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tài khoản của tôi - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-4" style="background:#f7f5f3;">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item active">Tài khoản của tôi</li>
            </ol>
        </nav>

        <?php if (isset($successMsg)): ?>
        <div class="alert-success-hippie"><i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
        <?php endif; ?>
        <?php if (isset($errorMsg)): ?>
        <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMsg); ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 mb-4">
                <div class="admin-card">
                    <div class="card-body text-center p-4">
                        <div style="width:72px; height:72px; background:var(--hippie-brown); border-radius:50%;
                                    display:flex; align-items:center; justify-content:center; margin:0 auto 14px;">
                            <i class="fa fa-user" style="font-size:32px; color:#fff;"></i>
                        </div>
                        <h6 style="font-weight:800; color:var(--hippie-brown);">
                            <?php echo htmlspecialchars($kh['HOTEN'] ?? ''); ?>
                        </h6>
                        <div style="font-size:12px; color:#888;"><?php echo htmlspecialchars($kh['HANGTHANHVIEN'] ?? 'Thường'); ?></div>
                        <div style="font-size:12px; color:#888; margin-top:4px;">
                            <i class="fa fa-star" style="color:#f5c842;"></i>
                            <?php echo number_format($kh['DIEMTICHLUY'] ?? 0); ?> điểm
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <a href="#tabInfo" data-toggle="tab" class="d-block px-4 py-3 border-top"
                           style="font-size:13px; color:var(--hippie-brown);">
                            <i class="fa fa-user-circle"></i> Thông tin cá nhân
                        </a>
                        <a href="#tabOrders" data-toggle="tab" class="d-block px-4 py-3 border-top"
                           style="font-size:13px; color:var(--hippie-brown);">
                            <i class="fa fa-file-text-o"></i> Đơn hàng của tôi
                        </a>
                        <a href="logout.php" class="d-block px-4 py-3 border-top"
                           style="font-size:13px; color:#e74c3c;">
                            <i class="fa fa-sign-out"></i> Đăng xuất
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-9">
                <ul class="nav nav-tabs mb-3" id="accountTabs">
                    <li class="nav-item">
                        <a class="nav-link active" id="infoTab" data-toggle="tab" href="#tabInfo">
                            <i class="fa fa-user"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="ordersTab" data-toggle="tab" href="#tabOrders">
                            <i class="fa fa-shopping-bag"></i> Đơn hàng
                            <?php if (!empty($orders)): ?>
                            <span class="badge badge-secondary ml-1"><?php echo count($orders); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Info Tab -->
                    <div class="tab-pane fade show active" id="tabInfo">
                        <div class="admin-card">
                            <div class="card-header"><i class="fa fa-edit"></i> Cập nhật thông tin</div>
                            <div class="card-body">
                                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                    <input type="hidden" name="action" value="update">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label style="font-size:13px; font-weight:600;">Họ và tên</label>
                                                <input class="form-control form-control-sm" type="text" name="hoten"
                                                       value="<?php echo htmlspecialchars($kh['HOTEN'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label style="font-size:13px; font-weight:600;">Tên đăng nhập</label>
                                                <input class="form-control form-control-sm" type="text" 
                                                       value="<?php echo isset($kh) && !empty($kh['TENDANGNHAP']) ? htmlspecialchars($kh['TENDANGNHAP']) : 'N/A'; ?>" 
                                                       readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label style="font-size:13px; font-weight:600;">Email</label>
                                                <input class="form-control form-control-sm" type="email" name="email"
                                                       value="<?php echo htmlspecialchars($kh['EMAIL'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label style="font-size:13px; font-weight:600;">Số điện thoại</label>
                                                <input class="form-control form-control-sm" type="tel" name="dienthoai"
                                                       value="<?php echo htmlspecialchars($kh['DIENTHOAI'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label style="font-size:13px; font-weight:600;">Địa chỉ</label>
                                                <input class="form-control form-control-sm" type="text" name="diachi"
                                                       value="<?php echo htmlspecialchars($kh['DIACHI'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label style="font-size:13px; font-weight:600;">
                                                    Mật khẩu mới
                                                    <small class="text-muted">(để trống nếu không đổi)</small>
                                                </label>
                                                <input class="form-control form-control-sm" type="password" name="matkhau"
                                                       placeholder="Ít nhất 6 ký tự">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn-hippie">
                                        <i class="fa fa-save"></i> Lưu thay đổi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="tabOrders">
                        <div class="admin-card">
                            <div class="card-header"><i class="fa fa-list"></i> Lịch sử đơn hàng</div>
                            <div class="card-body p-0">
                                <?php if (empty($orders)): ?>
                                <div class="text-center py-4 text-muted">
                                    <i class="fa fa-shopping-bag" style="font-size:36px; color:#ddd;"></i>
                                    <p class="mt-2">Bạn chưa có đơn hàng nào.</p>
                                    <a href="products.php" class="btn-hippie d-inline-block">Mua sắm ngay</a>
                                </div>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mã đơn</th>
                                                <th>Ngày mua</th>
                                                <th>SP</th>
                                                <th>Tổng tiền</th>
                                                <th>Trạng thái</th>
                                                <th>Phiếu thu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($orders as $hd): ?>
                                            <tr>
                                                <td style="font-weight:700; color:var(--hippie-brown);">
                                                    <?php echo htmlspecialchars($hd['MAHD']); ?>
                                                </td>
                                                <td><?php echo $hd['NGAYMUA']; ?></td>
                                                <td><?php echo $hd['SOLUONGSANPHAM']; ?> SP</td>
                                                <td style="font-weight:700;">
                                                    <?php echo formatPrice($hd['TONGTIEN']); ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $badgeClass = [
                                                        'Chờ xử lý'  => 'badge-cho-xu-ly',
                                                        'Đang giao'  => 'badge-dang-giao',
                                                        'Đã giao'    => 'badge-da-giao',
                                                        'Đã hủy'     => 'badge-huy',
                                                    ][$hd['TRANGTHAI']] ?? 'badge-cho-xu-ly';
                                                    ?>
                                                    <span class="badge-status <?php echo $badgeClass; ?>">
                                                        <?php echo htmlspecialchars($hd['TRANGTHAI']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="order-detail.php?mahd=<?php echo urlencode($hd['MAHD']); ?>"
                                                       class="btn btn-sm"
                                                       style="background:#3a1f0d; color:#fff;
                                                              font-size:12px; font-weight:600;
                                                              border:2px solid #3a1f0d;
                                                              border-radius:6px; padding:5px 12px;
                                                              white-space:nowrap;"
                                                       title="Xem phiếu thu">
                                                        <i class="fa fa-file-text-o"></i> Phiếu thu
                                                    </a>
                                                    <?php if ($hd['TRANGTHAI'] === 'Chờ xử lý'): ?>
                                                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;"
                                                          onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này không?');">
                                                        <input type="hidden" name="action" value="cancel_order">
                                                        <input type="hidden" name="mahd" value="<?php echo htmlspecialchars($hd['MAHD']); ?>">
                                                        <button type="submit" class="btn btn-sm"
                                                            style="background:#fff; color:#c0392b; font-size:12px; font-weight:600;
                                                                   border:2px solid #c0392b; border-radius:6px; padding:5px 12px; white-space:nowrap;">
                                                            <i class="fa fa-times"></i> Hủy đơn
                                                        </button>
                                                    </form>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include "layout/footer.php"; ?>
</body>
</html>

