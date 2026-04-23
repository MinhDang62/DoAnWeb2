<?php
require_once "myFunction.php";
$conn = connectDB();
$masp = $_GET["MASP"] ?? "";
$masp = htmlspecialchars($masp);

if (empty($masp)) {
    header("Location: products.php");
    exit();
}

$stmtSP = runQuery(
    "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM WHERE sp.MASP = :masp",
    $conn, [':masp' => $masp]
);
$product = $stmtSP->fetch();

if (!$product) {
    header("Location: products.php");
    exit();
}

$stmtImgs = runQuery("SELECT * FROM HINHSP WHERE MASP = :masp ORDER BY IDHINHSP", $conn, [':masp' => $masp]);
$images = $stmtImgs->fetchAll();
if (empty($images) && !empty($product['HINHCOVER'])) {
    $images = [['LINKHINHSP' => $product['HINHCOVER'], 'IDHINHSP' => 'main', 'TEXTHINHSP' => $product['TENSP']]];
}

$stmtPB = runQuery("SELECT * FROM PHIENBANSP WHERE MASP = :masp ORDER BY KICHCO, MAUSAC", $conn, [':masp' => $masp]);
$variants = $stmtPB->fetchAll();

$stmtRel = runQuery(
    "SELECT * FROM SANPHAM WHERE MADM = :madm AND MASP != :masp ORDER BY RAND() LIMIT 4",
    $conn, [':madm' => $product['MADM'], ':masp' => $masp]
);
$related = $stmtRel->fetchAll();

$discount = calcDiscount($product['GIADEXUAT'], $product['GIATHAPNHAT']);
$mainImg  = !empty($images) ? $images[0]['LINKHINHSP'] : $product['HINHCOVER'];

