<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$page = (int)($_GET["pageNumber"] ?? 1);
define("APP",15);

// Date filter for alerts
$ngay_tu = trim($_GET['ngay_tu'] ?? '');
$ngay_den = trim($_GET['ngay_den'] ?? '');

// Validate dates
if (!empty($ngay_tu) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay_tu)) $ngay_tu = '';
if (!empty($ngay_den) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay_den)) $ngay_den = '';

$msg = '';
if (!empty($_GET['success'])) {
    $msg = '<div class="alert alert-info" style="border-left:4px solid var(--hippie-brown);"><i class="fa fa-info-circle"></i> ' . htmlspecialchars($_GET['success']) . '</div>';
}

$keyword = trim($_GET["keyword"] ?? "");
if (!empty($keyword)) {
    $kw = $conn->quote('%' . $keyword . '%');
    $sql = "SELECT sp.*, dm.TENDM, COALESCE(SUM(pb.SOLUONGTONKHO),0) AS TONKHO
            FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM
            LEFT JOIN PHIENBANSP pb ON sp.MASP=pb.MASP
            WHERE sp.TENSP LIKE $kw OR sp.MASP LIKE $kw
            GROUP BY sp.MASP";
    $link = "productsAdmin.php?keyword=" . urlencode($keyword) . "&";
} else {
    $sql = "SELECT sp.*, dm.TENDM, COALESCE(SUM(pb.SOLUONGTONKHO),0) AS TONKHO
            FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM
            LEFT JOIN PHIENBANSP pb ON sp.MASP=pb.MASP
            GROUP BY sp.MASP
            ORDER BY sp.MADM, sp.MASP";
    $link = "productsAdmin.php?";
}

$rs    = getItemsPaging($sql, $conn, $link, $page, APP);
$total = runQuery(preg_replace('/ORDER BY.+$/', '', $sql), $conn)->rowCount();

// Get product alerts/warnings - WITH DATE FILTER
$alertSQL = "";
if (!empty($ngay_tu) || !empty($ngay_den)) {
    $dateWhere = "WHERE 1=1";
    if (!empty($ngay_tu) && !empty($ngay_den)) {
        $dateWhere .= " AND DATE(pn.NGAYNHAP) BETWEEN " . $conn->quote($ngay_tu) . " AND " . $conn->quote($ngay_den);
    } elseif (!empty($ngay_tu)) {
        $dateWhere .= " AND DATE(pn.NGAYNHAP) >= " . $conn->quote($ngay_tu);
    } elseif (!empty($ngay_den)) {
        $dateWhere .= " AND DATE(pn.NGAYNHAP) <= " . $conn->quote($ngay_den);
    }
    $alertSQL = $dateWhere;
}

