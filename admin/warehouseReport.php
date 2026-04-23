<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();

// Date range
$dateFrom = trim($_GET['date_from'] ?? date('Y-m-01'));
$dateTo   = trim($_GET['date_to'] ?? date('Y-m-d'));

// Validate dates
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) $dateFrom = date('Y-m-01');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) $dateTo = date('Y-m-d');

// Ensure from <= to
if ($dateFrom > $dateTo) {
    list($dateFrom, $dateTo) = [$dateTo, $dateFrom];
}

// Get summary data
$summaryData = runQuery(
    "SELECT 
        COUNT(DISTINCT pn.MAPN) as so_phieu_nhap,
        COALESCE(SUM(CASE WHEN pn.TRANGTHAI='Hoàn thành' THEN ct.SOLUONG ELSE 0 END), 0) as tong_nhap,
        COALESCE(SUM(CASE WHEN pn.TRANGTHAI='Hoàn thành' THEN ct.SOLUONG * ct.GIANHAP ELSE 0 END), 0) as tong_von_nhap,
        COALESCE(SUM(CASE WHEN hd.TRANGTHAI='Đã giao' THEN ct.SOLUONG ELSE 0 END), 0) as tong_xuat,
        COALESCE(SUM(CASE WHEN hd.TRANGTHAI='Đã giao' THEN ct.SOLUONG * pb.GIABAN ELSE 0 END), 0) as tong_doanh_thu_xuat
     FROM PHIEUNHAP pn
     LEFT JOIN CHITIETNHAP ct ON pn.MAPN = ct.MAPN
     LEFT JOIN HOADON hd ON DATE(hd.NGAYMUA) BETWEEN :date_from AND :date_to AND hd.TRANGTHAI='Đã giao'
     LEFT JOIN CHITIETHOADON ctd ON hd.MAHD = ctd.MAHD
     LEFT JOIN PHIENBANSP pb ON ctd.MAPB = pb.MAPB
     WHERE DATE(pn.NGAYNHAP) BETWEEN :date_from AND :date_to",
    $conn,
    [':date_from' => $dateFrom, ':date_to' => $dateTo]
)->fetch();

// Get detail by product
$productDetails = runQuery(
    "SELECT 
        sp.MASP, sp.TENSP, dm.TENDM,
        COALESCE(SUM(CASE WHEN pn.TRANGTHAI='Hoàn thành' THEN ct.SOLUONG ELSE 0 END), 0) as so_luong_nhap,
        COALESCE(AVG(CASE WHEN pn.TRANGTHAI='Hoàn thành' THEN ct.GIANHAP ELSE NULL END), 0) as gia_nhap_tb,
        COALESCE(SUM(CASE WHEN pn.TRANGTHAI='Hoàn thành' THEN ct.SOLUONG * ct.GIANHAP ELSE 0 END), 0) as tong_von_nhap,
        COALESCE((SELECT SUM(SOLUONGTONKHO) FROM PHIENBANSP pb WHERE pb.MASP=sp.MASP), 0) as ton_kho_hien_tai
     FROM SANPHAM sp
     JOIN DANHMUC dm ON sp.MADM = dm.MADM
     LEFT JOIN PHIENBANSP pb ON sp.MASP = pb.MASP
     LEFT JOIN CHITIETNHAP ct ON pb.MAPB = ct.MAPB
     LEFT JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN AND DATE(pn.NGAYNHAP) BETWEEN :date_from AND :date_to
     WHERE pn.MAPN IS NOT NULL OR pb.MAPB IS NULL
     GROUP BY sp.MASP, sp.TENSP, dm.TENDM
     ORDER BY dm.TENDM, sp.TENSP",
    $conn,
    [':date_from' => $dateFrom, ':date_to' => $dateTo]
)->fetchAll();

