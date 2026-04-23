<?php
require_once __DIR__ . "/../myFunction.php";
requireAdmin();

$conn = connectDB();
$msg  = '';

// Hàm lấy danh mục được phép nhập cho một NCC từ database
function getAllowedDanhMucByNCC($mancc, $conn) {
    $stmt = runQuery(
        "SELECT MADM FROM NCC_DANHMUC_MAPPING WHERE MANCC = :mancc",
        $conn,
        [':mancc' => $mancc]
    );
    $result = $stmt->fetchAll();
    return array_column($result, 'MADM');
}

// Xử lý thêm phiếu nhập
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_phieu') {
    $mapn    = 'PN' . date('YmdHis');
    $mancc   = trim($_POST['MANCC'] ?? '');
    $ngay    = date('Y-m-d'); // Lấy từ server, không từ input
    $ghichu  = trim($_POST['GHICHU'] ?? '');
    $mapbs   = $_POST['MAPB'] ?? [];
    $soluongs= $_POST['SOLUONG'] ?? [];
    $gianhaps= $_POST['GIANHAP'] ?? [];

    if (empty($mancc) || empty($mapbs)) {
        $msg = '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Vui lòng chọn nhà cung cấp và ít nhất 1 sản phẩm.</div>';
    } else {
        // KIỂM ĐỊNH: LẤY DANH MỤC CHO PHÉP
        $allowedDanhMuc = getAllowedDanhMucByNCC($mancc, $conn);
        $validError = false;
        
        foreach ($mapbs as $i => $mapb) {
            if (!empty($mapb)) {
                // Lấy thông tin sản phẩm từ MAPB
                $pbInfo = runQuery(
                    "SELECT sp.MASP, sp.MADM, sp.MANCC FROM PHIENBANSP pb 
                     JOIN SANPHAM sp ON pb.MASP=sp.MASP 
                     WHERE pb.MAPB=:mapb", 
                    $conn, 
                    [':mapb'=>$mapb]
                )->fetch();
                
                if (!$pbInfo) {
                    $msg = '<div class="alert alert-danger"><strong><i class="fa fa-times-circle"></i> Lỗi:</strong> Không tìm thấy sản phẩm ' . htmlspecialchars($mapb) . '!</div>';
                    $validError = true;
                    break;
                }
                
                $masp = $pbInfo['MASP'];
                $madm = $pbInfo['MADM'];
                $nccSP = $pbInfo['MANCC'];
                
                // Kiểm tra sản phẩm có thuộc NCC không
                if ($nccSP !== $mancc) {
                    $msg = '<div class="alert alert-danger"><strong><i class="fa fa-times-circle"></i> Lỗi:</strong> Sản phẩm ' . htmlspecialchars($masp) . ' không thuộc NCC ' . htmlspecialchars($mancc) . '!</div>';
                    $validError = true;
                    break;
                }
                
                // Nếu NCC có mapping danh mục, kiểm tra xem sản phẩm có trong danh mục được phép không
                if (!empty($allowedDanhMuc) && !in_array($madm, $allowedDanhMuc)) {
                    $msg = '<div class="alert alert-danger"><strong><i class="fa fa-times-circle"></i> Lỗi:</strong> NCC ' . htmlspecialchars($mancc) . ' không được phép nhập sản phẩm ' . htmlspecialchars($masp) . ' (Danh mục: ' . htmlspecialchars($madm) . ')!</div>';
                    $validError = true;
                    break;
                }
                
                // Kiểm tra giá nhập bắt buộc
                $gn = (int)($gianhaps[$i] ?? 0);
                if ($gn <= 0) {
                    $msg = '<div class="alert alert-danger"><strong><i class="fa fa-times-circle"></i> Lỗi:</strong> Giá nhập bắt buộc phải > 0 cho dòng ' . ($i+1) . '!</div>';
                    $validError = true;
                    break;
                }

                // Kiểm tra số lượng
                $sl = (int)($soluongs[$i] ?? 0);
                if ($sl <= 0) {
                    $msg = '<div class="alert alert-danger"><strong><i class="fa fa-times-circle"></i> Lỗi:</strong> Số lượng bắt buộc phải > 0 cho dòng ' . ($i+1) . '!</div>';
                    $validError = true;
                    break;
                }
            }
        }
        
        if (!$validError) {
            try {
                // Tạo phiếu nhập
                runQuery("INSERT INTO PHIEUNHAP (MAPN,MANCC,NGAYNHAP,GHICHU,TRANGTHAI) VALUES (:mapn,:mancc,:ngay,:ghichu,'Nháp')",
                    $conn, [':mapn'=>$mapn,':mancc'=>$mancc,':ngay'=>$ngay,':ghichu'=>$ghichu]);

                // Thêm chi tiết phiếu
                foreach ($mapbs as $i => $mapb) {
                    $sl = (int)($soluongs[$i] ?? 0);
                    $gn = (int)($gianhaps[$i] ?? 0);
                    if ($sl > 0 && !empty($mapb) && $gn > 0) {
                        runQuery("INSERT INTO CHITIETNHAP (MAPN,MAPB,SOLUONG,GIANHAP) VALUES (:mapn,:mapb,:sl,:gn)",
                            $conn, [':mapn'=>$mapn,':mapb'=>$mapb,':sl'=>$sl,':gn'=>$gn]);
                        // Cập nhật tồn kho
                        runQuery("UPDATE PHIENBANSP SET SOLUONGTONKHO=SOLUONGTONKHO+:sl WHERE MAPB=:mapb",
                            $conn, [':sl'=>$sl,':mapb'=>$mapb]);
                    }
                }
                
                $msg = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> <strong>Thành công!</strong> Phiếu nhập ' . htmlspecialchars($mapn) . ' đã được tạo. Ngày nhập: ' . htmlspecialchars($ngay) . '</div>';
            } catch (Exception $e) {
                $msg = '<div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> Lỗi: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        }
    }
}

// Load NCC & Phiên bản SP
$nccList = runQuery("SELECT * FROM NHACUNGCAP ORDER BY MANCC", $conn)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm phiếu nhập - Quản lý kho hàng</title>
    <link rel="stylesheet" href="../vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root {
            --hippie-brown: #5a4a42;
            --hippie-orange: #d4a574;
            --hippie-light: #f5f1ed;
        }
        body {
            background-color: #f8f7f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-card {
            background: white;
            border: 1px solid #e0d7ce;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(90,74,66,0.08);
        }
        .card-header {
            background: linear-gradient(135deg, #5a4a42 0%, #6b5a52 100%);
            color: white;
            padding: 14px 20px;
            font-weight: 600;
            border-bottom: 3px solid #d4a574;
        }
        .card-body {
            padding: 20px;
        }
        .form-group label {
            color: #5a4a42;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .form-control-sm {
            font-size: 13px;
            border-color: #d0c4ba;
        }
        .form-control-sm:focus {
            border-color: #d4a574;
            box-shadow: 0 0 0 0.2rem rgba(212,165,116,0.25);
        }
        .btn-hippie {
            background-color: #d4a574;
            border-color: #d4a574;
            color: white;
            font-weight: 600;
        }
        .btn-hippie:hover {
            background-color: #c49458;
            border-color: #c49458;
            color: white;
        }
        .sp-row {
            background: #fafaf8;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            border: 1px solid #ebe5dd;
        }
        .sp-row:hover {
            background: #fff;
            border-color: #d4a574;
        }
        .thanhtien-display {
            display: inline-block;
            background: #f0e2d3;
            padding: 4px 8px;
            border-radius: 4px;
            color: var(--hippie-brown);
        }
        .badge {
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 20px;
        }
        .text-required {
            color: #dc3545;
            font-weight: 700;
        }
        .info-badge {
            background: #e3f2fd;
            color: #0d47a1;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            border-left: 4px solid #0d47a1;
        }
    </style>
</head>
<body>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <!-- Header -->
            <div style="margin-bottom: 20px;">
                <a href="warehouseAdmin.php" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Quay lại danh sách
                </a>
                <h2 style="display: inline-block; margin-left: 10px; color: var(--hippie-brown);">
                    <i class="fa fa-plus-square"></i> Tạo phiếu nhập hàng mới
                </h2>
            </div>

            <!-- Thông báo -->
            <?php if (!empty($msg)) echo $msg; ?>

            <!-- Thông tin phiếu -->
            <div class="admin-card" style="background:#f0e2d3; margin-bottom: 20px;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p style="margin: 0; color:#5a4a42;">
                                <strong><i class="fa fa-calendar"></i> Ngày nhập (Thời gian thực):</strong>
                                <br><span style="font-size:16px; color:var(--hippie-orange);"><?php echo date('d/m/Y', strtotime(date('Y-m-d'))); ?></span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p style="margin: 0; color:#5a4a42;">
                                <strong><i class="fa fa-info-circle"></i> Thông tin:</strong>
                                <br><small>Phiếu này được tạo lập theo ngày máy tính hiện tại</small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form tạo phiếu -->
            <form method="post" action="warehouseAddAdmin.php" id="formNhapChiTiet">
                <input type="hidden" name="action" value="add_phieu">

                <!-- Thông tin cơ bản -->
                <div class="admin-card mb-4">
                    <div class="card-header">
                        <i class="fa fa-info-circle"></i> Thông tin phiếu nhập
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nhà cung cấp <span class="text-required">*</span></label>
                                    <select name="MANCC" class="form-control form-control-sm" id="nccSelect" required>
                                        <option value="">-- Chọn nhà cung cấp --</option>
                                        <?php foreach ($nccList as $ncc): ?>
                                        <option value="<?php echo $ncc['MANCC']; ?>">
                                            <?php echo htmlspecialchars($ncc['MANCC'] . ' - ' . $ncc['TENNCC']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="text-muted d-block mt-1">Chọn nhà cung cấp để lọc sản phẩm phù hợp</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ghi chú (Tùy chọn)</label>
                                    <input type="text" name="GHICHU" class="form-control form-control-sm"
                                           placeholder="Ví dụ: Hàng mùa hè, hàng bổ sung...">
                                    <small class="text-muted d-block mt-1">Thêm ghi chú để dễ theo dõi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chi tiết hàng nhập -->
                <div class="admin-card mb-4">
                    <div class="card-header">
                        <i class="fa fa-boxes"></i> Chi tiết hàng nhập
                    </div>
                    <div class="card-body">
                        <div class="info-badge">
                            <i class="fa fa-lightbulb-o"></i> <strong>Mẹo:</strong> Nhập chi tiết từng sản phẩm, số lượng và giá. 
                            Tổng tiền sẽ tính toán tự động.
                        </div>

                        <label style="font-size:13px;font-weight:600;margin-top:15px;display:block;color:var(--hippie-brown);">
                            Danh sách sản phẩm <span class="text-required">*</span>
                        </label>

                        <div id="spRowsContainer">
                            <div class="sp-row">
                                <div class="row align-items-end g-2">
                                    <div class="col-12 col-md-5">
                                        <label style="font-size:12px; font-weight:600; margin-bottom:4px; display:block;">Sản phẩm <span class="text-required">*</span></label>
                                        <select name="MAPB[]" class="form-control form-control-sm product-select" onchange="calculateRow(this)">
                                            <option value="">-- Chọn sản phẩm --</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label style="font-size:12px; font-weight:600; margin-bottom:4px; display:block;">Số lượng <span class="text-required">*</span></label>
                                        <input type="number" name="SOLUONG[]" class="form-control form-control-sm soluong-input"
                                               placeholder="0" min="1" step="1" onchange="calculateRow(this)" oninput="calculateRow(this)">
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label style="font-size:12px; font-weight:600; margin-bottom:4px; display:block;">Giá nhập (₫) <span class="text-required">*</span></label>
                                        <input type="number" name="GIANHAP[]" class="form-control form-control-sm gianhap-input"
                                               placeholder="0" min="1" step="1" onchange="calculateRow(this)" oninput="calculateRow(this)">
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <label style="font-size:12px; font-weight:600; margin-bottom:4px; display:block;">Thành tiền</label>
                                        <div style="font-size:13px; font-weight:600; color:var(--hippie-orange); text-align:right;">
                                            <span class="thanhtien-display">0₫</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-1">
                                        <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-delete-row" 
                                                style="display:none;" title="Xóa dòng" onclick="deleteRow(this)">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 mt-3" onclick="addRow()">
                            <i class="fa fa-plus"></i> Thêm sản phẩm khác
                        </button>
                    </div>
                </div>

                <!-- Tóm tắt giá -->
                <div class="admin-card mb-4" style="background:#fffbf0; border:2px solid #d4a574;">
                    <div class="card-body">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:16px; font-weight:600; color:var(--hippie-brown);">
                                <i class="fa fa-calculator"></i> Tổng thành tiền nhập:
                            </span>
                            <span id="totalPrice" style="font-weight:700; color:var(--hippie-orange); font-size:20px; background:#f0e2d3; padding:10px 15px; border-radius:6px;">
                                0₫
                            </span>
                        </div>
                        <small class="text-muted d-block mt-2">Tính từ: Số lượng × Giá nhập của mỗi sản phẩm</small>
                    </div>
                </div>

                <!-- Nút hành động -->
                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-lg btn-hippie w-100">
                            <i class="fa fa-save"></i> <strong>Tạo phiếu nhập</strong>
                        </button>
                    </div>
                    <div class="col-md-6">
                        <a href="warehouseAdmin.php" class="btn btn-lg btn-outline-secondary w-100">
                            <i class="fa fa-times"></i> Hủy
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
// Load danh sách phiên bản sản phẩm cho NCC đang chọn
function loadPhienBanByNCC() {
    var nccSelect = document.getElementById('nccSelect');
    var selectedNCC = nccSelect.value;
    
    if (!selectedNCC) {
        // Nếu chưa chọn NCC, xóa tất cả option từ select
        document.querySelectorAll('select[name="MAPB[]"]').forEach(function(select) {
            select.innerHTML = '<option value="">-- Vui lòng chọn nhà cung cấp trước --</option>';
        });
        return;
    }
    
    // Fetch danh sách phiên bản sản phẩm từ server
    fetch('get_phienban_by_ncc.php?mancc=' + encodeURIComponent(selectedNCC), {
        credentials: 'include'
    })
        .then(function(response) {
            if (!response.ok) {
                throw new Error('HTTP error, status = ' + response.status);
            }
            return response.json();
        })
        .then(function(data) {
            // Kiểm tra nếu có error trong response
            if (data.error) {
                throw new Error(data.error);
            }
            
            // Cập nhật tất cả select MAPB
            document.querySelectorAll('select[name="MAPB[]"]').forEach(function(select) {
                var currentValue = select.value;
                select.innerHTML = '<option value="">-- Chọn sản phẩm --</option>';
                
                if (data.length === 0) {
                    select.innerHTML += '<option disabled>Không có sản phẩm nào</option>';
                } else {
                    data.forEach(function(pb) {
                        var opt = document.createElement('option');
                        opt.value = pb.MAPB;
                        opt.textContent = pb.TENSP + ' (' + pb.KICHCO + ' - ' + pb.MAUSAC + ') Tồn: ' + pb.SOLUONGTONKHO;
                        opt.setAttribute('data-masp', pb.MASP);
                        opt.setAttribute('data-stock', pb.SOLUONGTONKHO);
                        select.appendChild(opt);
                    });
                }
                
                // Restore previous value if it exists
                if (currentValue && data.some(function(pb) { return pb.MAPB === currentValue; })) {
                    select.value = currentValue;
                }
            });
        })
        .catch(function(error) {
            console.error('Error loading phiên bản:', error);
            document.querySelectorAll('select[name="MAPB[]"]').forEach(function(select) {
                select.innerHTML = '<option value="">-- Lỗi tải dữ liệu --</option>';
            });
            alert('⚠️ Lỗi khi tải danh sách sản phẩm:\n' + error.message + '\n\nVui lòng chọn lại nhà cung cấp.');
        });
}

// Tính toán hàng
function calculateRow(element) {
    var row = element.closest('.sp-row');
    var soLuongInput = row.querySelector('input[name="SOLUONG[]"]');
    var giaInput = row.querySelector('input[name="GIANHAP[]"]');
    var thanhTienSpan = row.querySelector('.thanhtien-display');

    var soLuong = parseInt(soLuongInput.value) || 0;
    var gia = parseInt(giaInput.value) || 0;
    var thanhTien = soLuong * gia;

    thanhTienSpan.textContent = thanhTien.toLocaleString() + '₫';
    updateTotalPrice();
}

// Cập nhật tổng giá
function updateTotalPrice() {
    var total = 0;
    document.querySelectorAll('.sp-row').forEach(function(row) {
        var soLuong = parseInt(row.querySelector('input[name="SOLUONG[]"]').value) || 0;
        var gia = parseInt(row.querySelector('input[name="GIANHAP[]"]').value) || 0;
        total += soLuong * gia;
    });
    document.getElementById('totalPrice').textContent = total.toLocaleString() + '₫';
}

// Thêm dòng mới
function addRow() {
    var container = document.getElementById('spRowsContainer');
    var firstRow = container.querySelector('.sp-row');
    var newRow = firstRow.cloneNode(true);
    
    // Reset values
    newRow.querySelectorAll('input').forEach(function(input) {
        input.value = '';
    });
    newRow.querySelectorAll('select').forEach(function(select) {
        select.value = '';
    });
    newRow.querySelector('.thanhtien-display').textContent = '0₫';
    
    container.appendChild(newRow);
    updateDeleteButtons();
    updateTotalPrice();
}

// Xóa dòng
function deleteRow(button) {
    button.closest('.sp-row').remove();
    updateDeleteButtons();
    updateTotalPrice();
}

// Update nút delete
function updateDeleteButtons() {
    var rows = document.querySelectorAll('.sp-row');
    var deleteButtons = document.querySelectorAll('.btn-delete-row');
    
    deleteButtons.forEach(function(btn) {
        if (rows.length > 1) {
            btn.style.display = 'block';
        } else {
            btn.style.display = 'none';
        }
    });
}

// Validate form trước submit
document.getElementById('formNhapChiTiet').addEventListener('submit', function(e) {
    var mancc = document.getElementById('nccSelect').value;
    var rows = document.querySelectorAll('.sp-row');
    var hasError = false;

    if (!mancc) {
        alert('❌ Vui lòng chọn nhà cung cấp!');
        e.preventDefault();
        return false;
    }

    rows.forEach(function(row, idx) {
        var mapbSelect = row.querySelector('select[name="MAPB[]"]');
        var soLuongInput = row.querySelector('input[name="SOLUONG[]"]');
        var giaInput = row.querySelector('input[name="GIANHAP[]"]');

        var mapb = mapbSelect.value.trim();
        var soLuong = parseInt(soLuongInput.value) || 0;
        var gia = parseInt(giaInput.value) || 0;

        if (mapb !== '' || soLuong > 0 || gia > 0) {
            if (!mapb) {
                mapbSelect.classList.add('is-invalid');
                hasError = true;
            } else {
                mapbSelect.classList.remove('is-invalid');
            }

            if (soLuong <= 0) {
                soLuongInput.classList.add('is-invalid');
                hasError = true;
            } else {
                soLuongInput.classList.remove('is-invalid');
            }

            if (gia <= 0) {
                giaInput.classList.add('is-invalid');
                hasError = true;
            } else {
                giaInput.classList.remove('is-invalid');
            }
        }
    });

    if (hasError) {
        alert('⚠️ Vui lòng kiểm tra:\n- Mỗi dòng phải có sản phẩm, số lượng > 0 và giá > 0\n- Không được để trống các trường bắt buộc');
        e.preventDefault();
        return false;
    }
});

// Initialize
window.addEventListener('load', function() {
    updateDeleteButtons();
    updateTotalPrice();
    loadPhienBanByNCC(); // Load sản phẩm lần đầu
});

// Reload khi thay đổi NCC
document.getElementById('nccSelect').addEventListener('change', function() {
    loadPhienBanByNCC();
    updateTotalPrice();
});

// Enforce số nguyên dương
document.addEventListener('input', function(e) {
    if (e.target.matches('input[name="SOLUONG[]"]') || e.target.matches('input[name="GIANHAP[]"]')) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    }
}, true);
</script>
</body>
</html>