$lowStock = runQuery("
    SELECT sp.MASP, sp.TENSP, COALESCE(SUM(pb.SOLUONGTONKHO),0) AS TONKHO, DATE(pn.NGAYNHAP) as NGAY_NHAP
    FROM SANPHAM sp
    LEFT JOIN PHIENBANSP pb ON sp.MASP=pb.MASP
    LEFT JOIN CHITIETNHAP ct ON pb.MAPB = ct.MAPB
    LEFT JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN
    $alertSQL
    GROUP BY sp.MASP, DATE(pn.NGAYNHAP)
    HAVING TONKHO <= 10 AND TONKHO > 0
    ORDER BY pn.NGAYNHAP DESC, TONKHO ASC LIMIT 50
", $conn)->fetchAll();

$outOfStock = runQuery("
    SELECT sp.MASP, sp.TENSP, COALESCE(SUM(pb.SOLUONGTONKHO),0) AS TONKHO, DATE(pn.NGAYNHAP) as NGAY_NHAP
    FROM SANPHAM sp
    LEFT JOIN PHIENBANSP pb ON sp.MASP=pb.MASP
    LEFT JOIN CHITIETNHAP ct ON pb.MAPB = ct.MAPB
    LEFT JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN
    $alertSQL
    GROUP BY sp.MASP, DATE(pn.NGAYNHAP)
    HAVING TONKHO <= 0
    ORDER BY pn.NGAYNHAP DESC, sp.MASP LIMIT 50
", $conn)->fetchAll();

$newProducts = runQuery("
    SELECT sp.MASP, sp.TENSP, COALESCE(SUM(pb.SOLUONGTONKHO),0) AS TONKHO, DATE(pn.NGAYNHAP) as NGAY_NHAP
    FROM SANPHAM sp
    LEFT JOIN PHIENBANSP pb ON sp.MASP=pb.MASP
    LEFT JOIN CHITIETNHAP ct ON pb.MAPB = ct.MAPB
    LEFT JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN
    WHERE sp.NHANXET = 'Mới' $alertSQL
    GROUP BY sp.MASP, DATE(pn.NGAYNHAP)
    ORDER BY pn.NGAYNHAP DESC, sp.MASP DESC LIMIT 50
", $conn)->fetchAll();

$noSupplier = runQuery("
    SELECT sp.MASP, sp.TENSP, COALESCE(SUM(pb.SOLUONGTONKHO),0) AS TONKHO, DATE(pn.NGAYNHAP) as NGAY_NHAP
    FROM SANPHAM sp
    LEFT JOIN PHIENBANSP pb ON sp.MASP=pb.MASP
    LEFT JOIN CHITIETNHAP ct ON pb.MAPB = ct.MAPB
    LEFT JOIN PHIEUNHAP pn ON ct.MAPN = pn.MAPN
    WHERE (sp.MANCC IS NULL OR sp.MANCC = '') $alertSQL
    GROUP BY sp.MASP, DATE(pn.NGAYNHAP)
    ORDER BY pn.NGAYNHAP DESC, sp.MASP LIMIT 50
", $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý sản phẩm - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-tags"></i> Quản lý sản phẩm
        </h4>
        <div class="d-flex gap-2">
            <a href="warehouseAdmin.php" class="btn btn-outline-warning btn-sm" title="Quản lý kho hàng">
                <i class="fa fa-cubes"></i> Quản lý kho
            </a>
            <a href="productAdd.php" class="btn-hippie btn-sm">
                <i class="fa fa-plus"></i> Thêm sản phẩm
            </a>
        </div>
    </div>

    <?php echo $msg; ?>

    <!-- DATE FILTER FOR ALERTS -->
    <form method="get" action="productsAdmin.php" class="mb-4">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label style="font-size:12px; font-weight:600; display:block;">Lọc cảnh báo theo ngày nhập</label>
            </div>
            <div class="col-md-3">
                <label style="font-size:11px; font-weight:600;">Từ ngày</label>
                <input type="date" name="ngay_tu" class="form-control form-control-sm"
                       value="<?php echo htmlspecialchars($ngay_tu); ?>">
            </div>
            <div class="col-md-3">
                <label style="font-size:11px; font-weight:600;">Đến ngày</label>
                <input type="date" name="ngay_den" class="form-control form-control-sm"
                       value="<?php echo htmlspecialchars($ngay_den); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm w-100" style="background:var(--hippie-brown); color:#fff;">
                    <i class="fa fa-filter"></i> Lọc cảnh báo
                </button>
                <?php if (!empty($ngay_tu) || !empty($ngay_den)): ?>
                <a href="productsAdmin.php" class="btn btn-sm btn-outline-secondary w-100 mt-2">Xóa bộ lọc</a>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!empty($ngay_tu) || !empty($ngay_den)): ?>
        <div class="text-muted" style="font-size:12px; margin-top:8px;">
            Hiển thị cảnh báo cho sản phẩm nhập từ <strong><?php echo htmlspecialchars($ngay_tu ?: 'đầu năm'); ?></strong> 
            đến <strong><?php echo htmlspecialchars($ngay_den ?: 'hôm nay'); ?></strong>
        </div>
        <?php endif; ?>
    </form>

    <!-- PRODUCT ALERTS -->
    <div class="row mb-4">
        <?php if (!empty($outOfStock)): ?>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="admin-card" style="border-left:4px solid #dc3545;">
                <div class="card-header" style="background:#fff5f5;">
                    <i class="fa fa-warning" style="color:#dc3545;"></i> <strong>Hết hàng</strong>
                </div>
                <div class="card-body p-3">
                    <?php foreach ($outOfStock as $item): ?>
                    <div style="font-size:12px; padding:4px 0; border-bottom:1px solid #eee;">
                        <a href="productEdit.php?MASP=<?php echo urlencode($item['MASP']); ?>"
                           style="color:#dc3545; font-weight:600;">
                            <?php echo htmlspecialchars($item['MASP']); ?>
                        </a>
                        <br><small><?php echo htmlspecialchars($item['TENSP']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($lowStock)): ?>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="admin-card" style="border-left:4px solid #f57c00;">
                <div class="card-header" style="background:#fff8f0;">
                    <i class="fa fa-exclamation-triangle" style="color:#f57c00;"></i> <strong>Sắp hết</strong>
                </div>
                <div class="card-body p-3">
                    <?php foreach ($lowStock as $item): ?>
                    <div style="font-size:12px; padding:4px 0; border-bottom:1px solid #eee;">
                        <a href="productEdit.php?MASP=<?php echo urlencode($item['MASP']); ?>"
                           style="color:#f57c00; font-weight:600;">
                            <?php echo htmlspecialchars($item['MASP']); ?> (<?php echo $item['TONKHO']; ?>)
                        </a>
                        <br><small><?php echo htmlspecialchars($item['TENSP']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($newProducts)): ?>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="admin-card" style="border-left:4px solid #28a745;">
                <div class="card-header" style="background:#f0fdf4;">
                    <i class="fa fa-check-circle" style="color:#28a745;"></i> <strong>Sản phẩm mới</strong>
                </div>
                <div class="card-body p-3">
                    <?php foreach ($newProducts as $item): ?>
                    <div style="font-size:12px; padding:4px 0; border-bottom:1px solid #eee;">
                        <a href="productEdit.php?MASP=<?php echo urlencode($item['MASP']); ?>"
                           style="color:#28a745; font-weight:600;">
                            <?php echo htmlspecialchars($item['MASP']); ?>
                        </a>
                        <br><small><?php echo htmlspecialchars($item['TENSP']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($noSupplier)): ?>
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="admin-card" style="border-left:4px solid #0066cc;">
                <div class="card-header" style="background:#f0f7ff;">
                    <i class="fa fa-user-o" style="color:#0066cc;"></i> <strong>Chưa có nhà cung cấp</strong>
                </div>
                <div class="card-body p-3">
                    <?php foreach ($noSupplier as $item): ?>
                    <div style="font-size:12px; padding:4px 0; border-bottom:1px solid #eee;">
                        <a href="productEdit.php?MASP=<?php echo urlencode($item['MASP']); ?>"
                           style="color:#0066cc; font-weight:600;">
                            <?php echo htmlspecialchars($item['MASP']); ?>
                        </a>
                        <br><small><?php echo htmlspecialchars($item['TENSP']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <!-- END ALERTS -->

    <!-- Search -->
    <form method="get" action="productsAdmin.php" class="mb-3">
        <div class="input-group" style="max-width:400px;">
            <input type="text" class="form-control form-control-sm" name="keyword"
                   placeholder="Tìm theo tên / mã SP..."
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <div class="input-group-append">
                <button class="btn btn-sm" style="background:var(--hippie-brown); color:#fff;" type="submit">
                    <i class="fa fa-search"></i>
                </button>
            </div>
        </div>
    </form>

    <div class="admin-card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="fa fa-list"></i> Danh sách sản phẩm (<?php echo $total; ?>)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width:60px;">Ảnh</th>
                            <th>Mã SP</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Giá nhập (Cost)</th>
                            <th>Giá bán</th>
                            <th>Trạng thái</th>
                            <th>Tồn kho</th>
                            <th style="width:120px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (is_array($rs)): for ($i = 0; $i < count($rs) - 1; $i++):
                            $row = $rs[$i];
                        ?>
                        <tr>
                            <td>
                                <?php 
                                $imgPath = $row['HINHCOVER'];
                                if ($imgPath && strpos($imgPath, 'http') !== 0 && strpos($imgPath, '/') !== 0) {
                                    $imgPath = '../' . $imgPath;
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($imgPath); ?>"
                                     style="width:48px; height:48px; object-fit:cover; border-radius:4px; border:1px solid #eee;"
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/48?text=Loi';">
                            </td>
                            <td style="font-weight:700; color:var(--hippie-brown); font-size:12px;">
                                <?php echo htmlspecialchars($row['MASP']); ?>
                            </td>
                            <td>
                                <a href="../product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>"
                                   target="_blank" style="font-size:13px; font-weight:600; color:#222;">
                                    <?php echo htmlspecialchars($row['TENSP']); ?>
                                </a>
                                <?php if ($row['NHANXET']): ?>
                                <span style="background:#fff3cd; color:#856404; font-size:10px; padding:1px 6px; border-radius:3px; margin-left:6px;">
                                    <?php echo htmlspecialchars($row['NHANXET']); ?>
                                </span>
                                <?php endif; ?>
                            </td>
                            <td><span style="font-size:12px;"><?php echo htmlspecialchars($row['TENDM']); ?></span></td>
                            <td style="font-size:13px; color:#555;"><?php echo formatPrice($row['GIAVON']); ?></td>
                            <td style="font-weight:700; color:var(--hippie-brown);">
                                <?php echo formatPrice($row['GIATHAPNHAT']); ?>
                            </td>
                            <td>
                                <?php 
                                    $hientrang = $row['HIENTRANG'] ?? 1;
                                    if ($hientrang == 1 || $hientrang == '1'):
                                ?>
                                    <span class="badge bg-success" title="Hiển thị trên website">
                                        <i class="fa fa-eye"></i> Hiện
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary" title="Ẩn khỏi website">
                                        <i class="fa fa-eye-slash"></i> Ẩn
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $tonkho = (int)$row['TONKHO']; ?>
                                <span style="font-weight:700; color:<?php echo $tonkho<=0?'#dc3545':($tonkho<=10?'#f57c00':'#28a745'); ?>;">
                                    <?php echo $tonkho; ?>
                                </span>
                                <?php if ($tonkho<=0): ?>
                                <small style="display:block; color:#dc3545; font-size:10px;">Hết hàng</small>
                                <?php elseif ($tonkho<=10): ?>
                                <small style="display:block; color:#f57c00; font-size:10px;">Sắp hết</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="productEdit.php?MASP=<?php echo urlencode($row['MASP']); ?>"
                                   class="btn btn-sm btn-outline-primary" title="Sửa">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form method="post" action="productDelete.php" style="display:inline;"
                                      onsubmit="return confirm('Xóa sản phẩm này?');">
                                    <input type="hidden" name="MASP" value="<?php echo htmlspecialchars($row['MASP']); ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endfor; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if (is_array($rs) && !empty($rs['page_links'])): ?>
    <div class="d-flex justify-content-center mt-3">
        <?php echo $rs['page_links']; ?>
    </div>
    <?php endif; ?>

</div>
</div>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

