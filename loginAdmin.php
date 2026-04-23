<?php
session_start();
require_once __DIR__ . "/myFunction.php";

// Nếu đã đăng nhập admin => redirect to dashboard
if (isset($_SESSION['username']) && isset($_SESSION['vaitro']) && $_SESSION['vaitro'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit();
}

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = connectDB();
    
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        $error = 'Vui lòng nhập tên đăng nhập và mật khẩu!';
    } else {
        // Tìm trong bảng NGUOIDUNG
        $admin = runQuery(
            "SELECT MAND, TENDANGNHAP, TEN, MATKHAU, QUYENVAITRO FROM NGUOIDUNG WHERE TENDANGNHAP=:user",
            $conn, [':user' => $username]
        )->fetch();
        
        if ($admin && $admin['QUYENVAITRO'] === 'Admin' && password_verify($password, $admin['MATKHAU'])) {
            // Đăng nhập thành công
            $_SESSION['username'] = $admin['TENDANGNHAP'];
            $_SESSION['mand'] = $admin['MAND'];
            $_SESSION['hoten'] = $admin['TEN'];
            $_SESSION['vaitro'] = 'admin';
            
            // Set cookie 7 ngày nếu "Nhớ tôi"
            if (isset($_POST['remember'])) {
                setcookie('admin_username', $username, time() + (7 * 24 * 60 * 60), '/');
            }
            
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
        }
    }
}

// Lấy username từ cookie nếu có
$saved_username = $_COOKIE['admin_username'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Đăng nhập Quản trị - Hippie Shop</title>
<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
<style>
    :root {
        --hippie-brown: #8b5a2b;
        --hippie-orange: #ff9500;
        --hippie-green: #28a745;
    }
    
    body {
        background: linear-gradient(135deg, var(--hippie-brown) 0%, #5a3a1a 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .login-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        padding: 40px;
        max-width: 400px;
        width: 100%;
    }
    
    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .login-header i {
        font-size: 40px;
        color: var(--hippie-brown);
        margin-bottom: 10px;
    }
    
    .login-header h2 {
        font-weight: 800;
        color: var(--hippie-brown);
        font-size: 24px;
        margin-bottom: 5px;
    }
    
    .login-header p {
        color: #666;
        font-size: 13px;
        margin: 0;
    }
    
    .form-group {
        margin-bottom: 18px;
    }
    
    .form-control {
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: var(--hippie-brown);
        box-shadow: 0 0 0 3px rgba(139, 90, 43, 0.1);
        background-color: #fafaf5;
    }
    
    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
    }
    
    .btn-login {
        background: var(--hippie-brown);
        color: white;
        border: none;
        border-radius: 6px;
        padding: 11px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        width: 100%;
    }
    
    .btn-login:hover {
        background: #6b4423;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(139, 90, 43, 0.3);
        color: white;
    }
    
    .form-check {
        margin-bottom: 20px;
    }
    
    .form-check-input {
        border-color: #ddd;
        margin-top: 4px;
    }
    
    .form-check-input:checked {
        background-color: var(--hippie-brown);
        border-color: var(--hippie-brown);
    }
    
    .form-check-label {
        font-size: 13px;
        color: #666;
    }
    
    .alert {
        border: none;
        border-left: 4px solid;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13px;
    }
    
    .alert-error {
        background: #fff5f5;
        border-color: #dc3545;
        color: #c71c1c;
    }
    
    .login-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
        color: #999;
    }
    
    .login-footer a {
        color: var(--hippie-brown);
        text-decoration: none;
        font-weight: 600;
    }
    
    .login-footer a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <i class="fa fa-lock"></i>
        <h2>Admin Hippie</h2>
        <p>Ghi nhận vào hệ thống quản trị</p>
    </div>
    
    <?php if (!empty($error)): ?>
    <div class="alert alert-error">
        <i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="form-group">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" 
                   value="<?php echo htmlspecialchars($saved_username); ?>"
                   placeholder="admin, nhanvien1, ..." required autofocus>
        </div>
        
        <div class="form-group">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" 
                   placeholder="Nhập mật khẩu" required>
        </div>
        
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" 
                   <?php echo !empty($saved_username) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="remember">
                Nhớ tôi trên máy này
            </label>
        </div>
        
        <button type="submit" class="btn-login">
            <i class="fa fa-sign-in"></i> Đăng nhập
        </button>
    </form>
    
    <div class="login-footer">
        Test: admin / admin<br>
        <a href="index.php"><i class="fa fa-arrow-left"></i> Quay lại cửa hàng</a>
    </div>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
