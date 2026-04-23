<?php
require_once "myFunction.php";
$isLoggedIn = isLoggedIn();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chương Trình VIP - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --hippie-brown: #8B5A2B;
            --hippie-orange: #F5A623;
            --hippie-gold: #FFD700;
        }
        .vip-hero {
            background: linear-gradient(135deg, var(--hippie-gold), var(--hippie-orange));
            color: #333;
            padding: 60px 20px;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }
        .vip-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(139, 90, 43, 0.1);
            border-radius: 50%;
        }
        .vip-hero h1 {
            font-size: 48px;
            font-weight: 900;
            margin: 0;
            position: relative;
            z-index: 1;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .vip-subtitle {
            font-size: 20px;
            margin-top: 10px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        .tier-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }
        .tier-card {
            border: 3px solid #ddd;
            border-radius: 12px;
            padding: 30px;
            background: white;
            transition: all 0.3s;
            text-align: center;
            position: relative;
        }
        .tier-card.active {
            border-color: var(--hippie-gold);
            box-shadow: 0 10px 40px rgba(255, 215, 0, 0.3);
            transform: scale(1.05);
        }
        .tier-badge {
            display: inline-block;
            background: var(--hippie-gold);
            color: #333;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
        }
        .tier-name {
            font-size: 24px;
            font-weight: bold;
            color: var(--hippie-brown);
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .tier-price {
            font-size: 18px;
            color: var(--hippie-orange);
            font-weight: bold;
            margin-bottom: 20px;
        }
        .tier-benefits {
            list-style: none;
            padding: 0;
            text-align: left;
            margin: 20px 0;
        }
        .tier-benefits li {
            padding: 10px 0;
            color: #666;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }
        .tier-benefits li:last-child {
            border-bottom: none;
        }
        .tier-benefits i {
            color: var(--hippie-orange);
            margin-right: 10px;
            min-width: 20px;
            text-align: center;
        }
        .btn-vip {
            background: var(--hippie-brown);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 20px;
            width: 100%;
        }
        .btn-vip:hover {
            background: var(--hippie-orange);
            text-decoration: none;
            color: white;
        }
        .btn-vip:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .benefits-showcase {
            background: #fdfaf5;
            padding: 40px;
            border-radius: 8px;
            margin: 40px 0;
        }
        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        .benefit-item:last-child {
            margin-bottom: 0;
        }
        .benefit-icon {
            font-size: 48px;
            color: var(--hippie-orange);
            margin-right: 30px;
            min-width: 80px;
            text-align: center;
        }
        .benefit-content h5 {
            color: var(--hippie-brown);
            margin-bottom: 5px;
            font-weight: bold;
        }
        .benefit-content p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
        .faq-section {
            margin: 40px 0;
        }
        .faq-item {
            background: white;
            border-left: 4px solid var(--hippie-orange);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .faq-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .faq-item h6 {
            color: var(--hippie-brown);
            margin-bottom: 10px;
            font-weight: bold;
        }
        .faq-item p {
            margin: 0;
            color: #666;
            display: none;
            font-size: 14px;
        }
        .faq-item.active p {
            display: block;
        }
    </style>
</head>
<body>
    <?php include "layout/header.php"; ?>

    <div class="vip-hero">
        <h1>⭐ VIP MEMBER PROGRAM</h1>
        <p class="vip-subtitle">Trở thành VIP & Tận hưởng quyền lợi độc quyền</p>
    </div>

    <div class="container" style="max-width: 1200px;">
        
        <!-- VIP Tiers -->
        <h2 style="color: var(--hippie-brown); margin-bottom: 30px; text-align: center;">
            Chọn Gói VIP Phù Hợp
        </h2>

        <div class="tier-container">
            <!-- Bronze VIP -->
            <div class="tier-card">
                <div class="tier-badge">ENTRY</div>
                <div class="tier-name">🥉 Bronze VIP</div>
                <div class="tier-price">Miễn phí</div>
                <ul class="tier-benefits">
                    <li><i class="fa fa-check"></i> Giảm 5% tất cả sản phẩm</li>
                    <li><i class="fa fa-check"></i> Miễn phí ship từ 500k</li>
                    <li><i class="fa fa-check"></i> Hỗ trợ ưu tiên</li>
                    <li><i class="fa fa-check"></i> Sinh nhật có voucher</li>
                    <li><i class="fa fa-check"></i> Bảo hành 365 ngày</li>
                </ul>
                <button class="btn-vip" <?php echo $isLoggedIn ? 'onclick="alert(\'Bạn đã là Bronze VIP!\')"' : 'onclick="window.location.href=\'register.php\'"'; ?>>
                    <?php echo $isLoggedIn ? '✓ Đã Đăng Ký' : 'Đăng Ký Ngay'; ?>
                </button>
            </div>

            <!-- Silver VIP -->
            <div class="tier-card">
                <div class="tier-badge">POPULAR</div>
                <div class="tier-name">🥈 Silver VIP</div>
                <div class="tier-price">99.000đ / năm</div>
                <ul class="tier-benefits">
                    <li><i class="fa fa-check"></i> Giảm 12% tất cả sản phẩm</li>
                    <li><i class="fa fa-check"></i> Miễn phí ship toàn quốc</li>
                    <li><i class="fa fa-check"></i> Ưu tiên phục vụ premium</li>
                    <li><i class="fa fa-check"></i> 2 voucher 50k/năm</li>
                    <li><i class="fa fa-check"></i> Hỗ trợ 24/7</li>
                    <li><i class="fa fa-check"></i> Truy cập tư vấn trang phục</li>
                </ul>
                <button class="btn-vip" onclick="alert('Vui lòng liên hệ hotline để nâng cấp Silver VIP')">
                    Nâng Cấp
                </button>
            </div>

            <!-- Gold VIP -->
            <div class="tier-card active">
                <div class="tier-badge">BEST VALUE</div>
                <div class="tier-name">🏆 Gold VIP</div>
                <div class="tier-price">199.000đ / năm</div>
                <ul class="tier-benefits">
                    <li><i class="fa fa-check"></i> Giảm 20% tất cả sản phẩm</li>
                    <li><i class="fa fa-check"></i> Miễn phí ship toàn quốc</li>
                    <li><i class="fa fa-check"></i> Ưu tiên mua hàng mới</li>
                    <li><i class="fa fa-check"></i> 4 voucher 100k/năm</li>
                    <li><i class="fa fa-check"></i> Hỗ trợ 24/7 VIP</li>
                    <li><i class="fa fa-check"></i> Chỉnh sửa quần áo miễn phí</li>
                    <li><i class="fa fa-check"></i> Pick-up tại cửa hàng miễn phí</li>
                </ul>
                <button class="btn-vip" onclick="alert('Vui lòng liên hệ hotline để nâng cấp Gold VIP')">
                    Nâng Cấp
                </button>
            </div>

            <!-- Platinum VIP -->
            <div class="tier-card">
                <div class="tier-badge">EXCLUSIVE</div>
                <div class="tier-name">💎 Platinum VIP</div>
                <div class="tier-price">499.000đ / năm</div>
                <ul class="tier-benefits">
                    <li><i class="fa fa-check"></i> Giảm 25% tất cả sản phẩm</li>
                    <li><i class="fa fa-check"></i> Miễn phí ship + coupon xăng</li>
                    <li><i class="fa fa-check"></i> VIP priority shopping 1 ngày sớm</li>
                    <li><i class="fa fa-check"></i> 12 voucher 200k/năm</li>
                    <li><i class="fa fa-check"></i> Hỗ trợ VIP dedicated account</li>
                    <li><i class="fa fa-check"></i> Chỉnh sửa, gom quà miễn phí</li>
                    <li><i class="fa fa-check"></i> Invite event VIP eksklusif</li>
                </ul>
                <button class="btn-vip" onclick="alert('Vui lòng liên hệ hotline để nâng cấp Platinum VIP')">
                    Nâng Cấp
                </button>
            </div>
        </div>

        <!-- Benefits Showcase -->
        <div class="benefits-showcase">
            <h3 style="color: var(--hippie-brown); margin-bottom: 30px; text-align: center;">
                <i class="fa fa-gift"></i> Quyền Lợi VIP Nổi Bật
            </h3>

            <div class="benefit-item">
                <div class="benefit-icon"><i class="fa fa-tag"></i></div>
                <div class="benefit-content">
                    <h5>Giảm Giá Liên Tục</h5>
                    <p>VIP members nhận giảm giá từ 5% - 25% trên tất cả sản phẩm, áp dụng cho tất cả đơn hàng năm.</p>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon"><i class="fa fa-truck"></i></div>
                <div class="benefit-content">
                    <h5>Miễn Phí Vận Chuyển</h5>
                    <p>Giao hàng miễn phí toàn quốc cho tất cả đơn hàng, không giới hạn số lần.</p>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon"><i class="fa fa-star"></i></div>
                <div class="benefit-content">
                    <h5>Ưu Tiên Mua Hàng Mới</h5>
                    <p>Truy cập sớm, mua hàng mới trước khi cho bán công khai, chọn size màu yêu thích trước tiên.</p>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon"><i class="fa fa-phone"></i></div>
                <div class="benefit-content">
                    <h5>Hỗ Trợ 24/7 VIP</h5>
                    <p>Hotline hỗ trợ riêng, được phục vụ nhanh chóng, được tư vấn style personal.</p>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon"><i class="fa fa-gift"></i></div>
                <div class="benefit-content">
                    <h5>Voucher & Quà Tặng</h5>
                    <p>Nhận voucher giảm giá định kỳ, quà sinh nhật, và các ưu đãi eksklusif theo mùa.</p>
                </div>
            </div>

            <div class="benefit-item">
                <div class="benefit-icon"><i class="fa fa-scissors"></i></div>
                <div class="benefit-content">
                    <h5>Dịch Vụ Chỉnh Sửa Miễn Phí</h5>
                    <p>Ao vừa, vắt ngoằn, nạp tà... tất cả dịch vụ chỉnh sửa hoàn toàn miễn phí.</p>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <h3 style="color: var(--hippie-brown); margin: 40px 0 20px 0; text-align: center;">
            <i class="fa fa-question-circle"></i> Câu Hỏi Thường Gặp (FAQ)
        </h3>

        <div class="faq-section">
            <div class="faq-item" onclick="this.classList.toggle('active')">
                <h6><i class="fa fa-plus"></i> Làm sao để trở thành VIP?</h6>
                <p>Đơn giản! Nếu bạn là khách hàng mới, đăng ký tài khoản thì tự động trở thành Bronze VIP (miễn phí). Để nâng cấp lên Silver, Gold, hoặc Platinum, bạn liên hệ hotline 1800-6789 hoặc vào cửa hàng để đóng gói VIP.</p>
            </div>

            <div class="faq-item" onclick="this.classList.toggle('active')">
                <h6><i class="fa fa-plus"></i> VIP có phí hàng tháng không?</h6>
                <p>Không! Phí VIP là một lần/năm. Ví dụ: Bronze VIP miễn phí, Silver là 99k/năm, Gold là 199k/năm. Bạn có thể tính toán lợi nhuận từ giảm giá nhanh chóng.</p>
            </div>

            <div class="faq-item" onclick="this.classList.toggle('active')">
                <h6><i class="fa fa-plus"></i> Giảm giá VIP có giới hạn không?</h6>
                <p>Không! Giảm giá VIP áp dụng cho tất cả sản phẩm, không giới hạn số lần. Tát cả đơn hàng đều được giảm giá theo tỷ lệ VIP của bạn.</p>
            </div>

            <div class="faq-item" onclick="this.classList.toggle('active')">
                <h6><i class="fa fa-plus"></i> Voucher VIP hết hạn bao lâu?</h6>
                <p>Voucher VIP có hiệu lực 1 năm kể từ ngày công phát. Bạn nên sử dụng trong năm đó để được hưởng lợi ích tối đa.</p>
            </div>

            <div class="faq-item" onclick="this.classList.toggle('active')">
                <h6><i class="fa fa-plus"></i> Có thể hủy VIP bất kỳ lúc nào không?</h6>
                <p>Có! Bạn có thể hủy VIP bất kỳ lúc nào, nhưng phí VIP đã đóng sẽ không hoàn lại. Sau khi hủy, bạn sẽ trở về khách hàng thường.</p>
            </div>

            <div class="faq-item" onclick="this.classList.toggle('active')">
                <h6><i class="fa fa-plus"></i> Cách sử dụng voucher VIP?</h6>
                <p>Khi mua hàng, nhập mã voucher ở trang checkout hoặc cho nhân viên cửa hàng biết. Giảm giá sẽ được áp dụng tự động.</p>
            </div>
        </div>

        <!-- CTA -->
        <div style="text-align: center; margin: 50px 0 30px 0; background: linear-gradient(135deg, rgba(139,90,43,0.1), rgba(245,166,35,0.1)); padding: 40px; border-radius: 8px;">
            <h3 style="color: var(--hippie-brown); margin-bottom: 20px;">Sẵn Sàng Trở Thành VIP?</h3>
            <p style="color: #666; font-size: 16px; margin-bottom: 20px;">
                Đăng ký ngay để nhận giảm giá 5% và quyền lợi độc quyền. Không tốn tiền, chỉ toàn lợi!
            </p>
            <button class="btn-vip" onclick="window.location.href='<?php echo $isLoggedIn ? 'products.php' : 'register.php'; ?>'" 
                    style="width: auto; max-width: 200px; display: inline-block;">
                <?php echo $isLoggedIn ? '🛍️ Mua Sắm Ngay' : '✨ Đăng Ký Ngay'; ?>
            </button>
        </div>

        <div style="text-align: center; margin: 40px 0;">
            <p style="color: #888; font-size: 14px;">
                <i class="fa fa-phone"></i> Còn thắc mắc? Gọi hotline 1800-6789 (Miễn phí) hoặc <a href="store.php" style="color: var(--hippie-orange); text-decoration: none;">ghé cửa hàng gần nhất</a>
            </p>
        </div>
    </div>

    <?php
    // Get footer
    $footerPath = "layout/footer.php";
    if (file_exists($footerPath)) {
        include $footerPath;
    } else {
        echo "<footer style='background: var(--hippie-brown); color: white; padding: 20px; text-align: center; margin-top: 40px;'>
            © 2026 Hippie Vietnam. All Rights Reserved.
        </footer>";
    }
    ?>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
