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
    <title>Dịch vụ - Hippie</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include "layout/header.php"; ?>

<main class="py-4" style="background:#f7f5f3;">
    <div class="container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> Trang chủ</a></li>
                <li class="breadcrumb-item active">Dịch vụ</li>
            </ol>
        </nav>

        <!-- Hero Banner -->
        <div style="background:linear-gradient(135deg,var(--hippie-brown) 0%,#8B6914 100%);
                    border-radius:16px; padding:48px 40px; margin-bottom:36px;
                    text-align:center; color:#fff;">
            <div style="font-size:12px; letter-spacing:3px; text-transform:uppercase;
                        opacity:.7; margin-bottom:10px;">Hippie</div>
            <h2 style="font-weight:900; font-size:38px; margin-bottom:14px;">Dịch Vụ Khách Hàng</h2>
            <p style="font-size:16px; color:rgba(255,255,255,.85); max-width:620px; margin:0 auto; line-height:1.8;">
                Chúng tôi cam kết mang lại trải nghiệm mua sắm tốt nhất — từ đổi trả,
                bảo hành đến vận chuyển tận nơi và chương trình VIP.
            </p>
        </div>

        <!-- Quick links bar -->
        <div class="row mb-4 text-center">
            <div class="col-6 col-md-3 mb-2">
                <a href="#doi-tra" class="d-block p-3" style="background:#fff;border-radius:10px;
                   box-shadow:0 2px 8px rgba(0,0,0,.07); text-decoration:none; color:var(--hippie-brown);
                   font-weight:700; font-size:13px;">
                    <i class="fa fa-exchange d-block" style="font-size:28px; color:var(--hippie-orange); margin-bottom:8px;"></i>
                    Đổi / Trả hàng
                </a>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <a href="#bao-hanh" class="d-block p-3" style="background:#fff;border-radius:10px;
                   box-shadow:0 2px 8px rgba(0,0,0,.07); text-decoration:none; color:var(--hippie-brown);
                   font-weight:700; font-size:13px;">
                    <i class="fa fa-shield d-block" style="font-size:28px; color:var(--hippie-green); margin-bottom:8px;"></i>
                    Bảo hành 365 ngày
                </a>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <a href="#van-chuyen" class="d-block p-3" style="background:#fff;border-radius:10px;
                   box-shadow:0 2px 8px rgba(0,0,0,.07); text-decoration:none; color:var(--hippie-brown);
                   font-weight:700; font-size:13px;">
                    <i class="fa fa-truck d-block" style="font-size:28px; color:#0070c9; margin-bottom:8px;"></i>
                    Vận chuyển
                </a>
            </div>
            <div class="col-6 col-md-3 mb-2">
                <a href="#tich-diem" class="d-block p-3" style="background:#fff;border-radius:10px;
                   box-shadow:0 2px 8px rgba(0,0,0,.07); text-decoration:none; color:var(--hippie-brown);
                   font-weight:700; font-size:13px;">
                    <i class="fa fa-star d-block" style="font-size:28px; color:#f5c842; margin-bottom:8px;"></i>
                    Tích điểm VIP
                </a>
            </div>
        </div>

        <!-- Đổi / Trả hàng -->
        <div id="doi-tra" class="admin-card mb-4">
            <div class="card-header d-flex align-items-center">
                <div style="width:44px;height:44px;background:#fff8f0;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;margin-right:14px;flex-shrink:0;">
                    <i class="fa fa-exchange" style="color:var(--hippie-orange); font-size:20px;"></i>
                </div>
                <strong style="font-size:17px;">Chính Sách Đổi / Trả Hàng</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 style="font-weight:700; color:var(--hippie-brown); margin-bottom:10px;">
                            <i class="fa fa-check-circle" style="color:var(--hippie-green);"></i> Điều kiện đổi/trả
                        </h6>
                        <ul style="line-height:2.2; font-size:14px; padding-left:20px; color:#555; margin:0;">
                            <li>Đổi size <strong>miễn phí</strong> trong vòng <strong>30 ngày</strong> kể từ ngày mua.</li>
                            <li>Trả hàng hoàn tiền nếu sản phẩm <strong>lỗi do nhà sản xuất</strong>.</li>
                            <li>Sản phẩm cần <em>còn nguyên tem nhãn, chưa qua sử dụng, giặt.</em></li>
                            <li>Áp dụng cho cả sản phẩm mua online và tại cửa hàng.</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 style="font-weight:700; color:var(--hippie-brown); margin-bottom:10px;">
                            <i class="fa fa-list-ol" style="color:var(--hippie-orange);"></i> Các bước thực hiện
                        </h6>
                        <ol style="line-height:2.2; font-size:14px; padding-left:20px; color:#555; margin:0;">
                            <li>Liên hệ hotline <strong>1800.9999</strong> hoặc đến cửa hàng.</li>
                            <li>Xuất trình <strong>phiếu thu / mã đơn hàng</strong>.</li>
                            <li>Nhân viên kiểm tra sản phẩm &amp; xác nhận đổi/trả.</li>
                            <li>Nhận sản phẩm mới hoặc hoàn tiền trong <strong>3–5 ngày làm việc</strong>.</li>
                        </ol>
                    </div>
                </div>
                <div style="background:#fff8f0; border-left:4px solid var(--hippie-orange);
                    padding:12px 16px; border-radius:0 8px 8px 0; margin-top:16px; font-size:13px; color:#555;">
                    <i class="fa fa-info-circle" style="color:var(--hippie-orange);"></i>
                    <strong>Lưu ý:</strong> Sản phẩm thuộc chương trình SALE có thể áp dụng chính sách riêng.
                    Vui lòng liên hệ để được tư vấn cụ thể.
                </div>
            </div>
        </div>

        <!-- Bảo hành -->
        <div id="bao-hanh" class="admin-card mb-4">
            <div class="card-header d-flex align-items-center">
                <div style="width:44px;height:44px;background:#f0fff5;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;margin-right:14px;flex-shrink:0;">
                    <i class="fa fa-shield" style="color:var(--hippie-green); font-size:20px;"></i>
                </div>
                <strong style="font-size:17px;">Bảo Hành 365 Ngày</strong>
            </div>
            <div class="card-body">
                <p style="font-size:14px; color:#555; line-height:1.8;">
                    Tất cả sản phẩm chính hãng <strong>Hippie</strong> đều được bảo hành toàn diện trong <strong>365 ngày</strong>
                    kể từ ngày mua. Đây là cam kết của chúng tôi về chất lượng sản phẩm.
                </p>
                <div class="row mt-3">
                    <div class="col-md-4 mb-3">
                        <div style="text-align:center; padding:20px; background:#f0fff5; border-radius:10px;">
                            <i class="fa fa-wrench" style="font-size:32px; color:var(--hippie-green); margin-bottom:10px;"></i>
                            <div style="font-weight:700; color:var(--hippie-brown); margin-bottom:6px;">Sửa Miễn Phí</div>
                            <p style="font-size:13px; color:#666; margin:0;">Lỗi đường may, mất nút, bung chỉ đều được sửa miễn phí.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div style="text-align:center; padding:20px; background:#f0fff5; border-radius:10px;">
                            <i class="fa fa-refresh" style="font-size:32px; color:var(--hippie-green); margin-bottom:10px;"></i>
                            <div style="font-weight:700; color:var(--hippie-brown); margin-bottom:6px;">Đổi Sản Phẩm Mới</div>
                            <p style="font-size:13px; color:#666; margin:0;">Đổi mới nếu lỗi không thể sửa được hoặc lỗi từ vải.</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div style="text-align:center; padding:20px; background:#f0fff5; border-radius:10px;">
                            <i class="fa fa-calendar" style="font-size:32px; color:var(--hippie-green); margin-bottom:10px;"></i>
                            <div style="font-weight:700; color:var(--hippie-brown); margin-bottom:6px;">365 Ngày</div>
                            <p style="font-size:13px; color:#666; margin:0;">Thời gian bảo hành dài nhất trong ngành thời trang.</p>
                        </div>
                    </div>
                </div>
                <div style="background:#f0fff5; border-left:4px solid var(--hippie-green);
                    padding:12px 16px; border-radius:0 8px 8px 0; margin-top:8px; font-size:13px; color:#555;">
                    <i class="fa fa-info-circle" style="color:var(--hippie-green);"></i>
                    Xuất trình <strong>phiếu thu / mã đơn hàng</strong> khi yêu cầu bảo hành.
                    Truy cập <a href="customer.php" style="color:var(--hippie-brown);">tài khoản của bạn</a> để xem phiếu thu.
                </div>
            </div>
        </div>

        <!-- Vận chuyển -->
        <div id="van-chuyen" class="admin-card mb-4">
            <div class="card-header d-flex align-items-center">
                <div style="width:44px;height:44px;background:#f0f5ff;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;margin-right:14px;flex-shrink:0;">
                    <i class="fa fa-truck" style="color:#0070c9; font-size:20px;"></i>
                </div>
                <strong style="font-size:17px;">Vận Chuyển Toàn Quốc</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 style="font-weight:700; color:var(--hippie-brown); margin-bottom:10px;">
                            <i class="fa fa-info-circle" style="color:#0070c9;"></i> Thông tin vận chuyển
                        </h6>
                        <ul style="line-height:2.2; font-size:14px; padding-left:20px; color:#555; margin:0;">
                            <li>Giao hàng toàn quốc qua <strong>GHN / GHTK / Viettel Post</strong>.</li>
                            <li><strong style="color:var(--hippie-green);">Miễn phí vận chuyển</strong> cho đơn từ <strong>500,000₫</strong>.</li>
                            <li>Phí ship chỉ <strong>30,000₫</strong> cho đơn dưới 500,000₫.</li>
                            <li>Theo dõi đơn hàng qua trang <a href="customer.php" style="color:var(--hippie-brown);">Tài khoản</a>.</li>
                        </ul>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 style="font-weight:700; color:var(--hippie-brown); margin-bottom:10px;">
                            <i class="fa fa-clock-o" style="color:#0070c9;"></i> Thời gian giao hàng
                        </h6>
                        <table class="table table-sm table-bordered" style="font-size:13px;">
                            <thead class="thead-light">
                                <tr><th>Khu vực</th><th>Thời gian</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>Nội thành TP.HCM &amp; HN</td><td style="color:var(--hippie-green); font-weight:600;">1 – 2 ngày</td></tr>
                                <tr><td>Các tỉnh thành khác</td><td>3 – 5 ngày</td></tr>
                                <tr><td>Vùng sâu / hải đảo</td><td>5 – 7 ngày</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tích điểm VIP -->
        <div id="tich-diem" class="admin-card mb-4">
            <div class="card-header d-flex align-items-center">
                <div style="width:44px;height:44px;background:#fffbf0;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;margin-right:14px;flex-shrink:0;">
                    <i class="fa fa-star" style="color:#f5c842; font-size:20px;"></i>
                </div>
                <strong style="font-size:17px;">Tích Điểm &amp; Hạng Thành Viên VIP</strong>
            </div>
            <div class="card-body">
                <p style="font-size:14px; color:#555; margin-bottom:16px; line-height:1.8;">
                    Cứ mỗi <strong>10,000₫</strong> chi tiêu bạn tích được <strong>1 điểm</strong>.
                    Điểm tích luỹ quyết định hạng thành viên và các ưu đãi kèm theo.
                </p>
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <div style="text-align:center; padding:20px 14px; background:#faf8f6;
                            border-radius:12px; border:2px solid #e8e4e0;">
                            <div style="font-size:32px; margin-bottom:8px;">🥉</div>
                            <div style="font-weight:800; font-size:15px; color:var(--hippie-brown);">Thường</div>
                            <div style="font-size:12px; color:#888; margin:4px 0 8px;">0 – 999 điểm</div>
                            <div style="font-size:12px; color:#555;">Ưu đãi cơ bản</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div style="text-align:center; padding:20px 14px; background:#f0f8ff;
                            border-radius:12px; border:2px solid #b0c4de;">
                            <div style="font-size:32px; margin-bottom:8px;">🥈</div>
                            <div style="font-weight:800; font-size:15px; color:#336699;">Bạc</div>
                            <div style="font-size:12px; color:#888; margin:4px 0 8px;">1.000 – 4.999 điểm</div>
                            <div style="font-size:12px; color:#555;">Giảm <strong>3%</strong> mọi đơn</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div style="text-align:center; padding:20px 14px; background:#fffbf0;
                            border-radius:12px; border:2px solid #f5c842;">
                            <div style="font-size:32px; margin-bottom:8px;">🥇</div>
                            <div style="font-weight:800; font-size:15px; color:#b8860b;">Vàng</div>
                            <div style="font-size:12px; color:#888; margin:4px 0 8px;">5.000 – 9.999 điểm</div>
                            <div style="font-size:12px; color:#555;">Giảm <strong>5%</strong> + ưu tiên hỗ trợ</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div style="text-align:center; padding:20px 14px; background:#f5f0ff;
                            border-radius:12px; border:2px solid #9b59b6;">
                            <div style="font-size:32px; margin-bottom:8px;">💎</div>
                            <div style="font-weight:800; font-size:15px; color:#6c3483;">Kim Cương</div>
                            <div style="font-size:12px; color:#888; margin:4px 0 8px;">10.000+ điểm</div>
                            <div style="font-size:12px; color:#555;">Giảm <strong>10%</strong> + quà sinh nhật</div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-2">
                    <?php if (!isLoggedIn()): ?>
                    <a href="register.php" class="btn-hippie d-inline-block mr-2">
                        <i class="fa fa-user-plus"></i> Đăng ký thành viên
                    </a>
                    <a href="login.php" class="btn-hippie-outline d-inline-block">
                        <i class="fa fa-sign-in"></i> Đăng nhập
                    </a>
                    <?php else: ?>
                    <a href="customer.php" class="btn-hippie d-inline-block">
                        <i class="fa fa-star"></i> Xem điểm của tôi
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bảng hướng dẫn chọn size -->
        <div class="admin-card mb-4">
            <div class="card-header">
                <i class="fa fa-arrows-h"></i> <strong>Bảng Hướng Dẫn Chọn Size</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <h6 style="font-weight:700; color:var(--hippie-brown); margin-bottom:12px;">
                            <i class="fa fa-tshirt"></i> Áo (Áo thun / Sơ mi / Polo / Khoác)
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" style="font-size:13px;">
                                <thead class="thead-light">
                                    <tr><th>Size</th><th>Cao (cm)</th><th>Nặng (kg)</th><th>Ngực (cm)</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>XS</strong></td><td>155 – 160</td><td>45 – 50</td><td>82 – 86</td></tr>
                                    <tr><td><strong>S</strong></td><td>160 – 165</td><td>50 – 58</td><td>86 – 90</td></tr>
                                    <tr style="background:#fdf5f0;"><td><strong>M</strong></td><td>165 – 170</td><td>58 – 65</td><td>90 – 94</td></tr>
                                    <tr><td><strong>L</strong></td><td>170 – 175</td><td>65 – 72</td><td>94 – 98</td></tr>
                                    <tr><td><strong>XL</strong></td><td>175 – 180</td><td>72 – 80</td><td>98 – 104</td></tr>
                                    <tr><td><strong>2XL</strong></td><td>180 – 185</td><td>80 – 90</td><td>104 – 112</td></tr>
                                    <tr><td><strong>3XL</strong></td><td>185+</td><td>90+</td><td>112+</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 style="font-weight:700; color:var(--hippie-brown); margin-bottom:12px;">
                            <i class="fa fa-shopping-bag"></i> Quần (Dài / Jeans / Short)
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" style="font-size:13px;">
                                <thead class="thead-light">
                                    <tr><th>Size</th><th>Eo (cm)</th><th>Mông (cm)</th><th>Dài (cm)</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td><strong>27</strong></td><td>64 – 68</td><td>84 – 88</td><td>99</td></tr>
                                    <tr><td><strong>28</strong></td><td>68 – 72</td><td>88 – 92</td><td>100</td></tr>
                                    <tr><td><strong>29</strong></td><td>72 – 76</td><td>92 – 96</td><td>101</td></tr>
                                    <tr style="background:#fdf5f0;"><td><strong>30</strong></td><td>76 – 80</td><td>96 – 100</td><td>102</td></tr>
                                    <tr><td><strong>31</strong></td><td>80 – 84</td><td>100 – 104</td><td>103</td></tr>
                                    <tr><td><strong>32</strong></td><td>84 – 88</td><td>104 – 108</td><td>104</td></tr>
                                    <tr><td><strong>34</strong></td><td>88 – 94</td><td>108 – 114</td><td>105</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <p style="font-size:12px; color:#888; margin-top:12px;">
                    <i class="fa fa-lightbulb-o" style="color:var(--hippie-orange);"></i>
                    <strong>Mẹo:</strong> Nếu số đo nằm giữa hai size, hãy chọn size <em>lớn hơn</em> để thoải mái hơn.
                    Gọi <strong>1800.9999</strong> để được tư vấn chọn size miễn phí.
                </p>
            </div>
        </div>

        <!-- Liên hệ hỗ trợ -->
        <div class="admin-card mb-4">
            <div class="card-header">
                <i class="fa fa-headphones"></i> <strong>Liên Hệ Hỗ Trợ</strong>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div style="width:64px;height:64px;background:#fdf5f0;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                            <i class="fa fa-phone" style="font-size:26px; color:var(--hippie-orange);"></i>
                        </div>
                        <strong style="color:var(--hippie-brown);">Hotline</strong>
                        <p style="font-size:13px; color:#666; margin:6px 0 0; line-height:1.8;">
                            <strong>1800.9999</strong> (Miễn phí)<br>
                            <small>8:00 – 22:00 hàng ngày</small>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div style="width:64px;height:64px;background:#f0f5ff;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                            <i class="fa fa-envelope" style="font-size:26px; color:#0070c9;"></i>
                        </div>
                        <strong style="color:var(--hippie-brown);">Email</strong>
                        <p style="font-size:13px; color:#666; margin:6px 0 0; line-height:1.8;">
                            cskh@hippie.vn<br>
                            <small>Phản hồi trong 24 giờ</small>
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div style="width:64px;height:64px;background:#f0fff5;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                            <i class="fa fa-map-marker" style="font-size:26px; color:var(--hippie-green);"></i>
                        </div>
                        <strong style="color:var(--hippie-brown);">Cửa hàng</strong>
                        <p style="font-size:13px; color:#666; margin:6px 0 0; line-height:1.8;">
                            120+ cửa hàng toàn quốc<br>
                            <small>48 Lê Văn Sỹ, Q.3, HCM</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<?php include "layout/footer.php"; ?>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/popperjs/popper.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

