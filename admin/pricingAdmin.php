<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';

// Xử lý cập nhật giá bán
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_giaban') {
    $mapb = trim($_POST['MAPB'] ?? '');
    $giaban = (int)($_POST['GIABAN'] ?? 0);
    
    if (empty($mapb) || $giaban <= 0) {
        $msg = '<div class="alert alert-danger">Mã phiên bản hoặc giá bán không hợp lệ!</div>';
    } else {
        runQuery("UPDATE PHIENBANSP SET GIABAN=:giaban WHERE MAPB=:mapb",
            $conn, [':giaban'=>$giaban,':mapb'=>$mapb]);
        $msg = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Cập nhật giá bán thành công!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý giá bán - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-layout { display:flex; min-height:100vh; }
.admin-content { flex:1; padding:24px; background:#f7f5f3; }
.pricing-table { background:white; border-radius:8px; padding:16px; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
.pricing-table table { font-size:12px; margin-bottom:0; }
.pricing-table th { background:#f0e0d0; font-weight:600; padding:10px; text-align:center; }
.pricing-table td { padding:8px; vertical-align:middle; text-align:center; }
.pricing-table td:first-child { text-align:left; }
.margin-low { color:#dc3545; font-weight:700; }
.margin-med { color:#ff8c00; font-weight:700; }
.margin-high { color:#28a745; font-weight:700; }
.price-column { background:#fff9f0; font-weight:600; }
.profit-column { background:#f0f0f0; font-weight:700; }
</style>
</head>
<body>
<div class="admin-layout">

<?php include "sidebar.php"; ?>

<div class="admin-content">
    <h4 style="font-weight:800; color:var(--hippie-brown); margin-bottom:24px;">
        <i class="fa fa-dollar"></i> Quản lý giá bán & lợi nhuận
    </h4>

    <div class="alert alert-info" style="font-size:13px;">
        <strong>Hướng dẫn:</strong> Hiển thị giá vốn từ lô nhập hàng mới nhất, giá bán hiện tại, và % lợi nhuận ước tính.
    </div>

    <!-- Tóm tắt giá -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="admin-card">
                <div class="card-body text-center">
                    <i class="fa fa-arrow-up" style="font-size:24px; color: var(--hippie-green);"></i>
                    <div style="margin-top:8px; font-size:12px; color:#888;">Lợi nhuận cao (>40%)</div>
                    <div style="font-size:20px; font-weight:800; color:var(--hippie-green);">
                        <?php 
                        $high = runQuery("SELECT COUNT(DISTINCT pb.MAPB) as c FROM PHIENBANSP pb
                            LEFT JOIN (SELECT MAPB, MAX(GIANHAP) as GIANHAP FROM CHITIETNHAP GROUP BY MAPB) cn ON pb.MAPB=cn.MAPB
                            WHERE ((pb.GIABAN - COALESCE(cn.GIANHAP,0))/COALESCE(cn.GIANHAP,1))*100 > 40", $conn)->fetch()['c'] ?? 0;
                        echo $high;
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card">
                <div class="card-body text-center">
                    <i class="fa fa-arrow-right" style="font-size:24px; color: #ff8c00;"></i>
                    <div style="margin-top:8px; font-size:12px; color:#888;">Lợi nhuận trung bình (20-40%)</div>
                    <div style="font-size:20px; font-weight:800; color:#ff8c00;">
                        <?php 
                        $med = runQuery("SELECT COUNT(DISTINCT pb.MAPB) as c FROM PHIENBANSP pb
                            LEFT JOIN (SELECT MAPB, MAX(GIANHAP) as GIANHAP FROM CHITIETNHAP GROUP BY MAPB) cn ON pb.MAPB=cn.MAPB
                            WHERE ((pb.GIABAN - COALESCE(cn.GIANHAP,0))/COALESCE(cn.GIANHAP,1))*100 BETWEEN 20 AND 40", $conn)->fetch()['c'] ?? 0;
                        echo $med;
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card">
                <div class="card-body text-center">
                    <i class="fa fa-arrow-down" style="font-size:24px; color: #dc3545;"></i>
                    <div style="margin-top:8px; font-size:12px; color:#888;">Lợi nhuận thấp (<20%)</div>
                    <div style="font-size:20px; font-weight:800; color:#dc3545;">
                        <?php 
                        $low = runQuery("SELECT COUNT(DISTINCT pb.MAPB) as c FROM PHIENBANSP pb
                            LEFT JOIN (SELECT MAPB, MAX(GIANHAP) as GIANHAP FROM CHITIETNHAP GROUP BY MAPB) cn ON pb.MAPB=cn.MAPB
                            WHERE ((pb.GIABAN - COALESCE(cn.GIANHAP,0))/COALESCE(cn.GIANHAP,1))*100 < 20", $conn)->fetch()['c'] ?? 0;
                        echo $low;
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="admin-card">
                <div class="card-body text-center">
                    <i class="fa fa-shopping-bag" style="font-size:24px; color: #6f42c1;"></i>
                    <div style="margin-top:8px; font-size:12px; color:#888;">Tổng phiên bản</div>
                    <div style="font-size:20px; font-weight:800; color:#6f42c1;">
                        <?php 
                        $total = runQuery("SELECT COUNT(*) as c FROM PHIENBANSP", $conn)->fetch()['c'] ?? 0;
                        echo $total;
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pricing-table">
        <table class="table table-sm table-striped table-hover" style="margin-bottom:0; font-size:12px;">
            <thead>
                <tr>
                    <th>Mã SP</th>
                    <th>Tên sản phẩm</th>
                    <th>Size/Màu</th>
                    <th class="price-column">Giá vốn (₫)</th>
                    <th class="price-column">Giá bán (₫)</th>
                    <th class="profit-column">Lợi nhuận (₫)</th>
                    <th class="profit-column">% Lợi nhuận</th>
                    <th>Lô nhập mới nhất</th>
                    <th>Tồn kho</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT 
                        pb.MAPB, pb.MASP, pb.TENPB, pb.KICHCO, pb.MAUSAC, pb.GIABAN, pb.SOLUONGTONKHO,
                        sp.TENSP, sp.MADM,
                        COALESCE(cn.GIANHAP, 0) as GIANHAP,
                        cn.NGAYNHAP, pn.MAPN
                    FROM PHIENBANSP pb
                    JOIN SANPHAM sp ON pb.MASP = sp.MASP
                    LEFT JOIN (
                        SELECT MAPB, MAX(GIANHAP) as GIANHAP, MAX(NGAYNHAP) as NGAYNHAP
                        FROM CHITIETNHAP ct
                        JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN
                        GROUP BY MAPB
                    ) cn ON pb.MAPB = cn.MAPB
                    LEFT JOIN PHIEUNHAP pn ON cn.NGAYNHAP = pn.NGAYNHAP
                    ORDER BY sp.TENSP, pb.KICHCO, pb.MAUSAC";

            $result = runQuery($sql, $conn)->fetchAll();

            foreach ($result as $row):
                $giaban = $row['GIABAN'] ?? 0;
                $giavon = $row['GIANHAP'] ?? 0;
                $loinhuan = $giaban - $giavon;
                $phanTramLoiNhuan = $giavon > 0 ? round(($loinhuan / $giavon) * 100, 1) : 0;
                
                if ($phanTramLoiNhuan < 20) {
                    $class = 'margin-low';
                } elseif ($phanTramLoiNhuan < 40) {
                    $class = 'margin-med';
                } else {
                    $class = 'margin-high';
                }
            ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['MASP']); ?></strong></td>
                    <td><?php echo htmlspecialchars(substr($row['TENSP'], 0, 25)); ?></td>
                    <td><?php echo htmlspecialchars($row['KICHCO'] ?? '-'); ?> / <?php echo htmlspecialchars($row['MAUSAC'] ?? '-'); ?></td>
                    <td class="price-column"><?php echo formatPrice($giavon); ?></td>
                    <td class="price-column"><?php echo formatPrice($giaban); ?></td>
                    <td class="profit-column"><?php echo formatPrice($loinhuan); ?></td>
                    <td class="profit-column <?php echo $class; ?>"><?php echo $phanTramLoiNhuan; ?>%</td>
                    <td style="font-size:11px;"><?php echo $row['NGAYNHAP'] ?? 'Chưa nhập'; ?></td>
                    <td><?php echo (int)$row['SOLUONGTONKHO']; ?></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-warning"
                                data-bs-toggle="modal" data-bs-target="#editPriceModal"
                                onclick="setEditPrice('<?php echo htmlspecialchars($row['MAPB']); ?>', '<?php echo $giaban; ?>', '<?php echo htmlspecialchars($row['TENSP']); ?>');"
                                title="Sửa giá bán">
                            <i class="fa fa-edit"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top:24px; background:#fdf9f6; padding:16px; border-radius:8px; border-left:4px solid var(--hippie-orange); font-size:12px; line-height:1.8;">
        <strong>📌 Công thức tính lợi nhuận:</strong><br>
        <code>% Lợi nhuận = (Giá bán - Giá vốn) / Giá vốn × 100%</code><br>
        <strong>Giá vốn:</strong> Lấy từ phiếu nhập hàng mới nhất cho từng phiên bản<br>
        <strong>Giá bán:</strong> Giá bán hiện tại trong hệ thống<br>
    </div>

</div>

</div>

<!-- Modal sửa giá bán -->
<div class="modal fade" id="editPriceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-edit"></i> Sửa giá bán</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                <input type="hidden" name="action" value="update_giaban">
                <div class="modal-body">
                    <div class="form-group">
                        <label><strong>Sản phẩm:</strong></label>
                        <div id="modal_tensp" style="padding:8px; background:#f9f9f9; border-radius:4px;"></div>
                    </div>
                    <div class="form-group mt-3">
                        <label><strong>Giá bán mới (₫):</strong></label>
                        <input type="number" name="GIABAN" id="modal_giaban" class="form-control" min="1" required>
                        <input type="hidden" name="MAPB" id="modal_mapb">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Huỷ</button>
                    <button type="submit" class="btn btn-hippie">
                        <i class="fa fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "../layout/footer.php"; ?>

<script>
function setEditPrice(mapb, giaban, tensp) {
    document.getElementById('modal_mapb').value = mapb;
    document.getElementById('modal_giaban').value = Number(giaban).toLocaleString('en-US');
    document.getElementById('modal_giaban').value = giaban;
    document.getElementById('modal_tensp').textContent = tensp;
}
</script>
</body>
</html>