$stmtCost = runQuery(
    "SELECT MAX(GIANHAP) as GIANHAP FROM CHITIETNHAP ct 
     JOIN PHIENBANSP pb ON ct.MAPB = pb.MAPB 
     WHERE pb.MASP = :masp",
    $conn, [':masp' => $masp]
);
$costRow = $stmtCost->fetch();
$giavon = $costRow['GIANHAP'] ?? 0;
$giaban = $product['GIATHAPNHAT'] ?? 0;
$loinhuan = $giaban - $giavon;
$phanTramLoiNhuan = $giavon > 0 ? round(($loinhuan / $giavon) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo htmlspecialchars($product['TENSP']); ?> - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-3">
    <div class="container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item">
                    <a href="products.php?danhmuc=<?php echo urlencode($product['MADM']); ?>">
                        <?php echo htmlspecialchars($product['TENDM']); ?>
                    </a>
                </li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['TENSP']); ?></li>
            </ol>
        </nav>

        <!-- Product Detail -->
        <div class="product-detail-wrap mb-4">
            <div class="row">
                <!-- Gallery -->
                <div class="col-md-5 mb-3">
                    <div class="product-gallery">
                        <div class="main-img">
                            <img id="mainProductImg"
                                 src="<?php echo htmlspecialchars($mainImg); ?>"
                                 alt="<?php echo htmlspecialchars($product['TENSP']); ?>"
                                 onerror="this.onerror=null;this.src='https://placehold.co/400x400?text=No+Image';">
                        </div>
                        <?php if (count($images) > 1): ?>
                        <div class="thumb-list mt-2">
                            <?php foreach ($images as $idx => $img): ?>
                            <div class="thumb-item <?php echo $idx == 0 ? 'active' : ''; ?>"
                                 onclick="switchThumb('<?php echo htmlspecialchars($img['LINKHINHSP']); ?>', this)">
                                <img src="<?php echo htmlspecialchars($img['LINKHINHSP']); ?>"
                                     alt=""
                                     onerror="this.onerror=null;this.src='https://placehold.co/64x64';">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Info -->
                <div class="col-md-7">
                    <div class="product-info">
                        <div class="product-meta">
                            <span class="text-muted">Danh mục: </span>
                            <a href="products.php?danhmuc=<?php echo urlencode($product['MADM']); ?>"
                               style="color:var(--hippie-orange);">
                                <?php echo htmlspecialchars($product['TENDM']); ?>
                            </a>
                            &nbsp;|&nbsp;
                            <span class="text-muted">Mã SP: </span>
                            <span><?php echo htmlspecialchars($product['MASP']); ?></span>
                            &nbsp;|&nbsp;
                            <span class="fa fa-star" style="color:#f5c842;"></span>
                            <span class="fa fa-star" style="color:#f5c842;"></span>
                            <span class="fa fa-star" style="color:#f5c842;"></span>
                            <span class="fa fa-star" style="color:#f5c842;"></span>
                            <span class="fa fa-star-half-o" style="color:#f5c842;"></span>
                            <span class="text-muted">(4.5)</span>
                        </div>

                        <h1 class="product-title"><?php echo htmlspecialchars($product['TENSP']); ?></h1>

                        <div class="price-box" style="background:#f9f0e6; padding:16px; border-radius:8px; margin-bottom:16px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                                <span style="font-size:13px; color:#666;">Giá gốc:</span>
                                <span style="font-size:14px; text-decoration:line-through; color:#aaa;">
                                    <?php echo formatPrice($product['GIADEXUAT']); ?>
                                </span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; border-top:1px solid #e0d0c0; padding-top:10px;">
                                <span style="font-size:13px; color:#666;">Giá bán hiện tại:</span>
                                <span style="font-size:20px; font-weight:800; color:var(--hippie-brown);">
                                    <?php echo formatPrice($product['GIATHAPNHAT']); ?>
                                </span>
                            </div>
                            <?php if ($product['GIADEXUAT'] > $product['GIATHAPNHAT']): ?>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:13px; color:#666;">Tiết kiệm:</span>
                                <span style="font-size:16px; font-weight:700; color:var(--hippie-green);">
                                    <i class="fa fa-check-circle"></i> -<?php echo $discount; ?>% 
                                    (<?php echo formatPrice($product['GIADEXUAT'] - $product['GIATHAPNHAT']); ?>)
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <p style="font-size:14px; color:#555; line-height:1.7; border-top:1px solid #eee; padding-top:12px;">
                            <?php echo nl2br(htmlspecialchars($product['GIOITHIEUSP'])); ?>
                        </p>

                        <!-- Variants -->
                        <?php if (!empty($variants)): ?>
                        <form method="post" action="cart.php" id="addCartForm">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="MAPB" id="selectedVariant" value="<?php echo htmlspecialchars($variants[0]['MAPB']); ?>">
                            <input type="hidden" name="SOLUONG" value="1">

                            <!-- Size -->
                            <?php
                            $sizes  = array_unique(array_column($variants, 'KICHCO'));
                            $colors = array_unique(array_column($variants, 'MAUSAC'));
                            ?>
                            <div class="variant-section mb-3">
                                <h6>Chọn kích cỡ:</h6>
                                <?php foreach ($variants as $idx => $var): ?>
                                <span class="variant-btn <?php echo $idx == 0 ? 'selected' : ''; ?>"
                                      data-mapb="<?php echo htmlspecialchars($var['MAPB']); ?>"
                                      data-price="<?php echo $var['GIABAN']; ?>"
                                      onclick="selectVariant(this)"
                                      title="<?php echo htmlspecialchars($var['MAUSAC']); ?>">
                                    <?php echo htmlspecialchars($var['KICHCO']); ?>
                                </span>
                                <?php endforeach; ?>
                            </div>

                            <!-- Policies -->
                            <div class="mb-3 p-3"
                                 style="background:#fdf9f6; border-radius:8px; border:1px solid #f0e0d0;">
                                <div class="row text-center" style="font-size:12px; color:#555;">
                                    <div class="col-4">
                                        <i class="fa fa-exchange" style="font-size:20px; color:var(--hippie-orange);"></i>
                                        <div class="mt-1">Đổi size<br><strong>Miễn phí</strong></div>
                                    </div>
                                    <div class="col-4">
                                        <i class="fa fa-shield" style="font-size:20px; color:var(--hippie-orange);"></i>
                                        <div class="mt-1">Bảo hành nh<br><strong>365 ngày</strong></div>
                                    </div>
                                    <div class="col-4">
                                        <i class="fa fa-truck" style="font-size:20px; color:var(--hippie-orange);"></i>
                                        <div class="mt-1">Giao hàng<br><strong>Toàn quốc</strong></div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 flex-wrap">
                                <button type="submit" name="buyNow" class="btn-buy-now">
                                    <i class="fa fa-bolt"></i> Mua ngay
                                </button>
                                <button type="submit" class="btn-add-cart-lg">
                                    <i class="fa fa-shopping-bag"></i> Thêm vào giỏ hàng
                                </button>
                            </div>
                        </form>
                        <?php else: ?>
                        <form method="post" action="cart.php" id="addCartFormQuick">
                            <input type="hidden" name="action" value="add_quick">
                            <input type="hidden" name="MASP" value="<?php echo htmlspecialchars($masp); ?>">
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="submit" name="buyNow" class="btn-buy-now" style="flex:1;">
                                    <i class="fa fa-bolt"></i> Mua ngay
                                </button>
                                <button type="submit" class="btn-add-cart-lg" style="flex:1;">
                                    <i class="fa fa-shopping-bag"></i> Thêm vào giỏ hàng
                                </button>
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Description Tabs -->
            <div class="mt-4 pt-3" style="border-top:2px solid #f5f5f5;">
                <ul class="nav nav-tabs" id="productTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tabDesc">Mô tả sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabSpec">Thông tin chi tiết</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabSize">Hướng dẫn chọn size</a>
                    </li>
                </ul>
                <div class="tab-content pt-3">
                    <div class="tab-pane fade show active" id="tabDesc">
                        <p style="font-size:14px; line-height:1.9; color:#444;">
                            <?php echo nl2br(htmlspecialchars($product['GIOITHIEUSP'])); ?>
                        </p>
                    </div>
                    <div class="tab-pane fade" id="tabSpec">
                        <pre style="font-size:14px; line-height:1.9; color:#444; white-space:pre-wrap; font-family:inherit;">
