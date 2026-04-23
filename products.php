<?php
require_once "myFunction.php";
$conn = connectDB();

define("PDPP", 20);

$madm      = $_GET["danhmuc"] ?? "";
$page      = (int)($_GET["pageNumber"] ?? 1);
$sort      = $_GET["sort"] ?? "default";
$keyword   = trim($_GET["keyword"] ?? "");
$min_price = (int)($_GET["min_price"] ?? 0);
$max_price = (int)($_GET["max_price"] ?? 0);

$collectionHeroes = [
    'AoThun'    => ['title' => 'Áo Thun Nam',        'desc' => 'Chất liệu cotton cao cấp, thoáng mát, dễ phối đồ. Từ basic đến premium.', 'bg' => 'linear-gradient(135deg,#1a0a04,#3a1f0d)', 'img' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&q=80'],
    'AoSomi'    => ['title' => 'Áo Sơ Mi Nam',       'desc' => 'Phong cách tối giản The Minimalist. Vải premium anti-wrinkle luôn phẳng đẹp.', 'bg' => 'linear-gradient(135deg,#0a1a2e,#1a3a5c)', 'img' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=800&q=80'],
    'AoKhoac'   => ['title' => 'Áo Khoác Nam',       'desc' => 'Năng động và thời trang. BST The Trainer dành cho những ai luôn vận động.', 'bg' => 'linear-gradient(135deg,#111,#333)', 'img' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=800&q=80'],
    'AoPolo'    => ['title' => 'Áo Polo Nam',         'desc' => 'Thanh lịch và linh hoạt. Cotton Pique cao cấp, phù hợp mọi hoàn cảnh.', 'bg' => 'linear-gradient(135deg,#2d1b00,#5a3800)', 'img' => 'https://images.unsplash.com/photo-1571455786673-9d9d6c194f90?w=800&q=80'],
    'AoLen'     => ['title' => 'Áo Len & Hoodie',    'desc' => 'Ấm áp, mềm mịn cho những ngày se lạnh. BST Thu Đông đặc biệt của Hippie.', 'bg' => 'linear-gradient(135deg,#2a0a00,#5a2010)', 'img' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=800&q=80'],
    'Quan'      => ['title' => 'Quần Dài Nam',        'desc' => 'Kaki, chino, jogger – đa dạng kiểu dáng, bền chắc và thoải mái.', 'bg' => 'linear-gradient(135deg,#1a2a1a,#2d4a2d)', 'img' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=800&q=80'],
    'QuanJeans' => ['title' => 'Quần Jeans Nam',      'desc' => 'BST Jean (Denim) – Từ classic slim đến straight, đen đến xanh.', 'bg' => 'linear-gradient(135deg,#0a1020,#1a2a40)', 'img' => 'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=800&q=80'],
    'QuanShort' => ['title' => 'Quần Short Nam',      'desc' => 'Thoáng mát, co giãn. Phù hợp gym, đi biển hay mặc nhà.', 'bg' => 'linear-gradient(135deg,#0a1a1a,#1a3a3a)', 'img' => 'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=800&q=80'],
    'BoDo'      => ['title' => 'Bộ Đồ & Set Outfit', 'desc' => 'Phối đồ đồng bộ từ trên xuống dưới. Mua set tiết kiệm hơn mua lẻ.', 'bg' => 'linear-gradient(135deg,#1a0a2a,#3a1a5a)', 'img' => 'https://images.unsplash.com/photo-1606902965551-dce093cda6e7?w=800&q=80'],
    'PhuKien'   => ['title' => 'Phụ Kiện',            'desc' => 'Thắt lưng, túi xách, hoàn thiện phong cách của bạn.', 'bg' => 'linear-gradient(135deg,#1a1a0a,#3a3a1a)', 'img' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a45?w=800&q=80'],
    'SALE'      => ['title' => '⚡ SALE – Giá Tốt',  'desc' => 'Sản phẩm đang giảm giá. Nhanh tay kẻo hết!', 'bg' => 'linear-gradient(135deg,#5a0000,#a00000)', 'img' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&q=80'],
];
$hero = $collectionHeroes[$madm] ?? null;

if (!empty($keyword)) {
    $keyword_safe = $conn->quote('%' . $keyword . '%');
    $sql = "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM 
            WHERE (sp.TENSP LIKE $keyword_safe OR sp.GIOITHIEUSP LIKE $keyword_safe) AND sp.HIENTRANG=1";
    $pageTitle = 'Kết quả: "' . htmlspecialchars($keyword) . '"';
    $link = "products.php?keyword=" . urlencode($keyword) . "&";
} elseif (!empty($madm) && $madm !== 'SALE') {
    $madm_safe = $conn->quote($madm);
    $sql = "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM WHERE sp.MADM=$madm_safe AND sp.HIENTRANG=1";
    $link = "products.php?danhmuc=" . urlencode($madm) . "&";
    $catResult = runQuery("SELECT TENDM FROM DANHMUC WHERE MADM = :madm", $conn, [':madm' => $madm]);
    $catRow = $catResult->fetch();
    $pageTitle = $catRow ? htmlspecialchars($catRow['TENDM']) : 'Sản phẩm';
} elseif ($madm === 'SALE') {
    $sql = "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM 
            WHERE sp.GIADEXUAT > sp.GIATHAPNHAT AND sp.HIENTRANG=1";
    $link = "products.php?danhmuc=SALE&";
    $pageTitle = "Sản phẩm SALE";
} else {
    $sql = "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM WHERE sp.HIENTRANG=1";
    $link = "products.php?";
    $pageTitle = "Tất cả sản phẩm";
}

$sortLabel = "Mặc định";

if ($min_price > 0 || $max_price > 0) {
    if (strpos($sql, 'WHERE') === false) {
        $sql .= " WHERE ";
    } else {
        $sql .= " AND ";
    }
    if ($min_price > 0 && $max_price > 0) {
        $sql .= "sp.GIATHAPNHAT BETWEEN $min_price AND $max_price";
    } elseif ($min_price > 0) {
        $sql .= "sp.GIATHAPNHAT >= $min_price";
    } else {
        $sql .= "sp.GIATHAPNHAT <= $max_price";
    }
}

switch ($sort) {
    case "price_asc":
        $sql .= " ORDER BY sp.GIATHAPNHAT ASC";
        $sortLabel = "Giá tăng dần";
        $link .= "sort=price_asc&";
        break;
    case "price_desc":
        $sql .= " ORDER BY sp.GIATHAPNHAT DESC";
        $sortLabel = "Giá giảm dần";
        $link .= "sort=price_desc&";
        break;
    case "discount":
        $sql .= " ORDER BY (sp.GIADEXUAT - sp.GIATHAPNHAT) DESC";
        $sortLabel = "Giảm giá nhiều nhất";
        $link .= "sort=discount&";
        break;
    default:
        $link .= "sort=default&";
}

$rs = getItemsPaging($sql, $conn, $link, $page, PDPP);
$totalItems = runQuery(preg_replace('/ORDER BY.+$/', '', $sql), $conn)->rowCount();

// Category icon badge map
$catIconMap = [
    'AoThun'    => ['emoji' => '👕', 'label' => 'Áo thun',  'color' => '#c85a00'],
    'AoSomi'    => ['emoji' => '👔', 'label' => 'Sơ mi',    'color' => '#1a6fb0'],
    'AoKhoac'   => ['emoji' => '🧥', 'label' => 'Áo khoác', 'color' => '#333333'],
    'AoPolo'    => ['emoji' => '👕', 'label' => 'Polo',      'color' => '#2d8a4e'],
    'AoLen'     => ['emoji' => '🧶', 'label' => 'Áo len',   'color' => '#8b4513'],
    'Quan'      => ['emoji' => '👖', 'label' => 'Quần dài',  'color' => '#3a5a8c'],
    'QuanJeans' => ['emoji' => '👖', 'label' => 'Jeans',     'color' => '#1a4080'],
    'QuanShort' => ['emoji' => '🩳', 'label' => 'Short',     'color' => '#2a7a5a'],
    'BoDo'      => ['emoji' => '🎽', 'label' => 'Bộ đồ',    'color' => '#7a3a9a'],
    'PhuKien'   => ['emoji' => '🎒', 'label' => 'Phụ kiện', 'color' => '#8a5a2a'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $pageTitle; ?> - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<!-- COLLECTION HERO -->
<?php if ($hero): ?>
<div class="collection-hero" style="background:<?php echo $hero['bg']; ?>;">
    <div class="collection-hero-content">
        <img class="collection-hero-img" src="<?php echo $hero['img']; ?>"
             alt="<?php echo htmlspecialchars($hero['title']); ?>"
             onerror="this.style.display='none'">
        <div class="collection-hero-text">
            <h1><?php echo htmlspecialchars($hero['title']); ?></h1>
            <p><?php echo htmlspecialchars($hero['desc']); ?></p>
            <a href="#product-list" class="btn-hero">Xem Lookbook Bộ Sưu Tập</a>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- FILTER BAR -->
<div class="hippie-filter-bar">
    <div class="hippie-filter-inner">
        <span class="yn-filter-label">Bộ lọc:</span>

        <!-- Kiểu sản phẩm (danh mục) - Auto Select -->
        <div class="yn-filt-drop">
            <button class="yn-filt-btn" id="categorybtn">Kiểu sản phẩm <i class="fa fa-caret-down"></i></button>
            <div class="yn-filt-list">
                <select onchange="if(this.value) { window.location.href=this.value; document.getElementById('categorybtn').innerText = this.options[this.selectedIndex].text + ' '; }" style="width:100%; padding:6px; border:1px solid #ddd; border-radius:4px; font-size:12px; cursor:pointer;">
                    <option value="">-- Chọn danh mục --</option>
                    <option value="products.php" <?php echo empty($madm)?'selected':''; ?>>Tất cả sản phẩm</option>
                    <option value="products.php?danhmuc=SALE" <?php echo $madm==='SALE'?'selected':''; ?>>⚡ SALE</option>
                    <?php
                    $fcConn = connectDB();
                    $fcCats = runQuery("SELECT MADM, TENDM FROM DANHMUC ORDER BY MADM", $fcConn)->fetchAll();
                    $fcConn = null;
                    foreach ($fcCats as $fc):
                    ?>
                    <option value="products.php?danhmuc=<?php echo urlencode($fc['MADM']); ?>" 
                            <?php echo $madm===$fc['MADM']?'selected':''; ?>>
                        <?php echo htmlspecialchars($fc['TENDM']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Sắp xếp (hiển thị tùy chọn) -->
        <div class="yn-filt-drop">
            <button class="yn-filt-btn" id="sortbtn">Sắp xếp: Mặc định <i class="fa fa-caret-down"></i></button>
            <div class="yn-filt-list">
                <?php 
                $sortOptions = [
                    'default' => 'Mặc định',
                    'price_asc' => 'Giá: Thấp→Cao',
                    'price_desc' => 'Giá: Cao→Thấp',
                    'discount' => 'Giảm giá nhiều nhất'
                ];
                $pfx = ($madm?'danhmuc='.urlencode($madm).'&':($keyword?'keyword='.urlencode($keyword).'&':''));
                foreach ($sortOptions as $sortKey => $sortLabel):
                    $sortUrl = 'products.php?'.$pfx.'sort='.$sortKey;
                    if ($min_price > 0 || $max_price > 0) {
                        $sortUrl .= '&min_price='.$min_price.'&max_price='.$max_price;
                    }
                ?>
                <a href="<?php echo $sortUrl; ?>" 
                   onclick="document.getElementById('sortbtn').innerHTML = '<i class=&quot;fa fa-check&quot;></i> Sắp xếp: <?php echo $sortLabel; ?> <i class=&quot;fa fa-caret-down&quot;></i>'; return false;"
                   class="<?php echo $sort==$sortKey?'active':''; ?>">
                    <?php echo $sortLabel; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Khoảng giá -->
        <div class="yn-filt-drop">
            <button class="yn-filt-btn">Khoảng giá <i class="fa fa-caret-down"></i></button>
            <div class="yn-filt-list" style="width:220px;padding:12px;">
                <form method="get" style="font-size:12px;">
                    <?php if ($madm): ?><input type="hidden" name="danhmuc" value="<?php echo urlencode($madm); ?>"><?php endif; ?>
                    <?php if ($keyword): ?><input type="hidden" name="keyword" value="<?php echo urlencode($keyword); ?>"><?php endif; ?>
                    <div class="mb-2">
                        <label>Từ:</label>
                        <input type="number" name="min_price" placeholder="Từ" value="<?php echo $min_price; ?>" style="width:100%;padding:6px;border:1px solid #ddd;border-radius:4px;">
                    </div>
                    <div class="mb-2">
                        <label>Đến:</label>
                        <input type="number" name="max_price" placeholder="Đến" value="<?php echo $max_price; ?>" style="width:100%;padding:6px;border:1px solid #ddd;border-radius:4px;">
                    </div>
                    <button type="submit" style="width:100%;padding:8px;background:var(--hippie-orange);color:white;border:none;border-radius:4px;font-weight:600;cursor:pointer;">Lọc</button>
                </form>
            </div>
        </div>

        <span style="font-size:13px;color:#888;"><strong><?php echo $totalItems; ?></strong> sản phẩm</span>
    </div>
</div>

<main id="product-list" class="hippie-products-grid">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" style="margin-bottom:16px;">
        <ol class="breadcrumb" style="margin:0;">
            <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
            <li class="breadcrumb-item active"><?php echo $pageTitle; ?></li>
        </ol>
    </nav>
    <!-- Product grid -->
    <div class="hippie-products-row">
        <?php if (empty($rs) || (is_array($rs) && (count($rs) - 1) == 0)): ?>
        <div style="width:100%;text-align:center;padding:60px 20px;">
            <i class="fa fa-search" style="font-size:48px;color:#ccc;"></i>
            <h4 style="margin-top:16px;color:#aaa;">Không tìm thấy sản phẩm nào.</h4>
            <a href="products.php" class="btn-hippie" style="margin-top:16px;display:inline-block;">Xem tất cả sản phẩm</a>
        </div>
        <?php elseif (is_array($rs)):
            for ($i = 0; $i < count($rs) - 1; $i++):
                $row = $rs[$i];
                $discount = calcDiscount($row['GIADEXUAT'], $row['GIATHAPNHAT']);
                $imgSrc = $row['HINHCOVER'] ? htmlspecialchars($row['HINHCOVER']) : '';
        ?>
        <div class="hippie-prod-col">
            <div class="product-card">
                <?php if ($row['NHANXET'] === 'Bán chạy'): ?>
                <div class="good-price-badge">Giá<br>Rất Tốt</div>
                <?php elseif ($discount > 0): ?>
                <div class="discount-badge">-<?php echo $discount; ?>%</div>
                <?php endif; ?>
                <?php if ($row['NHANXET'] === 'Mới'): ?>
                <div class="new-badge">MỚI</div>
                <?php endif; ?>
                <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                    <div class="img-wrap">
                        <?php if (isset($catIconMap[$row['MADM']])): $ci = $catIconMap[$row['MADM']]; ?>
                        <div class="cat-icon-badge" style="background:<?php echo $ci['color']; ?>;">
                            <span class="cat-icon-emoji"><?php echo $ci['emoji']; ?></span>
                            <span class="cat-icon-text"><?php echo $ci['label']; ?></span>
                        </div>
                        <?php endif; ?>
                        <img src="<?php echo $imgSrc; ?>"
                             alt="<?php echo htmlspecialchars($row['TENSP']); ?>"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='https://placehold.co/300x400?text=Hippie';">
                    </div>
                </a>
                <div class="card-content">
                    <div class="product-cat"><?php echo htmlspecialchars($row['TENDM']); ?></div>
                    <a href="product-detail.php?MASP=<?php echo urlencode($row['MASP']); ?>">
                        <div class="product-name"><?php echo htmlspecialchars($row['TENSP']); ?></div>
                    </a>
                    <div style="display:flex;align-items:center;margin-top:4px;">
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
        <?php endfor; endif; ?>
    </div>

    <?php if (is_array($rs) && !empty($rs['page_links'])): ?>
    <div style="display:flex;justify-content:center;margin-top:24px;">
        <?php echo $rs['page_links']; ?>
    </div>
    <?php endif; ?>

</main>

<?php include "layout/footer.php"; ?>
</body>
</html>

