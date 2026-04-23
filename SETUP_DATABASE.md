# Tóm Tắt Database Hippie E-Commerce

## ✅ Hoàn Thành

Đã tạo thành công cấu trúc database cho dự án **Hippie E-Commerce** với các file sau:

### 📁 Files Tạo Được:

1. **`d:\Web2\Hippie\database\MYSQL5_SCRIPT.sql`**
   - Cấu trúc database (bảng, khóa chính, khóa ngoài)
   - Tạo database tên: `DemoBanHang`
   - 8 bảng chính với các mối quan hệ (Foreign Keys)

2. **`d:\Web2\Hippie\database\MYSQL5_TESTDATA.sql`**
   - Dữ liệu mẫu để test
   - Danh mục sản phẩm
   - Sản phẩm từ Apple, Samsung
   - Khách hàng mẫu
   - Hình ảnh sản phẩm
   - Phiên bản sản phẩm (màu sắc, bộ nhớ)

3. **`d:\Web2\Hippie\database\README.md`**
   - Hướng dẫn chi tiết cách nhập database

4. **`d:\Web2\Hippie\db_connect.php`**
   - File kết nối database cho PHP
   - Có thể dùng trực tiếp trong các file PHP khác

---

## 🔧 Cách Sử Dụng Với XAMPP

### Bước 1: Nhập Cấu Trúc Database
```bash
cd d:\Web2\Hippie\database
mysql -u root < MYSQL5_SCRIPT.sql
```

### Bước 2: Nhập Dữ Liệu Test
```bash
mysql -u root DemoBanHang < MYSQL5_TESTDATA.sql
```

### Hoặc Sử Dụng PhpMyAdmin:
1. Truy cập: http://localhost/phpmyadmin
2. Import `MYSQL5_SCRIPT.sql` trước
3. Chọn database `DemoBanHang`
4. Import `MYSQL5_TESTDATA.sql` sau

---

## 📊 Cấu Trúc Database

```
DemoBanHang
│
├── DANHMUC (3 bản ghi)
│   ├── DienThoai
│   ├── MayTinhBang
│   └── Laptop
│
├── SANPHAM (≥ 10 sản phẩm)
│   ├── IP14ProMax
│   ├── IP14Plus
│   ├── SSS23Ultra
│   ├── SSS23Plus
│   ├── SSS23
│   └── SP001-SP010 (+ thêm)
│
├── PHIENBANSP (Phiên bản sản phẩm)
│   ├── IP14ProMax128Vang
│   ├── IP14ProMax128Den
│   ├── IP14ProMax128Bac
│   ├── IP14ProMax128Tim
│   ├── IP14Plus128Do
│   └── IP14Plus128Xanh
│
├── HINHSP (Hình ảnh sản phẩm)
│
├── HINHPB (Hình ảnh phiên bản)
│
├── KHACHHANG (Khách hàng)
│   └── KH01: Hoàng Mạnh Hà
│
├── HOADON (Đơn hàng)
│
└── CHITIETHOADON (Chi tiết đơn hàng)
```

---

## 💡 Sử Dụng Database Trong PHP

**Ví dụ: Kết nối từ file PHP**

```php
<?php
// Nhập file kết nối
require_once 'db_connect.php';

// Truy vấn dữ liệu
$sql = "SELECT * FROM SANPHAM LIMIT 10";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Sản phẩm: " . $row["TENSP"] . "<br>";
    }
} else {
    echo "Không có sản phẩm nào";
}

$conn->close();
?>
```

---

## 🔗 Mối Quan Hệ Database

```
DANHMUC (1) --- (nhiều) SANPHAM
              │
              └─ (nhiều) PHIENBANSP
                         │
                         ├─ CHITIETHOADON
                         └─ HINHPB

SANPHAM --- HINHSP

KHACHHANG (1) --- (nhiều) HOADON --- (nhiều) CHITIETHOADON
```

---

## ✨ Tính Năng Database

✅ Hỗ trợ danh mục sản phẩm  
✅ Quản lý sản phẩm với hình ảnh  
✅ Phiên bản sản phẩm (màu sắc, kích cỡ, bộ nhớ)  
✅ Quản lý khách hàng và tài khoản  
✅ Hệ thống đơn hàng  
✅ Chi tiết đơn hàng  
✅ Điểm tích lũy khách hàng  
✅ Xử lý hình ảnh sản phẩm  

---

## 📝 Ghi Chú

- Database đã được tối ưu với Foreign Key constraints
- Dữ liệu được thiết kế cho hệ thống bán hàng điện tử
- Các mã sản phẩm có ý nghĩa (VD: IP14ProMax = iPhone 14 Pro Max)
- Có dữ liệu mẫu sẵn để test các chức năng

---

## 🚀 Bước Tiếp Theo

1. ✅ Đã tạo database
2. 🔄 Nhập database vào XAMPP
3. 🔄 Kết nối PHP với database
4. 🔄 Tạo giao diện website

**Chúc bạn thành công! 🎉**
