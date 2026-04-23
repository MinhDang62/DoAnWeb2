<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg = '';

// Filter values
$masp = trim($_GET['MASP'] ?? '');
$mancc = trim($_GET['MANCC'] ?? '');
$ngay_tu = trim($_GET['ngay_tu'] ?? date('Y-m-d', strtotime('-30 days')));
$ngay_den = trim($_GET['ngay_den'] ?? date('Y-m-d'));

// Validate dates
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay_tu) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay_den)) {
    $ngay_tu = date('Y-m-d', strtotime('-30 days'));
    $ngay_den = date('Y-m-d');
}

// Load danh sách SP & NCC
$allSP = runQuery("SELECT MASP, TENSP FROM SANPHAM ORDER BY TENSP", $conn)->fetchAll();
$allNCC = runQuery("SELECT MANCC, TENNCC FROM NHACUNGCAP ORDER BY TENNCC", $conn)->fetchAll();

// Build query - NHẬP HÀNG
$sqlNhap = "SELECT 
                sp.MASP, sp.TENSP,
                pn.MAPN, pn.NGAYNHAP, ncc.TENNCC,
                pb.MAPB, pb.KICHCO, pb.MAUSAC,
                ct.SOLUONG, ct.GIANHAP, (ct.SOLUONG * ct.GIANHAP) as THANHTIEN
            FROM CHITIETNHAP ct
            JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN
            JOIN NHACUNGCAP ncc ON pn.MANCC = ncc.MANCC
            JOIN PHIENBANSP pb ON ct.MAPB = pb.MAPB
            JOIN SANPHAM sp ON pb.MASP = sp.MASP
            WHERE DATE(pn.NGAYNHAP) BETWEEN :ngay_tu AND :ngay_den";

$paramsNhap = [':ngay_tu' => $ngay_tu, ':ngay_den' => $ngay_den];

if (!empty($masp)) {
    $sqlNhap .= " AND sp.MASP = :masp";
    $paramsNhap[':masp'] = $masp;
}
if (!empty($mancc)) {
    $sqlNhap .= " AND ncc.MANCC = :mancc";
    $paramsNhap[':mancc'] = $mancc;
}

$sqlNhap .= " ORDER BY pn.NGAYNHAP DESC, sp.MASP";

$nhapList = runQuery($sqlNhap, $conn, $paramsNhap)->fetchAll();

// Build query - XUẤT HÀNG (BÁN)
$sqlXuat = "SELECT 
                sp.MASP, sp.TENSP,
                hd.MAHD, hd.NGAYMUA, kh.HOTEN,
                pb.MAPB, pb.KICHCO, pb.MAUSAC,
                ct.SOLUONG, ct.DONGIA, (ct.SOLUONG * ct.DONGIA) as THANHTIEN
            FROM CHITIETHOADON ct
            JOIN HOADON hd ON ct.MAHD = hd.MAHD
            JOIN KHACHHANG kh ON hd.MAKH = kh.MAKH
            JOIN PHIENBANSP pb ON ct.MAPB = pb.MAPB
            JOIN SANPHAM sp ON pb.MASP = sp.MASP
            WHERE hd.NGAYMUA BETWEEN :ngay_tu AND :ngay_den";

$paramsXuat = [':ngay_tu' => $ngay_tu, ':ngay_den' => $ngay_den];

if (!empty($masp)) {
    $sqlXuat .= " AND sp.MASP = :masp";
    $paramsXuat[':masp'] = $masp;
}

$sqlXuat .= " ORDER BY hd.NGAYMUA DESC, sp.MASP";

$xuatList = runQuery($sqlXuat, $conn, $paramsXuat)->fetchAll();

// Tính tổng hợp theo sản phẩm
$summaryNhap = [];
$totalNhap = 0;
foreach ($nhapList as $item) {
    $key = $item['MASP'];
    if (!isset($summaryNhap[$key])) {
        $summaryNhap[$key] = [
            'MASP' => $item['MASP'],
            'TENSP' => $item['TENSP'],
            'SOLUONG' => 0,
            'TONGTIEN' => 0
        ];
    }
    $summaryNhap[$key]['SOLUONG'] += $item['SOLUONG'];
    $summaryNhap[$key]['TONGTIEN'] += $item['THANHTIEN'];
    $totalNhap += $item['THANHTIEN'];
}

