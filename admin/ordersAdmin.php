<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$page = (int)($_GET["pageNumber"] ?? 1);

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $mahd     = htmlspecialchars(trim($_POST['MAHD'] ?? ''));
    $trangthai = htmlspecialchars(trim($_POST['TRANGTHAI'] ?? ''));
    $allowed  = ['Chờ xử lý', 'Đang giao', 'Đã giao', 'Đã hủy'];
    if (!empty($mahd) && in_array($trangthai, $allowed)) {
        runQuery("UPDATE HOADON SET TRANGTHAI=:tt WHERE MAHD=:mahd",
                 $conn, [':tt' => $trangthai, ':mahd' => $mahd]);
    }
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}

// Delete cancelled order
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_order') {
    $mahd = htmlspecialchars(trim($_POST['MAHD'] ?? ''));
    if (!empty($mahd)) {
        $ttCheck = runQuery("SELECT TRANGTHAI FROM HOADON WHERE MAHD=:mahd", $conn, [':mahd'=>$mahd])->fetch();
        if ($ttCheck && $ttCheck['TRANGTHAI'] === 'Đã hủy') {
            runQuery("DELETE FROM CHITIETHOADON WHERE MAHD=:mahd", $conn, [':mahd'=>$mahd]);
            runQuery("DELETE FROM HOADON WHERE MAHD=:mahd", $conn, [':mahd'=>$mahd]);
        }
    }
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit();
}

$keyword = trim($_GET['keyword'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$ngay_tu = trim($_GET['ngay_tu'] ?? date('Y-m-d', strtotime('-30 days')));
$ngay_den = trim($_GET['ngay_den'] ?? date('Y-m-d'));
$sort_by = trim($_GET['sort_by'] ?? '');

// Validate dates
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay_tu)) $ngay_tu = date('Y-m-d', strtotime('-30 days'));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay_den)) $ngay_den = date('Y-m-d');

$where = "WHERE 1=1";
$params = [];
if (!empty($keyword)) {
    $kw = $conn->quote('%' . $keyword . '%');
    $where .= " AND (hd.MAHD LIKE $kw OR kh.HOTEN LIKE $kw OR hd.DIENTHOAIGIAOHANG LIKE $kw)";
}
if (!empty($filter) && in_array($filter, ['Chờ xử lý','Đang giao','Đã giao','Đã hủy'])) {
    $where .= " AND hd.TRANGTHAI = " . $conn->quote($filter);
}
// Lọc theo khoảng ngày
if (!empty($ngay_tu) && !empty($ngay_den)) {
    $where .= " AND DATE(hd.NGAYMUA) >= " . $conn->quote($ngay_tu) . " AND DATE(hd.NGAYMUA) <= " . $conn->quote($ngay_den);
}

// Điều chỉnh ORDER BY theo loại sắp xếp
$order_clause = "ORDER BY hd.NGAYMUA DESC";
if ($sort_by === 'phuong') {
    $order_clause = "ORDER BY hd.DIACHIGIAOHANG ASC, hd.NGAYMUA DESC";
} elseif ($sort_by === 'tongtien_desc') {
    $order_clause = "ORDER BY hd.TONGTIEN DESC, hd.NGAYMUA DESC";
}

$link = "ordersAdmin.php?keyword=" . urlencode($keyword) . "&filter=" . urlencode($filter) . 
        "&ngay_tu=" . urlencode($ngay_tu) . "&ngay_den=" . urlencode($ngay_den) . 
        "&sort_by=" . urlencode($sort_by) . "&";
