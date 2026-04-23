<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$mahd = htmlspecialchars(trim($_GET['mahd'] ?? ''));

if (empty($mahd)) {
    header("Location: ordersAdmin.php");
    exit();
}

// Update trạng thái đơn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'update_status') {
    $trangthai = htmlspecialchars(trim($_POST['TRANGTHAI'] ?? ''));
    $allowed = ['Chờ xử lý', 'Đang giao', 'Đã giao', 'Đã hủy'];
    if (in_array($trangthai, $allowed)) {
        runQuery("UPDATE HOADON SET TRANGTHAI=:tt WHERE MAHD=:mahd",
                 $conn, [':tt' => $trangthai, ':mahd' => $mahd]);
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit();
    }
}

// Lấy thông tin đơn hàng
$hoadon = runQuery(
    "SELECT hd.*, kh.HOTEN, kh.DIENTHOAI, kh.DIACHI, kh.LOAIKHACH 
     FROM HOADON hd 
     JOIN KHACHHANG kh ON hd.MAKH=kh.MAKH 
     WHERE hd.MAHD=:mahd",
    $conn, [':mahd' => $mahd]
)->fetch();

if (!$hoadon) {
    header("Location: ordersAdmin.php");
    exit();
}

// Lấy chi tiết sản phẩm trong đơn
$items = runQuery(
    "SELECT ct.*, pb.TENPB, pb.KICHCO, pb.MAUSAC, sp.TENSP, sp.MADM
     FROM CHITIETHOADON ct
     JOIN PHIENBANSP pb ON ct.MAPB = pb.MAPB
     JOIN SANPHAM sp ON pb.MASP = sp.MASP
     WHERE ct.MAHD = :mahd
     ORDER BY ct.MAPB",
    $conn, [':mahd' => $mahd]
)->fetchAll();

// Tính lợi nhuận từng sản phẩm
foreach ($items as &$item) {
    $nhap = runQuery(
        "SELECT GIANHAP FROM CHITIETNHAP WHERE MAPB=:mapb ORDER BY GIANHAP DESC LIMIT 1",
        $conn, [':mapb' => $item['MAPB']]
    )->fetch();
    $item['GIANHAP'] = $nhap['GIANHAP'] ?? 0;
    $item['LOINH_SP'] = ($item['DONGIA'] - $item['GIANHAP']) * $item['SOLUONG'];
}

