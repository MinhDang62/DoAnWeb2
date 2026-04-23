<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';

// Edit existing phiếu nhập
$mapn = trim($_GET['mapn'] ?? '');
if (empty($mapn)) {
    header("Location: warehouseAdmin.php");
    exit();
}

// Load phiếu và check trạng thái
$phieu = runQuery("SELECT * FROM PHIEUNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn])->fetch();
if (!$phieu || $phieu['TRANGTHAI'] !== 'Nháp') {
    header("Location: warehouseAdmin.php?error=invalid");
    exit();
}

// Cập nhật phiếu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_phieu') {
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
        // Hoàn lại tồn kho cũ
        $oldCT = runQuery("SELECT MAPB, SOLUONG FROM CHITIETNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn])->fetchAll();
        foreach ($oldCT as $ct) {
            runQuery("UPDATE PHIENBANSP SET SOLUONGTONKHO=SOLUONGTONKHO-:sl WHERE MAPB=:mapb",
                $conn, [':sl'=>$ct['SOLUONG'],':mapb'=>$ct['MAPB']]);
        }
        
        // Xóa chi tiết cũ
        runQuery("DELETE FROM CHITIETNHAP WHERE MAPN=:mapn", $conn, [':mapn'=>$mapn]);
        
        // Cập nhật phiếu
        runQuery("UPDATE PHIEUNHAP SET MANCC=:mancc, NGAYNHAP=:ngay, GHICHU=:ghichu WHERE MAPN=:mapn",
            $conn, [':mancc'=>$mancc,':ngay'=>$ngay,':ghichu'=>$ghichu,':mapn'=>$mapn]);
        
        // Thêm chi tiết mới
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
        header("Location: warehouseAdmin.php?success=update"); exit();
    }
}

// Load dữ liệu
$nccList = runQuery("SELECT * FROM NHACUNGCAP ORDER BY MANCC", $conn)->fetchAll();
$pbList  = runQuery(
    "SELECT pb.MAPB, pb.KICHCO, pb.MAUSAC, pb.SOLUONGTONKHO, sp.TENSP, sp.MASP
     FROM PHIENBANSP pb JOIN SANPHAM sp ON pb.MASP=sp.MASP
     ORDER BY sp.TENSP, pb.KICHCO",
    $conn)->fetchAll();

