<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();

// Filter values
$month = (int)($_GET['month'] ?? date('m'));
$year  = (int)($_GET['year']  ?? date('Y'));
if ($month < 1 || $month > 12) $month = (int)date('m');
if ($year  < 2020 || $year > 2035) $year  = (int)date('Y');
$monthStr = sprintf('%04d-%02d', $year, $month);

// Stats for selected month
$totalOrds   = runQuery("SELECT COUNT(*) AS c FROM HOADON WHERE DATE_FORMAT(NGAYMUA,'%Y-%m')=:ym",
                         $conn, [':ym' => $monthStr])->fetch()['c'];
$totalDel    = runQuery("SELECT COUNT(*) AS c FROM HOADON WHERE DATE_FORMAT(NGAYMUA,'%Y-%m')=:ym AND TRANGTHAI='Đã giao'",
                         $conn, [':ym' => $monthStr])->fetch()['c'];
$totalCancel = runQuery("SELECT COUNT(*) AS c FROM HOADON WHERE DATE_FORMAT(NGAYMUA,'%Y-%m')=:ym AND TRANGTHAI='Đã hủy'",
                         $conn, [':ym' => $monthStr])->fetch()['c'];
$totalRev    = runQuery("SELECT SUM(TONGTIEN) AS s FROM HOADON WHERE DATE_FORMAT(NGAYMUA,'%Y-%m')=:ym AND TRANGTHAI='Đã giao'",
                         $conn, [':ym' => $monthStr])->fetch()['s'] ?? 0;
$totalAll    = runQuery("SELECT SUM(TONGTIEN) AS s FROM HOADON WHERE DATE_FORMAT(NGAYMUA,'%Y-%m')=:ym",
                         $conn, [':ym' => $monthStr])->fetch()['s'] ?? 0;

// Orders for this month (all statuses)
$orders = runQuery(
    "SELECT hd.*, kh.HOTEN, kh.DIENTHOAI AS DTKH
     FROM HOADON hd
     JOIN KHACHHANG kh ON hd.MAKH = kh.MAKH
     WHERE DATE_FORMAT(hd.NGAYMUA,'%Y-%m') = :ym
     ORDER BY hd.NGAYMUA DESC, hd.MAHD DESC",
    $conn, [':ym' => $monthStr]
)->fetchAll();

