<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$masp = $_GET["MASP"] ?? "";
$masp = htmlspecialchars($masp);

if (empty($masp)) {
    header("Location: productsAdmin.php");
    exit();
}

$product = runQuery("SELECT * FROM SANPHAM WHERE MASP = :masp", $conn, [':masp' => $masp])->fetch();
if (!$product) {
    header("Location: productsAdmin.php");
    exit();
}

$success = false;
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $madm       = htmlspecialchars(trim($_POST['MADM'] ?? ''));
    $mancc      = htmlspecialchars(trim($_POST['MANCC'] ?? ''));
    $tensp      = htmlspecialchars(trim($_POST['TENSP'] ?? ''));
    $gioithieu  = htmlspecialchars(trim($_POST['GIOITHIEUSP'] ?? ''));
    $thongtin   = htmlspecialchars(trim($_POST['THONGTINSP'] ?? ''));
    $giavon     = (int)($_POST['GIAVON'] ?? 0);
    $giadexuat  = (int)($_POST['GIADEXUAT'] ?? 0);
    $giathapnhat= (int)($_POST['GIATHAPNHAT'] ?? 0);
    $loinhuan   = (int)($_POST['LOINHUAN'] ?? 0);
    $soluong    = (int)($_POST['SOLUONG'] ?? 0);
    $hinhcover  = htmlspecialchars(trim($_POST['HINHCOVER'] ?? ''));
    $nhanxet    = htmlspecialchars(trim($_POST['NHANXET'] ?? ''));
    $hientrang  = isset($_POST['HIENTRANG']) ? 1 : 0;

    if (empty($madm) || empty($tensp)) {
        $error = "Vui lòng điền danh mục và tên sản phẩm!";
    } else {
        // Auto-calculate profit if cost price and selling price given
        if ($giavon > 0 && $giathapnhat > 0 && $loinhuan == 0) {
            $loinhuan = $giathapnhat - $giavon;
        }
        
        runQuery(
            "UPDATE SANPHAM SET MADM=:madm, MANCC=:mancc, TENSP=:tensp, GIOITHIEUSP=:gioithieu, THONGTINSP=:thongtin,
             GIAVON=:giavon, GIADEXUAT=:giadexuat, GIATHAPNHAT=:giathapnhat, LOINHUAN=:loinhuan, SOLUONG=:soluong,
             HINHCOVER=:hinhcover, NHANXET=:nhanxet, HIENTRANG=:hientrang
             WHERE MASP=:masp",
            $conn,
            [':madm'=>$madm,':mancc'=>($mancc ?: null),':tensp'=>$tensp,':gioithieu'=>$gioithieu,':thongtin'=>$thongtin,
             ':giavon'=>$giavon,':giadexuat'=>$giadexuat,':giathapnhat'=>$giathapnhat,':loinhuan'=>$loinhuan,':soluong'=>$soluong,
             ':hinhcover'=>$hinhcover,':nhanxet'=>($nhanxet ?: null),':hientrang'=>$hientrang,':masp'=>$masp]
        );
        $success = true;
        $product = runQuery("SELECT * FROM SANPHAM WHERE MASP = :masp", $conn, [':masp' => $masp])->fetch();
    }
}

