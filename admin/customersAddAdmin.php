<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';

// Xử lý thêm khách hàng mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_customer') {
    $hoten      = trim($_POST['HOTEN'] ?? '');
    $tendangnhap= trim($_POST['TENDANGNHAP'] ?? '');
    $matkhau    = trim($_POST['MATKHAU'] ?? '');
    $email      = trim($_POST['EMAIL'] ?? '');
    $dienthoai  = trim($_POST['DIENTHOAI'] ?? '');
    $diachi     = trim($_POST['DIACHI'] ?? '');
    $hang       = trim($_POST['HANGTHANHVIEN'] ?? 'Thường');
    $diem       = (int)($_POST['DIEMTICHLUY'] ?? 0);

    // Validation
    $errors = [];

    if (empty($hoten)) {
        $errors[] = 'Họ tên không được để trống';
    }

    if (empty($tendangnhap)) {
        $errors[] = 'Tên đăng nhập không được để trống';
    } elseif (strlen($tendangnhap) < 3) {
        $errors[] = 'Tên đăng nhập phải có ít nhất 3 ký tự';
    } else {
        // Kiểm tra tên đăng nhập đã tồn tại chưa
        $check = runQuery("SELECT COUNT(*) as c FROM KHACHHANG WHERE TENDANGNHAP=:un", $conn, [':un'=>$tendangnhap])->fetch()['c'];
        if ($check > 0) {
            $errors[] = 'Tên đăng nhập này đã tồn tại!';
        }
    }

    if (empty($matkhau)) {
        $errors[] = 'Mật khẩu không được để trống';
    } elseif (strlen($matkhau) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ';
    }

    if (!empty($dienthoai) && !preg_match('/^[0-9\-\+\s]+$/', $dienthoai)) {
        $errors[] = 'Số điện thoại không hợp lệ';
    }

    if ($diem < 0) {
        $errors[] = 'Điểm tích lũy không được âm';
    }

    $allowedHang = ['Thường', 'Bạc', 'Vàng', 'Kim cương'];
    if (!in_array($hang, $allowedHang)) {
        $errors[] = 'Hạng thành viên không hợp lệ';
    }

    // Nếu không có lỗi, thêm vào database
    if (empty($errors)) {
        try {
            $makh = 'KH' . date('YmdHis');
            $matkhauHash = password_hash($matkhau, PASSWORD_BCRYPT);

            runQuery(
                "INSERT INTO KHACHHANG (MAKH, HOTEN, TENDANGNHAP, MATKHAU, EMAIL, DIENTHOAI, DIACHI, HANGTHANHVIEN, DIEMTICHLUY, NGAYTHAMGIA, VAITRO) 
                 VALUES (:makh, :hoten, :un, :pass, :email, :dt, :dc, :hang, :diem, :ngay, 'user')",
                $conn,
                [
                    ':makh'   => $makh,
                    ':hoten'  => $hoten,
                    ':un'     => $tendangnhap,
                    ':pass'   => $matkhauHash,
                    ':email'  => $email,
                    ':dt'     => $dienthoai,
                    ':dc'     => $diachi,
                    ':hang'   => $hang,
                    ':diem'   => $diem,
                    ':ngay'   => date('Y-m-d')
                ]
            );

            $msg = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> <strong>Thành công!</strong> Khách hàng ' . htmlspecialchars($makh) . ' (' . htmlspecialchars($hoten) . ') đã được thêm.</div>';
            
            // Clear form
            $hoten = $tendangnhap = $matkhau = $email = $dienthoai = $diachi = '';
            $hang = 'Thường';
            $diem = 0;
        } catch (Exception $e) {
            $msg = '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Lỗi: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    } else {
        $msg = '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <strong>Có lỗi:</strong><ul>';
        foreach ($errors as $error) {
            $msg .= '<li>' . htmlspecialchars($error) . '</li>';
        }
        $msg .= '</ul></div>';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm khách hàng mới</title>
    <link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root {
            --hippie-brown: #5a4a42;
            --hippie-orange: #d4a574;
            --hippie-light: #f5f1ed;
        }
        body {
            background-color: #f8f7f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .admin-content {
            flex: 1;
            padding: 24px;
            background: #f7f5f3;
        }
        .admin-card {
            background: white;
            border: 1px solid #e0d7ce;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(90,74,66,0.08);
        }
        .card-header {
            background: linear-gradient(135deg, #5a4a42 0%, #6b5a52 100%);
            color: white;
            padding: 14px 20px;
            font-weight: 600;
            border-bottom: 3px solid #d4a574;
        }
        .card-body {
            padding: 20px;
        }
        .form-group label {
            color: #5a4a42;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .form-control {
            border-color: #d0c4ba;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #d4a574;
            box-shadow: 0 0 0 0.2rem rgba(212,165,116,0.25);
        }
        .btn-hippie {
            background-color: #d4a574;
            border-color: #d4a574;
            color: white;
            font-weight: 600;
        }
        .btn-hippie:hover {
            background-color: #c49458;
            border-color: #c49458;
            color: white;
        }
        .text-required {
            color: #dc3545;
            font-weight: 700;
        }
        .info-box {
            background: #f0e2d3;
            border-left: 4px solid #d4a574;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #5a4a42;
        }
        .password-info {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            border-radius: 4px;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php include "sidebar.php"; ?>
    <div class="admin-content">
        <div style="margin-bottom: 20px;">
            <a href="customersAdmin.php" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Quay lại danh sách
            </a>
            <h2 style="display: inline-block; margin-left: 10px; color: var(--hippie-brown);">
                <i class="fa fa-user-plus"></i> Thêm khách hàng mới
            </h2>
        </div>

        <?php if (!empty($msg)) echo $msg; ?>

        <div class="info-box">
            <i class="fa fa-info-circle"></i> 
            <strong>Lưu ý:</strong> Điền đầy đủ các trường bắt buộc (<span class="text-required">*</span>) để thêm khách hàng
        </div>

        <form method="post" action="customersAddAdmin.php" id="formAddCustomer">
            <input type="hidden" name="action" value="add_customer">

            <!-- Thông tin cơ bản -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <i class="fa fa-user-circle"></i> Thông tin cơ bản
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Họ tên <span class="text-required">*</span></label>
                                <input type="text" name="HOTEN" class="form-control" 
                                       placeholder="Ví dụ: Nguyễn Văn A" required
                                       value="<?php echo htmlspecialchars($hoten ?? ''); ?>">
                                <small class="text-muted d-block mt-1">Nhập họ tên đầy đủ của khách hàng</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên đăng nhập <span class="text-required">*</span></label>
                                <input type="text" name="TENDANGNHAP" class="form-control" 
                                       placeholder="Ví dụ: nguyenvana123" required
                                       value="<?php echo htmlspecialchars($tendangnhap ?? ''); ?>">
                                <small class="text-muted d-block mt-1">Tối thiểu 3 ký tự, không có khoảng trắng</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Mật khẩu <span class="text-required">*</span></label>
                                <input type="password" name="MATKHAU" class="form-control" 
                                       placeholder="Nhập mật khẩu" required id="matkhauInput">
                                <div class="password-info">
                                    <i class="fa fa-shield"></i> Mật khẩu phải có ít nhất 6 ký tự. 
                                    <a href="#" onclick="togglePasswordView(); return false;" style="color: var(--hippie-orange);">Xem mật khẩu</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Điện thoại</label>
                                <input type="tel" name="DIENTHOAI" class="form-control" 
                                       placeholder="Ví dụ: 0901234567"
                                       value="<?php echo htmlspecialchars($dienthoai ?? ''); ?>">
                                <small class="text-muted d-block mt-1">Định dạng: 10 chữ số hoặc +84...</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="EMAIL" class="form-control" 
                                       placeholder="Ví dụ: khachang@example.com"
                                       value="<?php echo htmlspecialchars($email ?? ''); ?>">
                                <small class="text-muted d-block mt-1">Email hợp lệ để liên hệ</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Địa chỉ</label>
                                <input type="text" name="DIACHI" class="form-control" 
                                       placeholder="Ví dụ: 123 Nguyễn Huệ, Quận 1, TP.HCM"
                                       value="<?php echo htmlspecialchars($diachi ?? ''); ?>">
                                <small class="text-muted d-block mt-1">Địa chỉ giao hàng mặc định</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hạng thành viên & Điểm -->
            <div class="admin-card mb-4">
                <div class="card-header">
                    <i class="fa fa-star"></i> Hạng thành viên & Điểm tích lũy
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hạng thành viên <span class="text-required">*</span></label>
                                <select name="HANGTHANHVIEN" class="form-control" required>
                                    <option value="Thường" <?php echo ($hang ?? 'Thường') === 'Thường' ? 'selected' : ''; ?>>Thường</option>
                                    <option value="Bạc" <?php echo ($hang ?? 'Thường') === 'Bạc' ? 'selected' : ''; ?>>Bạc</option>
                                    <option value="Vàng" <?php echo ($hang ?? 'Thường') === 'Vàng' ? 'selected' : ''; ?>>Vàng</option>
                                    <option value="Kim cương" <?php echo ($hang ?? 'Thường') === 'Kim cương' ? 'selected' : ''; ?>>Kim cương</option>
                                </select>
                                <small class="text-muted d-block mt-1">
                                    <i class="fa fa-info-circle"></i>
                                    Thường (mặc định) → Bạc (từ 1M) → Vàng (từ 2M) → Kim cương (từ 5M)
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Điểm tích lũy</label>
                                <input type="number" name="DIEMTICHLUY" class="form-control" 
                                       placeholder="0" min="0" step="1"
                                       value="<?php echo htmlspecialchars($diem ?? 0); ?>">
                                <small class="text-muted d-block mt-1">Điểm thưởng ban đầu cho khách hàng (mặc định: 0)</small>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info" style="margin-top: 15px; margin-bottom: 0;">
                        <strong>💡 Quy tắc hạng thành viên:</strong>
                        <ul class="mb-0" style="margin-top: 8px; font-size: 13px;">
                            <li><strong>Thường:</strong> Tích lũy dưới 1.000.000 đ</li>
                            <li><strong>Bạc:</strong> Tích lũy từ 1.000.000 - 1.999.999 đ</li>
                            <li><strong>Vàng:</strong> Tích lũy từ 2.000.000 - 4.999.999 đ</li>
                            <li><strong>Kim cương:</strong> Tích lũy từ 5.000.000 đ trở lên</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Nút hành động -->
            <div class="row g-2 mb-4">
                <div class="col-md-6">
                    <button type="submit" class="btn btn-lg btn-hippie w-100">
                        <i class="fa fa-save"></i> <strong>Thêm khách hàng</strong>
                    </button>
                </div>
                <div class="col-md-6">
                    <a href="customersAdmin.php" class="btn btn-lg btn-outline-secondary w-100">
                        <i class="fa fa-times"></i> Hủy
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password visibility
function togglePasswordView() {
    var input = document.getElementById('matkhauInput');
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

// Validate form trước submit
document.getElementById('formAddCustomer').addEventListener('submit', function(e) {
    var hoten = document.querySelector('input[name="HOTEN"]').value.trim();
    var tendangnhap = document.querySelector('input[name="TENDANGNHAP"]').value.trim();
    var matkhau = document.querySelector('input[name="MATKHAU"]').value.trim();

    if (!hoten) {
        alert('❌ Vui lòng nhập họ tên!');
        e.preventDefault();
        return false;
    }

    if (tendangnhap.length < 3) {
        alert('❌ Tên đăng nhập phải có ít nhất 3 ký tự!');
        e.preventDefault();
        return false;
    }

    if (matkhau.length < 6) {
        alert('❌ Mật khẩu phải có ít nhất 6 ký tự!');
        e.preventDefault();
        return false;
    }

    return true;
});
</script>
</body>
</html>
