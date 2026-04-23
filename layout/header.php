<?php
require_once __DIR__ . "/../myFunction.php";
// Fetch categories using a separate connection variable
$_hConn = connectDB();
$_hCats = runQuery("SELECT MADM, TENDM FROM DANHMUC ORDER BY MADM", $_hConn)->fetchAll(PDO::FETCH_ASSOC);
$_hConn = null;
$_hAo   = array_values(array_filter($_hCats, fn($c) => strpos($c['MADM'], 'Ao')   === 0));
$_hQuan = array_values(array_filter($_hCats, fn($c) => strpos($c['MADM'], 'Quan') === 0));

// Icon emoji map for categories
$_catEmoji = [
    'AoThun'    => '👕',
    'AoSomi'    => '👔',
    'AoKhoac'   => '🧥',
    'AoPolo'    => '👕',
    'AoLen'     => '🧶',
    'Quan'      => '👖',
    'QuanJeans' => '👖',
    'QuanShort' => '🩳',
    'BoDo'      => '🎽',
    'PhuKien'   => '🎒',
];
?>
<!-- ========= HEADER ========= -->
<header class="hippie-header">
  <div class="hippie-header-wrap">

    <!-- Logo -->
    <a href="index.php" class="hippie-logo-link">
      <span class="hippie-logo-shield" style="font-size:28px;line-height:1;">🦛</span>
      <span class="hippie-logo-name">Hippie<small>.vn</small></span>
    </a>

    <!-- Desktop nav (Bootstrap navbar) -->
    <nav class="hippie-nav d-none d-lg-flex" id="hippieDesktopNav">

      <!-- SALE -->
      <a class="yn-item yn-sale" href="products.php?danhmuc=SALE">SALE</a>

      <!-- TRANG PHỤC mega -->
      <div class="yn-dropdown yn-has-mega">
        <a class="yn-item yn-has-drop" href="products.php">
          TRANG PHỤC <i class="fa fa-angle-down"></i>
        </a>
        <div class="yn-mega">
          <div class="yn-mega-inner">
            <div class="yn-mega-col">
              <div class="yn-mega-title">ÁO</div>
              <?php foreach ($_hAo as $c): ?>
              <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>">
                <span class="ym-nav-emoji"><?php echo $_catEmoji[$c['MADM']] ?? '👕'; ?></span>
                <?php echo htmlspecialchars($c['TENDM']); ?>
              </a>
              <?php endforeach; ?>
            </div>
            <div class="yn-mega-col">
              <div class="yn-mega-title">QUẦN &amp; BỘ ĐỒ</div>
              <?php foreach ($_hQuan as $c): ?>
              <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>">
                <span class="ym-nav-emoji"><?php echo $_catEmoji[$c['MADM']] ?? '👖'; ?></span>
                <?php echo htmlspecialchars($c['TENDM']); ?>
              </a>
              <?php endforeach; ?>
              <a href="products.php?danhmuc=BoDo">
                <span class="ym-nav-emoji">🎽</span> Bộ đồ / Set
              </a>
            </div>
            <div class="yn-mega-col">
              <div class="yn-mega-title">BỘ SƯU TẬP</div>
              <a href="products.php?danhmuc=SALE" class="yn-sale-link">⚡ BST SALE</a>
              <a href="products.php?danhmuc=AoThun">🌟 BST The Basic</a>
              <a href="products.php?danhmuc=AoSomi">✨ BST The Minimalist</a>
              <a href="products.php?danhmuc=QuanJeans">🔵 BST Jean (Denim)</a>
              <a href="products.php?danhmuc=AoKhoac">💪 BST The Trainer</a>
              <a href="products.php?danhmuc=AoLen">🍂 BST Thu Đông</a>
              <a href="products.php?danhmuc=BoDo">🎽 BST Set Outfit</a>
              <a href="products.php?danhmuc=PhuKien">🎒 BST Phụ Kiện</a>
            </div>
            <div class="yn-mega-col">
              <div class="yn-mega-title">CÔNG NGHỆ VẢI</div>
              <a href="products.php?keyword=IceSilk">❄️ IceSilk™ (Mát Lạnh)</a>
              <a href="products.php?keyword=CloudTouch">☁️ CloudTouch™ (Mềm Mịn)</a>
              <a href="products.php?keyword=FlexFit">🤸 FlexFit™ (Co Giãn)</a>
              <a href="products.php?keyword=DurableTex">🛡️ DurableTex™ (Bền)</a>
              <a href="products.php?keyword=AirDry">💨 AirDry™ (Khô Nhanh)</a>
              <a href="products.php?keyword=StayFresh">🌿 StayFresh™ (Kháng Khuẩn)</a>
              <a href="products.php?keyword=Merino">🐑 Merino Wool (Cao Cấp)</a>
              <a href="products.php?keyword=Linen">🌾 Linen (Mát Tự Nhiên)</a>
            </div>
          </div>
        </div>
      </div>

      <!-- ÁO dropdown -->
      <div class="yn-dropdown">
        <a class="yn-item yn-has-drop" href="products.php?danhmuc=AoThun">
          ÁO <i class="fa fa-angle-down"></i>
        </a>
        <div class="yn-drop">
          <?php foreach ($_hAo as $c): ?>
          <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>">
            <span class="ym-nav-emoji"><?php echo $_catEmoji[$c['MADM']] ?? '👕'; ?></span>
            <?php echo htmlspecialchars($c['TENDM']); ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- QUẦN dropdown -->
      <div class="yn-dropdown">
        <a class="yn-item yn-has-drop" href="products.php?danhmuc=Quan">
          QUẦN <i class="fa fa-angle-down"></i>
        </a>
        <div class="yn-drop">
          <?php foreach ($_hQuan as $c): ?>
          <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>">
            <span class="ym-nav-emoji"><?php echo $_catEmoji[$c['MADM']] ?? '👖'; ?></span>
            <?php echo htmlspecialchars($c['TENDM']); ?>
          </a>
          <?php endforeach; ?>
          <a href="products.php?danhmuc=BoDo">
            <span class="ym-nav-emoji">🎽</span> Bộ đồ / Set
          </a>
        </div>
      </div>

      <a class="yn-item" href="products.php?danhmuc=AoLen">🧶 ÁO LEN</a>
      <a class="yn-item" href="products.php?danhmuc=PhuKien">PHỤ KIỆN</a>
      <a class="yn-item" href="dichvu.php">DỊCH VỤ</a>
      <a class="yn-item" href="store.php">CỬA HÀNG</a>
      <a class="yn-item yn-vip" href="vip.php">VIP</a>
    </nav>

    <!-- Right icons -->
    <div class="hippie-header-right">
      <a href="search.php" class="yh-icon" title="Tìm kiếm"><i class="fa fa-search"></i></a>
      <?php if (isLoggedIn()): ?>
        <a href="customer.php" class="yh-icon" title="Tài khoản"><i class="fa fa-user-circle"></i></a>
        <?php if (isAdmin()): ?>
        <a href="admin/dashboard.php" class="yh-icon" title="Quản trị"><i class="fa fa-cog"></i></a>
        <?php endif; ?>
        <a href="logout.php" class="yh-icon d-none d-sm-flex" title="Đăng xuất"><i class="fa fa-sign-out"></i></a>
      <?php else: ?>
        <a href="login.php" class="yh-icon" title="Đăng nhập"><i class="fa fa-user"></i></a>
      <?php endif; ?>
      <a href="cart.php" class="yh-icon yh-cart" title="Giỏ hàng">
        <i class="fa fa-shopping-bag"></i>
        <?php $cartCount = getCartCount(); if ($cartCount > 0): ?>
        <span class="yh-cart-badge"><?php echo $cartCount; ?></span>
        <?php endif; ?>
      </a>
      <!-- Mobile hamburger -->
      <button class="yh-icon d-lg-none" id="hippieMobileToggle" onclick="hippieToggleMobileNav()" style="border:none;background:none;cursor:pointer;">
        <i class="fa fa-bars"></i>
      </button>
    </div>

  </div><!-- /hippie-header-wrap -->

  <!-- Mobile nav (shown on toggle) -->
  <div class="hippie-mobile-nav" id="hippieMobileNav" style="display:none;">
    <a href="products.php?danhmuc=SALE" class="ymn-link ymn-sale">⚡ SALE</a>
    <div class="ymn-section">ÁO</div>
    <?php foreach ($_hAo as $c): ?>
    <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>" class="ymn-link">
      <?php echo ($_catEmoji[$c['MADM']] ?? '👕') . ' ' . htmlspecialchars($c['TENDM']); ?>
    </a>
    <?php endforeach; ?>
    <div class="ymn-section">QUẦN &amp; BỘ ĐỒ</div>
    <?php foreach ($_hQuan as $c): ?>
    <a href="products.php?danhmuc=<?php echo urlencode($c['MADM']); ?>" class="ymn-link">
      <?php echo ($_catEmoji[$c['MADM']] ?? '👖') . ' ' . htmlspecialchars($c['TENDM']); ?>
    </a>
    <?php endforeach; ?>
    <a href="products.php?danhmuc=BoDo" class="ymn-link">🎽 Bộ đồ / Set</a>
    <a href="products.php?danhmuc=PhuKien" class="ymn-link">🎒 Phụ kiện</a>
    <a href="dichvu.php" class="ymn-link">Dịch vụ</a>
    <?php if (isLoggedIn()): ?>
    <a href="customer.php" class="ymn-link">Tài khoản</a>
    <a href="logout.php"   class="ymn-link">Đăng xuất</a>
    <?php else: ?>
    <a href="login.php"    class="ymn-link">Đăng nhập</a>
    <a href="register.php" class="ymn-link">Đăng ký</a>
    <?php endif; ?>
  </div>

</header>

<!-- PROMO BAR -->
<div class="promo-bar">
  <div class="promo-bar-inner">
    <span><i class="fa fa-exchange"></i> ĐỔI SIZE KHI MUA HÀNG SALE</span>
    <span><i class="fa fa-truck"></i> MIỄN PHÍ SHIP ĐƠN TỪ 500K</span>
    <span><i class="fa fa-shield"></i> BẢO HÀNH 365 NGÀY · HƯ SỬA · LỖI ĐỔI</span>
    <span><i class="fa fa-credit-card"></i> THANH TOÁN AN TOÀN</span>
  </div>
</div>

<script>
function hippieToggleMobileNav(){
  var nav = document.getElementById('hippieMobileNav');
  nav.style.display = nav.style.display === 'none' ? 'block' : 'none';
}
</script>