$sql  = "SELECT hd.*, kh.HOTEN, kh.DIENTHOAI FROM HOADON hd JOIN KHACHHANG kh ON hd.MAKH=kh.MAKH $where $order_clause";
$rs   = getItemsPaging($sql, $conn, $link, $page, 15);
$total = runQuery("SELECT COUNT(*) as c FROM HOADON hd JOIN KHACHHANG kh ON hd.MAKH=kh.MAKH $where", $conn)->fetch()['c'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý đơn hàng - Hippie Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <h4 style="font-weight:800; color:var(--hippie-brown); margin-bottom:24px;">
        <i class="fa fa-file-text-o"></i> Quản lý đơn hàng (<?php echo $total; ?>)
    </h4>

    <!-- Search & Filter -->
    <form method="get" action="ordersAdmin.php" class="mb-3">
        <div class="row g-2 mb-3">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" name="keyword"
                           placeholder="Tìm mã đơn, tên khách, sđt..."
                           value="<?php echo htmlspecialchars($keyword); ?>">
                    <button class="btn" style="background:var(--hippie-brown); color:#fff;" type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-2">
                <select name="filter" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">-- Tất cả trạng thái --</option>
                    <?php foreach (['Chờ xử lý', 'Đang giao', 'Đã giao', 'Đã hủy'] as $tt): ?>
                    <option value="<?php echo $tt; ?>" <?php echo ($filter==$tt)?'selected':''; ?>>
                        <?php echo $tt; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="ngay_tu" class="form-control form-control-sm"
                       value="<?php echo htmlspecialchars($ngay_tu); ?>" placeholder="Từ ngày">
            </div>
            <div class="col-md-2">
                <input type="date" name="ngay_den" class="form-control form-control-sm"
                       value="<?php echo htmlspecialchars($ngay_den); ?>" placeholder="Đến ngày">
            </div>
            <div class="col-md-2">
                <select name="sort_by" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">-- Sắp xếp --</option>
                    <option value="phuong" <?php echo ($sort_by==='phuong')?'selected':''; ?>>Theo phường</option>
                    <option value="tongtien_desc" <?php echo ($sort_by==='tongtien_desc')?'selected':''; ?>>Tổng tiền cao nhất</option>
                </select>
            </div>
            <?php if (!empty($keyword) || !empty($filter) || $ngay_tu !== date('Y-m-d', strtotime('-30 days')) || $ngay_den !== date('Y-m-d') || !empty($sort_by)): ?>
            <div class="col-md-1">
                <a href="ordersAdmin.php" class="btn btn-sm btn-outline-secondary w-100">Xóa bộ lọc</a>
            </div>
            <?php endif; ?>
        </div>
    </form>

    <div class="admin-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>SĐT</th>
                            <th>Ngày mua</th>
                            <th>Tổng tiền</th>
                            <th>Ghi chú</th>
                            <th style="width:160px;">Trạng thái</th>
                            <th style="width:120px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (is_array($rs)): for ($i = 0; $i < count($rs) - 1; $i++):
                            $hd = $rs[$i];
                            $badgeClass = [
                                'Chờ xử lý' => 'badge-cho-xu-ly',
                                'Đang giao' => 'badge-dang-giao',
                                'Đã giao'   => 'badge-da-giao',
                                'Đã hủy'    => 'badge-huy',
                            ][$hd['TRANGTHAI']] ?? 'badge-cho-xu-ly';
                        ?>
                        <tr>
                            <td style="font-weight:700; color:var(--hippie-brown);"><?php echo htmlspecialchars($hd['MAHD']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($hd['HOTEN']); ?>
                                <br>
                                <small class="text-muted" style="font-size:11px;"><?php echo htmlspecialchars($hd['DIACHIGIAOHANG']); ?></small>
                            </td>
                            <td style="font-size:13px;"><?php echo htmlspecialchars($hd['DIENTHOAIGIAOHANG']); ?></td>
                            <td><?php echo $hd['NGAYMUA']; ?></td>
                            <td style="font-weight:700;"><?php echo formatPrice($hd['TONGTIEN']); ?></td>
                            <td style="font-size:12px; color:#888;"><?php echo htmlspecialchars($hd['GHICHU'] ?? ''); ?></td>
                            <td>
                                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="MAHD" value="<?php echo htmlspecialchars($hd['MAHD']); ?>">
                                    <div class="input-group input-group-sm">
                                        <select name="TRANGTHAI" class="form-control form-control-sm">
                                            <?php foreach (['Chờ xử lý','Đang giao','Đã giao','Đã hủy'] as $tt): ?>
                                            <option value="<?php echo $tt; ?>" <?php echo ($hd['TRANGTHAI']==$tt)?'selected':''; ?>>
                                                <?php echo $tt; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-sm" style="background:var(--hippie-brown); color:#fff;">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex" style="gap:4px;">
                                    <a href="../order-detail.php?mahd=<?php echo urlencode($hd['MAHD']); ?>"
                                       target="_blank"
                                       class="btn btn-sm"
                                       style="background:#e8f4f8; color:#1a7fa8; font-size:11px; padding:3px 8px; border:1px solid #b8dcec; border-radius:4px;"
                                       title="Xem chi tiết đơn hàng">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <?php if ($hd['TRANGTHAI'] === 'Đã hủy'): ?>
                                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;"
                                          onsubmit="return confirm('Xóa vĩnh viễn đơn hàng <?php echo addslashes(htmlspecialchars($hd['MAHD'])); ?>?');">
                                        <input type="hidden" name="action" value="delete_order">
                                        <input type="hidden" name="MAHD" value="<?php echo htmlspecialchars($hd['MAHD']); ?>">
                                        <button type="submit" class="btn btn-sm"
                                            style="background:#fff0f0; color:#c0392b; font-size:11px; padding:3px 8px; border:1px solid #f5c6cb; border-radius:4px;"
                                            title="Xóa đơn hàng đã hủy">
                                            <i class="fa fa-trash-o"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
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