<?php echo htmlspecialchars($product['THONGTINSP'] ?? 'Chưa có thông tin chi tiết.'); ?>
                        </pre>
                    </div>
                    <div class="tab-pane fade" id="tabSize">
                        <div class="table-responsive">
                            <table class="table table-bordered" style="font-size:13px; max-width:500px;">
                                <thead style="background:#3a1f0d; color:#fff;">
                                    <tr>
                                        <th>Size</th>
                                        <th>Chiều cao (cm)</th>
                                        <th>Cân nặng (kg)</th>
                                        <th>Ngực (cm)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>S</strong></td><td>162–167</td><td>52–58</td><td>84–88</td></tr>
                                    <tr><td><strong>M</strong></td><td>167–172</td><td>58–65</td><td>88–93</td></tr>
                                    <tr><td><strong>L</strong></td><td>172–177</td><td>65–73</td><td>93–98</td></tr>
                                    <tr><td><strong>XL</strong></td><td>177–182</td><td>73–82</td><td>98–104</td></tr>
                                    <tr><td><strong>2XL</strong></td><td>182–187</td><td>82–92</td><td>104–110</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <p style="font-size:13px; color:#888;">
                            * Nếu số đo nằm giữa 2 size, hãy chọn size lớn hơn để thoải mái hơn.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related)): ?>
        <div class="products-section">
            <div class="section-heading">
                <h2><i class="fa fa-th"></i> Sản phẩm tương tự</h2>
            </div>
            <div class="row">
                <?php foreach ($related as $row):
                    $rDiscount = calcDiscount($row['GIADEXUAT'], $row['GIATHAPNHAT']);
                    $rImg = $row['HINHCOVER'] ? htmlspecialchars($row['HINHCOVER']) : '';
                ?>
                <div class="col-6 col-md-3 mb-4">
                    <div class="product-card h-100">
                        <?php if ($rDiscount > 0): ?>
                        <div class="discount-badge">-<?php echo $rDiscount; ?>%</div>
                        <?php endif; ?>
                        <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                            <div class="img-wrap">
                                <img src="<?php echo $rImg; ?>"
                                     alt="<?php echo htmlspecialchars($row['TENSP']); ?>"
                                     onerror="this.onerror=null;this.src='https://placehold.co/300x300?text=No+Image';">
                            </div>
                        </a>
                        <div class="card-content">
                            <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                                <div class="product-name"><?php echo htmlspecialchars($row['TENSP']); ?></div>
                            </a>
                            <div class="product-price"><?php echo formatPrice($row['GIATHAPNHAT']); ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php include "layout/footer.php"; ?>
</body>
</html>

