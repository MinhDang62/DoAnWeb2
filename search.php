<?php
// Chuyển hướng đến trang tìm kiếm nâng cao với các tham số
$query = http_build_query($_GET);
header("Location: search_advanced.php" . ($query ? "?" . $query : ""));
exit();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tìm kiáº¿m "<?php echo htmlspecialchars($keyword); ?>" - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-3">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chá»§</a></li>
                <li class="breadcrumb-item active">Tìm kiáº¿m</li>
            </ol>
        </nav>

        <h4 style="font-weight:800; color:var(--hippie-brown); margin-bottom:20px;">
            <?php if (!empty($keyword)): ?>
            Káº¿t quáº£ tÃ¬m kiáº¿m: "<span style="color:var(--hippie-orange);"><?php echo htmlspecialchars($keyword); ?></span>"
            <span style="font-size:14px; color:#888; font-weight:400;">(<?php echo $total; ?> sáº£n pháº©m)</span>
            <?php else: ?>
            Tìm kiáº¿m sáº£n pháº©m
            <?php endif; ?>
        </h4>

        <?php if (!empty($keyword) && $total == 0): ?>
        <div class="text-center py-5">
            <i class="fa fa-search" style="font-size:48px; color:#ccc;"></i>
            <h4 class="mt-3 text-muted">KhÃ´ng tÃ¬m tháº¥y sáº£n pháº©m nÃ o.</h4>
            <p class="text-muted">HÃ£y thá»­ tÃ¬m kiáº¿m vá»›i tá»« khÃ³a khÃ¡c.</p>
            <a href="products.php" class="btn-hippie d-inline-block mt-3">Xem táº¥t cáº£ sáº£n pháº©m</a>
        </div>
        <?php elseif (!empty($keyword)): ?>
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
                                <i class="fa fa-shopping-bag"></i> Thêm vÃ o giá»
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endfor; endif; ?>
        </div>

        <?php if (is_array($rs) && !empty($rs['page_links'])): ?>
        <div class="d-flex justify-content-center mt-3">
            <?php echo $rs['page_links']; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <div class="text-center py-5 text-muted">
            <i class="fa fa-search" style="font-size:48px; color:#ddd;"></i>
            <p class="mt-3">Nhập từ khóa vào ô tìm kiếm để tìm sản phẩm.</p>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php include "layout/footer.php"; ?>
</body>
</html>