// 12-month rolling summary
$monthlySummary = runQuery(
    "SELECT DATE_FORMAT(NGAYMUA,'%Y-%m') AS thang,
            COUNT(*) AS so_don,
            SUM(TONGTIEN) AS tong_thu,
            SUM(CASE WHEN TRANGTHAI='Đã giao' THEN TONGTIEN ELSE 0 END) AS dt_hoantat,
            SUM(CASE WHEN TRANGTHAI='Đã hủy'  THEN 1         ELSE 0 END) AS da_huy
     FROM HOADON
     WHERE NGAYMUA >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
     GROUP BY DATE_FORMAT(NGAYMUA,'%Y-%m')
     ORDER BY thang DESC",
    $conn
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Phiếu thu hàng tháng - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-layout { display:flex; min-height:100vh; }
.admin-content { flex:1; padding:24px; background:#f7f5f3; }
@media print {
    .admin-sidebar, .no-print { display:none !important; }
    .admin-content { padding:12px !important; }
    body { background:#fff !important; }
}
</style>
</head>
<body>
<div class="admin-layout">

<?php include "sidebar.php"; ?>

<div class="admin-content">

    <!-- Page heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-file-text"></i> Phiếu Thu Hàng Tháng
        </h4>
        <button onclick="window.print()" class="btn btn-sm no-print"
                style="background:var(--hippie-brown); color:#fff; border-radius:6px;">
            <i class="fa fa-print"></i> In báo cáo
        </button>
    </div>

    <!-- Month / Year filter -->
    <div class="admin-card mb-4 no-print">
        <div class="card-body">
            <form method="get" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
                  class="form-inline flex-wrap" style="gap:8px;">
                <label style="font-size:14px; font-weight:600; margin-right:8px;">Chọn kỳ báo cáo:</label>
                <select name="month" class="form-control form-control-sm" style="width:120px;">
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                    <option value="<?php echo $m; ?>" <?php echo $m === $month ? 'selected' : ''; ?>>
                        Tháng <?php echo $m; ?>
                    </option>
                    <?php endfor; ?>
                </select>
                <select name="year" class="form-control form-control-sm" style="width:90px;">
                    <?php for ($y = (int)date('Y'); $y >= 2023; $y--): ?>
                    <option value="<?php echo $y; ?>" <?php echo $y === $year ? 'selected' : ''; ?>>
                        <?php echo $y; ?>
                    </option>
                    <?php endfor; ?>
                </select>
                <button type="submit" class="btn btn-sm"
                        style="background:var(--hippie-brown); color:#fff; border-radius:6px;">
                    <i class="fa fa-search"></i> Xem
                </button>
            </form>
        </div>
    </div>

    <!-- Period heading (visible on print) -->
    <div style="text-align:center; margin-bottom:20px;">
        <h5 style="font-weight:700; color:var(--hippie-brown);">
            Báo Cáo Phiếu Thu — Tháng <?php echo $month; ?>/<?php echo $year; ?>
        </h5>
        <small style="color:#888;">Xuất lúc: <?php echo date('d/m/Y H:i'); ?></small>
    </div>

    <!-- Stat cards -->
    <div class="row mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fdf5f0;">
                    <i class="fa fa-file-text-o" style="color:var(--hippie-orange);"></i>
                </div>
                <div class="stat-value"><?php echo $totalOrds; ?></div>
                <div class="stat-label">Tổng đơn hàng</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#f0fff5;">
                    <i class="fa fa-check-circle" style="color:var(--hippie-green);"></i>
                </div>
                <div class="stat-value"><?php echo $totalDel; ?></div>
                <div class="stat-label">Đã giao</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff5f5;">
                    <i class="fa fa-times-circle" style="color:#e74c3c;"></i>
                </div>
                <div class="stat-value"><?php echo $totalCancel; ?></div>
                <div class="stat-label">Đã hủy</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fdf5f0;">
                    <i class="fa fa-money" style="color:var(--hippie-orange);"></i>
                </div>
                <div class="stat-value" style="font-size:15px; color:var(--hippie-orange);">
                    <?php echo formatPrice($totalRev); ?>
                </div>
                <div class="stat-label">Doanh thu (đã giao)</div>
            </div>
        </div>
    </div>

    <!-- Revenue summary box -->
    <div class="admin-card mb-4">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4 border-right mb-3 mb-md-0">
                    <div style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:6px;">
                        Tổng thu tháng <?php echo $month; ?>/<?php echo $year; ?>
                    </div>
                    <div style="font-size:24px; font-weight:900; color:var(--hippie-brown);">
                        <?php echo formatPrice($totalAll); ?>
                    </div>
                    <small style="color:#aaa;">(bao gồm mọi trạng thái)</small>
                </div>
                <div class="col-md-4 border-right mb-3 mb-md-0">
                    <div style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:6px;">
                        Doanh thu hoàn tất
                    </div>
                    <div style="font-size:24px; font-weight:900; color:var(--hippie-green);">
                        <?php echo formatPrice($totalRev); ?>
                    </div>
                    <small style="color:#aaa;">(chỉ đơn "Đã giao")</small>
                </div>
                <div class="col-md-4">
                    <div style="font-size:12px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:6px;">
                        Tỉ lệ hoàn tất
                    </div>
                    <div style="font-size:24px; font-weight:900; color:#0070c9;">
                        <?php echo $totalOrds > 0 ? round($totalDel / $totalOrds * 100) . '%' : '—'; ?>
                    </div>
                    <small style="color:#aaa;">(<?php echo $totalDel; ?> / <?php echo $totalOrds; ?> đơn)</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Order list for selected month -->
    <div class="admin-card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>
                <i class="fa fa-list"></i>
                Danh sách phiếu thu — Tháng <?php echo $month; ?>/<?php echo $year; ?>
            </span>
            <span style="font-size:13px; color:#888;"><?php echo count($orders); ?> đơn</span>
        </div>
        <div class="card-body p-0">
            <?php if (empty($orders)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa fa-inbox" style="font-size:48px; opacity:.25;"></i>
                <p class="mt-3">Không có đơn hàng nào trong tháng <?php echo $month; ?>/<?php echo $year; ?>.</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th style="width:36px;">#</th>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>SĐT giao hàng</th>
                            <th>Ngày mua</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th class="no-print" style="width:80px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $stt = 1; foreach ($orders as $hd):
                            $badgeClass = [
                                'Chờ xử lý' => 'badge-cho-xu-ly',
                                'Đang giao'  => 'badge-dang-giao',
                                'Đã giao'    => 'badge-da-giao',
                                'Đã hủy'     => 'badge-huy',
                            ][$hd['TRANGTHAI']] ?? 'badge-cho-xu-ly';
                        ?>
                        <tr>
                            <td style="color:#aaa;"><?php echo $stt++; ?></td>
                            <td style="font-weight:700; color:var(--hippie-brown);">
                                <?php echo htmlspecialchars($hd['MAHD']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($hd['HOTEN']); ?>
                                <?php if (!empty($hd['DIACHIGIAOHANG'])): ?>
                                <br><small class="text-muted" style="font-size:11px;">
                                    <?php echo htmlspecialchars($hd['DIACHIGIAOHANG']); ?>
                                </small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($hd['DIENTHOAIGIAOHANG']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($hd['NGAYMUA'])); ?></td>
                            <td style="font-weight:700;"><?php echo formatPrice($hd['TONGTIEN']); ?></td>
                            <td>
                                <span class="badge-status <?php echo $badgeClass; ?>">
                                    <?php echo htmlspecialchars($hd['TRANGTHAI']); ?>
                                </span>
                            </td>
                            <td class="no-print">
                                <a href="../order-detail.php?mahd=<?php echo urlencode($hd['MAHD']); ?>"
                                   target="_blank"
                                   class="btn btn-sm"
                                   style="background:#3a1f0d; color:#fff; font-size:12px;
                                          font-weight:600; border:2px solid #3a1f0d;
                                          border-radius:6px; padding:5px 12px;
                                          white-space:nowrap;"
                                   title="Xem phiếu thu">
                                    <i class="fa fa-eye"></i> Xem
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot style="background:#faf8f6; font-weight:700; border-top:2px solid #e8e4e0;">
                        <tr>
                            <td colspan="5" style="text-align:right; padding:12px 16px; color:#555;">
                                Tổng tiền tháng <?php echo $month; ?>/<?php echo $year; ?>:
                            </td>
                            <td style="padding:12px 16px; font-size:15px; color:var(--hippie-orange);">
                                <?php echo formatPrice($totalAll); ?>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 12-month rolling summary -->
    <?php if (!empty($monthlySummary)): ?>
    <div class="admin-card">
        <div class="card-header">
            <i class="fa fa-bar-chart"></i> Tổng hợp 12 tháng gần nhất
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th style="text-align:center;">Số đơn</th>
                            <th style="text-align:right;">Tổng thu</th>
                            <th style="text-align:right;">Doanh thu hoàn tất</th>
                            <th style="text-align:center;">Đã hủy</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($monthlySummary as $row):
                            [$y2, $m2] = explode('-', $row['thang']);
                            $isCurrent = ($row['thang'] === $monthStr);
                        ?>
                        <tr style="<?php echo $isCurrent ? 'background:#fdf5f0; font-weight:700;' : ''; ?>">
                            <td>
                                Tháng <?php echo (int)$m2; ?>/<?php echo $y2; ?>
                                <?php if ($isCurrent): ?>
                                <small style="color:var(--hippie-orange); font-size:11px; margin-left:6px;">
                                    (đang xem)
                                </small>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;"><?php echo $row['so_don']; ?></td>
                            <td style="text-align:right;"><?php echo formatPrice($row['tong_thu']); ?></td>
                            <td style="text-align:right; color:var(--hippie-green); font-weight:600;">
                                <?php echo formatPrice($row['dt_hoantat']); ?>
                            </td>
                            <td style="text-align:center; color:<?php echo $row['da_huy'] > 0 ? '#e74c3c' : '#aaa'; ?>;">
                                <?php echo $row['da_huy']; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /admin-content -->
</div><!-- /admin-layout -->

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

