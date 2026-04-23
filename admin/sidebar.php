<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<nav class="admin-sidebar d-flex flex-column" style="position:sticky; top:0; height:100vh; overflow-y:auto;">
    <div class="sidebar-brand">
        <i class="fa fa-shield"></i> Hippie Admin
    </div>
    
    <!-- Admin Info -->
    <div style="background: rgba(255,255,255,0.1); padding:12px 16px; margin:8px; border-radius:6px; font-size:12px; color:#fff;">
        <div style="margin-bottom:6px;">
            <i class="fa fa-user-circle"></i> 
            <strong><?php echo htmlspecialchars($_SESSION['hoten'] ?? 'Admin'); ?></strong>
        </div>
        <div style="font-size:11px; color:rgba(255,255,255,0.7);">
            @<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>
        </div>
    </div>
    
    <div class="nav flex-column mt-2">
        <a class="nav-link <?php echo $cur=='dashboard.php'?'active':''; ?>" href="dashboard.php">
            <i class="fa fa-tachometer"></i> Dashboard
        </a>

        <div style="padding:8px 20px 4px; font-size:11px; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1px;">
            Sản phẩm
        </div>
        <a class="nav-link <?php echo $cur=='productsAdmin.php'?'active':''; ?>" href="productsAdmin.php">
            <i class="fa fa-tags"></i> Quản lý sản phẩm
        </a>
        <a class="nav-link <?php echo $cur=='productAdd.php'?'active':''; ?>" href="productAdd.php">
            <i class="fa fa-plus-circle"></i> Thêm sản phẩm
        </a>
        <a class="nav-link <?php echo $cur=='categoriesAdmin.php'?'active':''; ?>" href="categoriesAdmin.php">
            <i class="fa fa-list"></i> Quản lý danh mục
        </a>

        <div style="padding:8px 20px 4px; font-size:11px; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1px;">
            Bán hàng
        </div>
        <a class="nav-link <?php echo $cur=='ordersAdmin.php'?'active':''; ?>" href="ordersAdmin.php">
            <i class="fa fa-file-text-o"></i> Quản lý đơn hàng
        </a>
        <a class="nav-link <?php echo $cur=='phieuthuAdmin.php'?'active':''; ?>" href="phieuthuAdmin.php">
            <i class="fa fa-file-text"></i> Phiếu thu hàng tháng
        </a>
        <a class="nav-link <?php echo $cur=='customersAdmin.php'?'active':''; ?>" href="customersAdmin.php">
            <i class="fa fa-users"></i> Quản lý khách hàng
        </a>
        <a class="nav-link <?php echo $cur=='promotionAdmin.php'?'active':''; ?>" href="promotionAdmin.php">
            <i class="fa fa-percent"></i> Quản lý khuyến mãi
        </a>
        <a class="nav-link <?php echo $cur=='pricingAdmin.php'?'active':''; ?>" href="pricingAdmin.php">
            <i class="fa fa-dollar"></i> Quản lý giá bán
        </a>

        <div style="padding:8px 20px 4px; font-size:11px; color:rgba(255,255,255,0.4); text-transform:uppercase; letter-spacing:1px;">
            Kho & Nhân sự
        </div>
        <a class="nav-link <?php echo $cur=='warehouseAdmin.php'?'active':''; ?>" href="warehouseAdmin.php">
            <i class="fa fa-cubes"></i> Quản lý kho hàng
        </a>
        <a class="nav-link <?php echo $cur=='inventoryReportAdmin.php'?'active':''; ?>" href="inventoryReportAdmin.php">
            <i class="fa fa-exchange"></i> Báo cáo nhập/xuất
        </a>
        <a class="nav-link <?php echo $cur=='supplierAdmin.php'?'active':''; ?>" href="supplierAdmin.php">
            <i class="fa fa-truck"></i> Nhà cung cấp
        </a>
        <a class="nav-link <?php echo $cur=='staffAdmin.php'?'active':''; ?>" href="staffAdmin.php">
            <i class="fa fa-id-badge"></i> Quản lý nhân viên
        </a>

        <div class="mt-auto" style="padding:20px 0 10px; border-top:1px solid rgba(255,255,255,0.2);">
            <a class="nav-link" href="../index.php">
                <i class="fa fa-home"></i> Về trang chủ
            </a>
            <a class="nav-link" href="../logoutAdmin.php" style="color:#ff6b6b !important;">
                <i class="fa fa-sign-out"></i> Đăng xuất
            </a>
        </div>
    </div>
</nav>