$summaryXuat = [];
$totalXuat = 0;
foreach ($xuatList as $item) {
    $key = $item['MASP'];
    if (!isset($summaryXuat[$key])) {
        $summaryXuat[$key] = [
            'MASP' => $item['MASP'],
            'TENSP' => $item['TENSP'],
            'SOLUONG' => 0,
            'TONGTIEN' => 0
        ];
    }
    $summaryXuat[$key]['SOLUONG'] += $item['SOLUONG'];
    $summaryXuat[$key]['TONGTIEN'] += $item['THANHTIEN'];
    $totalXuat += $item['THANHTIEN'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Báo cáo nhập/xuất hàng - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-layout { display:flex; min-height:100vh; }
.admin-content { flex:1; padding:24px; background:#f7f5f3; }
.report-summary { background:white; border-radius:8px; padding:16px; box-shadow:0 2px 8px rgba(0,0,0,0.04); margin-bottom:20px; }
.summary-stat { display:flex; align-items:center; justify-content:space-between; padding:12px 0; border-bottom:1px solid #f0ece8; }
.summary-stat:last-child { border-bottom:none; }
.summary-stat-label { font-size:13px; color:#666; }
.summary-stat-value { font-size:16px; font-weight:700; color:var(--hippie-brown); }
@media print {
    .no-print { display:none !important; }
    body { background:#fff !important; }
}
</style>
</head>
<body>
<div class="admin-layout">

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-exchange"></i> Báo cáo nhập/xuất hàng
        </h4>
        <button onclick="window.print()" class="btn btn-sm no-print" style="background:var(--hippie-brown); color:#fff;">
            <i class="fa fa-print"></i> In báo cáo
        </button>
    </div>

    <!-- Filter form -->
    <div class="admin-card mb-4 no-print">
        <div class="card-header">Bộ lọc</div>
        <div class="card-body">
            <form method="get" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label" style="font-size:13px; font-weight:600;">Sản phẩm</label>
                    <select name="MASP" class="form-control form-control-sm">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($allSP as $sp): ?>
                        <option value="<?php echo htmlspecialchars($sp['MASP']); ?>" 
                            <?php echo $masp === $sp['MASP'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sp['MASP'] . ' - ' . $sp['TENSP']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px; font-weight:600;">Nhà cung cấp</label>
                    <select name="MANCC" class="form-control form-control-sm">
                        <option value="">-- Tất cả --</option>
                        <?php foreach ($allNCC as $ncc): ?>
                        <option value="<?php echo htmlspecialchars($ncc['MANCC']); ?>" 
                            <?php echo $mancc === $ncc['MANCC'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($ncc['TENNCC']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px; font-weight:600;">Từ ngày</label>
                    <input type="date" name="ngay_tu" class="form-control form-control-sm" 
                           value="<?php echo htmlspecialchars($ngay_tu); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px; font-weight:600;">Đến ngày</label>
                    <input type="date" name="ngay_den" class="form-control form-control-sm" 
                           value="<?php echo htmlspecialchars($ngay_den); ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm" style="background:var(--hippie-brown); color:#fff; width:100%;">
                        <i class="fa fa-search"></i> Tìm kiếm
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="report-summary">
                <div style="font-size:14px; font-weight:700; margin-bottom:12px; color:var(--hippie-brown);">
                    <i class="fa fa-arrow-down"></i> NHẬP HÀNG
                </div>
                <div class="summary-stat">
                    <span class="summary-stat-label">Tổng số lượng nhập</span>
                    <span class="summary-stat-value"><?php echo array_sum(array_column($summaryNhap, 'SOLUONG')); ?> sản phẩm</span>
                </div>
                <div class="summary-stat">
                    <span class="summary-stat-label">Tổng tiền nhập</span>
                    <span class="summary-stat-value"><?php echo formatPrice($totalNhap); ?></span>
                </div>
                <div class="summary-stat">
                    <span class="summary-stat-label">Số loại sản phẩm</span>
                    <span class="summary-stat-value"><?php echo count($summaryNhap); ?> loại</span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="report-summary">
                <div style="font-size:14px; font-weight:700; margin-bottom:12px; color:var(--hippie-green);">
                    <i class="fa fa-arrow-up"></i> XUẤT HÀNG (BÁN)
                </div>
                <div class="summary-stat">
                    <span class="summary-stat-label">Tổng số lượng bán</span>
                    <span class="summary-stat-value"><?php echo array_sum(array_column($summaryXuat, 'SOLUONG')); ?> sản phẩm</span>
                </div>
                <div class="summary-stat">
                    <span class="summary-stat-label">Tổng doanh số bán</span>
                    <span class="summary-stat-value"><?php echo formatPrice($totalXuat); ?></span>
                </div>
                <div class="summary-stat">
                    <span class="summary-stat-label">Số loại sản phẩm</span>
                    <span class="summary-stat-value"><?php echo count($summaryXuat); ?> loại</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tổng hợp nhập/xuất theo SP -->
    <div class="admin-card mb-4">
        <div class="card-header">
            <i class="fa fa-table"></i> Tổng hợp nhập/xuất theo sản phẩm
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" style="font-size:13px;">
                    <thead style="background:#f0e0d0;">
                        <tr>
                            <th>Mã SP</th>
                            <th>Tên sản phẩm</th>
                            <th class="text-right">SL Nhập</th>
                            <th class="text-right">Tiền Nhập</th>
                            <th class="text-right">SL Xuất</th>
                            <th class="text-right">Tiền Xuất</th>
                            <th class="text-right">Kết quả</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $allMASP = array_unique(array_merge(
                            array_keys($summaryNhap),
                            array_keys($summaryXuat)
                        ));
                        sort($allMASP);
                        
                        foreach ($allMASP as $masp_key):
                            $nhap = $summaryNhap[$masp_key] ?? ['TENSP' => '?', 'SOLUONG' => 0, 'TONGTIEN' => 0];
                            $xuat = $summaryXuat[$masp_key] ?? ['TENSP' => '?', 'SOLUONG' => 0, 'TONGTIEN' => 0];
                            $kq_sl = $nhap['SOLUONG'] - $xuat['SOLUONG'];
                            $kq_tien = $nhap['TONGTIEN'] - $xuat['TONGTIEN'];
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($masp_key); ?></strong></td>
                            <td><?php echo htmlspecialchars($nhap['TENSP']); ?></td>
                            <td class="text-right"><?php echo $nhap['SOLUONG']; ?></td>
                            <td class="text-right"><?php echo formatPrice($nhap['TONGTIEN']); ?></td>
                            <td class="text-right"><?php echo $xuat['SOLUONG']; ?></td>
                            <td class="text-right"><?php echo formatPrice($xuat['TONGTIEN']); ?></td>
                            <td class="text-right">
                                <span style="color:<?php echo $kq_sl >= 0 ? '#28a745' : '#dc3545'; ?>; font-weight:700;">
                                    <?php echo $kq_sl; ?> / <?php echo formatPrice($kq_tien); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chi tiết nhập hàng -->
    <?php if (!empty($nhapList)): ?>
    <div class="admin-card mb-4">
        <div class="card-header">
            <i class="fa fa-arrow-down"></i> Chi tiết nhập hàng
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0" style="font-size:12px;">
                    <thead style="background:#f0e0d0;">
                        <tr>
                            <th>Ngày nhập</th>
                            <th>Phiếu nhập</th>
                            <th>NCC</th>
                            <th>SP</th>
                            <th>Size/Màu</th>
                            <th class="text-right">SL</th>
                            <th class="text-right">Giá/cái</th>
                            <th class="text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nhapList as $item): ?>
                        <tr>
                            <td><?php echo $item['NGAYNHAP']; ?></td>
                            <td><strong><?php echo htmlspecialchars($item['MAPN']); ?></strong></td>
                            <td><?php echo htmlspecialchars($item['TENNCC']); ?></td>
                            <td><?php echo htmlspecialchars($item['MASP']); ?></td>
                            <td><?php echo htmlspecialchars($item['KICHCO'] . '/' . $item['MAUSAC']); ?></td>
                            <td class="text-right"><?php echo $item['SOLUONG']; ?></td>
                            <td class="text-right"><?php echo formatPrice($item['GIANHAP']); ?></td>
                            <td class="text-right"><strong><?php echo formatPrice($item['THANHTIEN']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Chi tiết xuất hàng -->
    <?php if (!empty($xuatList)): ?>
    <div class="admin-card">
        <div class="card-header">
            <i class="fa fa-arrow-up"></i> Chi tiết xuất hàng (bán)
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0" style="font-size:12px;">
                    <thead style="background:#f0e0d0;">
                        <tr>
                            <th>Ngày bán</th>
                            <th>Hóa đơn</th>
                            <th>Khách hàng</th>
                            <th>SP</th>
                            <th>Size/Màu</th>
                            <th class="text-right">SL</th>
                            <th class="text-right">Giá/cái</th>
                            <th class="text-right">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($xuatList as $item): ?>
                        <tr>
                            <td><?php echo $item['NGAYMUA']; ?></td>
                            <td><strong><?php echo htmlspecialchars($item['MAHD']); ?></strong></td>
                            <td><?php echo htmlspecialchars($item['HOTEN']); ?></td>
                            <td><?php echo htmlspecialchars($item['MASP']); ?></td>
                            <td><?php echo htmlspecialchars($item['KICHCO'] . '/' . $item['MAUSAC']); ?></td>
                            <td class="text-right"><?php echo $item['SOLUONG']; ?></td>
                            <td class="text-right"><?php echo formatPrice($item['DONGIA']); ?></td>
                            <td class="text-right"><strong><?php echo formatPrice($item['THANHTIEN']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

</div>

<?php include "../layout/footer.php"; ?>
</body>
</html>
