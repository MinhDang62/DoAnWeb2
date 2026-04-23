<footer class="main-footer">
    <div class="container">
        <div class="row">
            <!-- Brand -->
            <div class="col-md-3 mb-4">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:14px;">
                    <div style="width:44px;height:44px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <span style="font-size:26px;line-height:1;">🦛</span>
                    </div>
                    <div style="color:#fff; font-size:26px; font-weight:900; letter-spacing:-1px; line-height:1;">
                        Hippie<span style="color:rgba(255,255,255,0.5); font-size:14px; font-weight:400;">.vn</span>
                    </div>
                </div>
                <p>Thương hiệu thời trang nam thuần Việt, cam kết mang đến sản phẩm chất lượng với mức giá hợp lý nhất.</p>
                <div class="social-links mt-3">
                    <a href="#" title="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="#" title="Instagram"><i class="fa fa-instagram"></i></a>
                    <a href="#" title="YouTube"><i class="fa fa-youtube"></i></a>
                    <a href="#" title="TikTok"><i class="fa fa-music"></i></a>
                </div>
            </div>

            <!-- Products -->
            <div class="col-md-2 mb-4">
                <h6>Sản phẩm</h6>
                <ul>
                    <li><a href="products.php?danhmuc=AoThun">Áo thun</a></li>
                    <li><a href="products.php?danhmuc=AoSomi">Áo sơ mi</a></li>
                    <li><a href="products.php?danhmuc=AoKhoac">Áo khoác</a></li>
                    <li><a href="products.php?danhmuc=AoPolo">Áo polo</a></li>
                    <li><a href="products.php?danhmuc=Quan">Quần dài</a></li>
                    <li><a href="products.php?danhmuc=QuanJeans">Quần jeans</a></li>
                    <li><a href="products.php?danhmuc=QuanShort">Quần short</a></li>
                    <li><a href="products.php?danhmuc=PhuKien">Phụ kiện</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div class="col-md-2 mb-4">
                <h6>Hỗ trợ</h6>
                <ul>
                    <li><a href="customer.php">Tra cứu đơn hàng</a></li>
                    <li><a href="dichvu.php#doi-tra">Chính sách đổi trả</a></li>
                    <li><a href="dichvu.php#huongdan">Hướng dẫn chọn size</a></li>
                    <li><a href="dichvu.php#bao-hanh">Chính sách bảo hành</a></li>
                    <li><a href="dichvu.php#van-chuyen">Phương thức vận chuyển</a></li>
                    <li><a href="dichvu.php">Dịch vụ khách hàng</a></li>
                </ul>
            </div>

            <!-- About -->
            <div class="col-md-2 mb-4">
                <h6>Về Hippie</h6>
                <ul>
                    <li><a href="#">Giới thiệu thương hiệu</a></li>
                    <li><a href="#">Hệ thống cửa hàng</a></li>
                    <li><a href="#">Tuyển dụng</a></li>
                    <li><a href="#">Blog thời trang</a></li>
                    <li><a href="#">Liên hệ</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-3 mb-4">
                <h6>Liên hệ</h6>
                <p><i class="fa fa-phone" style="color:var(--hippie-orange);"></i> <strong style="color:#fff;">1800.9999</strong> (Miễn phí, 8h-22h)</p>
                <p><i class="fa fa-envelope" style="color:var(--hippie-orange);"></i> cskh@hippie.vn</p>
                <p><i class="fa fa-map-marker" style="color:var(--hippie-orange);"></i> 48 Lê Văn Sỹ, Q.3, TP.HCM</p>
                <p style="margin-top:12px; font-size:12px;">
                    <i class="fa fa-certificate" style="color:var(--hippie-orange);"></i>
                    <strong style="color:#fff;">Chứng nhận:</strong> GPDKKD số 0303 456 789
                </p>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; 2025 Hippie. Tất cả quyền được bảo lưu.
            | Thương hiệu thời trang nam thuần Việt
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/popperjs/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Toast notification -->
<div id="cartToast" style="display:none; position:fixed; bottom:24px; right:24px; z-index:9999;
     background:var(--hippie-brown,#3a1f0d); color:#fff; padding:12px 20px; border-radius:8px;
     font-size:14px; box-shadow:0 4px 16px rgba(0,0,0,.25); opacity:0; transition:opacity .3s;">
    <i class="fa fa-check-circle" style="color:#4caf50; margin-right:8px;"></i>
    <span id="cartToastMsg">Đã thêm vào giỏ hàng!</span>
</div>

<script>
function showCartToast(msg) {
    var toast = document.getElementById('cartToast');
    document.getElementById('cartToastMsg').textContent = msg || 'Đã thêm vào giỏ hàng!';
    toast.style.display = 'block';
    setTimeout(function(){ toast.style.opacity = '1'; }, 10);
    setTimeout(function(){
        toast.style.opacity = '0';
        setTimeout(function(){ toast.style.display = 'none'; }, 300);
    }, 2500);
}

// AJAX add-to-cart for .btn-add-cart and .btn-add-cart-lg buttons (not buyNow)
$(document).on('click', '.btn-add-cart, .btn-add-cart-lg', function(e) {
    var $btn = $(this);
    if ($btn.attr('name') === 'buyNow') return; // let buyNow submit normally
    var $form = $btn.closest('form');
    if (!$form.length) return;
    // Only intercept forms posting to cart.php with add/add_quick action
    var action = $form.find('input[name="action"]').val();
    if (action !== 'add_quick' && action !== 'add') return;
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: 'cart.php',
        data: $form.serialize(),
        headers: {'X-Requested-With': 'XMLHttpRequest'},
        success: function(res) {
            if (res && res.success) {
                var badge = $('.yh-cart-badge');
                if (badge.length) {
                    badge.text(res.cartCount);
                } else {
                    $('.yh-cart').append('<span class="yh-cart-badge">' + res.cartCount + '</span>');
                }
                showCartToast('Đã thêm vào giỏ hàng!');
            }
        },
        error: function() { showCartToast('Thêm vào giỏ hàng thất bại!'); }
    });
});

// QTY helper
function changeQty(mapb, delta) {
    var inp = document.getElementById('qty_' + mapb);
    if (!inp) return;
    var v = parseInt(inp.value) + delta;
    inp.value = Math.max(1, Math.min(99, v));
}
// Variant select
function selectVariant(el) {
    document.querySelectorAll('.variant-btn').forEach(function(b){ b.classList.remove('selected'); });
    el.classList.add('selected');
    var mapb  = el.dataset.mapb;
    var price = el.dataset.price;
    if (document.getElementById('selectedVariant'))
        document.getElementById('selectedVariant').value = mapb;
    if (document.querySelector('.current-price') && price)
        document.querySelector('.current-price').textContent = parseInt(price).toLocaleString('vi-VN') + '₫';
}
// Thumb switch
function switchThumb(src, el) {
    document.getElementById('mainProductImg').src = src;
    document.querySelectorAll('.thumb-item').forEach(function(t){ t.classList.remove('active'); });
    el.classList.add('active');
}
</script>

