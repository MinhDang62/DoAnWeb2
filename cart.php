<?php
require_once "myFunction.php";

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $mapb = htmlspecialchars(trim($_POST['MAPB'] ?? ''));
        $qty  = max(1, (int)($_POST['SOLUONG'] ?? 1));
        if (!empty($mapb)) {
            addToCart($mapb, $qty);
        }
        if (isset($_POST['buyNow'])) {
            header("Location: cart.php");
            exit();
        }
        // Return JSON for AJAX requests
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'cartCount' => getCartCount()]);
            exit();
        }
        $ref = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: " . $ref);
        exit();

    } elseif ($action === 'add_quick') {
        $masp = htmlspecialchars(trim($_POST['MASP'] ?? ''));
        if (!empty($masp)) {
            $conn  = connectDB();
            $stmt  = runQuery("SELECT MAPB FROM PHIENBANSP WHERE MASP = :masp ORDER BY GIABAN ASC LIMIT 1", $conn, [':masp' => $masp]);
            $pbRow = $stmt->fetch();
            if ($pbRow) {
                addToCart($pbRow['MAPB'], 1);
            } else {
                addToCart($masp, 1);
            }
        }
        // Return JSON for AJAX requests
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'cartCount' => getCartCount()]);
            exit();
        }
        $ref = $_SERVER['HTTP_REFERER'] ?? 'index.php';
        header("Location: " . $ref);
        exit();

    } elseif ($action === 'update') {
        if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
            foreach ($_POST['quantities'] as $mapb => $qty) {
                $mapb = htmlspecialchars($mapb);
                $qty  = max(0, (int)$qty);
                if ($qty == 0) {
                    unset($_SESSION['cart'][$mapb]);
                } else {
                    $_SESSION['cart'][$mapb] = $qty;
                }
            }
        }
        header("Location: cart.php");
        exit();

    } elseif ($action === 'remove') {
        $mapb = htmlspecialchars(trim($_POST['MAPB'] ?? ''));
        if (isset($_SESSION['cart'][$mapb])) {
            unset($_SESSION['cart'][$mapb]);
        }
        header("Location: cart.php");
        exit();

    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
        header("Location: cart.php");
        exit();

    } elseif ($action === 'checkout') {
        if (!isLoggedIn()) {
            header("Location: login.php");
            exit();
        }
        header("Location: checkout.php");
        exit();
    }
}

