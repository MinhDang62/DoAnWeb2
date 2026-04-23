-- Fix character set at database level (disable FK first)
SET FOREIGN_KEY_CHECKS=0;

-- Set database charset and collation
ALTER DATABASE hippie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Run character set conversion without disabling FK checks on individual table operations
-- We'll do this more carefully

-- DANHMUC (no FK as source, but has SANPHAM as FK target)
ALTER TABLE DANHMUC CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- NHACUNGCAP (has SANPHAM as FK target)
ALTER TABLE NHACUNGCAP CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- KHACHHANG (has HOADON as FK target)
ALTER TABLE KHACHHANG CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- NHANVIEN (has PHIEUNHAP as FK target)
ALTER TABLE NHANVIEN CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- NGUOIDUNG (no FK involved)
ALTER TABLE NGUOIDUNG CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- KHUYENMAI (FK to SANPHAM)
ALTER TABLE KHUYENMAI CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Re-enable FK
SET FOREIGN_KEY_CHECKS=1;

-- Verify
SELECT @@character_set_database, @@collation_database;
SELECT TABLE_NAME, TABLE_COLLATION FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'hippie';