?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Báo cáo kho hàng - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
    .admin-layout{display:flex;min-height:100vh;}
    .admin-content{flex:1;padding:24px;background:#f7f5f3;}
    .stat-card {
        background:#fff; border-radius:8px; padding:16px; 
        border-left:4px solid var(--hippie-brown); margin-bottom:16px;
        box-shadow:0 1px 3px rgba(0,0,0,0.08);
    }
    .stat-card .label { font-size:12px; color:#666; font-weight:600; text-transform:uppercase; }
    .stat-card .value { font-size:24px; font-weight:700; color:var(--hippie-brown); margin-top:8px; }
    .stat-card .desc { font-size:11px; color:#999; margin-top:4px; }
</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-bar-chart"></i> Báo cáo kho hàng
        </h4>
        <a href="warehouseAdmin.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <!-- Filter -->
    <form method="get" action="warehouseReport.php" class="mb-4">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label style="font-size:12px; font-weight:600;">Từ ngày</label>
                <input type="date" name="date_from" class="form-control form-control-sm"
                       value="<?php echo htmlspecialchars($dateFrom); ?>">
            </div>
            <div class="col-md-3">
                <label style="font-size:12px; font-weight:600;">Đến ngày</label>
                <input type="date" name="date_to" class="form-control form-control-sm"
                       value="<?php echo htmlspecialchars($dateTo); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm" style="background:var(--hippie-brown); color:#fff; width:100%;">
                    <i class="fa fa-filter"></i> Lọc
                </button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print();" style="width:100%;">
                    <i class="fa fa-print"></i> In báo cáo
                </button>
            </div>
        </div>
    </form>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="label">Phiếu nhập trong kỳ</div>
                <div class="value"><?php echo $summaryData['so_phieu_nhap']; ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="label">Tổng số lượng nhập</div>
                <div class="value"><?php echo number_format($summaryData['tong_nhap']); ?></div>
                <div class="desc">Sản phẩm</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="label">Tổng vốn nhập</div>
                <div class="value" style="font-size:18px;"><?php echo formatPrice($summaryData['tong_von_nhap']); ?></div>
                <div class="desc">Giá nhập ×  Số lượng</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="label">Tổng doanh thu xuất</div>
                <div class="value" style="font-size:18px; color:#28a745;"><?php echo formatPrice($summaryData['tong_doanh_thu_xuat']); ?></div>
                <div class="desc">Từ đơn hàng đã giao</div>
            </div>
        </div>
    </div>

    <!-- Detail Table -->
    <div class="admin-card">
        <div class="card-header">
            <i class="fa fa-table"></i> Chi tiết nhập hàng theo sản phẩm
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead>
                        <tr style="background:#f9f9f9;">
                            <th>Mã SP</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th>SL Nhập</th>
                            <th>Giá nhập TB</th>
                            <th>Tổng vốn</th>
                            <th>Tồn kho hiện tại</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($productDetails)): 
                            foreach ($productDetails as $pd):
                                if ((int)$pd['so_luong_nhap'] == 0) continue;
                        ?>
                        <tr>
                            <td style="font-weight:700; color:var(--hippie-brown);">
                                <?php echo htmlspecialchars($pd['MASP']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($pd['TENSP']); ?></td>
                            <td><small style="background:#f0f0f0; padding:2px 6px; border-radius:3px;">
                                <?php echo htmlspecialchars($pd['TENDM']); ?>
                            </small></td>
                            <td style="font-weight:700;"><?php echo number_format($pd['so_luong_nhap']); ?></td>
                            <td><?php echo formatPrice((int)$pd['gia_nhap_tb']); ?></td>
                            <td style="font-weight:700; color:var(--hippie-brown);">
                                <?php echo formatPrice($pd['tong_von_nhap']); ?>
                            </td>
                            <td>
                                <span style="background:#e6f7e6; color:#27ae60; padding:4px 8px; border-radius:3px; font-weight:600;">
                                    <?php echo number_format($pd['ton_kho_hien_tai']); ?> sp
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; 
                        else: ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:20px; color:#999;">
                                <i class="fa fa-inbox"></i> Không có dữ liệu nhập hàng trong kỳ này
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4" style="text-align:center; color:#999; font-size:11px;">
        <p>Báo cáo được tạo lúc: <?php echo date('d/m/Y H:i:s'); ?></p>
        <p>Kỳ báo cáo: <?php echo date('d/m/Y', strtotime($dateFrom)); ?> - <?php echo date('d/m/Y', strtotime($dateTo)); ?></p>
    </div>

</div>
</div>

<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