$cartItems = getCartItems();
$total     = getCartTotal();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Giỏ hàng - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-4">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item active">Giỏ hàng</li>
            </ol>
        </nav>

        <h2 class="mb-4" style="font-size:22px; font-weight:800; color:var(--hippie-brown);">
            <i class="fa fa-shopping-bag"></i> Giỏ hàng của bạn
            <?php if (!empty($cartItems)): ?>
            <span style="font-size:14px; color:#888; font-weight:400;">(<?php echo count($cartItems); ?> sản phẩm)</span>
            <?php endif; ?>
        </h2>

        <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="fa fa-shopping-bag" style="font-size:64px; color:#ddd;"></i>
            <h4 class="mt-3 text-muted">Giỏ hàng của bạn đang trống</h4>
            <p class="text-muted">Hãy chọn thêm sản phẩm để có trải nghiệm mua sắm tốt nhất!</p>
            <a href="products.php" class="btn-hippie d-inline-block mt-3">
                <i class="fa fa-shopping-bag"></i> Tiếp tục mua sắm
            </a>
        </div>
        <?php else: ?>

        <div class="row">
            <div class="col-md-8 mb-4">
                <form method="post" action="cart.php" id="cartForm">
                    <input type="hidden" name="action" value="update">
                    <div class="admin-card">
                        <div class="card-body p-0">
                            <table class="table cart-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:80px;">Ảnh</th>
                                        <th>Sản phẩm</th>
                                        <th style="width:110px;">Đơn giá</th>
                                        <th style="width:130px;">Số lượng</th>
                                        <th style="width:120px;">Thành tiền</th>
                                        <th style="width:50px;"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                    <tr>
                                        <td>
                                            <a href="product-detail.php?MASP=<?php echo urlencode($item['MASP'] ?? ''); ?>">
                                                <img class="product-img rounded"
                                                     src="<?php echo htmlspecialchars($item['HINHCOVER']); ?>"
                                                     alt="<?php echo htmlspecialchars($item['TENSP']); ?>"
                                                     onerror="this.onerror=null;this.src='https://placehold.co/64x64';">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="product-detail.php?MASP=<?php echo urlencode($item['MASP'] ?? ''); ?>"
                                               style="font-weight:600; color:#222; font-size:13px;">
                                                <?php echo htmlspecialchars($item['TENSP']); ?>
                                            </a>
                                            <br>
                                            <small class="text-muted">
                                                Size: <?php echo htmlspecialchars($item['KICHCO'] ?? ''); ?>
                                                <?php if (!empty($item['MAUSAC'])): ?>
                                                 | Màu: <?php echo htmlspecialchars($item['MAUSAC']); ?>
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                        <td style="font-weight:700; color:var(--hippie-brown);">
                                            <?php echo formatPrice($item['GIABAN']); ?>
                                        </td>
                                        <td>
                                            <div class="qty-control">
                                                <button type="button" onclick="changeQty('<?php echo $item['MAPB']; ?>', -1)">−</button>
                                                <input type="number"
                                                       name="quantities[<?php echo htmlspecialchars($item['MAPB']); ?>]"
                                                       id="qty_<?php echo htmlspecialchars($item['MAPB']); ?>"
                                                       value="<?php echo $item['SOLUONG']; ?>"
                                                       min="1" max="99"
                                                       data-price="<?php echo $item['GIABAN']; ?>">
                                                <button type="button" onclick="changeQty('<?php echo $item['MAPB']; ?>', 1)">+</button>
                                            </div>
                                        </td>
                                        <td style="font-weight:700;" id="price_<?php echo htmlspecialchars($item['MAPB']); ?>">
                                            <?php echo formatPrice($item['THANHTIEN']); ?>
                                        </td>
                                        <td>
                                            <form method="post" action="cart.php" style="display:inline;">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="MAPB" value="<?php echo htmlspecialchars($item['MAPB']); ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Xóa sản phẩm này?');">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <div>
                            <a href="products.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fa fa-arrow-left"></i> Tiếp tục mua sắm
                            </a>
                            <button type="submit" class="btn btn-outline-secondary btn-sm ml-2">
                                <i class="fa fa-refresh"></i> Cập nhật
                            </button>
                        </div>
                        <form method="post" action="cart.php" style="display:inline;">
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                    onclick="return confirm('Xóa toàn bộ giỏ hàng?');">
                                <i class="fa fa-trash"></i> Xóa tất cả
                            </button>
                        </form>
                    </div>
                </form>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="admin-card">
                    <div class="card-header"><i class="fa fa-calculator"></i> Tóm tắt đơn hàng</div>
                    <div class="card-body">
                        <?php $ship = $total >= 500000 ? 0 : 30000; ?>
                        <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                            <span>Tạm tính:</span>
                            <span id="cartSubtotal"><?php echo formatPrice($total); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                            <span>Phí vận chuyển:</span>
                            <?php if ($ship == 0): ?>
                            <span id="cartShip" style="color:var(--hippie-green);">Miễn phí</span>
                            <?php else: ?>
                            <span id="cartShip"><?php echo formatPrice($ship); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ($ship > 0): ?>
                        <div id="cartShipNote" style="font-size:12px; color:#888; margin-bottom:10px;">
                            <i class="fa fa-truck"></i> Mua thêm <?php echo formatPrice(500000 - $total); ?> để được miễn phí ship!
                        </div>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between mb-3" style="font-size:16px; font-weight:800;">
                            <span>Tổng cộng:</span>
                            <span id="cartTotal" style="color:var(--hippie-brown);"><?php echo formatPrice($total + $ship); ?></span>
                        </div>
                        <form method="post" action="cart.php">
                            <input type="hidden" name="action" value="checkout">
                            <button type="submit" class="btn-hippie" style="width:100%; font-size:15px; padding:12px;">
                                <i class="fa fa-credit-card"></i> Tiến hành thanh toán
                            </button>
                        </form>
                        <div class="text-center mt-3" style="font-size:12px; color:#888;">
                            <i class="fa fa-lock"></i> Thanh toán an toàn &amp; bảo mật
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</main>

<?php include "layout/footer.php"; ?>
<script>
// Override changeQty to update row price and cart summary in real-time
function changeQty(mapb, delta) {
    var inp = document.getElementById('qty_' + mapb);
    if (!inp) return;
    var newQty = Math.max(1, Math.min(99, parseInt(inp.value) + delta));
    inp.value = newQty;
    updateCartTotals();
}

function fmtPrice(n) {
    return n.toLocaleString('vi-VN', {minimumFractionDigits: 0}) + '₫';
}

function updateCartTotals() {
    var subtotal = 0;
    document.querySelectorAll('#cartForm input[type=number]').forEach(function(inp) {
        var mapb  = inp.id.replace('qty_', '');
        var price = parseInt(inp.dataset.price) || 0;
        var qty   = Math.max(1, parseInt(inp.value) || 1);
        subtotal += price * qty;
        var priceCell = document.getElementById('price_' + mapb);
        if (priceCell) priceCell.textContent = fmtPrice(price * qty);
    });
    var ship = subtotal >= 500000 ? 0 : 30000;
    var subtotalEl = document.getElementById('cartSubtotal');
    var shipEl     = document.getElementById('cartShip');
    var totalEl    = document.getElementById('cartTotal');
    var noteEl     = document.getElementById('cartShipNote');
    if (subtotalEl) subtotalEl.textContent = fmtPrice(subtotal);
    if (shipEl) {
        if (ship === 0) {
            shipEl.textContent = 'Miễn phí';
            shipEl.style.color = 'var(--hippie-green)';
        } else {
            shipEl.textContent = fmtPrice(ship);
            shipEl.style.color = '';
        }
    }
    if (noteEl) {
        if (ship === 0) {
            noteEl.style.display = 'none';
        } else {
            noteEl.style.display = '';
            noteEl.innerHTML = '<i class="fa fa-truck"></i> Mua thêm ' + fmtPrice(500000 - subtotal) + ' để được miễn phí ship!';
        }
    }
    if (totalEl) totalEl.textContent = fmtPrice(subtotal + ship);
}

// Update on manual input change
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('#cartForm input[type=number]').forEach(function(inp) {
        inp.addEventListener('change', updateCartTotals);
        inp.addEventListener('input', updateCartTotals);
    });
});
</script>
</body>
</html>

