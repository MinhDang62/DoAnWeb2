<?php require_once __DIR__ . "/../myFunction.php"; requireAdmin(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - Hippie Dashboard</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-layout { display:flex; min-height:100vh; }
.admin-content { flex:1; padding:24px; background:#f7f5f3; }
.dashboard-title { font-weight:800; color:var(--hippie-brown); margin:0; }
.dashboard-subtitle { font-size:13px; color:#888; }
.stat-card-pro { background:white; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.04); display:flex; align-items:center; height:100%; }
.stat-card-pro .icon { width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:24px; margin-right:16px; }
.stat-card-pro .info h5 { font-size:13px; color:#666; text-transform:uppercase; margin-bottom:4px; font-weight:600; }
.stat-card-pro .info h3 { font-size:24px; font-weight:800; color:#222; margin:0; }
.revenue-card { background:linear-gradient(135deg, #8b5a2b, #6b4226); color:white; border-radius:12px; padding:24px; box-shadow:0 4px 15px rgba(139, 90, 43, 0.3); }
.revenue-card .title { font-size:14px; text-transform:uppercase; font-weight:600; opacity:0.9; margin-bottom:8px; }
.revenue-card .amount { font-size:36px; font-weight:900; margin:0; }
.revenue-card .sub-stat { margin-top:20px; padding-top:20px; border-top:1px solid rgba(255,255,255,0.2); display:flex; justify-content:space-between; }
.revenue-card .sub-stat > div { text-align:center; }
.revenue-card .sub-stat h6 { font-size:12px; opacity:0.8; margin-bottom:4px; }
.revenue-card .sub-stat h4 { font-size:18px; font-weight:700; margin:0; }
.chart-container { background:white; border-radius:12px; padding:20px; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
</style>
<!-- Thêm Chart.js để vẽ biểu đồ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="admin-layout">

<?php include "sidebar.php"; ?>

<div class="admin-content">
    <?php
    $conn = connectDB();
    $totalSP  = runQuery("SELECT COUNT(*) as c FROM SANPHAM", $conn)->fetch()['c'];
    $totalKH  = runQuery("SELECT COUNT(*) as c FROM KHACHHANG WHERE VAITRO='user'", $conn)->fetch()['c'];
    $totalHD  = runQuery("SELECT COUNT(*) as c FROM HOADON", $conn)->fetch()['c'];
    
    // Tổng số đơn chưa xử lý
    $pendingOrders = runQuery("SELECT COUNT(*) as c FROM HOADON WHERE TRANGTHAI='Chờ xử lý'", $conn)->fetch()['c'];

    // Doanh thu và Lợi nhuận
    $doanhThuTotal = runQuery("SELECT SUM(TONGTIEN) as s FROM HOADON WHERE TRANGTHAI='Đã giao'", $conn)->fetch()['s'] ?? 0;
    
    // Fix: Tính lợi nhuận từ CHITIETNHAP (có GIANHAP) JOIN với CHITIETHOADON
    $loiNhuanTotal = runQuery(
        "SELECT SUM((ct.DONGIA - COALESCE(ctn.GIANHAP, 0)) * ct.SOLUONG) as profit
         FROM CHITIETHOADON ct
         JOIN HOADON hd ON ct.MAHD = hd.MAHD
         JOIN PHIENBANSP pb ON ct.MAPB = pb.MAPB
         LEFT JOIN (
            SELECT MAPB, MAX(GIANHAP) as GIANHAP FROM CHITIETNHAP GROUP BY MAPB
         ) ctn ON pb.MAPB = ctn.MAPB
         WHERE hd.TRANGTHAI='Đã giao'",
        $conn
    )->fetch()['profit'] ?? 0;
    
    // Doanh thu tháng này
    $thisMonth = date('Y-m');
    $dtThangNay = runQuery("SELECT SUM(TONGTIEN) as s FROM HOADON WHERE TRANGTHAI='Đã giao' AND NGAYMUA LIKE :tm", $conn, [':tm' => "$thisMonth%"])->fetch()['s'] ?? 0;

    // Doanh thu hôm nay
    $today = date('Y-m-d');
    $dtHomNay = runQuery("SELECT SUM(TONGTIEN) as s FROM HOADON WHERE TRANGTHAI='Đã giao' AND NGAYMUA LIKE :td", $conn, [':td' => "$today%"])->fetch()['s'] ?? 0;

    // Lấy dữ liệu biểu đồ (doanh thu 7 ngày qua)
    $chartLabels = [];
    $chartData = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = date('Y-m-d', strtotime("-$i days"));
        $chartLabels[] = date('d/m', strtotime($d));
        $val = runQuery("SELECT SUM(TONGTIEN) as s FROM HOADON WHERE TRANGTHAI='Đã giao' AND NGAYMUA LIKE :d", $conn, [':d' => "$d%"])->fetch()['s'] ?? 0;
        $chartData[] = $val;
    }

    $recentOrders = runQuery(
        "SELECT hd.MAHD, kh.HOTEN, hd.NGAYMUA, hd.TONGTIEN, hd.TRANGTHAI
         FROM HOADON hd JOIN KHACHHANG kh ON hd.MAKH=kh.MAKH
         ORDER BY hd.NGAYMUA DESC LIMIT 6",
        $conn
    )->fetchAll();
    ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="dashboard-title"><i class="fa fa-bar-chart"></i> Bảng điều khiển kinh doanh</h4>
            <div class="dashboard-subtitle">Cập nhật: <?php echo date("d/m/Y H:i"); ?></div>
        </div>
        <a href="reports.php" class="btn btn-sm" style="background:#8b5a2b; color:white;"><i class="fa fa-download"></i> Tải báo cáo</a>
    </div>

    <!-- Hàng Doanh thu chính -->
    <div class="row mb-4">
        <div class="col-md-5">
            <div class="revenue-card">
                <div class="title">Tổng doanh thu cửa hàng</div>
                <div class="amount"><?php echo formatPrice($doanhThuTotal); ?></div>
                <div style="font-size:16px; font-weight:600; margin-top:8px; color:#f0d7bb;">
                    Lợi nhuận gộp: <?php echo formatPrice($loiNhuanTotal); ?>
                </div>
                <div class="sub-stat">
                    <div>
                        <h6>Hôm nay</h6>
                        <h4><?php echo formatPrice($dtHomNay); ?></h4>
                    </div>
                    <div>
                        <h6>Tháng này</h6>
                        <h4><?php echo formatPrice($dtThangNay); ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="chart-container h-100">
                <h6 style="color:#555; text-transform:uppercase; font-size:12px; font-weight:700; margin-bottom:15px;">Biểu đồ doanh thu (7 ngày)</h6>
                <div style="height: 180px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Hàng Số liệu thống kê -->
    <div class="row mb-4">
        <div class="col-6 col-lg-3 mb-3 mb-lg-0">
            <div class="stat-card-pro">
                <div class="icon" style="background:#fdf5f0; color:#e67e22;"><i class="fa fa-shopping-cart"></i></div>
                <div class="info">
                    <h5>Đơn hàng chờ</h5>
                    <h3 style="color:#e67e22;"><?php echo $pendingOrders; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3 mb-lg-0">
            <div class="stat-card-pro">
                <div class="icon" style="background:#e8f4fd; color:#3498db;"><i class="fa fa-list-alt"></i></div>
                <div class="info">
                    <h5>Tổng đơn hàng</h5>
                    <h3><?php echo $totalHD; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-pro">
                <div class="icon" style="background:#eefaf1; color:#2ecc71;"><i class="fa fa-archive"></i></div>
                <div class="info">
                    <h5>Sản phẩm</h5>
                    <h3><?php echo $totalSP; ?></h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card-pro">
                <div class="icon" style="background:#f9ebef; color:#e74c3c;"><i class="fa fa-users"></i></div>
                <div class="info">
                    <h5>Khách hàng</h5>
                    <h3><?php echo $totalKH; ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Đơn hàng gần đây -->
    <div class="admin-card">
        <div class="card-header d-flex justify-content-between align-items-center bg-white" style="border-bottom:1px solid #f0f0f0;">
            <span style="font-weight:700; color:#333;"><i class="fa fa-history"></i> Giao dịch gần đây</span>
            <a href="ordersAdmin.php" style="font-size:13px; color:#3498db; font-weight:600;">Xem tất cả <i class="fa fa-angle-right"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:14px;">
                    <thead style="background:#fdfdfd;">
                        <tr>
                            <th class="border-0">Mã đơn</th>
                            <th class="border-0">Khách hàng</th>
                            <th class="border-0">Thời gian</th>
                            <th class="border-0">Tổng tiền</th>
                            <th class="border-0 text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="5" class="text-center py-4">Chưa có giao dịch nào</td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentOrders as $hd):
                            $badgeClass = [
                                'Chờ xử lý' => 'badge-cho-xu-ly',
                                'Đang giao' => 'badge-dang-giao',
                                'Đã giao'   => 'badge-da-giao',
                                'Đã hủy'    => 'badge-huy',
                            ][$hd['TRANGTHAI']] ?? 'badge-cho-xu-ly';
                        ?>
                        <tr>
                            <td style="font-weight:700; color:#8b5a2b;"><?php echo htmlspecialchars($hd['MAHD']); ?></td>
                            <td style="font-weight:500; color:#444;"><?php echo htmlspecialchars($hd['HOTEN']); ?></td>
                            <td style="color:#666;"><?php echo date("d/m/Y H:i", strtotime($hd['NGAYMUA'])); ?></td>
                            <td style="font-weight:700; color:#2c3e50;"><?php echo formatPrice($hd['TONGTIEN']); ?></td>
                            <td class="text-center"><span class="badge-status <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($hd['TRANGTHAI']); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/popperjs/popper.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
// Vẽ biểu đồ doanh thu
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chartLabels); ?>,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: <?php echo json_encode($chartData); ?>,
            borderColor: '#8b5a2b',
            backgroundColor: 'rgba(139, 90, 43, 0.1)',
            borderWidth: 2,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#8b5a2b',
            pointRadius: 4,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.raw || 0;
                        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        if (value >= 1000000) return (value / 1000000) + 'Tr';
                        if (value >= 1000) return (value / 1000) + 'k';
                        return value;
                    }
                }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});
</script>
</body>
</html>
