<?php
require_once "myFunction.php";
$conn = connectDB();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hippie - Thời trang nam chất lượng cao</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main>
    <!-- ===== HERO BANNER SLIDER ===== -->
    <div id="hippieCarousel" class="carousel slide hero-banner" data-ride="carousel" data-interval="4500">
        <ol class="carousel-indicators">
            <li data-target="#hippieCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#hippieCarousel" data-slide-to="1"></li>
            <li data-target="#hippieCarousel" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <!-- Slide 1 â€“ The Basic Collection -->
            <div class="carousel-item active">
                <div style="height:520px; background:url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&q=80') center/cover no-repeat; position:relative;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.65) 0%,rgba(0,0,0,0.15) 100%);"></div>
                    <div class="container" style="position:relative;height:100%;display:flex;align-items:center;">
                        <div style="max-width:560px;">
                            <div style="color:rgba(255,255,255,0.6); font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Bộ sưu tập mới 2025</div>
                            <h2 style="color:#fff; font-size:52px; font-weight:900; line-height:1.1; text-transform:uppercase; margin-bottom:16px;">
                                Thiết Yếu<br><span style="color:#f5a623;">Tối Giản</span>
                            </h2>
                            <p style="color:rgba(255,255,255,0.8); font-size:16px; margin-bottom:28px; line-height:1.7;">
                                Áo thun, sơ mi, quần jeans – phong cách sống của người đàn ông hiện đại.
                            </p>
                            <a href="products.php" class="btn-hippie" style="margin-right:12px;">Khám phá ngay</a>
                            <a href="products.php?danhmuc=AoThun" class="btn-hippie-outline">Áo thun</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 – The Trainer -->
            <div class="carousel-item">
                <div style="height:520px; background:url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=1600&q=80') center/cover no-repeat; position:relative;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.7) 0%,rgba(0,0,0,0.1) 100%);"></div>
                    <div class="container" style="position:relative;height:100%;display:flex;align-items:center;">
                        <div style="max-width:560px;">
                            <div style="color:rgba(255,255,255,0.6); font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">BST The Trainer</div>
                            <h2 style="color:#fff; font-size:52px; font-weight:900; line-height:1.1; text-transform:uppercase; margin-bottom:16px;">
                                Nâng Tầm<br><span style="color:#4fc3f7;">Buổi Tập</span>
                            </h2>
                            <p style="color:rgba(255,255,255,0.8); font-size:16px; margin-bottom:28px; line-height:1.7;">
                                Dòng đồ tập chuyên nghiệp với công nghệ Ultra Stretch và TwinFlex-Dry™.
                            </p>
                            <a href="products.php?danhmuc=AoKhoac" class="btn-hippie" style="margin-right:12px;">Xem bộ sưu tập</a>
                            <a href="products.php?danhmuc=QuanShort" class="btn-hippie-outline">Quần short</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 3 – Jean Collection -->
            <div class="carousel-item">
                <div style="height:520px; background:url('https://images.unsplash.com/photo-1542272391-03f9a10f0e22?w=1600&q=80') center/cover no-repeat; position:relative;">
                    <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,0.65) 0%,rgba(0,0,0,0.1) 100%);"></div>
                    <div class="container" style="position:relative;height:100%;display:flex;align-items:center;">
                        <div style="max-width:560px;">
                            <div style="color:rgba(255,255,255,0.6); font-size:12px; letter-spacing:3px; text-transform:uppercase; margin-bottom:12px;">Jean (Denim)</div>
                            <h2 style="color:#fff; font-size:52px; font-weight:900; line-height:1.1; text-transform:uppercase; margin-bottom:16px;">
                                BST Jean<br><span style="color:#90caf9;">Denim 2025</span>
                            </h2>
                            <p style="color:rgba(255,255,255,0.8); font-size:16px; margin-bottom:28px; line-height:1.7;">
                                Từ Original Jean cổ điển đến Tek Black Jean bền màu. Phong cách mới đẹp.
                            </p>
                            <a href="products.php?danhmuc=QuanJeans" class="btn-hippie" style="margin-right:12px;">Mua ngay</a>
                            <a href="products.php?danhmuc=SALE" class="btn-hippie-outline" style="border-color:#f5a623; color:#f5a623;">⚡ SALE</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#hippieCarousel" data-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#hippieCarousel" data-slide="next">
            <span class="carousel-control-next-icon"></span>
        </a>
    </div>

    <!-- ===== CATEGORY STRIP ===== -->
    <div class="category-strip">
        <div class="container">
            <div class="row justify-content-center">
                <?php
                $catIcons = [
                    'AoThun'    => ['fa-user',   '#f5ece5'],
                    'AoSomi'    => ['fa-briefcase','#ece5f5'],
                    'AoKhoac'   => ['fa-cloud',  '#e5eef5'],
                    'AoPolo'    => ['fa-star',   '#f5f0e5'],
                    'Quan'      => ['fa-male',   '#e5f5ec'],
                    'QuanJeans' => ['fa-circle', '#e5ecf5'],
                    'QuanShort' => ['fa-sun-o',  '#f5f5e5'],
                    'PhuKien'   => ['fa-diamond','#f5e5ec'],
                ];
                $conn2 = connectDB();
                $allCats = runQuery("SELECT MADM, TENDM FROM DANHMUC ORDER BY MADM", $conn2);
                while ($c = $allCats->fetch()):
                    $icon = $catIcons[$c['MADM']] ?? ['fa-tag', '#f5f5f5'];
                ?>
                <div class="col-3 col-md-1 mb-2 cat-strip-item">
                    <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>">
                        <div class="cat-strip-icon" style="background:<?php echo $icon[1]; ?>;">
                            <i class="fa <?php echo $icon[0]; ?>"></i>
                        </div>
                        <span><?php echo htmlspecialchars($c['TENDM']); ?></span>
                    </a>
                </div>
                <?php endwhile; $conn2 = null; ?>
            </div>
        </div>
    </div>

    <!-- ===== SẢN PHẨM NỔI BẬT ===== -->
    <div class="container products-section">
        <div class="section-heading">
            <h2><i class="fa fa-fire"></i> Sản phẩm nổi bật</h2>
            <a href="products.php">Xem tất cả <i class="fa fa-angle-right"></i></a>
        </div>
        <div class="row">
            <?php
            $featured = runQuery(
                "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM 
                 WHERE sp.HIENTRANG=1 ORDER BY RAND() LIMIT 8",
                $conn
            );
            while ($row = $featured->fetch()):
                $discount = calcDiscount($row['GIADEXUAT'], $row['GIATHAPNHAT']);
                $imgSrc = $row['HINHCOVER'] ? htmlspecialchars($row['HINHCOVER']) : 'assets/img/no-image.png';
            ?>
            <div class="col-6 col-md-3 mb-4">
                <div class="product-card h-100">
                    <?php if ($discount > 0): ?>
                    <div class="discount-badge">-<?php echo $discount; ?>%</div>
                    <?php endif; ?>
                    <?php if ($row['NHANXET'] === 'Mới'): ?>
                    <div class="new-badge">MỚI</div>
                    <?php endif; ?>
                    <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                        <div class="img-wrap">
                            <img src="<?php echo $imgSrc; ?>"
                                 alt="<?php echo htmlspecialchars($row['TENSP']); ?>"
                                 onerror="this.onerror=null;this.src='https://placehold.co/300x300?text=No+Image';">
                        </div>
                    </a>
                    <div class="card-content">
                        <div class="product-cat"><?php echo htmlspecialchars($row['TENDM']); ?></div>
                        <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                            <div class="product-name"><?php echo htmlspecialchars($row['TENSP']); ?></div>
                        </a>
                        <div class="d-flex align-items-center mt-1">
                            <span class="product-price"><?php echo formatPrice($row['GIATHAPNHAT']); ?></span>
                            <?php if ($row['GIADEXUAT'] > $row['GIATHAPNHAT']): ?>
                            <span class="product-old-price"><?php echo formatPrice($row['GIADEXUAT']); ?></span>
                            <?php endif; ?>
                        </div>
                        <form method="post" action="cart.php">
                            <input type="hidden" name="action" value="add_quick">
                            <input type="hidden" name="MASP" value="<?php echo htmlspecialchars($row['MASP']); ?>">
                            <button type="submit" class="btn-add-cart">
                                <i class="fa fa-shopping-bag"></i> Thêm vào giỏ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- ===== BANNER QUẢNG CÁO ===== -->
    <div style="background:linear-gradient(135deg,#3a1f0d,#6b3510); padding:40px 0; margin:10px 0;">
        <div class="container">
            <div class="row align-items-center text-center text-md-left">
                <div class="col-md-8 mb-3 mb-md-0">
                    <div style="color:rgba(255,255,255,0.7); font-size:13px; letter-spacing:3px; text-transform:uppercase;">
                        Ưu đãi đặc biệt
                    </div>
                    <h3 style="color:#fff; font-size:34px; font-weight:900; margin:8px 0; text-transform:uppercase;">
                        Mua 2 tặng 1 – Áo thun basic
                    </h3>
                    <p style="color:rgba(255,255,255,0.75); font-size:15px; margin:0;">
                        Áp dụng cho tất cả sản phẩm áo thun trong tháng này. Số lượng có hạn!
                    </p>
                </div>
                <div class="col-md-4 text-md-right">
                    <a href="products.php?danhmuc=AoThun" class="btn-hippie" style="font-size:16px; padding:14px 36px;">
                        Mua ngay
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== ÁO THUN & QUẦN JEANS ===== -->
    <div class="container products-section">
        <div class="row">
            <div class="col-md-6">
                <div class="section-heading">
                    <h2><i class="fa fa-user"></i> Áo thun</h2>
                    <a href="products.php?danhmuc=AoThun">Xem thêm <i class="fa fa-angle-right"></i></a>
                </div>
                <div class="row">
                    <?php
                    $aoThun = runQuery(
                        "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM
                         WHERE sp.MADM='AoThun' AND sp.HIENTRANG=1 LIMIT 4",
                        $conn
                    );
                    while ($row = $aoThun->fetch()):
                        $discount = calcDiscount($row['GIADEXUAT'], $row['GIATHAPNHAT']);
                        $imgSrc = $row['HINHCOVER'] ? htmlspecialchars($row['HINHCOVER']) : '';
                    ?>
                    <div class="col-6 mb-3">
                        <div class="product-card h-100">
                            <?php if ($discount > 0): ?>
                            <div class="discount-badge">-<?php echo $discount; ?>%</div>
                            <?php endif; ?>
                            <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                                <div class="img-wrap">
                                    <img src="<?php echo $imgSrc; ?>"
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
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="section-heading">
                    <h2><i class="fa fa-male"></i> Quần Jeans</h2>
                    <a href="products.php?danhmuc=QuanJeans">Xem thêm <i class="fa fa-angle-right"></i></a>
                </div>
                <div class="row">
                    <?php
                    $jeans = runQuery(
                        "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM
                         WHERE sp.MADM='QuanJeans' AND sp.HIENTRANG=1 LIMIT 4",
                        $conn
                    );
                    while ($row = $jeans->fetch()):
                        $discount = calcDiscount($row['GIADEXUAT'], $row['GIATHAPNHAT']);
                        $imgSrc = $row['HINHCOVER'] ? htmlspecialchars($row['HINHCOVER']) : '';
                    ?>
                    <div class="col-6 mb-3">
                        <div class="product-card h-100">
                            <?php if ($discount > 0): ?>
                            <div class="discount-badge">-<?php echo $discount; ?>%</div>
                            <?php endif; ?>
                            <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                                <div class="img-wrap">
                                    <img src="<?php echo $imgSrc; ?>"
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
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SIZE GUIDE STRIP ===== -->
    <div style="background:#fff; border-top:1px solid #eee; border-bottom:1px solid #eee; padding:28px 0;">
        <div class="container">
            <div class="text-center mb-4">
                <h4 style="font-weight:800; color:var(--hippie-brown); text-transform:uppercase; letter-spacing:1px;">
                    Hướng dẫn chọn form dáng
                </h4>
            </div>
            <div class="row text-center">
                <?php
                $forms = [
                    ['F1', 'Athletic', 'Dáng Bó',     '#c85a00', 'Vạm vỡ, cơ bắp'],
                    ['F2', 'Slim',     'Dáng Ôm Nhẹ', '#3a1f0d', 'Cân đối, thon gọn'],
                    ['F3', 'Regular',  'Dáng Suông',  '#2d6b35', 'Chuẩn, phổ biến'],
                    ['F4', 'Loose',    'Dáng Rộng',   '#1a1f3a', 'Thoải mái, oversized'],
                    ['F5', 'Boxy',     'Dáng Hộp',    '#4a1a3a', 'Thời trang, cá tính'],
                ];
                foreach ($forms as $f): ?>
                <div class="col-4 col-md mb-3">
                    <div style="border:2px solid <?php echo $f[3]; ?>; border-radius:8px; padding:14px 10px;
                                background:linear-gradient(160deg,<?php echo $f[3]; ?>15,<?php echo $f[3]; ?>05);">
                        <div style="font-size:22px; font-weight:900; color:<?php echo $f[3]; ?>;"><?php echo $f[0]; ?></div>
                        <div style="font-size:13px; font-weight:700; color:<?php echo $f[3]; ?>; text-transform:uppercase;"><?php echo $f[1]; ?></div>
                        <div style="font-size:12px; color:#555;">(<?php echo $f[2]; ?>)</div>
                        <div style="font-size:11px; color:#888; margin-top:4px;"><?php echo $f[4]; ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- ===== ÁO SƠ MI & PHỤ KIỆN ===== -->
    <div class="container products-section">
        <div class="section-heading">
            <h2><i class="fa fa-briefcase"></i> Áo sơ mi</h2>
            <a href="products.php?danhmuc=AoSomi">Xem tất cả <i class="fa fa-angle-right"></i></a>
        </div>
        <div class="row">
            <?php
            $somi = runQuery(
                "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM
                 WHERE sp.MADM='AoSomi' AND sp.HIENTRANG=1 LIMIT 4",
                $conn
            );
            while ($row = $somi->fetch()):
                $discount = calcDiscount($row['GIADEXUAT'], $row['GIATHAPNHAT']);
                $imgSrc = $row['HINHCOVER'] ? htmlspecialchars($row['HINHCOVER']) : '';
            ?>
            <div class="col-6 col-md-3 mb-4">
                <div class="product-card h-100">
                    <?php if ($discount > 0): ?>
                    <div class="discount-badge">-<?php echo $discount; ?>%</div>
                    <?php endif; ?>
                    <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                        <div class="img-wrap">
                            <img src="<?php echo $imgSrc; ?>"
                                 alt="<?php echo htmlspecialchars($row['TENSP']); ?>"
                                 onerror="this.onerror=null;this.src='https://placehold.co/300x300?text=No+Image';">
                        </div>
                    </a>
                    <div class="card-content">
                        <div class="product-cat"><?php echo htmlspecialchars($row['TENDM']); ?></div>
                        <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                            <div class="product-name"><?php echo htmlspecialchars($row['TENSP']); ?></div>
                        </a>
                        <div class="d-flex align-items-center mt-1">
                            <span class="product-price"><?php echo formatPrice($row['GIATHAPNHAT']); ?></span>
                            <?php if ($row['GIADEXUAT'] > $row['GIATHAPNHAT']): ?>
                            <span class="product-old-price"><?php echo formatPrice($row['GIADEXUAT']); ?></span>
                            <?php endif; ?>
                        </div>
                        <form method="post" action="cart.php">
                            <input type="hidden" name="action" value="add_quick">
                            <input type="hidden" name="MASP" value="<?php echo htmlspecialchars($row['MASP']); ?>">
                            <button type="submit" class="btn-add-cart">
                                <i class="fa fa-shopping-bag"></i> ThÁªm vÁ o giá»
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

</main>

<?php include "layout/footer.php"; ?>
</body>
</html>


