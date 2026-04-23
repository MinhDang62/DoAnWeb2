<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';

// MAPPING: MỖI NCC CHỈ NHẬP LOẠI SẢN PHẨM NHẤT ĐỊNH
$nccAllowedSP = [
    'NCC001' => ['AT001','AT002','AT003','AT004'],  // Áo thun
    'NCC002' => ['AS001','AS002','AS003'],           // Áo sơ mi
    'NCC003' => ['QD001','QD002','QJ001','QJ002','QS001','QS002'], // Quần
    'NCC004' => ['AK001','AK002','AP001','AP002'],  // Áo khoác, polo
    'NCC005' => ['AL001','AL002','AL003','AL004'],  // Hoodie, len
    'NCC006' => ['QS001','QS002','PK001','PK002'],  // Short, phụ kiện
    'NCC007' => ['BD001','BD002','BD003','BD004']   // Bộ đồ
];

// Xử lý thêm phiếu nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_phieu') {
    $mapn    = 'PN' . date('YmdHis');
    $mancc   = trim($_POST['MANCC'] ?? '');
    $ngay    = trim($_POST['NGAYNHAP'] ?? date('Y-m-d'));
    $ghichu  = trim($_POST['GHICHU'] ?? '');
    $mapbs   = $_POST['MAPB'] ?? [];
    $soluongs= $_POST['SOLUONG'] ?? [];
    $gianhaps= $_POST['GIANHAP'] ?? [];

    // Validate ngày
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ngay)) {
        $msg = '<div class="alert alert-danger">Ngày nhập không hợp lệ!</div>';
    } elseif (strtotime($ngay) > time()) {
        $msg = '<div class="alert alert-danger">Ngày nhập không được trong tương lai!</div>';
    } elseif (empty($mancc) || empty($mapbs)) {
        $msg = '<div class="alert alert-danger">Vui lòng chọn nhà cung cấp và ít nhất 1 sản phẩm.</div>';
    } else {
        // KIỂM ĐỊNH: SẢN PHẨM PHẢI THUỘC VÀO DANH SÁCH CHO PHÉP CỦA NCC
        $allowedMASP = $nccAllowedSP[$mancc] ?? [];
        $validError = false;
        
        foreach ($mapbs as $i => $mapb) {
            if (!empty($mapb)) {
                // Lấy MASP từ MAPB
                $pbInfo = runQuery("SELECT MASP FROM PHIENBANSP WHERE MAPB=:mapb", $conn, [':mapb'=>$mapb])->fetch();
                $masp = $pbInfo['MASP'] ?? '';
                
                // Kiểm tra xem sản phẩm này có được phép nhập không
                if (!in_array($masp, $allowedMASP)) {
                    $msg = '<div class="alert alert-danger"><strong>Lỗi:</strong> NCC ' . htmlspecialchars($mancc) . ' không được phép nhập sản phẩm ' . htmlspecialchars($masp) . '!</div>';
                    $validError = true;
                    break;
                }
                
                // Kiểm tra giá nhập bắt buộc nếu có sản phẩm được chọn
                $gn = (int)($gianhaps[$i] ?? 0);
                if ($gn <= 0) {
                    $msg = '<div class="alert alert-danger"><strong>Lỗi:</strong> Giá nhập bắt buộc phải > 0 cho dòng ' . ($i+1) . '!</div>';
                    $validError = true;
                    break;
                }
            }
        }
        
        if (!$validError) {
            runQuery("INSERT INTO PHIEUNHAP (MAPN,MANCC,NGAYNHAP,GHICHU) VALUES (:mapn,:mancc,:ngay,:ghichu)",
                $conn, [':mapn'=>$mapn,':mancc'=>$mancc,':ngay'=>$ngay,':ghichu'=>$ghichu]);

            foreach ($mapbs as $i => $mapb) {
                $sl = max(0, (int)($soluongs[$i] ?? 0));
                $gn = max(0, (int)($gianhaps[$i] ?? 0));
                if ($sl > 0 && !empty($mapb)) {
                    runQuery("INSERT INTO CHITIETNHAP (MAPN,MAPB,SOLUONG,GIANHAP) VALUES (:mapn,:mapb,:sl,:gn)",
                        $conn, [':mapn'=>$mapn,':mapb'=>$mapb,':sl'=>$sl,':gn'=>$gn]);
                    // Cập nhật tồn kho
                    runQuery("UPDATE PHIENBANSP SET SOLUONGTONKHO=SOLUONGTONKHO+:sl WHERE MAPB=:mapb",
                        $conn, [':sl'=>$sl,':mapb'=>$mapb]);
                }
            }
            header("Location: warehouseAdmin.php?success=add"); exit();
        }
    }
}

