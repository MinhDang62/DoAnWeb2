<?php
require_once "myFunction.php";
requireLogin();

$conn = connectDB();
$user = $_SESSION["username"];
$mahd = htmlspecialchars(trim($_GET['mahd'] ?? ''));

if (empty($mahd)) {
    header("Location: customer.php");
    exit();
}

// Get logged-in customer
$stmtKH = runQuery("SELECT * FROM KHACHHANG WHERE TENDANGNHAP = :user", $conn, [':user' => $user]);
$kh = $stmtKH->fetch();

// Verify order belongs to this user (admin can see any order)
if (isAdmin()) {
    $stmtHD = runQuery(
        "SELECT hd.*, kh.HOTEN AS TENKH, kh.EMAIL
         FROM HOADON hd
         JOIN KHACHHANG kh ON hd.MAKH = kh.MAKH
         WHERE hd.MAHD = :mahd",
        $conn, [':mahd' => $mahd]
    );
} else {
    $stmtHD = runQuery(
        "SELECT hd.*, kh.HOTEN AS TENKH, kh.EMAIL
         FROM HOADON hd
         JOIN KHACHHANG kh ON hd.MAKH = kh.MAKH
         WHERE hd.MAHD = :mahd AND hd.MAKH = :makh",
        $conn, [':mahd' => $mahd, ':makh' => $kh['MAKH']]
    );
}
$hd = $stmtHD->fetch();

if (!$hd) {
    header("Location: customer.php");
    exit();
}

// Get order line items - Use COALESCE to handle missing variants
$items = runQuery(
    "SELECT ct.SOLUONG, ct.DONGIA, ct.MAPB,
            sp.TENSP, sp.HINHCOVER, sp.MASP,
            COALESCE(pb.KICHCO, 'N/A') AS KICHCO, 
            COALESCE(pb.MAUSAC, 'N/A') AS MAUSAC
     FROM CHITIETHOADON ct
     LEFT JOIN PHIENBANSP pb ON ct.MAPB = pb.MAPB
     LEFT JOIN SANPHAM sp ON COALESCE(pb.MASP, ct.MAPB) = COALESCE(sp.MASP, ct.MAPB)
     WHERE ct.MAHD = :mahd",
    $conn, [':mahd' => $mahd]
)->fetchAll();

// Calculate subtotal and shipping
$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['SOLUONG'] * $item['DONGIA'];
}
$ship = max(0, $hd['TONGTIEN'] - $subtotal);