$allCats = runQuery("SELECT MADM, TENDM FROM DANHMUC ORDER BY TENDM", $conn)->fetchAll();
$allSuppliers = runQuery("SELECT MANCC, TENNCC FROM NHACUNGCAP ORDER BY TENNCC", $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8" />
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sửa sản phẩm - Hippie Admin</title>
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
            <i class="fa fa-edit"></i> Sửa sản phẩm: <?php echo htmlspecialchars($masp); ?>
        </h4>
        <a href="productsAdmin.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php if ($success): ?>
    <div class="alert-success-hippie"><i class="fa fa-check-circle"></i> Cập nhật sản phẩm thành công!</div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="card-header"><i class="fa fa-tags"></i> Thông tin sản phẩm</div>
        <div class="card-body">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) . '?MASP=' . urlencode($masp); ?>">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Mã sản phẩm</label>
                            <input class="form-control form-control-sm" type="text"
                                   value="<?php echo htmlspecialchars($product['MASP']); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Danh mục <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="MADM" required>
                                <?php foreach ($allCats as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['MADM']); ?>"
                                    <?php echo ($cat['MADM'] == $product['MADM']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['TENDM']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Nhà cung cấp</label>
                            <select class="form-control form-control-sm" name="MANCC">
                                <option value="">-- Không chọn --</option>
                                <?php foreach ($allSuppliers as $supplier): ?>
                                <option value="<?php echo htmlspecialchars($supplier['MANCC']); ?>"
                                    <?php echo ($supplier['MANCC'] == ($product['MANCC'] ?? '')) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($supplier['TENNCC']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Nhãn (badge)</label>
                            <select class="form-control form-control-sm" name="NHANXET">
                                <option value="">-- Không có --</option>
                                <option value="Bán chạy" <?php echo ($product['NHANXET']=='Bán chạy') ? 'selected' : ''; ?>>Bán chạy</option>
                                <option value="Mới" <?php echo ($product['NHANXET']=='Mới') ? 'selected' : ''; ?>>Mới</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="text" name="TENSP"
                                   value="<?php echo htmlspecialchars($product['TENSP']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giá bán (₫) <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="number" id="giaBan" name="GIATHAPNHAT"
                                   placeholder="0" min="0" required
                                   value="<?php echo $product['GIATHAPNHAT']; ?>"
                                   onchange="tinhGiaCuoi()" oninput="tinhGiaCuoi()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">% Giảm giá</label>
                            <input class="form-control form-control-sm" type="number" id="phanTramGiam" name="phanTramGiam"
                                   placeholder="0" min="0" max="100" value="0"
                                   onchange="tinhGiaCuoi()" oninput="tinhGiaCuoi()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giá cuối cùng (₫)</label>
                            <input class="form-control form-control-sm" type="number" id="giaCuoi" 
                                   placeholder="0" disabled style="background:#f5f5f5;" value="<?php echo $product['GIADEXUAT']; ?>">
                        </div>
                    </div>
                    <input type="hidden" name="GIADEXUAT" id="giadexuat" value="<?php echo $product['GIADEXUAT']; ?>">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giá vốn (₫)</label>
                            <input class="form-control form-control-sm" type="number" id="giaVon" name="GIAVON"
                                   placeholder="0" min="0"
                                   value="<?php echo $product['GIAVON'] ?? 0; ?>"
                                   onchange="tinhLoinhuan()" oninput="tinhLoinhuan()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Lợi nhuận (₫)</label>
                            <input class="form-control form-control-sm" type="number" id="loiNhuan" name="LOINHUAN"
                                   placeholder="0" min="0" disabled style="background:#f5f5f5;" value="<?php echo $product['LOINHUAN'] ?? 0; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Số lượng tồn kho</label>
                            <input class="form-control form-control-sm" type="number" name="SOLUONG"
                                   placeholder="0" min="0"
                                   value="<?php echo $product['SOLUONG'] ?? 0; ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Link ảnh bìa (URL)</label>
                            <input class="form-control form-control-sm" type="text" name="HINHCOVER"
                                   value="<?php echo htmlspecialchars($product['HINHCOVER'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giới thiệu sản phẩm</label>
                            <textarea class="form-control form-control-sm" name="GIOITHIEUSP" rows="3">
<?php echo htmlspecialchars($product['GIOITHIEUSP'] ?? ''); ?>
                            </textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Thông tin chi tiết</label>
                            <textarea class="form-control form-control-sm" name="THONGTINSP" rows="4">
<?php echo htmlspecialchars($product['THONGTINSP'] ?? ''); ?>
                            </textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check" style="padding-left:0;">
                            <input class="form-check-input" type="checkbox" name="HIENTRANG" id="hientrang"
                                   <?php echo ($product['HIENTRANG'] ?? 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="hientrang" style="font-weight:500;">
                                <i class="fa fa-eye"></i> Hiển thị sản phẩm trên website
                            </label>
                            <small class="d-block text-muted" style="margin-left:24px;">Bỏ check để ẩn sản phẩm khỏi mua bán</small>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-hippie">
                    <i class="fa fa-save"></i> Lưu thay đổi
                </button>
                <a href="productsAdmin.php" class="btn btn-outline-secondary ml-2">Hủy</a>
            </form>
        </div>
    </div>
</div>
</div>
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
function tinhGiaCuoi() {
    const giaBan = parseFloat(document.getElementById('giaBan').value) || 0;
    const phanTram = parseFloat(document.getElementById('phanTramGiam').value) || 0;
    const giaCuoi = giaBan / (1 - phanTram/100);
    document.getElementById('giaCuoi').value = isFinite(giaCuoi) ? Math.round(giaCuoi) : 0;
    document.getElementById('giadexuat').value = Math.round(giaCuoi);
    tinhLoinhuan();
}
function tinhLoinhuan() {
    const giaBan = parseFloat(document.getElementById('giaBan').value) || 0;
    const giaVon = parseFloat(document.getElementById('giaVon').value) || 0;
    const loiNhuan = giaBan - giaVon;
    document.getElementById('loiNhuan').value = loiNhuan > 0 ? Math.round(loiNhuan) : 0;
}
document.addEventListener('DOMContentLoaded', function() {
    tinhGiaCuoi();
});
</script>
</body>
</html>

