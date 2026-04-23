<?php
// Fix encoding for all admin PHP files
$fixes = [
    'Quản lý' => 'Quản lý',
    'Danh sách' => 'Danh sách',
    'Thêm' => 'Thêm',
    'Tìm' => 'Tìm',
    'Tên' => 'Tên',
    'Danh mục' => 'Danh mục',
    'Giá' => 'Giá',
    'Ä\'á»' => 'đề',
    'Sản phẩm' => 'Sản phẩm',
    'Sắp' => 'Sắp',
    'Hết' => 'Hết',
    'hàng' => 'hàng',
    'Thao tác' => 'Thao tác',
    'Sửa' => 'Sửa',
    'Xóa' => 'Xóa',
    'Cập nhật' => 'Cập nhật',
    'Tạo' => 'Tạo',
    'Thông tin' => 'Thông tin',
    'Chương' => 'Chương',
    'trình' => 'trình',
    'Khuyến mãi' => 'Khuyến mãi',
    'Nhân viên' => 'Nhân viên',
    'Thành công' => 'Thành công',
    'Phần trăm' => 'Phần trăm',
    'Kho hàng' => 'Kho hàng',
    'Cảnh báo' => 'Cảnh báo',
    'hoàn lại' => 'hoàn lại',
    'tồn kho' => 'tồn kho',
    'Phiếu nhập' => 'Phiếu nhập',
    'Ngày' => 'Ngày',
    'Tổng' => 'Tổng',
    'Chi tiết' => 'Chi tiết',
    'Màu' => 'Màu',
    'Vui lòng' => 'Vui lòng',
    'chọn' => 'chọn',
];

$folder = __DIR__;
$files = glob($folder . '/*.php');

foreach ($files as $file) {
    if ($file === __FILE__) continue; // Skip this file
    
    $content = file_get_contents($file);
    
    foreach ($fixes as $old => $new) {
        $content = str_replace($old, $new, $content);
    }
    
    file_put_contents($file, $content);
    echo "Fixed: " . basename($file) . "\n";
}

echo "All admin files fixed!\n";
?>
