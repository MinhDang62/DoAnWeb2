<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$success = false;
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $masp       = htmlspecialchars(trim($_POST['MASP'] ?? ''));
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

    // Xử lý upload ảnh
    if (isset($_FILES['HINHUPLOAD']) && $_FILES['HINHUPLOAD']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../assets/images/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = basename($_FILES['HINHUPLOAD']['name']);
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($fileExt, $allowedExts)) {
            $error = "Định dạng ảnh không được hỗ trợ. Cho phép: jpg, png, gif, webp";
        } else {
            $newFileName = $masp . '_' . time() . '.' . $fileExt;
            $uploadPath = $uploadDir . $newFileName;
            
            if (move_uploaded_file($_FILES['HINHUPLOAD']['tmp_name'], $uploadPath)) {
                $hinhcover = '/hippie/assets/images/products/' . $newFileName;
            } else {
                $error = "Lỗi khi tải ảnh lên. Vui lòng thử lại.";
            }
        }
    } elseif (isset($_FILES['HINHUPLOAD']) && $_FILES['HINHUPLOAD']['error'] !== UPLOAD_ERR_NO_FILE) {
        $error = "Lỗi tải ảnh: " . $_FILES['HINHUPLOAD']['error'];
    }

    if (empty($masp) || empty($madm) || empty($tensp)) {
        $error = "Vui lòng điền mã SP, danh mục và tên sản phẩm!";
    } else {
        $check = runQuery("SELECT MASP FROM SANPHAM WHERE MASP = :masp", $conn, [':masp' => $masp])->fetch();
        if ($check) {
            $error = "Mã sản phẩm đã tồn tại!";
        } else {
            // Auto-calculate profit if both prices given
            if ($giavon > 0 && $giathapnhat > 0 && $loinhuan == 0) {
                $loinhuan = $giathapnhat - $giavon;
            }
            
            runQuery(
                "INSERT INTO SANPHAM (MASP, MADM, MANCC, TENSP, GIOITHIEUSP, THONGTINSP, GIAVON, GIADEXUAT, GIATHAPNHAT, LOINHUAN, SOLUONG, HINHCOVER, NHANXET, HIENTRANG)
                 VALUES (:masp, :madm, :mancc, :tensp, :gioithieu, :thongtin, :giavon, :giadexuat, :giathapnhat, :loinhuan, :soluong, :hinhcover, :nhanxet, :hientrang)",
                $conn,
                [':masp'=>$masp,':madm'=>$madm,':mancc'=>($mancc ?: null),':tensp'=>$tensp,':gioithieu'=>$gioithieu,
                 ':thongtin'=>$thongtin,':giavon'=>$giavon,':giadexuat'=>$giadexuat,':giathapnhat'=>$giathapnhat,
                 ':loinhuan'=>$loinhuan,':soluong'=>$soluong,':hinhcover'=>$hinhcover,
                 ':nhanxet'=>($nhanxet ?: null),':hientrang'=>$hientrang]
            );
            
            // Tạo phiên bản mặc định để có thể nhập hàng
            $mapb = 'PB' . date('YmdHis') . rand(1000, 9999);
            runQuery(
                "INSERT INTO PHIENBANSP (MAPB, MASP, KICHCO, MAUSAC, SOLUONGTONKHO) VALUES (:mapb, :masp, :kc, :mau, :sl)",
                $conn,
                [':mapb'=>$mapb, ':masp'=>$masp, ':kc'=>'Mặc định', ':mau'=>'Mặc định', ':sl'=>$soluong]
            );
            
            $success = true;
        }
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
<title>Thêm sản phẩm - Hippie Admin</title>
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
            <i class="fa fa-plus-circle"></i> Thêm sản phẩm mới
        </h4>
        <a href="productsAdmin.php" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <?php if ($success): ?>
    <div class="alert-success-hippie">
        <i class="fa fa-check-circle"></i> Thêm sản phẩm thành công!
        <a href="productAdd.php" style="color:var(--hippie-brown);">Thêm sản phẩm khác</a>
        &nbsp;|&nbsp;
        <a href="productsAdmin.php" style="color:var(--hippie-brown);">Xem danh sách</a>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert-hippie"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="card-header"><i class="fa fa-tags"></i> Thông tin sản phẩm</div>
        <div class="card-body">
            <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Mã sản phẩm <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="text" name="MASP"
                                   placeholder="VD: AT001" required
                                   value="<?php echo isset($_POST['MASP']) ? htmlspecialchars($_POST['MASP']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Danh mục <span class="text-danger">*</span></label>
                            <select class="form-control form-control-sm" name="MADM" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($allCats as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['MADM']); ?>"
                                    <?php echo (isset($_POST['MADM']) && $_POST['MADM'] == $cat['MADM']) ? 'selected' : ''; ?>>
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
                                    <?php echo (isset($_POST['MANCC']) && $_POST['MANCC'] == $supplier['MANCC']) ? 'selected' : ''; ?>>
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
                                <option value="Bán chạy" <?php echo (isset($_POST['NHANXET']) && $_POST['NHANXET']=='Bán chạy') ? 'selected' : ''; ?>>Bán chạy</option>
                                <option value="Mới" <?php echo (isset($_POST['NHANXET']) && $_POST['NHANXET']=='Mới') ? 'selected' : ''; ?>>Mới</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="text" name="TENSP"
                                   placeholder="Nhập tên sản phẩm" required
                                   value="<?php echo isset($_POST['TENSP']) ? htmlspecialchars($_POST['TENSP']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giá bán (₫) <span class="text-danger">*</span></label>
                            <input class="form-control form-control-sm" type="number" id="giaBan" name="GIATHAPNHAT"
                                   placeholder="0" required
                                   value="<?php echo isset($_POST['GIATHAPNHAT']) ? (int)$_POST['GIATHAPNHAT'] : ''; ?>"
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
                                   placeholder="0" disabled style="background:#f5f5f5;">
                        </div>
                    </div>
                    <input type="hidden" name="GIADEXUAT" id="giadexuat" value="0">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giá vốn (₫)</label>
                            <input class="form-control form-control-sm" type="number" id="giaVon" name="GIAVON"
                                   placeholder="0"
                                   value="<?php echo isset($_POST['GIAVON']) ? (int)$_POST['GIAVON'] : ''; ?>"
                                   onchange="tinhLoinhuan()" oninput="tinhLoinhuan()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Lợi nhuận (₫)</label>
                            <input class="form-control form-control-sm" type="number" id="loiNhuan" name="LOINHUAN"
                                   placeholder="0" min="0" disabled style="background:#f5f5f5;">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Số lượng tồn kho</label>
                            <input class="form-control form-control-sm" type="number" name="SOLUONG"
                                   placeholder="0"
                                   value="<?php echo isset($_POST['SOLUONG']) ? (int)$_POST['SOLUONG'] : '0'; ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Ảnh bìa sản phẩm</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div style="border:2px dashed #ccc; padding:15px; border-radius:5px; text-align:center;">
                                        <input type="file" id="hinhUpload" name="HINHUPLOAD" accept="image/*" 
                                               style="display:none;" onchange="previewImage(event)">
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                onclick="document.getElementById('hinhUpload').click();">
                                            <i class="fa fa-upload"></i> Chọn ảnh từ máy tính
                                        </button>
                                        <div id="uploadInfo" style="margin-top:10px; font-size:12px; color:#666;"></div>
                                        <img id="previewImg" src="" style="max-width:100%; max-height:150px; margin-top:10px; display:none;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:12px; font-weight:600; color:#999;">HOẶC nhập link URL:</label>
                                    <input class="form-control form-control-sm" type="text" name="HINHCOVER"
                                           id="hinhUrl" placeholder="https://..."
                                           value="<?php echo isset($_POST['HINHCOVER']) ? htmlspecialchars($_POST['HINHCOVER']) : ''; ?>">
                                    <small style="color:#999;">Nếu tải ảnh từ máy, phần này sẽ tự động cập nhật</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Giới thiệu sản phẩm</label>
                            <textarea class="form-control form-control-sm" name="GIOITHIEUSP" rows="3"
                                      placeholder="Mô tả ngắn về sản phẩm..."><?php echo isset($_POST['GIOITHIEUSP']) ? htmlspecialchars($_POST['GIOITHIEUSP']) : ''; ?></textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Thông tin chi tiết</label>
                            <textarea class="form-control form-control-sm" name="THONGTINSP" rows="4"
                                      placeholder="Chất liệu, công nghệ, thông số kỹ thuật..."><?php echo isset($_POST['THONGTINSP']) ? htmlspecialchars($_POST['THONGTINSP']) : ''; ?></textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check" style="padding-left:0;">
                            <input class="form-check-input" type="checkbox" name="HIENTRANG" id="hientrang"
                                   <?php echo (!isset($_POST['HIENTRANG']) || $_POST['HIENTRANG']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="hientrang" style="font-weight:500;">
                                <i class="fa fa-eye"></i> Hiển thị sản phẩm trên website
                            </label>
                            <small class="d-block text-muted" style="margin-left:24px;">Bỏ check để ẩn sản phẩm khỏi mua bán</small>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-hippie" onclick="return confirm('Lưu sản phẩm mới?');">
                    <i class="fa fa-save"></i> Lưu sản phẩm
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
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewImg = document.getElementById('previewImg');
            previewImg.src = e.target.result;
            previewImg.style.display = 'block';
            document.getElementById('uploadInfo').textContent = file.name + ' (' + (file.size / 1024).toFixed(2) + ' KB)';
        };
        reader.readAsDataURL(file);
    }
}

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
    const loinhuan = giaBan - giaVon;
    document.getElementById('loiNhuan').value = loinhuan > 0 ? Math.round(loinhuan) : 0;
}

document.getElementById('giaBan').addEventListener('change', tinhGiaCuoi);
document.getElementById('giaVon').addEventListener('change', tinhLoinhuan);
</script>
</body>
</html>

