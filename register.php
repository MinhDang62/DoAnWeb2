<?php
require_once "myFunction.php";

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

if (isset($_POST["btnDangKy"])) {
    $hoten     = htmlspecialchars(trim($_POST["hoten"] ?? ""));
    $username  = htmlspecialchars(trim($_POST["username"] ?? ""));
    $password  = trim($_POST["password"] ?? "");
    $password2 = trim($_POST["password2"] ?? "");
    $email     = htmlspecialchars(trim($_POST["email"] ?? ""));
    $dienthoai = htmlspecialchars(trim($_POST["dienthoai"] ?? ""));
    $diachi    = htmlspecialchars(trim($_POST["diachi"] ?? ""));

    if (empty($hoten) || empty($username) || empty($password) || empty($email)) {
        $error = "Vui lòng điền đầy đủ thông tin bắt buộc!";
    } elseif ($password !== $password2) {
        $error = "Mật khẩu xác nhận không khớp!";
    } elseif (strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } else {
        $conn  = connectDB();
        $check = runQuery("SELECT MAKH FROM KHACHHANG WHERE TENDANGNHAP = :user OR EMAIL = :email",
                    $conn, [':user' => $username, ':email' => $email]);
        if ($check->fetch()) {
            $error = "Tên đăng nhập hoặc email đã tồn tại!";
        } else {
            // Generate MAKH
            $lastKH = runQuery("SELECT MAKH FROM KHACHHANG ORDER BY MAKH DESC LIMIT 1", $conn)->fetch();
            $num    = $lastKH ? (intval(substr($lastKH['MAKH'], 2)) + 1) : 5;
            $makh   = "KH" . str_pad($num, 3, "0", STR_PAD_LEFT);
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            runQuery(
                "INSERT INTO KHACHHANG (MAKH, HOTEN, NGAYTHAMGIA, TENDANGNHAP, MATKHAU, EMAIL, DIENTHOAI, DIACHI, VAITRO, TRANGTHAI)
                 VALUES (:makh, :hoten, CURDATE(), :user, :pass, :email, :dt, :dc, 'user', 'hoạt động')",
                $conn,
                [':makh' => $makh, ':hoten' => $hoten, ':user' => $username,
                 ':pass' => $hashedPassword, ':email' => $email, ':dt' => $dienthoai, ':dc' => $diachi]
            );
            // Auto-login after successful registration
            $_SESSION["makh"]     = $makh;
            $_SESSION["username"] = $username;
            $_SESSION["hoten"]    = $hoten;
            $_SESSION["vaitro"]   = 'user';
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Đăng ký - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-5" style="background:#f7f5f3; min-height:70vh;">
    <div class="container">
        <div class="auth-card" style="max-width:700px;">
            <div class="row no-gutters">
                <div class="col-12">
                    <div class="auth-left">
                        <div class="mb-4 text-center">
                            <div style="font-size:28px; font-weight:900; color:var(--hippie-brown);">
                                🦛 Tạo tài khoản Hippie
                            </div>
                            <p style="color:#888; font-size:13px;">Đăng ký để nhận ưu đãi thành viên độc quyền</p>
                        </div>

                        <?php if (isset($error)): ?>
                        <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if (isset($success)): ?>
                        <div class="alert-success-hippie"><i class="fa fa-check-circle"></i> <?php echo $success; ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">
                                            Họ và tên <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control form-control-sm" type="text" name="hoten"
                                               placeholder="Nguyễn Văn A"
                                               value="<?php echo isset($_POST['hoten']) ? htmlspecialchars($_POST['hoten']) : ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">
                                            Tên đăng nhập <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control form-control-sm" type="text" name="username"
                                               placeholder="VD: nguyen.van.a"
                                               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control form-control-sm" type="email" name="email"
                                               placeholder="email@gmail.com"
                                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">Số điện thoại</label>
                                        <input class="form-control form-control-sm" type="tel" name="dienthoai"
                                               placeholder="09xxxxxxxx"
                                               value="<?php echo isset($_POST['dienthoai']) ? htmlspecialchars($_POST['dienthoai']) : ''; ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">
                                            Mật khẩu <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control form-control-sm" type="password" name="password"
                                               placeholder="Tối thiểu 6 ký tự" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">
                                            Xác nhận mật khẩu <span class="text-danger">*</span>
                                        </label>
                                        <input class="form-control form-control-sm" type="password" name="password2"
                                               placeholder="Nhập lại mật khẩu" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label style="font-size:13px; font-weight:600;">Địa chỉ</label>
                                        <input class="form-control form-control-sm" type="text" name="diachi"
                                               placeholder="Địa chỉ nhận hàng mặc định"
                                               value="<?php echo isset($_POST['diachi']) ? htmlspecialchars($_POST['diachi']) : ''; ?>">
                                    </div>
                                </div>
                            </div>
                            <button class="btn-hippie" name="btnDangKy" style="width:100%; font-size:15px; padding:12px;">
                                <i class="fa fa-user-plus"></i> Đăng ký tài khoản
                            </button>
                        </form>

                        <div class="text-center mt-3" style="font-size:13px; color:#888;">
                            Đã có tài khoản?
                            <a href="login.php" style="color:var(--hippie-orange); font-weight:700;">Đăng nhập ngay</a>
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