$totalLN = array_sum(array_column($items, 'LOINH_SP'));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chi tiết đơn hàng - Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-layout{display:flex;min-height:100vh;}
.admin-content{flex:1;padding:24px;background:#f7f5f3;}
.detail-card{background:white;border-radius:8px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,0.04);margin-bottom:20px;}
.badge-status{padding:6px 12px;border-radius:4px;font-size:12px;font-weight:600;}
.badge-cho-xu-ly{background:#fff3cd;color:#856404;}
.badge-dang-giao{background:#cfe2ff;color:#084298;}
.badge-da-giao{background:#d1e7dd;color:#0f5132;}
.badge-huy{background:#f8d7da;color:#842029;}
</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-file-text-o"></i> Chi tiết đơn hàng: <?php echo htmlspecialchars($mahd); ?>
        </h4>
        <a href="ordersAdmin.php" class="btn btn-sm btn-outline-secondary">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <!-- Thông tin cơ bản -->
    <div class="row">
        <div class="col-md-6">
            <div class="detail-card">
                <h6 style="font-weight:700;color:#333;margin-bottom:12px;">📋 Thông tin đơn hàng</h6>
                <table class="table table-sm mb-0">
                    <tr><th style="font-weight:600;width:35%;">Mã đơn:</th><td style="color:#333;"><?php echo htmlspecialchars($hoadon['MAHD']); ?></td></tr>
                    <tr><th style="font-weight:600;">Ngày đặt:</th><td><?php echo date("d/m/Y H:i", strtotime($hoadon['NGAYMUA'])); ?></td></tr>
                    <tr><th style="font-weight:600;">Tổng tiền:</th><td style="font-weight:700;color:#e67e22;font-size:16px;"><?php echo formatPrice($hoadon['TONGTIEN']); ?></td></tr>
                    <tr><th style="font-weight:600;">Trạng thái:</th><td><span class="badge-status badge-<?php echo strtolower(str_replace(' ', '-', $hoadon['TRANGTHAI'])); ?>"><?php echo htmlspecialchars($hoadon['TRANGTHAI']); ?></span></td></tr>
                    <tr><th style="font-weight:600;">Ghi chú:</th><td><?php echo htmlspecialchars($hoadon['GHICHU'] ?: '---'); ?></td></tr>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="detail-card">
                <h6 style="font-weight:700;color:#333;margin-bottom:12px;">👤 Thông tin khách hàng</h6>
                <table class="table table-sm mb-0">
                    <tr><th style="font-weight:600;width:35%;">Tên khách:</th><td><?php echo htmlspecialchars($hoadon['HOTEN']); ?></td></tr>
                    <tr><th style="font-weight:600;">Loại khách:</th><td><span class="badge" style="background:<?php echo ['regular'=>'#999','bronze'=>'#cd7f32','silver'=>'#c0c0c0','gold'=>'#ffd700','platinum'=>'#e5e4e2'][strtolower($hoadon['LOAIKHACH'])]??'#999'; ?>;color:#000;padding:4px 8px;font-weight:600;"><?php echo htmlspecialchars($hoadon['LOAIKHACH']); ?></span></td></tr>
                    <tr><th style="font-weight:600;">SĐT:</th><td><?php echo htmlspecialchars($hoadon['DIENTHOAIGIAOHANG']); ?></td></tr>
                    <tr><th style="font-weight:600;">Địa chỉ giao:</th><td><?php echo htmlspecialchars($hoadon['DIACHIGIAOHANG']); ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Cập nhật trạng thái -->
    <div class="detail-card">
        <h6 style="font-weight:700;color:#333;margin-bottom:12px;">⚙️ Cập nhật trạng thái</h6>
        <form method="post" class="d-flex gap-2" style="gap:10px;">
            <input type="hidden" name="action" value="update_status">
            <select name="TRANGTHAI" class="form-control form-control-sm" style="max-width:200px;">
                <?php foreach (['Chờ xử lý', 'Đang giao', 'Đã giao', 'Đã hủy'] as $tt): ?>
                <option value="<?php echo $tt; ?>" <?php echo ($hoadon['TRANGTHAI']==$tt)?' selected':''; ?>>
                    <?php echo $tt; ?>
                </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-hippie" style="padding:6px 20px;">
                <i class="fa fa-save"></i> Lưu
            </button>
        </form>
    </div>

    <!-- Chi tiết sản phẩm -->
    <div class="detail-card">
        <h6 style="font-weight:700;color:#333;margin-bottom:12px;">📦 Chi tiết sản phẩm</h6>
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:14px;">
                <thead style="background:#fdfdfd;">
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Phiên bản</th>
                        <th class="text-right">Số lượng</th>
                        <th class="text-right">Giá bán</th>
                        <th class="text-right">Giá nhập</th>
                        <th class="text-right">Lợi nhuận</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                    <tr><td colspan="6" class="text-center py-3">Không có sản phẩm</td></tr>
                    <?php endif; ?>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td style="font-weight:600;color:#333;"><?php echo htmlspecialchars($item['TENSP']); ?></td>
                        <td><?php echo htmlspecialchars($item['TENPB']); ?></td>
                        <td class="text-right"><?php echo $item['SOLUONG']; ?></td>
                        <td class="text-right" style="font-weight:600;"><?php echo formatPrice($item['DONGIA']); ?></td>
                        <td class="text-right"><?php echo formatPrice($item['GIANHAP']); ?></td>
                        <td class="text-right" style="font-weight:600;color:<?php echo $item['LOINH_SP']>0?'#2ecc71':'#e74c3c'; ?>;"><?php echo formatPrice($item['LOINH_SP']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot style="background:#fafafa;font-weight:700;">
                    <tr>
                        <td colspan="5" class="text-right">Tổng lợi nhuận:</td>
                        <td class="text-right" style="color:<?php echo $totalLN>0?'#2ecc71':'#e74c3c'; ?>;font-size:16px;"><?php echo formatPrice($totalLN); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</div>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
