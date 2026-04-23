<?php
require_once "myFunction.php";

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

if (isset($_POST["btnDangNhap"])) {
    $username = htmlspecialchars(trim($_POST["username"] ?? ""));
    $password = trim($_POST["password"] ?? "");

    if (!empty($username) && !empty($password)) {
        $conn = connectDB();
        $stmt = runQuery(
            "SELECT MAKH, TENDANGNHAP, HOTEN, VAITRO, MATKHAU, TRANGTHAI FROM KHACHHANG WHERE TENDANGNHAP = :user",
            $conn,
            [':user' => $username]
        );
        $result = $stmt->fetch();
        
        if ($result && password_verify($password, $result["MATKHAU"])) {
            // Check if account is locked
            if (($result["TRANGTHAI"] ?? 'hoạt động') === 'khóa') {
                $error = "Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên!";
            } else {
                $_SESSION["makh"]     = $result["MAKH"];
                $_SESSION["username"] = $result["TENDANGNHAP"];
                $_SESSION["hoten"]    = $result["HOTEN"];
                $_SESSION["vaitro"]   = $result["VAITRO"];
                header("Location: index.php");
                exit();
            }
        } else {
            $error = "Tên đăng nhập hoặc mật khẩu không đúng!";
        }
    } else {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Đăng nhập - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-5" style="background:#f7f5f3; min-height:70vh;">
    <div class="container">
        <div class="auth-card">
            <div class="row no-gutters">
                <div class="col-md-7">
                    <div class="auth-left">
                        <div class="mb-4 text-center">
                            <div style="font-size:32px; font-weight:900; color:var(--hippie-brown); letter-spacing:-1px;">
                                🦛 Hippie
                            </div>
                            <p style="color:#888; font-size:13px;">Đăng nhập để mua sắm và theo dõi đơn hàng</p>
                        </div>

                        <?php if (isset($error)): ?>
                        <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                            <div class="form-group">
                                <label style="font-size:13px; font-weight:600;">
                                    <i class="fa fa-user" style="color:var(--hippie-orange);"></i> Tên đăng nhập
                                </label>
                                <input class="form-control" type="text" name="username"
                                       placeholder="Nhập tên đăng nhập"
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label style="font-size:13px; font-weight:600;">
                                    <i class="fa fa-lock" style="color:var(--hippie-orange);"></i> Mật khẩu
                                </label>
                                <input class="form-control" type="password" name="password"
                                       placeholder="Nhập mật khẩu">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="custom-control custom-checkbox">
                                    <input class="custom-control-input" type="checkbox" id="rememberMe">
                                    <label class="custom-control-label" for="rememberMe" style="font-size:13px;">Ghi nhớ</label>
                                </div>
                                <a href="#" style="font-size:13px; color:var(--hippie-orange);">Quên mật khẩu?</a>
                            </div>
                            <button class="btn-hippie" name="btnDangNhap" style="width:100%; font-size:15px; padding:12px;">
                                <i class="fa fa-sign-in"></i> Đăng nhập
                            </button>
                        </form>

                        <div class="text-center mt-3" style="font-size:13px; color:#888;">
                            Chưa có tài khoản?
                            <a href="register.php" style="color:var(--hippie-orange); font-weight:700;">Đăng ký ngay</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 d-none d-md-block">
                    <div class="auth-right">
                        <div style="font-size:52px; margin-bottom:16px;">
                            <i class="fa fa-shield"></i>
                        </div>
                        <h2>Chào mừng!</h2>
                        <p>Tạo tài khoản để hưởng ưu đãi độc quyền, tích điểm đổi quà và theo dõi đơn hàng dễ dàng.</p>
                        <a href="register.php" class="btn-auth-register">Đăng ký ngay!</a>
                        <div class="mt-4" style="font-size:12px; opacity:0.75;">
                            <div><i class="fa fa-check"></i> Ưu đãi thành viên độc quyền</div>
                            <div class="mt-1"><i class="fa fa-check"></i> Tích điểm đổi quà hấp dẫn</div>
                            <div class="mt-1"><i class="fa fa-check"></i> Đổi size miễn phí khi mua sale</div>
                            <div class="mt-1"><i class="fa fa-check"></i> Bảo hành 365 ngày</div>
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

