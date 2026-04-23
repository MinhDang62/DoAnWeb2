# 🛒 Hippie E-Commerce Project

Đây là project website bán quần áo thời trang nam **Hippie**, được xây dựng trên nền tảng **PHP Thuần & MySQL**. Dự án có đầy đủ giao diện người dùng (Storefront) và hệ thống Quản trị (Admin Dashboard).

## ✨ Cấu Trúc Dự Án
- **PHP 8.x** (Native/Thuần)
- **MySQL Database** (Gồm đầy đủ: Sản phẩm, Khách hàng, Đơn hàng, Phiếu nhập, Nhà cung cấp...)
- **Bootstrap 4** & JQuery & FontAwesome

## 🚀 Hướng Dẫn Cài Đặt Dành Cho Developer

### Bước 1: Chuẩn bị Môi trường
1. Cài đặt **XAMPP** (hoặc Laragon/WAMP). Mở Control Panel và bật `Apache` + `MySQL`.
2. Clone repository này về và đặt trong thư mục `C:\xampp\htdocs\` (hoặc thư mục root của web server).
   - Đặt tên thư mục dự án là `hippie`.
   - Đường dẫn cấu hình gốc thường là: `C:\xampp\htdocs\hippie`

### Bước 2: Import Database CHUẨN (chỉ 1 click)
Toàn bộ dữ liệu khổng lồ (với thiết lập font chữ chuẩn, doanh thu mẫu và toàn bộ ảnh tải mượt) đã được gộp lại thành 1 file duy nhất.

1. Truy cập vào **[http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)**
2. Không cần tạo database trước (File sẽ tự tạo db tên `hippie`).
3. Chuyển sang tab **Import (Nhập)** trên thanh điều hướng PhpMyAdmin.
4. Chọn file: `database/hippie_full_export_2026.sql` nằm trong thư mục gốc dự án.
5. Kéo xuống dưới cùng và nhấn **Thực hiện (Go)**.

### Bước 3: Chạy Dự Án
- **Trang Cửa Hàng (Storefront):** Truy cập [http://localhost/hippie/](http://localhost/hippie/)
- **Trang Quản Trị (Admin):** Truy cập [http://localhost/hippie/admin/](http://localhost/hippie/admin/)
  - Tài khoản Admin mẫu:
    - User: `admin`
    - Pass: `admin123`

---
> 💡 **Ghi chú:** Form kết nối database nằm tại file `db_connect.php`. Pass database mặc định của XAMPP là rỗng `""`. Nếu máy bạn có gài pass MySQL thì hãy sửa trong file này!
