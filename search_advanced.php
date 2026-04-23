<?php
require_once "myFunction.php";
$conn = connectDB();

$keyword   = trim($_GET["keyword"] ?? "");
$category  = trim($_GET["category"] ?? "");
$min_price = (int)($_GET["min_price"] ?? 0);
$max_price = (int)($_GET["max_price"] ?? 0);
$page      = (int)($_GET["pageNumber"] ?? 1);
$sort      = $_GET["sort"] ?? "default";

define("SPP", 12);

// Xây dựng câu SQL tìm kiếm nâng cao
$conditions = [];
$baseSQL = "SELECT sp.*, dm.TENDM FROM SANPHAM sp JOIN DANHMUC dm ON sp.MADM=dm.MADM WHERE sp.HIENTRANG=1";

// Tìm kiếm theo keyword
if (!empty($keyword)) {
    $keyword_safe = $conn->quote('%' . $keyword . '%');
    $conditions[] = "(sp.TENSP LIKE $keyword_safe OR sp.GIOITHIEUSP LIKE $keyword_safe OR sp.THONGTINSP LIKE $keyword_safe)";
}

// Lọc theo danh mục
if (!empty($category)) {
    $category_safe = $conn->quote($category);
    $conditions[] = "sp.MADM = $category_safe";
}

// Lọc theo khoảng giá
if ($min_price > 0 || $max_price > 0) {
    if ($min_price > 0 && $max_price > 0) {
        $conditions[] = "sp.GIATHAPNHAT BETWEEN $min_price AND $max_price";
    } elseif ($min_price > 0) {
        $conditions[] = "sp.GIATHAPNHAT >= $min_price";
    } else {
        $conditions[] = "sp.GIATHAPNHAT <= $max_price";
    }
}

// Kết hợp các điều kiện
if (!empty($conditions)) {
    $sql = $baseSQL . " AND " . implode(" AND ", $conditions);
} else {
    $sql = $baseSQL;
}

// Sắp xếp
$sortLabel = "Mặc định";
switch ($sort) {
    case "price_asc":
        $sql .= " ORDER BY sp.GIATHAPNHAT ASC";
        $sortLabel = "Giá tăng dần";
        break;
    case "price_desc":
        $sql .= " ORDER BY sp.GIATHAPNHAT DESC";
        $sortLabel = "Giá giảm dần";
        break;
    case "discount":
        $sql .= " ORDER BY (sp.GIADEXUAT - sp.GIATHAPNHAT) DESC";
        $sortLabel = "Giảm giá nhiều nhất";
        break;
    default:
        $sql .= " ORDER BY sp.MASP";
}

// Build link pagination
$link = "search.php?";
if (!empty($keyword)) $link .= "keyword=" . urlencode($keyword) . "&";
if (!empty($category)) $link .= "category=" . urlencode($category) . "&";
if ($min_price > 0) $link .= "min_price=" . $min_price . "&";
if ($max_price > 0) $link .= "max_price=" . $max_price . "&";
if ($sort !== "default") $link .= "sort=" . urlencode($sort) . "&";