$badgeCss = [
    'Chờ xử lý' => 'badge-cho-xu-ly',
    'Đang giao'  => 'badge-dang-giao',
    'Đã giao'    => 'badge-da-giao',
    'Đã hủy'     => 'badge-huy',
][$hd['TRANGTHAI']] ?? 'badge-cho-xu-ly';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Phiếu thu #<?php echo htmlspecialchars($mahd); ?> - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        @media print {
            .hippie-header, .promo-bar, .main-footer, .footer-bottom,
            nav[aria-label="breadcrumb"], .no-print { display:none !important; }
            body { background:#fff !important; }
            main { padding:0 !important; background:#fff !important; }
            .receipt-wrap { box-shadow:none !important; border:1px solid #ddd !important; }
        }
    </style>
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-4" style="background:#f7f5f3;">
    <div class="container" style="max-width:860px;">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="no-print">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item"><a href="customer.php">Tài khoản</a></li>
                <li class="breadcrumb-item active">Phiếu thu #<?php echo htmlspecialchars($mahd); ?></li>
            </ol>
        </nav>

        <!-- Action bar -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="customer.php" class="btn" style="font-size:13px; background:var(--hippie-brown); color:white; font-weight:600; padding:8px 16px; border-radius:6px; box-shadow:0 2px 4px rgba(0,0,0,0.1);">
                <i class="fa fa-arrow-left"></i> Quay lại tài khoản
            </a>
            <button onclick="window.print()" class="btn-hippie" style="font-size:13px;">
                <i class="fa fa-print"></i> In phiếu thu
            </button>
        </div>

        <!-- Receipt wrapper -->
        <div class="receipt-wrap" style="border-radius:12px; overflow:hidden;
             box-shadow:0 4px 24px rgba(0,0,0,.1); background:#fff;">

            <!-- Receipt header -->
            <div style="background:linear-gradient(135deg, var(--hippie-brown) 0%, #8B6914 100%);
                        color:#fff; padding:28px 32px;">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <div style="font-size:11px; letter-spacing:2.5px; text-transform:uppercase;
                                    opacity:.7; margin-bottom:6px;">Phiếu Thu Đơn Hàng</div>
                        <h4 style="font-weight:900; margin:0 0 8px; font-size:22px;">
                            #<?php echo htmlspecialchars($mahd); ?>
                        </h4>
                        <div style="font-size:13px; opacity:.85;">
                            <i class="fa fa-calendar"></i>
                            Ngày đặt: <strong><?php echo date('d/m/Y', strtotime($hd['NGAYMUA'])); ?></strong>
                        </div>
                    </div>
                    <div style="text-align:right; margin-top:8px;">
                        <div style="font-size:26px; font-weight:900; line-height:1; margin-bottom:10px;">
                            Hippie<span style="font-size:14px; opacity:.6;">.vn</span>
                        </div>
                        <span class="badge-status <?php echo $badgeCss; ?>" style="font-size:13px;">
                            <?php echo htmlspecialchars($hd['TRANGTHAI']); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer & delivery info -->
            <div style="padding:24px 32px; border-bottom:1px solid #f0ece8; background:#faf8f6;">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px;
                                    color:#aaa; margin-bottom:8px; font-weight:700;">Khách hàng</div>
                        <div style="font-weight:700; font-size:15px; color:var(--hippie-brown);">
                            <?php echo htmlspecialchars($hd['TENKH']); ?>
                        </div>
                        <?php if (!empty($hd['EMAIL'])): ?>
                        <div style="font-size:13px; color:#777; margin-top:3px;">
                            <i class="fa fa-envelope-o"></i> <?php echo htmlspecialchars($hd['EMAIL']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <div style="font-size:11px; text-transform:uppercase; letter-spacing:1px;
                                    color:#aaa; margin-bottom:8px; font-weight:700;">Địa chỉ giao hàng</div>
                        <div style="font-size:13px; color:#555; line-height:1.9;">
                            <i class="fa fa-phone" style="color:var(--hippie-orange); width:16px;"></i>
                            <?php echo htmlspecialchars($hd['DIENTHOAIGIAOHANG']); ?>
                            <br>
                            <i class="fa fa-map-marker" style="color:var(--hippie-orange); width:16px;"></i>
                            <?php echo htmlspecialchars($hd['DIACHIGIAOHANG']); ?>
                        </div>
                        <?php if (!empty($hd['GHICHU'])): ?>
                        <div style="font-size:12px; color:#888; margin-top:6px; font-style:italic;">
                            <i class="fa fa-sticky-note-o"></i> <?php echo htmlspecialchars($hd['GHICHU']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Items table -->
            <?php if (!empty($items)): ?>
            <div class="table-responsive">
                <table class="table mb-0" style="font-size:14px;">
                    <thead style="background:#faf8f6; border-bottom:2px solid #f0ece8;">
                        <tr>
                            <th style="padding:14px 24px; border-top:none; font-weight:700;">Sản phẩm</th>
                            <th style="padding:14px; border-top:none; font-weight:700; white-space:nowrap;">Size / Màu</th>
                            <th style="padding:14px; border-top:none; font-weight:700; text-align:center;">SL</th>
                            <th style="padding:14px; border-top:none; font-weight:700; text-align:right;">Đơn giá</th>
                            <th style="padding:14px 24px; border-top:none; font-weight:700; text-align:right;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                        <tr style="border-bottom:1px solid #f7f5f3;">
                            <td style="padding:14px 24px; vertical-align:middle;">
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <?php if (!empty($item['HINHCOVER'])): ?>
                                    <img src="<?php echo htmlspecialchars($item['HINHCOVER']); ?>"
                                         style="width:56px; height:56px; object-fit:cover; border-radius:6px;
                                                border:1px solid #f0ece8; flex-shrink:0;"
                                         onerror="this.style.display='none'" alt="">
                                    <?php endif; ?>
                                    <span style="font-weight:600; color:var(--hippie-brown);">
                                        <?php echo htmlspecialchars($item['TENSP']); ?>
                                    </span>
                                </div>
                            </td>
                            <td style="padding:14px; vertical-align:middle;">
                                <span style="font-size:12px; background:#f7f5f3; border-radius:4px;
                                    padding:3px 8px; color:#555; display:inline-block;">
                                    <?php echo htmlspecialchars($item['KICHCO']); ?>
                                </span>
                                <?php if (!empty($item['MAUSAC'])): ?>
                                <span style="font-size:12px; background:#f7f5f3; border-radius:4px;
                                    padding:3px 8px; color:#555; display:inline-block; margin-top:3px;">
                                    <?php echo htmlspecialchars($item['MAUSAC']); ?>
                                </span>
                                <?php endif; ?>
                            </td>
                            <td style="padding:14px; vertical-align:middle; text-align:center; font-weight:600;">
                                <?php echo $item['SOLUONG']; ?>
                            </td>
                            <td style="padding:14px; vertical-align:middle; text-align:right; color:#666;">
                                <?php echo formatPrice($item['DONGIA']); ?>
                            </td>
                            <td style="padding:14px 24px; vertical-align:middle; text-align:right; font-weight:700; color:var(--hippie-brown);">
                                <?php echo formatPrice($item['SOLUONG'] * $item['DONGIA']); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="fa fa-inbox" style="font-size:36px; opacity:.3;"></i>
                <p class="mt-2">Không có dữ liệu sản phẩm cho đơn hàng này.</p>
            </div>
            <?php endif; ?>

            <!-- Totals -->
            <div style="padding:20px 32px; border-top:2px solid #f0ece8; background:#faf8f6;">
                <div class="row justify-content-end">
                    <div class="col-md-5 col-sm-6">
                        <table class="w-100" style="font-size:14px;">
                            <tr>
                                <td style="padding:6px 0; color:#666;">Tạm tính:</td>
                                <td style="padding:6px 0; text-align:right; font-weight:600;">
                                    <?php echo formatPrice($subtotal); ?>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:6px 0; color:#666;">Phí vận chuyển:</td>
                                <td style="padding:6px 0; text-align:right; font-weight:600; color:var(--hippie-green);">
                                    <?php echo $ship > 0 ? formatPrice($ship) : 'Miễn phí'; ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2"><hr style="margin:8px 0; border-color:#e8e4e0;"></td>
                            </tr>
                            <tr>
                                <td style="font-weight:800; font-size:16px; color:var(--hippie-brown);">Tổng cộng:</td>
                                <td style="text-align:right; font-weight:900; font-size:22px; color:var(--hippie-orange);">
                                    <?php echo formatPrice($hd['TONGTIEN']); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Receipt footer note -->
            <div style="padding:16px 32px; border-top:1px solid #f0ece8; text-align:center;
                        font-size:12px; color:#aaa; background:#fff;">
                Cảm ơn bạn đã mua sắm tại <strong style="color:var(--hippie-brown);">Hippie.vn</strong>
                &nbsp;—&nbsp; Hotline: <strong>1800.9999</strong>
                &nbsp;|&nbsp; cskh@hippie.vn
                &nbsp;|&nbsp; <a href="dichvu.php" style="color:var(--hippie-brown);">Chính sách dịch vụ</a>
            </div>

        </div><!-- /receipt-wrap -->

    </div>
</main>

<?php include "layout/footer.php"; ?>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/popperjs/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