$chitiet = runQuery(
    "SELECT ct.*, pb.KICHCO, pb.MAUSAC, sp.TENSP
     FROM CHITIETNHAP ct
     JOIN PHIENBANSP pb ON ct.MAPB=pb.MAPB
     JOIN SANPHAM sp ON pb.MASP=sp.MASP
     WHERE ct.MAPN=:mapn",
    $conn, [':mapn'=>$mapn])->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sửa phiếu nhập - Hippie Admin</title>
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 style="font-weight:800; color:var(--hippie-brown); margin:0;">
            <i class="fa fa-edit"></i> Sửa phiếu nhập: <?php echo htmlspecialchars($mapn); ?>
        </h4>
        <a href="warehouseAdmin.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php echo $msg; ?>

    <div class="row">
        <div class="col-md-8">
            <div class="admin-card">
                <div class="card-header"><i class="fa fa-edit"></i> Chỉnh sửa phiếu nhập hàng</div>
                <div class="card-body">
                    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?mapn=<?php echo urlencode($mapn); ?>" id="formNhap">
                        <input type="hidden" name="action" value="update_phieu">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Nhà cung cấp *</label>
                                    <select name="MANCC" class="form-control form-control-sm" required>
                                        <option value="">-- Chọn nhà cung cấp --</option>
                                        <?php foreach ($nccList as $ncc): ?>
                                        <option value="<?php echo $ncc['MANCC']; ?>" 
                                            <?php echo ($phieu['MANCC'] === $ncc['MANCC']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($ncc['MANCC'] . ' - ' . $ncc['TENNCC']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Ngày nhập</label>
                                    <input type="date" name="NGAYNHAP" class="form-control form-control-sm"
                                           value="<?php echo $phieu['NGAYNHAP']; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label style="font-size:13px;font-weight:600;">Ghi chú</label>
                            <input type="text" name="GHICHU" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($phieu['GHICHU'] ?? ''); ?>">
                        </div>

                        <label style="font-size:13px;font-weight:600;">Chi tiết hàng nhập *</label>
                        <div id="spRows">
                            <?php if (!empty($chitiet)): ?>
                                <?php foreach ($chitiet as $ct): ?>
                                <div class="sp-row">
                                    <div class="row align-items-end">
                                        <div class="col-12 mb-1">
                                            <select name="MAPB[]" class="form-control form-control-sm product-select">
                                                <option value="">-- Chọn phiên bản SP --</option>
                                                <?php foreach ($pbList as $pb): ?>
                                                <option value="<?php echo $pb['MAPB']; ?>" 
                                                    <?php echo ($ct['MAPB'] === $pb['MAPB']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($pb['TENSP'] . ' | ' . $pb['KICHCO'] . '/' . $pb['MAUSAC'] . ' | Tồn: ' . $pb['SOLUONGTONKHO']); ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <input type="number" name="SOLUONG[]" class="form-control form-control-sm soluong-input"
                                                   placeholder="Số lượng" min="1" value="<?php echo $ct['SOLUONG']; ?>" step="1">
                                        </div>
                                        <div class="col-4">
                                            <input type="number" name="GIANHAP[]" class="form-control form-control-sm gianhap-input"
                                                   placeholder="Giá nhập (₫)" min="1" value="<?php echo $ct['GIANHAP']; ?>" step="1">
                                        </div>
                                        <div class="col-3">
                                            <div style="font-size:12px; font-weight:600; color:var(--hippie-orange);">
                                                <span class="thanhtien-display"><?php echo number_format($ct['SOLUONG'] * $ct['GIANHAP'], 0, '', '.'); ?>₫</span>
                                            </div>
                                        </div>
                                        <div class="col-1">
                                            <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-delete-row"
                                                    title="Xóa dòng">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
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
                            <?php endif; ?>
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
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn-hippie w-100">
                                    <i class="fa fa-save"></i> Cập nhật phiếu
                                </button>
                            </div>
                            <div class="col-md-6">
                                <a href="warehouseAdmin.php" class="btn btn-outline-secondary w-100">
                                    <i class="fa fa-times"></i> Huỷ
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-card">
                <div class="card-header"><i class="fa fa-info-circle"></i> Thông tin phiếu</div>
                <div class="card-body">
                    <div>
                        <strong>Mã phiếu:</strong><br>
                        <?php echo htmlspecialchars($mapn); ?>
                    </div>
                    <hr>
                    <div>
                        <strong>Trạng thái:</strong><br>
                        <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($phieu['TRANGTHAI']); ?></span>
                    </div>
                    <hr>
                    <div>
                        <strong>Ghi chú lưu ý:</strong>
                        <ul style="font-size:13px; margin-top:8px;">
                            <li>Chỉ có thể sửa phiếu ở trạng thái "Nháp"</li>
                            <li>Thay đổi tồn kho sẽ được cập nhật tự động</li>
                            <li>Sau khi sửa xong, hãy hoàn thành phiếu</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
</div>

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
function updateTotalCost() {
    var total = 0;
    var rows = document.querySelectorAll('.sp-row');
    rows.forEach(function(row) {
        var soluong = parseInt(row.querySelector('input[name="SOLUONG[]"]').value) || 0;
        var gianhap = parseInt(row.querySelector('input[name="GIANHAP[]"]').value) || 0;
        var thanhTien = soluong * gianhap;
        row.querySelector('.thanhtien-display').textContent = 
            thanhTien > 0 ? Number(thanhTien).toLocaleString('vi-VN') + '₫' : '0₫';
        total += thanhTien;
    });
    document.getElementById('totalGianhap').textContent = Number(total).toLocaleString('vi-VN') + '₫';
}

function attachCalculateHandlers() {
    var inputs = document.querySelectorAll('input[name="SOLUONG[]"], input[name="GIANHAP[]"]');
    inputs.forEach(function(input) {
        input.addEventListener('input', updateTotalCost);
        input.addEventListener('change', updateTotalCost);
    });
}

function updateDeleteButtons() {
    var rows = document.querySelectorAll('.sp-row');
    var deleteButtons = document.querySelectorAll('.btn-delete-row');
    deleteButtons.forEach(function(btn, idx) {
        if (rows.length > 1) {
            btn.style.display = 'block';
        } else {
            btn.style.display = 'none';
        }
    });
}

function attachDeleteHandlers() {
    var deleteButtons = document.querySelectorAll('.btn-delete-row');
    deleteButtons.forEach(function(btn) {
        btn.onclick = function() {
            this.closest('.sp-row').remove();
            updateDeleteButtons();
            updateTotalCost();
        };
    });
}

document.getElementById('btnAddRow').addEventListener('click', function() {
    var spRows = document.getElementById('spRows');
    var firstRow = spRows.querySelector('.sp-row').cloneNode(true);
    // Reset values
    firstRow.querySelectorAll('input').forEach(function(inp) {
        if (inp.name.includes('MAPB')) inp.value = '';
        if (inp.name.includes('SOLUONG')) inp.value = '1';
        if (inp.name.includes('GIANHAP')) inp.value = '';
    });
    firstRow.querySelector('.thanhtien-display').textContent = '0₫';
    spRows.appendChild(firstRow);
    attachCalculateHandlers();
    attachDeleteHandlers();
    updateDeleteButtons();
});

// Initialize handlers on load
attachCalculateHandlers();
attachDeleteHandlers();
updateDeleteButtons();
updateTotalCost();
</script>
</body>
</html>
