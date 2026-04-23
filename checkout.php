<?php
require_once "myFunction.php";
requireLogin();

$conn     = connectDB();
$user     = $_SESSION["username"];
$stmtKH   = runQuery("SELECT * FROM KHACHHANG WHERE TENDANGNHAP = :user", $conn, [':user' => $user]);
$kh       = $stmtKH->fetch();
$cartItems = getCartItems();
$total     = getCartTotal();

if (empty($cartItems)) {
    header("Location: cart.php");
    exit();
}

$success = false;
$mahd    = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $diachi        = htmlspecialchars(trim($_POST['diachi'] ?? ""));
    $dienthoai     = htmlspecialchars(trim($_POST['dienthoai'] ?? ""));
    $ghichu        = htmlspecialchars(trim($_POST['ghichu'] ?? ""));
    $tennguoinhan  = htmlspecialchars(trim($_POST['tennguoinhan'] ?? ""));
    $pttt          = htmlspecialchars(trim($_POST['pttt'] ?? "cod"));
    $tennganhang   = htmlspecialchars(trim($_POST['tennganhang'] ?? ""));
    $sotaikhoan    = htmlspecialchars(trim($_POST['sotaikhoan'] ?? ""));

    if (empty($tennguoinhan)) {
        $error = "Vui lòng điền tên người nhận!";
    } elseif (empty($diachi)) {
        $error = "Vui lòng điền địa chỉ giao hàng!";
    } elseif (empty($dienthoai)) {
        $error = "Vui lòng điền số điện thoại giao hàng!";
    } elseif (!preg_match('/^0\d{9}$/', $dienthoai)) {
        $error = "Số điện thoại phải bắt đầu bằng số 0 và đủ 10 chữ số!";
    } elseif ($pttt === 'bank' && empty($sotaikhoan)) {
        $error = "Vui lòng nhập số tài khoản ngân hàng!";
    } else {
        $mahd     = "HD" . date("YmdHis") . rand(100, 999);
        $ship     = $total >= 500000 ? 0 : 30000;
        
        // VIP discount logic
        $vipDiscount = 0;
        $vipLevel = $kh['LOAIKHACH'] ?? 'regular'; // regular, bronze, silver, gold, platinum
        $vipDiscountMap = ['bronze' => 0.05, 'silver' => 0.12, 'gold' => 0.20, 'platinum' => 0.25];
        
        if (isset($vipDiscountMap[$vipLevel])) {
            $vipDiscount = round($total * $vipDiscountMap[$vipLevel]);
            $total = $total - $vipDiscount;
        }
        
        $tongtien = $total + $ship;
        $ghichuFull = "Phương thức: $pttt. ";
        if ($pttt === 'bank') {
            $ghichuFull .= "Ngân hàng: $tennganhang, TK: $sotaikhoan";
        }
        if ($vipDiscount > 0) {
            $ghichuFull .= " | VIP Discount: -" . formatPrice($vipDiscount);
        }
        $ghichuFull .= ($ghichu ? " | " . $ghichu : "");

        runQuery(
            "INSERT INTO HOADON (MAHD, MAKH, NGAYMUA, DIACHIGIAOHANG, DIENTHOAIGIAOHANG, TENNGUOINHAN, TONGTIEN, TRANGTHAI, GHICHU)
             VALUES (:mahd, :makh, CURDATE(), :dc, :dt, :tn, :tt, 'Chờ xử lý', :gc)",
            $conn,
            [':mahd' => $mahd, ':makh' => $kh['MAKH'], ':dc' => $diachi,
             ':dt' => $dienthoai, ':tn' => $tennguoinhan, ':tt' => $tongtien, ':gc' => $ghichuFull]
        );

        foreach ($cartItems as $item) {
            runQuery(
                "INSERT INTO CHITIETHOADON (MAHD, MAPB, SOLUONG, DONGIA) VALUES (:mahd, :mapb, :sl, :dg)",
                $conn,
                [':mahd' => $mahd, ':mapb' => $item['MAPB'], ':sl' => $item['SOLUONG'], ':dg' => $item['GIABAN']]
            );
        }

        $_SESSION['cart'] = [];
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Thanh toán - Hippie</title>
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
                <li class="breadcrumb-item"><a href="cart.php">Giỏ hàng</a></li>
                <li class="breadcrumb-item active">Thanh toán</li>
            </ol>
        </nav>

        <?php if ($success): ?>
        <div class="text-center py-5">
            <div style="width:90px; height:90px; background:var(--hippie-green); border-radius:50%;
                        display:flex; align-items:center; justify-content:center; margin:0 auto 24px;">
                <i class="fa fa-check" style="font-size:40px; color:#fff;"></i>
            </div>
            <h3 style="color:var(--hippie-green); font-weight:800;">Đặt hàng thành công!</h3>
            <p class="text-muted">Mã đơn hàng: <strong style="color:var(--hippie-brown);"><?php echo htmlspecialchars($mahd); ?></strong></p>
            <p class="text-muted">Chúng tôi sẽ liên hệ xác nhận đơn hàng trong vòng 24 giờ.</p>
            <a href="index.php" class="btn-hippie d-inline-block mr-2 mt-2">
                <i class="fa fa-home"></i> Về trang chủ
            </a>
            <a href="customer.php" class="btn-hippie-outline d-inline-block mt-2">
                <i class="fa fa-file-text-o"></i> Xem đơn hàng
            </a>
        </div>
        <?php else: ?>

        <?php if (isset($error)): ?>
        <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="row">
            <!-- Order form -->
            <div class="col-md-7 mb-4">
                <div class="admin-card">
                    <div class="card-header"><i class="fa fa-map-marker"></i> Thông tin giao hàng</div>
                    <div class="card-body">
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                            <input type="hidden" name="action" value="place_order">
                            <div class="form-group">
                                <label style="font-size:13px; font-weight:600;">Họ và tên người nhận <span class="text-danger">*</span></label>
                                <input class="form-control form-control-sm" type="text" name="tennguoinhan"
                                       value="<?php echo htmlspecialchars($kh['HOTEN'] ?? ''); ?>"
                                       placeholder="Nhập họ tên người nhận hàng"
                                       required>
                            </div>
                            <div class="form-group">
                                <label style="font-size:13px; font-weight:600;">
                                    Số điện thoại <span class="text-danger">*</span>
                                </label>
                                <input class="form-control form-control-sm" type="tel" name="dienthoai"
                                       value="<?php echo htmlspecialchars($kh['DIENTHOAI'] ?? ''); ?>"
                                       pattern="0[0-9]{9}"
                                       placeholder="VD: 0901234567"
                                       title="Số điện thoại bắt đầu bằng 0, đủ 10 chữ số"
                                       required>
                            </div>
                            <div class="form-group">
                                <label style="font-size:13px; font-weight:600;">
                                    Địa chỉ giao hàng <span class="text-danger">*</span>
                                </label>
                                <input class="form-control form-control-sm" type="text" name="diachi"
                                       placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"
                                       value="<?php echo htmlspecialchars($kh['DIACHI'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label style="font-size:13px; font-weight:600;">Ghi chú</label>
                                <textarea class="form-control form-control-sm" name="ghichu" rows="2"
                                          placeholder="Ghi chú thêm nếu có..."></textarea>
                            </div>

                            <div class="admin-card mt-3">
                                <div class="card-header" style="font-size:13px; padding:10px 14px;">
                                    <i class="fa fa-credit-card"></i> Phương thức thanh toán
                                </div>
                                <div class="card-body">
                                    <div class="custom-control custom-radio mb-2">
                                        <input class="custom-control-input" type="radio" name="pttt" id="cod" value="cod" checked onchange="togglePaymentFields()">
                                        <label class="custom-control-label" for="cod" style="font-size:13px;">
                                            <i class="fa fa-money" style="color:var(--hippie-green);"></i>
                                            Thanh toán khi nhận hàng (COD)
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio mb-2">
                                        <input class="custom-control-input" type="radio" name="pttt" id="bank" value="bank" onchange="togglePaymentFields()">
                                        <label class="custom-control-label" for="bank" style="font-size:13px;">
                                            <i class="fa fa-bank" style="color:#0070c9;"></i>
                                            Chuyển khoản ngân hàng
                                        </label>
                                    </div>
                                    <div class="custom-control custom-radio mb-3">
                                        <input class="custom-control-input" type="radio" name="pttt" id="momo" value="momo" onchange="togglePaymentFields()">
                                        <label class="custom-control-label" for="momo" style="font-size:13px;">
                                            <i class="fa fa-mobile" style="color:#a2228f;"></i>
                                            Ví điện tử MoMo
                                        </label>
                                    </div>

                                    <div id="bankFields" style="display:none; background:#f9f9f9; padding:12px; border-radius:6px; border:1px solid #eee;">
                                        <div class="form-group mb-2">
                                            <label style="font-size:12px; font-weight:600;">Tên ngân hàng</label>
                                            <input class="form-control form-control-sm" type="text" name="tennganhang" placeholder="VD: ACB, Vietcombank, VietinBank...">
                                        </div>
                                        <div class="form-group mb-0">
                                            <label style="font-size:12px; font-weight:600;">Số tài khoản</label>
                                            <input class="form-control form-control-sm" type="text" name="sotaikhoan" placeholder="VD: 123456789">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                            function togglePaymentFields() {
                                const bankOption = document.getElementById('bank').checked;
                                const bankFields = document.getElementById('bankFields');
                                const soTkInput = document.querySelector('input[name="sotaikhoan"]');
                                bankFields.style.display = bankOption ? 'block' : 'none';
                                if (bankOption) {
                                    soTkInput.setAttribute('required', 'required');
                                } else {
                                    soTkInput.removeAttribute('required');
                                }
                            }
                            </script>

                            <button type="submit" class="btn-hippie mt-3" style="width:100%; padding:13px; font-size:15px;">
                                <i class="fa fa-check-circle"></i> Đặt hàng ngay
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order summary -->
            <div class="col-md-5">
                <div class="admin-card">
                    <div class="card-header"><i class="fa fa-shopping-bag"></i> Đơn hàng của bạn</div>
                    <div class="card-body p-0">
                        <?php foreach ($cartItems as $item): ?>
                        <div class="d-flex align-items-center p-3 border-bottom">
                            <img src="<?php echo htmlspecialchars($item['HINHCOVER']); ?>"
                                 style="width:54px; height:54px; object-fit:cover; border-radius:4px; border:1px solid #eee; margin-right:10px;"
                                 onerror="this.onerror=null;this.src='https://placehold.co/54x54';">
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:13px; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                    <?php echo htmlspecialchars($item['TENSP']); ?>
                                </div>
                                <div style="font-size:12px; color:#888;">
                                    Size: <?php echo htmlspecialchars($item['KICHCO'] ?? ''); ?> x<?php echo $item['SOLUONG']; ?>
                                </div>
                            </div>
                            <div style="font-size:13px; font-weight:700; color:var(--hippie-brown); white-space:nowrap; margin-left:8px;">
                                <?php echo formatPrice($item['THANHTIEN']); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <div class="p-3">
                            <?php 
                            $ship = $total >= 500000 ? 0 : 30000;
                            $vipLevel = $kh['LOAIKHACH'] ?? 'regular';
                            $vipDiscountMap = ['bronze' => 0.05, 'silver' => 0.12, 'gold' => 0.20, 'platinum' => 0.25];
                            $vipDiscount = isset($vipDiscountMap[$vipLevel]) ? round($total * $vipDiscountMap[$vipLevel]) : 0;
                            $subtotal = $total;
                            $finalTotal = $subtotal - $vipDiscount + $ship;
                            ?>
                            <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                                <span>Tạm tính:</span><span><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            <?php if ($vipDiscount > 0): ?>
                            <div class="d-flex justify-content-between mb-2" style="font-size:13px; color: var(--hippie-orange); font-weight: 700;">
                                <span><i class="fa fa-star"></i> Giảm <?php 
                                    $discountPercent = round(($vipDiscount / $subtotal) * 100);
                                    echo $discountPercent . '%' . ($vipLevel !== 'regular' ? ' (' . ucfirst($vipLevel) . ')' : ''); 
                                ?>:</span>
                                <span>-<?php echo formatPrice($vipDiscount); ?></span>
                            </div>
                            <?php endif; ?>
                            <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                                <span>Phí vận chuyển:</span>
                                <span style="color:<?php echo $ship==0?'var(--hippie-green)':'inherit'; ?>">
                                    <?php echo $ship == 0 ? 'Miễn phí' : formatPrice($ship); ?>
                                </span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between" style="font-size:16px; font-weight:800;">
                                <span>Tổng cộng:</span>
                                <span style="color:var(--hippie-brown);"><?php echo formatPrice($finalTotal); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php include "layout/footer.php"; ?>
</body>
</html>