$rs = getItemsPaging($sql, $conn, $link, $page, SPP);
$total = runQuery(preg_replace('/ORDER BY.+$/', '', $sql), $conn)->rowCount();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo !empty($keyword) ? 'Tìm: "' . htmlspecialchars($keyword) . '"' : 'Tìm kiếm nâng cao'; ?> - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .search-filter { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #e0e0e0; }
        .search-filter h5 { color: var(--hippie-brown); font-weight: 600; margin-bottom: 12px; }
        .filter-group { margin-bottom: 12px; }
        .filter-group label { font-size: 13px; font-weight: 600; color: #333; display: block; margin-bottom: 6px; }
        .filter-group input, .filter-group select { font-size: 13px; }
        .active-filters { margin: 10px 0; font-size: 13px; }
        .active-filter-tag { background: var(--hippie-orange); color: white; padding: 4px 10px; border-radius: 20px; display: inline-block; margin-right: 5px; margin-bottom: 5px; }
        .active-filter-tag a { color: white; cursor: pointer; margin-left: 5px; font-weight: bold; text-decoration: none; }
        .active-filter-tag a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-3">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item active">Tìm kiếm</li>
            </ol>
        </nav>

        <h3 style="font-weight:800; color:var(--hippie-brown); margin-bottom:20px;">
            <i class="fa fa-search"></i>
            <?php 
                if (!empty($keyword) || !empty($category) || $min_price > 0 || $max_price > 0) {
                    echo 'Kết quả tìm kiếm';
                    if (!empty($keyword)) {
                        echo ': <span style="color:var(--hippie-orange);">"' . htmlspecialchars($keyword) . '"</span>';
                    }
                    echo ' <span style="font-size:14px; color:#888; font-weight:400;">(' . $total . ' sản phẩm)</span>';
                } else {
                    echo 'Tìm kiếm sản phẩm';
                }
            ?>
        </h3>

        <!-- BỘ LỌC TÌM KIẾM NÂNG CAO -->
        <div class="search-filter">
            <h5><i class="fa fa-filter"></i> Tìm kiếm nâng cao</h5>
            <form method="get" action="search.php">
                <div class="row">
                    <div class="col-md-3">
                        <div class="filter-group">
                            <label>Tên sản phẩm</label>
                            <input type="text" name="keyword" class="form-control form-control-sm" 
                                   placeholder="Nhập tên sản phẩm..." value="<?php echo htmlspecialchars($keyword); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="filter-group">
                            <label>Danh mục</label>
                            <select name="category" class="form-control form-control-sm">
                                <option value="">-- Tất cả danh mục --</option>
                                <?php
                                $cats = runQuery("SELECT MADM, TENDM FROM DANHMUC ORDER BY TENDM", $conn)->fetchAll();
                                foreach ($cats as $cat):
                                ?>
                                <option value="<?php echo $cat['MADM']; ?>" <?php echo $category === $cat['MADM'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['TENDM']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="filter-group">
                            <label>Giá từ (₫)</label>
                            <input type="number" name="min_price" class="form-control form-control-sm" 
                                   placeholder="0" value="<?php echo $min_price > 0 ? $min_price : ''; ?>" min="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="filter-group">
                            <label>Giá đến (₫)</label>
                            <input type="number" name="max_price" class="form-control form-control-sm" 
                                   placeholder="0" value="<?php echo $max_price > 0 ? $max_price : ''; ?>" min="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div style="margin-top: 23px;">
                            <button type="submit" class="btn btn-sm w-100" style="background: var(--hippie-brown); color: white; font-weight: 600;">
                                <i class="fa fa-search"></i> Tìm
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Hiển thị bộ lọc đang hoạt động -->
            <?php if (!empty($keyword) || !empty($category) || $min_price > 0 || $max_price > 0): ?>
            <div class="active-filters">
                <strong style="font-size: 12px; color: #666;">Bộ lọc đang hoạt động:</strong><br>
                <?php if (!empty($keyword)): ?>
                    <span class="active-filter-tag">
                        Tên: "<?php echo htmlspecialchars($keyword); ?>"
                        <a href="search.php?<?php 
                            if (!empty($category)) echo 'category=' . urlencode($category) . '&';
                            if ($min_price > 0) echo 'min_price=' . $min_price . '&';
                            if ($max_price > 0) echo 'max_price=' . $max_price . '&';
                        ?>" title="Xóa">✕</a>
                    </span>
                <?php endif; ?>
                <?php if (!empty($category)): 
                    $catName = runQuery("SELECT TENDM FROM DANHMUC WHERE MADM=:madm", $conn, [':madm'=>$category])->fetch()['TENDM'] ?? $category;
                ?>
                    <span class="active-filter-tag">
                        Danh mục: <?php echo htmlspecialchars($catName); ?>
                        <a href="search.php?<?php 
                            if (!empty($keyword)) echo 'keyword=' . urlencode($keyword) . '&';
                            if ($min_price > 0) echo 'min_price=' . $min_price . '&';
                            if ($max_price > 0) echo 'max_price=' . $max_price . '&';
                        ?>" title="Xóa">✕</a>
                    </span>
                <?php endif; ?>
                <?php if ($min_price > 0): ?>
                    <span class="active-filter-tag">
                        Từ: <?php echo number_format($min_price); ?>₫
                        <a href="search.php?<?php 
                            if (!empty($keyword)) echo 'keyword=' . urlencode($keyword) . '&';
                            if (!empty($category)) echo 'category=' . urlencode($category) . '&';
                            if ($max_price > 0) echo 'max_price=' . $max_price . '&';
                        ?>" title="Xóa">✕</a>
                    </span>
                <?php endif; ?>
                <?php if ($max_price > 0): ?>
                    <span class="active-filter-tag">
                        Đến: <?php echo number_format($max_price); ?>₫
                        <a href="search.php?<?php 
                            if (!empty($keyword)) echo 'keyword=' . urlencode($keyword) . '&';
                            if (!empty($category)) echo 'category=' . urlencode($category) . '&';
                            if ($min_price > 0) echo 'min_price=' . $min_price . '&';
                        ?>" title="Xóa">✕</a>
                    </span>
                <?php endif; ?>
                <a href="search.php" style="font-size: 12px; color: var(--hippie-orange); margin-left: 10px; text-decoration: underline;">Xóa tất cả</a>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($total == 0 && (!empty($keyword) || !empty($category) || $min_price > 0 || $max_price > 0)): ?>
        <div class="text-center py-5">
            <i class="fa fa-search" style="font-size:48px; color:#ccc;"></i>
            <h4 class="mt-3 text-muted">Không tìm thấy sản phẩm nào.</h4>
            <p class="text-muted">Hãy thử thay đổi các tiêu chí tìm kiếm.</p>
            <a href="products.php" class="btn" style="background: var(--hippie-brown); color: white; margin-top: 15px;">Xem tất cả sản phẩm</a>
        </div>
        <?php elseif ($total > 0): ?>

        <!-- SORT & RESULT COUNT -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <span style="font-size: 14px; color: #666;">Tìm thấy <strong><?php echo $total; ?></strong> sản phẩm</span>
            <div style="font-size: 12px;">
                <strong>Sắp xếp:</strong>
                <?php 
                $sortOptions = [
                    'default' => 'Mặc định',
                    'price_asc' => 'Giá: Thấp→Cao',
                    'price_desc' => 'Giá: Cao→Thấp',
                    'discount' => 'Giảm giá'
                ];
                foreach ($sortOptions as $sortKey => $sortLabel):
                    $sortUrl = 'search.php?';
                    if (!empty($keyword)) $sortUrl .= 'keyword=' . urlencode($keyword) . '&';
                    if (!empty($category)) $sortUrl .= 'category=' . urlencode($category) . '&';
                    if ($min_price > 0) $sortUrl .= 'min_price=' . $min_price . '&';
                    if ($max_price > 0) $sortUrl .= 'max_price=' . $max_price . '&';
                    if ($sortKey !== "default") $sortUrl .= 'sort=' . urlencode($sortKey);
                ?>
                <a href="<?php echo $sortUrl; ?>" style="margin-left: 8px; color: <?php echo $sort === $sortKey ? 'var(--hippie-orange)' : '#666'; ?>; font-weight: <?php echo $sort === $sortKey ? 'bold' : 'normal'; ?>; text-decoration: none;">
                    <?php echo $sortLabel; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- DANH SÁCH SẢN PHẨM -->
        <div class="row">
            <?php if (is_array($rs)):
                for ($i = 0; $i < count($rs) - 1; $i++):
                    $row = $rs[$i];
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
                                <i class="fa fa-shopping-bag"></i> Thêm vào giỏ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endfor; endif; ?>
        </div>

        <!-- PAGINATION -->
        <?php if (is_array($rs) && !empty($rs['page_links'])): ?>
        <div class="d-flex justify-content-center mt-4">
            <?php echo $rs['page_links']; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="fa fa-search" style="font-size:48px; color:#ddd;"></i>
            <p class="mt-3">Nhập từ khóa vào ô tìm kiếm để tìm sản phẩm.</p>
            <a href="products.php" class="btn" style="background: var(--hippie-brown); color: white; margin-top: 15px;">Xem tất cả sản phẩm</a>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php include "layout/footer.php"; ?>
</body>
</html>