// Xóa phiếu nhập (chỉ xóa nháp)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_phieu') {
    $mapn = trim($_POST['MAPN'] ?? '');
    if (!empty($mapn)) {
        $check = runQuery("SELECT TRANGTHAI FROM PHIEUNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn])->fetch();
        if ($check && $check['TRANGTHAI'] === 'Nháp') {
            // Hoàn lại tồn kho
            $chitiet = runQuery("SELECT MAPB, SOLUONG FROM CHITIETNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn])->fetchAll();
            foreach ($chitiet as $ct) {
                runQuery("UPDATE PHIENBANSP SET SOLUONGTONKHO=SOLUONGTONKHO-:sl WHERE MAPB=:mapb AND SOLUONGTONKHO>=:sl",
                    $conn, [':sl'=>$ct['SOLUONG'],':mapb'=>$ct['MAPB']]);
            }
            runQuery("DELETE FROM CHITIETNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn]);
            runQuery("DELETE FROM PHIEUNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn]);
            header("Location: warehouseAdmin.php?success=delete"); exit();
        } else {
            $msg = '<div class="alert alert-danger">Chỉ có thể xóa phiếu ở trạng thái "Nháp"!</div>';
        }
    }
}

// Hoàn thành phiếu nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'complete_phieu') {
    $mapn = trim($_POST['MAPN'] ?? '');
    if (!empty($mapn)) {
        $check = runQuery("SELECT TRANGTHAI FROM PHIEUNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn])->fetch();
        if ($check && $check['TRANGTHAI'] === 'Nháp') {
            runQuery("UPDATE PHIEUNHAP SET TRANGTHAI='Hoàn thành' WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn]);
            header("Location: warehouseAdmin.php?success=complete"); exit();
        }
    }
}

if (isset($_GET['success'])) {
    $msgs = ['add'=>'Tạo phiếu nhập thành công! Tồn kho đã được cập nhật.','delete'=>'Đã xóa phiếu nhập và hoàn lại tồn kho.','complete'=>'Đã hoàn thành phiếu nhập!'];
    $msg = '<div class="alert alert-success">' . ($msgs[$_GET['success']] ?? '') . '</div>';
}

// Lọc theo NCC & tìm kiếm
$filterNCC = trim($_GET['mancc'] ?? '');
$searchPNKey = trim($_GET['search_pn'] ?? '');
$filterTrangthai = trim($_GET['trangthai'] ?? '');
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo = trim($_GET['date_to'] ?? '');

// Mặc định: 5 tháng gần đây nếu không chỉ định
if (empty($dateFrom)) {
    $dateFrom = date('Y-m-d', strtotime('-5 months'));
}
if (empty($dateTo)) {
    $dateTo = date('Y-m-d');
}

// Validate ngày
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $dateFrom = date('Y-m-d', strtotime('-5 months'));
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $dateTo = date('Y-m-d');
}

// Đảm bảo dateFrom <= dateTo
if (strtotime($dateFrom) > strtotime($dateTo)) {
    $temp = $dateFrom;
    $dateFrom = $dateTo;
    $dateTo = $temp;
}

$where = "WHERE pn.NGAYNHAP BETWEEN '" . $dateFrom . "' AND '" . $dateTo . "'";
if (!empty($filterNCC)) {
    $where .= " AND pn.MANCC = " . $conn->quote($filterNCC);
}
if (!empty($searchPNKey)) {
    $where .= " AND pn.MAPN LIKE " . $conn->quote('%' . $searchPNKey . '%');
}
if (!empty($filterTrangthai)) {
    $where .= " AND pn.TRANGTHAI = " . $conn->quote($filterTrangthai);
}

// Load phiếu nhập
$phieuList = runQuery(
    "SELECT 
        pn.MAPN, pn.MANCC, pn.NGAYNHAP, pn.GHICHU, pn.TRANGTHAI,
        ncc.TENNCC, 
        COUNT(ct.MAPB) as SODONG, 
        COALESCE(SUM(ct.SOLUONG*ct.GIANHAP), 0) as TONGTIEN
     FROM PHIEUNHAP pn
     JOIN NHACUNGCAP ncc ON pn.MANCC=ncc.MANCC
     LEFT JOIN CHITIETNHAP ct ON pn.MAPN=ct.MAPN
     $where
     GROUP BY pn.MAPN, pn.MANCC, pn.NGAYNHAP, pn.GHICHU, pn.TRANGTHAI, ncc.TENNCC
     ORDER BY pn.NGAYNHAP DESC",
    $conn)->fetchAll();

// Load NCC & Phiên bản SP
$nccList = runQuery("SELECT * FROM NHACUNGCAP ORDER BY MANCC", $conn)->fetchAll();
$pbList  = runQuery(
    "SELECT pb.MAPB, pb.KICHCO, pb.MAUSAC, pb.SOLUONGTONKHO, sp.TENSP, sp.MASP
     FROM PHIENBANSP pb JOIN SANPHAM sp ON pb.MASP=sp.MASP
     ORDER BY sp.TENSP, pb.KICHCO",
    $conn)->fetchAll();

// Tổng hợp tồn kho cảnh báo - Cho phép tùy chỉnh ngưỡng
$thresholdWarning = (int)($_GET['threshold'] ?? 5);
if ($thresholdWarning < 1) $thresholdWarning = 5;
if ($thresholdWarning > 100) $thresholdWarning = 100;

$lowStock = runQuery(
    "SELECT * FROM (
        SELECT pb.MAPB, pb.KICHCO, pb.MAUSAC, sp.TENSP,
            (pb.SOLUONGTONKHO 
            - COALESCE((SELECT SUM(cn.SOLUONG) FROM CHITIETNHAP cn JOIN PHIEUNHAP pn ON cn.MAPN=pn.MAPN WHERE cn.MAPB = pb.MAPB AND pn.NGAYNHAP > :date_to AND pn.TRANGTHAI != 'Hủy'), 0)
            + COALESCE((SELECT SUM(cd.SOLUONG) FROM CHITIETHOADON cd JOIN HOADON hd ON cd.MAHD=hd.MAHD WHERE cd.MAPB = pb.MAPB AND hd.NGAYMUA > :date_to AND hd.TRANGTHAI != 'Đã hủy'), 0)
            ) AS SOLUONGTONKHO
        FROM PHIENBANSP pb 
        JOIN SANPHAM sp ON pb.MASP=sp.MASP
    ) AS TinhTonKho
    WHERE SOLUONGTONKHO <= :threshold
    ORDER BY SOLUONGTONKHO ASC LIMIT 20",
    $conn, [':threshold' => $thresholdWarning, ':date_to' => $dateTo])->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quản lý kho hàng - Admin</title>
<link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.admin-layout{display:flex;min-height:100vh;}.admin-content{flex:1;padding:24px;background:#f7f5f3;}
.sp-row{border:1px solid #e9ecef;border-radius:6px;padding:8px;margin-bottom:6px;background:#fff;}
</style>
</head>
<body>
<div class="admin-layout">
<?php include "sidebar.php"; ?>
<div class="admin-content">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h4 style="font-weight:800;color:var(--hippie-brown);margin:0;">
            <i class="fa fa-cubes"></i> Quản lý kho hàng
        </h4>
        <div style="display: flex; gap: 10px;">
            <a href="warehouseReport.php" class="btn btn-sm" style="background:#4a90e2; color:white; border:none; font-weight:600; padding:10px 16px;">
                <i class="fa fa-bar-chart"></i> Báo cáo kho
            </a>
            <a href="warehouseAddAdmin.php" class="btn btn-lg" style="background:linear-gradient(135deg, #d4a574 0%, #c99458 100%); color:white; border:none; font-weight:600; padding:10px 20px;">
                <i class="fa fa-plus-square"></i> <strong>Thêm phiếu nhập</strong>
            </a>
        </div>
    </div>
<div style="margin-bottom:16px;" class="no-print">
        <form method="get" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="row g-2 align-items-end">
            <div class="col-auto">
                <label style="font-size:12px; font-weight:600; display:block;">Từ ngày</label>
                <input type="date" name="date_from" class="form-control form-control-sm" 
                       value="<?php echo htmlspecialchars($dateFrom); ?>" style="width:120px;">
            </div>
            <div class="col-auto">
                <label style="font-size:12px; font-weight:600; display:block;">Đến ngày</label>
                <input type="date" name="date_to" class="form-control form-control-sm" 
                       value="<?php echo htmlspecialchars($dateTo); ?>" style="width:120px;">
            </div>
            <div class="col-auto">
                <label style="font-size:12px; font-weight:600; display:block;">Ngưỡng cảnh báo</label>
                <input type="number" name="threshold" class="form-control form-control-sm" 
                       value="<?php echo $thresholdWarning; ?>" min="1" max="100" style="width:100px;">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm" style="background:var(--hippie-brown); color:#fff;">
                    <i class="fa fa-filter"></i> Lọc
                </button>
            </div>
        </form>
    </div>
    
    <?php if (!empty($lowStock)): ?>
    <div class="admin-card mb-3" style="border:2px solid #ffc107; background:#fffbf0;">
        <div class="card-header" style="background:#ffe8a3; color:#856404; font-weight:700;">
            <i class="fa fa-exclamation-triangle"></i> ⚠️ CẢNH BÁO: Sản phẩm sắp/hết hàng (tồn ≤ <?php echo $thresholdWarning; ?>)
        </div>
        <div class="card-body">
            <div class="row">
                <?php foreach ($lowStock as $item): ?>
                <div class="col-6 col-md-4 mb-2">
                    <div style="padding:10px;background:#fff;border:1px solid #ffc107;border-radius:6px;text-align:center;">
                        <strong style="color:#d39e00;"><?php echo htmlspecialchars($item['TENSP']); ?></strong>
                        <br>
                        <small><?php echo $item['KICHCO'] . '/' . $item['MAUSAC']; ?></small>
                        <br>
                        <span style="font-size:18px;font-weight:700;color:<?php echo $item['SOLUONGTONKHO']==0?'#dc3545':'#ffc107'; ?>;">
                            Tồn: <?php echo $item['SOLUONGTONKHO']; ?>
                        </span>
                        <br>
                        <button type="button" 
                                class="btn btn-sm btn-warning mt-2"
                                onclick="quickAddToForm('<?php echo htmlspecialchars($item['MAPB']); ?>', '<?php echo htmlspecialchars($item['TENSP']); ?>');"
                                title="Tự động thêm vào form nhập hàng">
                            <i class="fa fa-plus"></i> Nhập hàng
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <h4 style="font-weight:800;color:var(--hippie-brown);margin-bottom:20px;">
        <i class="fa fa-cubes"></i> Quản lý kho hàng
    </h4>

    <?php echo $msg; ?>

    <!-- Cảnh báo tồn kho thấp -->
    <?php if (!empty($lowStock)): ?>
    <div class="alert" style="background:#fff3cd;border:1px solid #ffc107;color:#856404;font-size:13px;">
        <strong><i class="fa fa-exclamation-triangle"></i> Cảnh báo tồn kho thấp (≤5 sản phẩm):</strong>
        <div class="mt-1">
            <?php foreach ($lowStock as $ls): ?>
            <span style="background:#ffc10720;padding:2px 8px;border-radius:4px;margin:2px;display:inline-block;">
                <?php echo htmlspecialchars($ls['TENSP']); ?>
                (<?php echo $ls['KICHCO']; ?>/<?php echo $ls['MAUSAC']; ?>):
                <strong><?php echo $ls['SOLUONGTONKHO']; ?></strong> còn
            </span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Form tạo phiếu nhập -->
        <div class="col-md-5">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-plus"></i> Tạo phiếu nhập hàng</span>
                    <a href="productsAdmin.php" class="btn btn-sm btn-outline-info" title="Quản lý sản phẩm">
                        <i class="fa fa-tags"></i> Sản phẩm
                    </a>
                </div>
                <div class="card-body">
                    <form method="post" action="warehouseAdmin.php" id="formNhap">
                        <input type="hidden" name="action" value="add_phieu">
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Nhà cung cấp *</label>
                            <select name="MANCC" class="form-control form-control-sm" required>
                                <option value="">-- Chọn nhà cung cấp --</option>
                                <?php foreach ($nccList as $ncc): ?>
                                <option value="<?php echo $ncc['MANCC']; ?>">
                                    <?php echo htmlspecialchars($ncc['MANCC'] . ' - ' . $ncc['TENNCC']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ngày nhập <small class="text-muted">(Thời gian thực)</small></label>
                            <input type="date" name="NGAYNHAP" class="form-control form-control-sm" readonly
                                   value="<?php echo date('Y-m-d'); ?>">
                            <small class="text-muted d-block mt-1">Ngày này tự động theo thời gian máy tính</small>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ghi chú</label>
                            <input type="text" name="GHICHU" class="form-control form-control-sm"
                                   placeholder="Nhập ghi chú (tùy chọn)">
                        </div>

                        <label style="font-size:13px;font-weight:600;">Chi tiết hàng nhập *</label>
                        <div id="spRows">
                            <div class="sp-row">
                                <div class="row align-items-end">
                                    <div class="col-12 mb-1">
                                        <select name="MAPB[]" class="form-control form-control-sm product-select">
                                            <option value="">-- Chọn phiên bản SP --</option>
                                            <?php foreach ($pbList as $pb): ?>
                                            <option value="<?php echo $pb['MAPB']; ?>">
                                                <?php echo htmlspecialchars($pb['TENSP'] . ' | ' . $pb['KICHCO'] . '/' . $pb['MAUSAC'] . ' | Tồn: ' . $pb['SOLUONGTONKHO']); ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <input type="number" name="SOLUONG[]" class="form-control form-control-sm soluong-input"
                                               placeholder="Số lượng" min="1" value="10" step="1">
                                    </div>
                                    <div class="col-4">
                                        <input type="number" name="GIANHAP[]" class="form-control form-control-sm gianhap-input"
                                               placeholder="Giá nhập (₫)" min="1" step="1">
                                    </div>
                                    <div class="col-3">
                                        <div style="font-size:12px; font-weight:600; color:var(--hippie-orange);">
                                            <span class="thanhtien-display">0₫</span>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-delete-row" 
                                                style="display:none;" title="Xóa dòng">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="btnAddRow" class="btn btn-outline-secondary btn-sm w-100 mt-1">
                            <i class="fa fa-plus"></i> Thêm dòng
                        </button>
                        
                        <!-- Tóm tắt giá -->
                        <div style="background:#f9f9f9; padding:12px; border-radius:6px; margin:12px 0;">
                            <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:8px;">
                                <span>Tổng tiền nhập:</span>
                                <span id="totalGianhap" style="font-weight:700; color:var(--hippie-brown); font-size:16px;">0₫</span>
                            </div>
                        </div>
                        
                        <hr>
                        <button type="submit" class="btn-hippie w-100">
                            <i class="fa fa-save"></i> Tạo phiếu nhập
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Danh sách phiáº¿u nháº­p -->
        <div class="col-md-7">
            <div class="admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-list"></i> Lịch sử phiếu nhập (<?php echo count($phieuList); ?>)</span>
                    <?php if ($filterNCC || $searchPNKey || $filterTrangthai): ?>
                    <a href="warehouseAdmin.php" class="btn btn-outline-secondary btn-sm">Xóa bộ lọc</a>
                    <?php endif; ?>
                </div>
                
                <!-- Bộ lọc phiếu nhập -->
                <div class="card-body" style="border-bottom:1px solid #e9ecef; padding:12px;">
                    <form method="get" action="warehouseAdmin.php" class="row g-2">
                        <div class="col-md-3">
                            <label style="font-size:11px; font-weight:600; display:block; margin-bottom:4px;">Từ ngày</label>
                            <input type="date" name="date_from" class="form-control form-control-sm" 
                                   value="<?php echo htmlspecialchars($dateFrom); ?>">
                        </div>
                        <div class="col-md-3">
                            <label style="font-size:11px; font-weight:600; display:block; margin-bottom:4px;">Đến ngày</label>
                            <input type="date" name="date_to" class="form-control form-control-sm" 
                                   value="<?php echo htmlspecialchars($dateTo); ?>">
                        </div>
                        <div class="col-md-2">
                            <label style="font-size:11px; font-weight:600; display:block; margin-bottom:4px;">Trạng thái</label>
                            <select name="trangthai" class="form-control form-control-sm">
                                <option value="">-- Tất cả --</option>
                                <option value="Nháp" <?php echo $filterTrangthai === 'Nháp' ? 'selected' : ''; ?>>Nháp</option>
                                <option value="Hoàn thành" <?php echo $filterTrangthai === 'Hoàn thành' ? 'selected' : ''; ?>>Hoàn thành</option>
                                <option value="Hủy" <?php echo $filterTrangthai === 'Hủy' ? 'selected' : ''; ?>>Hủy</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label style="font-size:11px; font-weight:600; display:block; margin-bottom:4px;">NCC</label>
                            <select name="mancc" class="form-control form-control-sm">
                                <option value="">-- Tất cả NCC --</option>
                                <?php foreach ($nccList as $ncc): ?>
                                <option value="<?php echo $ncc['MANCC']; ?>" <?php echo $filterNCC === $ncc['MANCC'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(substr($ncc['TENNCC'], 0, 15)); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label style="font-size:11px; font-weight:600; display:block; margin-bottom:4px;">Mã phiếu</label>
                            <input type="text" name="search_pn" class="form-control form-control-sm" 
                                   placeholder="Tìm kiếm..." value="<?php echo htmlspecialchars($searchPNKey); ?>">
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-sm btn-hippie">
                                <i class="fa fa-filter"></i> Lọc
                            </button>
                            <?php if ($dateFrom !== date('Y-m-d', strtotime('-30 days')) || $dateTo !== date('Y-m-d') || $filterNCC || $searchPNKey || $filterTrangthai): ?>
                            <a href="warehouseAdmin.php" class="btn btn-sm btn-outline-secondary">
                                <i class="fa fa-refresh"></i> Reset
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size:13px;">
                            <thead>
                                <tr>
                                    <th>Mã phiếu</th>
                                    <th>Nhà cung cấp</th>
                                    <th>Ngày nhập</th>
                                    <th>Số dòng</th>
                                    <th>Tổng tiền nhập</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if (empty($phieuList)): ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">Chưa có phiếu nhập nào.</td></tr>
                            <?php else: foreach ($phieuList as $pn): ?>
                                <tr>
                                    <td style="font-weight:700;color:var(--hippie-brown);">
                                        <?php echo htmlspecialchars($pn['MAPN']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($pn['TENNCC']); ?></td>
                                    <td><?php echo $pn['NGAYNHAP']; ?></td>
                                    <td><?php echo $pn['SODONG']; ?> dòng</td>
                                    <td style="font-weight:700;">
                                        <?php echo number_format($pn['TONGTIEN'] ?? 0, 0, '', '.'); ?>₫
                                    </td>
                                    <td>
                                        <span class="badge <?php 
                                            echo $pn['TRANGTHAI'] === 'Nháp' ? 'bg-warning text-dark' :
                                                 ($pn['TRANGTHAI'] === 'Hoàn thành' ? 'bg-success' : 'bg-danger');
                                        ?>">
                                            <?php echo htmlspecialchars($pn['TRANGTHAI']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex" style="gap:4px; flex-wrap:wrap;">
                                            <button type="button" class="btn btn-sm btn-outline-info"
                                                    onclick="loadChiTiet('<?php echo htmlspecialchars($pn['MAPN']); ?>')"
                                                    title="Xem chi tiết">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                            <?php if ($pn['TRANGTHAI'] === 'Nháp'): ?>
                                            <a href="warehouseEditAdmin.php?mapn=<?php echo urlencode($pn['MAPN']); ?>" 
                                               class="btn btn-sm btn-outline-warning"
                                               title="Sửa phiếu">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form method="post" action="warehouseAdmin.php" style="display:inline;"
                                                  onsubmit="return confirm('Hoàn thành phiếu này?');">
                                                <input type="hidden" name="action" value="complete_phieu">
                                                <input type="hidden" name="MAPN" value="<?php echo htmlspecialchars($pn['MAPN']); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Hoàn thành">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </form>
                                            <form method="post" action="warehouseAdmin.php" style="display:inline;"
                                                  onsubmit="return confirm('Xóa phiếu này sẽ hoàn lại tồn kho. Tiếp tục?');">
                                                <input type="hidden" name="action" value="delete_phieu">
                                                <input type="hidden" name="MAPN" value="<?php echo htmlspecialchars($pn['MAPN']); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Chi tiết phiếu (dạng modal) -->
            <div id="chiTietBox" class="admin-card mt-3" style="display:none;">
                <div class="card-header"><i class="fa fa-info-circle"></i> Chi tiết phiếu: <span id="tenPhieu"></span></div>
                <div class="card-body p-0" id="chiTietContent"></div>
            </div>
        </div>
    </div>

</div>
</div>

<!-- Chi tiết phiếu nhập dưới dạng JSON -->
<script>
// Mapping NCC cho phép nhập loại sản phẩm nào
var nccAllowedSP = {
    'NCC001': ['AT001','AT002','AT003','AT004'],  // Áo thun
    'NCC002': ['AS001','AS002','AS003'],           // Áo sơ mi
    'NCC003': ['QD001','QD002','QJ001','QJ002','QS001','QS002'], // Quần
    'NCC004': ['AK001','AK002','AP001','AP002'],  // Áo khoác, polo
    'NCC005': ['AL001','AL002','AL003','AL004'],  // Hoodie, len
    'NCC006': ['QS001','QS002','PK001','PK002'],  // Short, phụ kiện
    'NCC007': ['BD001','BD002','BD003','BD004']   // Bộ đồ
};

var pbListData = <?php echo json_encode(array_combine(
    array_column($pbList, 'MAPB'),
    array_map(function($p) {
        // Tách MASP từ MAPB (ví dụ: 'AT001-S' -> 'AT001')
        $pos = strpos($p['MAPB'], '-');
        $masp = ($pos !== false) ? substr($p['MAPB'], 0, $pos) : $p['MAPB'];
        return [
            'label' => $p['TENSP'].' | '.$p['KICHCO'].'/'.$p['MAUSAC'].' | Tồn: '.$p['SOLUONGTONKHO'],
            'masp' => $masp
        ];
    }, $pbList)
)); ?>;

var phieuData = <?php
$phieuDataArr = [];
foreach ($phieuList as $pn) {
    $ct = runQuery("SELECT ct.*, pb.KICHCO, pb.MAUSAC, sp.TENSP
                    FROM CHITIETNHAP ct
                    JOIN PHIENBANSP pb ON ct.MAPB=pb.MAPB
                    JOIN SANPHAM sp ON pb.MASP=sp.MASP
                    WHERE ct.MAPN=:mapn", $conn, [':mapn'=>$pn['MAPN']])->fetchAll();
    $phieuDataArr[$pn['MAPN']] = $ct;
}
echo json_encode($phieuDataArr);
?>;

// Hàm filter sản phẩm theo NCC
function updateProductOptions() {
    var nccSelect = document.querySelector('select[name="MANCC"]');
    var selectedNCC = nccSelect.value;
    var allowedMASP = nccAllowedSP[selectedNCC] || [];
    
    // Update tất cả dropdown MAPB
    var mapbSelects = document.querySelectorAll('select[name="MAPB[]"]');
    mapbSelects.forEach(function(select) {
        var currentValue = select.value;
        // Save option hiện tại
        var options = select.querySelectorAll('option');
        var savedOptions = [];
        options.forEach(function(opt) {
            savedOptions.push({value: opt.value, text: opt.text});
        });
        
        // Clear và rebuild
        select.innerHTML = '<option value="">-- Chọn phiên bản SP --</option>';
        
        // Lọc sản phẩm theo allowedMASP
        Object.keys(pbListData).forEach(function(mapb) {
            var pbData = pbListData[mapb];
            var masp = pbData.masp;
            
            // Chỉ show sản phẩm được phép nhập
            if (selectedNCC === '' || allowedMASP.includes(masp)) {
                var opt = document.createElement('option');
                opt.value = mapb;
                opt.text = pbData.label;
                select.appendChild(opt);
            }
        });
        
        // Restore value nếu còn hợp lệ
        if (currentValue && Array.from(select.options).some(opt => opt.value === currentValue)) {
            select.value = currentValue;
        }
    });
}

// Reverse mapping: product MASP => supplier MANCC
var productToNCC = {};
Object.keys(nccAllowedSP).forEach(function(ncc) {
    nccAllowedSP[ncc].forEach(function(masp) {
        productToNCC[masp] = ncc;
    });
});

// Hàm cập nhật nút delete row visibility
function updateDeleteButtons() {
    var rows = document.querySelectorAll('.sp-row');
    var deleteButtons = document.querySelectorAll('.btn-delete-row');
    
    // Show delete button khi có > 1 dòng
    deleteButtons.forEach(function(btn, idx) {
        if (rows.length > 1) {
            btn.style.display = 'block';
        } else {
            btn.style.display = 'none';
        }
    });
}

// Hàm xóa dòng
function deleteRow(btn) {
    btn.closest('.sp-row').remove();
    updateDeleteButtons();
}

// Update các nút delete sau khi thêm dòng
function attachDeleteHandlers() {
    var deleteButtons = document.querySelectorAll('.btn-delete-row');
    deleteButtons.forEach(function(btn) {
        btn.onclick = function() {
            deleteRow(this);
        };
    });
    updateDeleteButtons();
}

// Lắng nghe thay đổi NCC
document.querySelector('select[name="MANCC"]').addEventListener('change', updateProductOptions);

// Apply filter ban đầu nếu có NCC được chọn
window.addEventListener('load', function() {
    updateProductOptions();
    attachDeleteHandlers();
    attachCalculateHandlers();
    updateTotalCost();
});

document.getElementById('formNhap').addEventListener('submit', function(e) {
    var rows = document.querySelectorAll('.sp-row');
    var hasError = false;
    
    rows.forEach(function(row) {
        var mapbSelect = row.querySelector('select[name="MAPB[]"]');
        var soLuongInput = row.querySelector('input[name="SOLUONG[]"]');
        var giaInput = row.querySelector('input[name="GIANHAP[]"]');
        
        var mapb = mapbSelect.value.trim();
        var soluong = parseInt(soLuongInput.value) || 0;
        var gia = parseInt(giaInput.value) || 0;
        
        // Nếu chọn sản phẩm hoặc có số lượng
        if (mapb !== '' || soluong > 0) {
            if (mapb === '') {
                mapbSelect.classList.add('is-invalid');
                hasError = true;
            } else {
                mapbSelect.classList.remove('is-invalid');
            }
            
            if (soluong <= 0) {
                soLuongInput.classList.add('is-invalid');
                soLuongInput.focus();
                hasError = true;
            } else {
                soLuongInput.classList.remove('is-invalid');
            }
            
            if (gia <= 0) {
                giaInput.classList.add('is-invalid');
                giaInput.focus();
                hasError = true;
            } else {
                giaInput.classList.remove('is-invalid');
            }
        }
    });
    
    if (hasError) {
        e.preventDefault();
        alert('⚠️ Vui lòng kiểm tra:\n- Mỗi dòng phải chọn sản phẩm\n- Số lượng phải là số nguyên > 0\n- Giá nhập phải là số nguyên > 0');
        return false;
    }
});

document.getElementById('btnAddRow').addEventListener('click', function() {
    var container = document.getElementById('spRows');
    var template = container.children[0].cloneNode(true);
    template.querySelectorAll('input').forEach(function(inp){ 
        inp.value = inp.placeholder.includes('lượng') ? 10 : ''; 
        inp.classList.remove('is-invalid');
    });
    template.querySelectorAll('select').forEach(function(sel) {
        sel.value = '';
        sel.classList.remove('is-invalid');
    });
    container.appendChild(template);
    
    // Attach delete handler cho dòng mới
    attachDeleteHandlers();
    
    // Apply filter cho select mới
    updateProductOptions();
    
    // Attach handlers tính toán cho dòng mới
    attachCalculateHandlers();
});

// Hàm tính toán tổng tiền real-time
function updateTotalCost() {
    var total = 0;
    var rows = document.querySelectorAll('.sp-row');
    
    rows.forEach(function(row) {
        var soluongInput = row.querySelector('input[name="SOLUONG[]"]');
        var gianhapInput = row.querySelector('input[name="GIANHAP[]"]');
        var thanhtienDisplay = row.querySelector('.thanhtien-display');
        
        var soluong = parseInt(soluongInput.value) || 0;
        var gianhap = parseInt(gianhapInput.value) || 0;
        var thanhTien = soluong * gianhap;
        
        // Update display thành tiền cho dòng
        if (thanhtienDisplay) {
            thanhtienDisplay.textContent = thanhTien > 0 ? Number(thanhTien).toLocaleString() + '₫' : '0₫';
        }
        
        total += thanhTien;
    });
    
    // Update tổng tiền
    var totalDisplay = document.getElementById('totalGianhap');
    if (totalDisplay) {
        totalDisplay.textContent = Number(total).toLocaleString() + '₫';
    }
}

// Hàm gắn event listeners tính toán cho một dòng
function attachCalculateHandlers() {
    var soLuongInputs = document.querySelectorAll('input[name="SOLUONG[]"]');
    var gianhapInputs = document.querySelectorAll('input[name="GIANHAP[]"]');
    
    soLuongInputs.forEach(function(inp) {
        inp.removeEventListener('input', updateTotalCost);
        inp.addEventListener('input', updateTotalCost);
    });
    
    gianhapInputs.forEach(function(inp) {
        inp.removeEventListener('input', updateTotalCost);
        inp.addEventListener('input', updateTotalCost);
    });
}

function loadChiTiet(mapn) {
    var box = document.getElementById('chiTietBox');
    var content = document.getElementById('chiTietContent');
    document.getElementById('tenPhieu').textContent = mapn;
    var rows = phieuData[mapn] || [];
    if (rows.length === 0) { content.innerHTML = '<p class="p-3 text-muted">Không có chi tiết.</p>'; }
    else {
        var html = '<table class="table table-sm mb-0" style="font-size:12px;"><thead><tr><th>Sản phẩm</th><th>Size/Màu</th><th>SL</th><th>Giá nhập</th><th>Thành tiền</th></tr></thead><tbody>';
        rows.forEach(function(r) {
            html += '<tr><td>'+r.TENSP+'</td><td>'+r.KICHCO+'/'+r.MAUSAC+'</td><td>'+r.SOLUONG+'</td>';
            html += '<td>'+Number(r.GIANHAP).toLocaleString()+'đ</td>';
            html += '<td><strong>'+(Number(r.SOLUONG)*Number(r.GIANHAP)).toLocaleString()+'đ</strong></td></tr>';
        });
        html += '</tbody></table>';
        content.innerHTML = html;
    }
    box.style.display = 'block';
    box.scrollIntoView({behavior:'smooth'});
}

// Enforce integer input cho số lượng và giá nhập
document.addEventListener('input', function(e) {
    if (e.target.matches('input[name="SOLUONG[]"]') || e.target.matches('input[name="GIANHAP[]"]')) {
        // Allow chỉ số nguyên dương
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
        if (e.target.value.length > 0 && parseInt(e.target.value) <= 0) {
            e.target.value = '';
        }
    }
}, true);

// Auto-fill form khi sản phẩm hết hàng
function quickAddToForm(mapb, tensp) {
    // Tìm NCC cho sản phẩm này
    var pbData = pbListData[mapb];
    if (!pbData) {
        alert('❌ Không tìm thấy sản phẩm!');
        return;
    }
    
    var masp = pbData.masp;
    var ncc = productToNCC[masp];
    
    if (!ncc) {
        alert('❌ Không tìm thấy nhà cung cấp cho sản phẩm này!');
        return;
    }
    
    // Lấy form
    var form = document.getElementById('formNhap');
    var nccSelect = form.querySelector('select[name="MANCC"]');
    var container = document.getElementById('spRows');
    
    // Nếu NCC chưa được chọn, tự động chọn
    if (nccSelect.value === '') {
        nccSelect.value = ncc;
        updateProductOptions();
    }
    // Nếu NCC khác nhau, cảnh báo
    else if (nccSelect.value !== ncc) {
        alert('⚠️ Sản phẩm này thuộc nhà cung cấp: ' + ncc + '\n\nHiện tại bạn đang chọn: ' + nccSelect.value + '\n\nVui lòng xóa các dòng hiện tại hoặc chuyển nhà cung cấp!');
        return;
    }
    
    // Tìm dòng trống đầu tiên
    var emptyRow = null;
    var rows = container.querySelectorAll('.sp-row');
    rows.forEach(function(row) {
        if (row.querySelector('select[name="MAPB[]"]').value === '') {
            emptyRow = row;
        }
    });
    
    // Nếu không có dòng trống, thêm dòng mới
    if (!emptyRow) {
        var template = rows[0].cloneNode(true);
        template.querySelectorAll('input').forEach(function(inp){ 
            inp.value = inp.placeholder.includes('lượng') ? 10 : ''; 
        });
        template.querySelectorAll('select').forEach(function(sel) { sel.value = ''; });
        container.appendChild(template);
        emptyRow = template;
        attachDeleteHandlers();
    }
    
    // Fill vào dòng
    emptyRow.querySelector('select[name="MAPB[]"]').value = mapb;
    emptyRow.querySelector('input[name="SOLUONG[]"]').value = 10;
    emptyRow.querySelector('input[name="GIANHAP[]"]').value = '';
    
    // Scroll form vào view
    form.scrollIntoView({behavior:'smooth'});
    
    // Focus giá nhập
    setTimeout(function() {
        emptyRow.querySelector('input[name="GIANHAP[]"]').focus();
    }, 300);
    
    // Hiển thị thông báo
    alert('✅ "' + tensp + '" đã thêm vào form.\n\nĐã chọn nhà cung cấp: ' + ncc + '\n\nChỉ cần nhập giá nhập rồi ấn "Tạo phiếu"');
}
</script>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

