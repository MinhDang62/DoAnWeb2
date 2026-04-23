<?php
require_once "myFunction.php";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thông Tin Cửa Hàng - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --hippie-brown: #8B5A2B;
            --hippie-orange: #F5A623;
        }
        .store-header {
            background: linear-gradient(135deg, var(--hippie-brown), var(--hippie-orange));
            color: white;
            padding: 50px 20px;
            text-align: center;
            margin-bottom: 40px;
        }
        .store-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin: 30px 0;
        }
        .store-card {
            border: 1px solid #e0d5c7;
            border-radius: 8px;
            padding: 20px;
            background: #fdfaf5;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .store-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(139, 90, 43, 0.2);
        }
        .store-icon {
            font-size: 40px;
            color: var(--hippie-orange);
            margin-bottom: 15px;
        }
        .store-title {
            font-size: 18px;
            font-weight: bold;
            color: var(--hippie-brown);
            margin-bottom: 10px;
        }
        .store-info {
            font-size: 14px;
            color: #666;
            line-height: 1.8;
        }
        .service-list {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin: 30px 0;
            border-left: 5px solid var(--hippie-orange);
        }
        .service-item {
            display: flex;
            align-items: start;
            margin-bottom: 20px;
        }
        .service-item i {
            font-size: 24px;
            color: var(--hippie-orange);
            margin-right: 20px;
            min-width: 30px;
            text-align: center;
        }
        .service-content h5 {
            color: var(--hippie-brown);
            margin-bottom: 5px;
        }
        .service-content p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }
        .btn-contact {
            background: var(--hippie-brown);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-contact:hover {
            background: var(--hippie-orange);
            text-decoration: none;
            color: white;
        }
        .contact-form {
            background: #fdfaf5;
            padding: 30px;
            border-radius: 8px;
            margin-top: 30px;
        }
        .contact-form input,
        .contact-form textarea {
            border: 1px solid #e0d5c7;
            border-radius: 4px;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: var(--hippie-orange);
            box-shadow: 0 0 5px rgba(245, 166, 35, 0.3);
        }
    </style>
</head>
<body>
    <?php include "layout/header.php"; ?>

    <div class="store-header">
        <h1 style="margin: 0; font-size: 36px;"><i class="fa fa-store"></i> CỬA HÀNG HIPPIE</h1>
        <p style="margin: 10px 0 0 0; font-size: 18px; opacity: 0.9;">Khám phá thế giới thời trang Hippie</p>
    </div>

    <div class="container" style="max-width: 1000px;">
        <!-- Thông tin chi nhánh -->
        <h2 style="color: var(--hippie-brown); margin-bottom: 30px; text-align: center;">
            <i class="fa fa-location-pin"></i> Chi Nhánh Của Hàng
        </h2>

        <div class="store-grid">
            <!-- Chi nhánh 1 -->
            <div class="store-card">
                <div class="store-icon"><i class="fa fa-map-marker"></i></div>
                <div class="store-title">Hippie TP. Hồ Chí Minh</div>
                <div class="store-info">
                    <strong>📍 Địa chỉ:</strong><br>
                    123 Nguyễn Huệ, Quận 1, TP.HCM<br><br>
                    <strong>📞 Hotline:</strong><br>
                    1800-6789 (Miễn phí)<br><br>
                    <strong>🕒 Giờ mở cửa:</strong><br>
                    8:30 - 20:00 (Hàng ngày)<br><br>
                    <a href="tel:18006789" class="btn-contact" style="display: inline-block; margin-top: 10px;">Gọi ngay</a>
                </div>
            </div>

            <!-- Chi nhánh 2 -->
            <div class="store-card">
                <div class="store-icon"><i class="fa fa-map-marker"></i></div>
                <div class="store-title">Hippie Hà Nội</div>
                <div class="store-info">
                    <strong>📍 Địa chỉ:</strong><br>
                    456 Hàng Bông, Hoàn Kiếm, Hà Nội<br><br>
                    <strong>📞 Hotline:</strong><br>
                    0243-8888-888<br><br>
                    <strong>🕒 Giờ mở cửa:</strong><br>
                    9:00 - 19:00 (Hàng ngày)<br><br>
                    <a href="tel:0243-8888-888" class="btn-contact" style="display: inline-block; margin-top: 10px;">Gọi ngay</a>
                </div>
            </div>

            <!-- Chi nhánh 3 -->
            <div class="store-card">
                <div class="store-icon"><i class="fa fa-map-marker"></i></div>
                <div class="store-title">Hippie Đà Nẵng</div>
                <div class="store-info">
                    <strong>📍 Địa chỉ:</strong><br>
                    789 Hàng Đá, Hải Châu, Đà Nẵng<br><br>
                    <strong>📞 Hotline:</strong><br>
                    0236-3999-999<br><br>
                    <strong>🕒 Giờ mở cửa:</strong><br>
                    8:00 - 20:00 (Hàng ngày)<br><br>
                    <a href="tel:0236-3999-999" class="btn-contact" style="display: inline-block; margin-top: 10px;">Gọi ngay</a>
                </div>
            </div>
        </div>

        <!-- Dịch vụ tại cửa hàng -->
        <h2 style="color: var(--hippie-brown); margin: 50px 0 30px 0; text-align: center;">
            <i class="fa fa-cogs"></i> Dịch Vụ Tại Cửa Hàng
        </h2>

        <div class="service-list">
            <div class="service-item">
                <i class="fa fa-check-circle"></i>
                <div class="service-content">
                    <h5>Thử đo & Tư Vấn Trang Phục</h5>
                    <p>Nhân viên chuyên nghiệp tư vấn chọn size, màu sắc, kiểu dáng phù hợp với bạn.</p>
                </div>
            </div>

            <div class="service-item">
                <i class="fa fa-scissors"></i>
                <div class="service-content">
                    <h5>Dịch Vụ Chỉnh Sửa Quần Áo</h5>
                    <p>Chỉnh quy ves, nạp tà, vắt ngoằn... miễn phí cho sản phẩm mới mua tại cửa hàng.</p>
                </div>
            </div>

            <div class="service-item">
                <i class="fa fa-exchange"></i>
                <div class="service-content">
                    <h5>Đổi Hàng Miễn Phí (365 Ngày)</h5>
                    <p>Không vừa, lỗi, hay không ưng ý có thể đổi hàng miễn phí trong vòng 365 ngày.</p>
                </div>
            </div>

            <div class="service-item">
                <i class="fa fa-shopping-bag"></i>
                <div class="service-content">
                    <h5>Lấy Hàng Tại Cửa Hàng (Pick-up)</h5>
                    <p>Đặt hàng online, nhận hàng tại cửa hàng. Trừ tiền ship, nhận ngay không chờ đợi.</p>
                </div>
            </div>

            <div class="service-item">
                <i class="fa fa-heart"></i>
                <div class="service-content">
                    <h5>Độc Quyền VIP</h5>
                    <p>Thành viên VIP được ưu tiên mua hàng mới, giảm giá 20%, và cuộc sống VIP ekstra.</p>
                </div>
            </div>

            <div class="service-item">
                <i class="fa fa-gift"></i>
                <div class="service-content">
                    <h5>Gói Quà Tặng Miễn Phí</h5>
                    <p>Bọc quà đẹp, viết card, ghi những lời nhắn nhủ cho người thân của bạn.</p>
                </div>
            </div>
        </div>

        <!-- Form liên hệ -->
        <h2 style="color: var(--hippie-brown); margin: 50px 0 30px 0; text-align: center;">
            <i class="fa fa-envelope"></i> Liên Hệ Với Chúng Tôi
        </h2>

        <div class="contact-form">
            <form method="POST" onsubmit="alert('Cảm ơn bạn đã liên hệ! Chúng tôi sẽ trả lời trong 24h.'); return false;">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" placeholder="Họ và tên" required style="width: 100%;">
                    </div>
                    <div class="col-md-6">
                        <input type="email" placeholder="Email" required style="width: 100%;">
                    </div>
                </div>
                <input type="text" placeholder="Chủ đề" required style="width: 100%;">
                <textarea placeholder="Nội dung tin nhắn..." rows="5" required style="width: 100%;"></textarea>
                <button type="submit" class="btn-contact" style="width: 100%;">
                    <i class="fa fa-paper-plane"></i> Gửi liên hệ
                </button>
            </form>
        </div>

        <div style="text-align: center; margin: 40px 0;">
            <p style="color: #888; font-size: 14px;">
                <i class="fa fa-clock-o"></i> Chúng tôi hoạt động 365 ngày/năm • <i class="fa fa-phone"></i> Hỗ trợ khách hàng 24/7<br>
                <a href="products.php" style="color: var(--hippie-orange); text-decoration: none;">← Quay lại mua sắm</a>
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
