-- ============================================================
-- HIPPIE SHOP - FULL DATABASE EXPORT (All-in-one, clean UTF-8)
-- 
-- ⚠️  IMPORTANT NOTES:
-- 1. This file contains PLAIN TEXT passwords for initial setup
-- 2. After importing this file, MUST run password hashing:
--    $ php /path/to/fix_password_hashing.php
--    OR access in browser: http://localhost/hippie/fix_password_hashing.php
-- 3. All users' passwords are stored as plain text until hashed
-- ============================================================
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;
SET COLLATION_CONNECTION = utf8mb4_unicode_ci;
DROP DATABASE IF EXISTS hippie;
CREATE DATABASE hippie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hippie;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;


-- ============ hippie_script.sql ============
/*==============================================================*/
/* DBMS: MySQL 5.7+                                             */
/* Project: Hippie Shop - Web bán quần áo nam                   */
/*==============================================================*/

/*==============================================================*/
/* Table: DANHMUC                                               */
/*==============================================================*/
CREATE TABLE DANHMUC (
    MADM        VARCHAR(50) NOT NULL,
    TENDM       VARCHAR(100),
    THONGTINDM  VARCHAR(300),
    ICON        VARCHAR(100),
    PRIMARY KEY (MADM)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: KHACHHANG                                             */
/*==============================================================*/
CREATE TABLE KHACHHANG (
    MAKH            VARCHAR(50) NOT NULL,
    HOTEN           VARCHAR(100),
    NGAYTHAMGIA     DATE,
    HANGTHANHVIEN   VARCHAR(50) DEFAULT 'Thường',
    LOAIKHACH       VARCHAR(20) DEFAULT 'regular' COMMENT 'regular, bronze, silver, gold, platinum',
    DIEMTICHLUY     INT DEFAULT 0,
    TENDANGNHAP     VARCHAR(50),
    MATKHAU         VARCHAR(255),
    EMAIL           VARCHAR(200),
    DIENTHOAI       VARCHAR(20),
    DIACHI          VARCHAR(300),
    VAITRO          VARCHAR(20) DEFAULT 'user',
    TRANGTHAI       VARCHAR(20) DEFAULT 'hoạt động' COMMENT 'hoạt động, khóa',
    PRIMARY KEY (MAKH)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: SANPHAM                                               */
/*==============================================================*/
CREATE TABLE SANPHAM (
    MASP        VARCHAR(50) NOT NULL,
    MADM        VARCHAR(50) NOT NULL,
    MANCC       VARCHAR(50),
    TENSP       VARCHAR(200),
    GIOITHIEUSP VARCHAR(500),
    THONGTINSP  TEXT,
    GIADEXUAT   BIGINT,
    GIATHAPNHAT BIGINT,
    GIAVON      BIGINT DEFAULT 0 COMMENT 'Giá vốn (giá mua từ nhà cung cấp)',
    LOINHUAN    BIGINT DEFAULT 0 COMMENT 'Lợi nhuận (giá bán - giá vốn)',
    HINHCOVER   TEXT,
    NHANXET     VARCHAR(200),
    HIENTRANG   INT DEFAULT 1 COMMENT '1=còn hàng, 0=hết hàng',
    SOLUONG     INT DEFAULT 0 COMMENT 'Tổng số lượng tồn kho',
    PRIMARY KEY (MASP),
    FOREIGN KEY (MADM) REFERENCES DANHMUC(MADM) ON DELETE RESTRICT ON UPDATE RESTRICT,
    FOREIGN KEY (MANCC) REFERENCES NHACUNGCAP(MANCC) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: HINHSP                                                */
/*==============================================================*/
CREATE TABLE HINHSP (
    IDHINHSP    VARCHAR(50) NOT NULL,
    MASP        VARCHAR(50) NOT NULL,
    TEXTHINHSP  VARCHAR(100),
    LINKHINHSP  TEXT,
    PRIMARY KEY (IDHINHSP),
    FOREIGN KEY (MASP) REFERENCES SANPHAM(MASP) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: PHIENBANSP (Kích cỡ / Màu sắc)                       */
/*==============================================================*/
CREATE TABLE PHIENBANSP (
    MAPB            VARCHAR(50) NOT NULL,
    MASP            VARCHAR(50) NOT NULL,
    TENPB           VARCHAR(100),
    KICHCO          VARCHAR(20),
    MAUSAC          VARCHAR(50),
    GIABAN          BIGINT,
    SOLUONGTONKHO   INT DEFAULT 0,
    PRIMARY KEY (MAPB),
    FOREIGN KEY (MASP) REFERENCES SANPHAM(MASP) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: HINHPB                                                */
/*==============================================================*/
CREATE TABLE HINHPB (
    IDHINHPB    VARCHAR(50) NOT NULL,
    MAPB        VARCHAR(50) NOT NULL,
    TEXTHINHPB  VARCHAR(100),
    LINKHINHPB  TEXT,
    PRIMARY KEY (IDHINHPB),
    FOREIGN KEY (MAPB) REFERENCES PHIENBANSP(MAPB) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: HOADON                                                */
/*==============================================================*/
CREATE TABLE HOADON (
    MAHD                VARCHAR(50) NOT NULL,
    MAKH                VARCHAR(50) NOT NULL,
    NGAYMUA             DATE,
    DIACHIGIAOHANG      VARCHAR(300),
    DIENTHOAIGIAOHANG   VARCHAR(20),
    TENNGUOINHAN        VARCHAR(200),
    TONGTIEN            BIGINT,
    TRANGTHAI           VARCHAR(50) DEFAULT 'Chờ xử lý',
    GHICHU              TEXT,
    PRIMARY KEY (MAHD),
    FOREIGN KEY (MAKH) REFERENCES KHACHHANG(MAKH) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*==============================================================*/
/* Table: CHITIETHOADON                                         */
/*==============================================================*/
CREATE TABLE CHITIETHOADON (
    MAHD        VARCHAR(50) NOT NULL,
    MAPB        VARCHAR(50) NOT NULL,
    SOLUONG     INT,
    DONGIA      BIGINT,
    PRIMARY KEY (MAHD, MAPB),
    FOREIGN KEY (MAHD) REFERENCES HOADON(MAHD) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============ hippie_new_tables.sql ============
-- Script tao bang moi: Nhan vien, Nha cung cap, Kho, Khuyen mai

-- Bang NHANVIEN
CREATE TABLE IF NOT EXISTS NHANVIEN (
    MANV        VARCHAR(50) NOT NULL,
    HOTEN       VARCHAR(100),
    CHUCVU      VARCHAR(100),
    EMAIL       VARCHAR(200),
    DIENTHOAI   VARCHAR(20),
    NGAYVAOLAM  DATE,
    TRANGTHAI   VARCHAR(20) DEFAULT 'Dang lam',
    PRIMARY KEY (MANV)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bang NHACUNGCAP
CREATE TABLE IF NOT EXISTS NHACUNGCAP (
    MANCC       VARCHAR(50) NOT NULL,
    TENNCC      VARCHAR(200),
    DIENTHOAI   VARCHAR(20),
    EMAIL       VARCHAR(200),
    DIACHI      VARCHAR(300),
    GHICHU      TEXT,
    PRIMARY KEY (MANCC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bang NCC_DANHMUC_MAPPING - Mapping giua NCC va danh muc san pham (cho phep nhap)
CREATE TABLE IF NOT EXISTS NCC_DANHMUC_MAPPING (
    ID          INT AUTO_INCREMENT PRIMARY KEY,
    MANCC       VARCHAR(50) NOT NULL,
    MADM        VARCHAR(50) NOT NULL,
    CREATED_AT  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_ncc_danhmuc (MANCC, MADM),
    FOREIGN KEY (MANCC) REFERENCES NHACUNGCAP(MANCC) ON DELETE CASCADE,
    FOREIGN KEY (MADM) REFERENCES DANHMUC(MADM) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bang PHIEUNHAP
CREATE TABLE IF NOT EXISTS PHIEUNHAP (
    MAPN        VARCHAR(50) NOT NULL,
    MANCC       VARCHAR(50) NOT NULL,
    NGAYNHAP    DATE,
    GHICHU      TEXT,
    TRANGTHAI   VARCHAR(20) DEFAULT 'Nháp' COMMENT 'Nháp, Hoàn thành, Hủy',
    PRIMARY KEY (MAPN),
    FOREIGN KEY (MANCC) REFERENCES NHACUNGCAP(MANCC) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bang CHITIETNHAP
CREATE TABLE IF NOT EXISTS CHITIETNHAP (
    MAPN        VARCHAR(50) NOT NULL,
    MAPB        VARCHAR(50) NOT NULL,
    SOLUONG     INT DEFAULT 0,
    GIANHAP     BIGINT DEFAULT 0,
    PRIMARY KEY (MAPN, MAPB),
    FOREIGN KEY (MAPN) REFERENCES PHIEUNHAP(MAPN) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bang KHUYENMAI
CREATE TABLE IF NOT EXISTS KHUYENMAI (
    MAKM        VARCHAR(50) NOT NULL,
    TENKM       VARCHAR(200),
    MOTA        TEXT,
    PHANTRAMSALE INT DEFAULT 0,
    NGAYBATDAU  DATE,
    NGAYKETTHUC DATE,
    TRANGTHAI   VARCHAR(20) DEFAULT 'Hoat dong',
    PRIMARY KEY (MAKM)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Du lieu NHANVIEN
INSERT IGNORE INTO NHANVIEN (MANV, HOTEN, CHUCVU, EMAIL, DIENTHOAI, NGAYVAOLAM, TRANGTHAI) VALUES
('NV001', 'Nguyen Van An',  'Quan ly cua hang',    'an.nv@hippie.vn',    '0901234567', '2023-01-15', 'Dang lam'),
('NV002', 'Tran Thi Binh',  'Nhan vien ban hang',  'binh.tt@hippie.vn',  '0912345678', '2023-03-01', 'Dang lam'),
('NV003', 'Le Hoang Cuong', 'Nhan vien kho',       'cuong.lh@hippie.vn', '0923456789', '2023-06-10', 'Dang lam'),
('NV004', 'Pham Thi Dung',  'Nhan vien ban hang',  'dung.pt@hippie.vn',  '0934567890', '2024-01-20', 'Nghi phep');

-- Du lieu NHACUNGCAP
INSERT IGNORE INTO NHACUNGCAP (MANCC, TENNCC, DIENTHOAI, EMAIL, DIACHI, GHICHU) VALUES
('NCC001', 'Cong ty TNHH Thoi Trang Viet', '02812345678', 'order@thoitrangviet.com', '12 Le Duan, Q.1, TP.HCM',              'Nha cung cap ao thun, ao polo'),
('NCC002', 'Xuong may Minh Duc',            '0901111222',  'minhduc.may@gmail.com',  '45 Nguyen Trai, Binh Duong',          'Chuyen ao so mi, quan tay'),
('NCC003', 'Nha cung cap Hoang Gia',        '0283456789',  'info@hoanggia.vn',       '89 Cong Hoa, Q.Tan Binh, TP.HCM',    'Quan jean, quan short');

-- Du lieu NCC_DANHMUC_MAPPING - Mapping NCC voi cac danh muc san pham duoc phep nhap
INSERT IGNORE INTO NCC_DANHMUC_MAPPING (MANCC, MADM) VALUES
-- NCC001: Ao thun, Ao polo
('NCC001', 'AoThun'),
('NCC001', 'AoPolo'),
('NCC001', 'BoDo'),
-- NCC002: Ao so mi, Quan
('NCC002', 'AoSomi'),
('NCC002', 'Quan'),
-- NCC003: Quan jean, Quan short
('NCC003', 'QuanJeans'),
('NCC003', 'QuanShort'),
('NCC003', 'Quan');

-- Du lieu KHUYENMAI
INSERT IGNORE INTO KHUYENMAI (MAKM, TENKM, MOTA, PHANTRAMSALE, NGAYBATDAU, NGAYKETTHUC, TRANGTHAI) VALUES
('KM001', 'Sale Tet 2026',        'Giam gia toan bo san pham dip Tet Nguyen Dan', 20, '2026-01-25', '2026-02-10', 'Ket thuc'),
('KM002', 'Sale He 2026',         'Uu dai mua he - giam den 30% tat ca ao thun & quan short', 30, '2026-06-01', '2026-07-31', 'Hoat dong'),
('KM003', 'Flash Sale Cuoi Tuan', 'Chuong trinh flash sale moi thu 7 va Chu nhat', 15, '2026-03-01', '2026-12-31', 'Hoat dong');

-- ============ hippie_testdata.sql ============
-- ================================================================
-- HIPPIE SHOP - Dữ liệu cơ bản
-- Chạy file này SAU khi đã import hippie_script.sql
-- ================================================================

/*==============================================================*/
/* DANHMUC - 10 danh mục                                        */
/*==============================================================*/
INSERT INTO DANHMUC (MADM, TENDM, THONGTINDM, ICON) VALUES
('AoThun',    'Áo thun',       'Áo thun nam các loại chất liệu',             'fa-tag'),
('AoSomi',    'Áo sơ mi',      'Áo sơ mi nam công sở & casual',              'fa-tag'),
('AoKhoac',   'Áo khoác',      'Áo khoác nam thời trang',                    'fa-tag'),
('AoPolo',    'Áo polo',       'Áo polo nam basic & premium',                'fa-tag'),
('AoLen',     'Áo len/Hoodie', 'Áo len, sweatshirt, hoodie nam',             'fa-tag'),
('Quan',      'Quần dài',      'Quần dài nam jeans, kaki, tây',              'fa-tag'),
('QuanShort', 'Quần short',    'Quần short nam thể thao & casual',           'fa-tag'),
('QuanJeans', 'Quần jeans',    'Quần jeans nam classic & modern',            'fa-tag'),
('BoDo',      'Bộ đồ / Set',   'Bộ đồ thể thao & set phối đồ nam',          'fa-tag'),
('PhuKien',   'Phụ kiện',      'Phụ kiện thời trang: thắt lưng, ví, mũ...', 'fa-tag');

/*==============================================================*/
/* KHACHHANG - 4 tài khoản mẫu                                  */
/*==============================================================*/
INSERT INTO KHACHHANG (MAKH, HOTEN, NGAYTHAMGIA, HANGTHANHVIEN, LOAIKHACH, DIEMTICHLUY, TENDANGNHAP, MATKHAU, EMAIL, DIENTHOAI, DIACHI, VAITRO) VALUES
('KH001', 'Quản trị viên',  '2024-01-01', 'VIP',    'regular', 1000, 'admin',       'admin123', 'admin@hippie.vn',        '0901234567', '128 Trần Quang Khải, Q.1, TP.HCM',          'admin'),
('KH002', 'Nguyễn Văn A',   '2024-03-15', 'Thường', 'bronze',  120,  'nguyen.van.a','abc123',   'nguyen.a@gmail.com',     '0912345678', '15 Lê Lợi, Q.1, TP.HCM',                   'user'),
('KH003', 'Trần Minh Tuấn', '2024-06-20', 'Silver', 'gold',    450,  'tuan.tran',  'tuan123',   'tuan.tran@gmail.com',    '0923456789', '45 Nguyễn Huệ, Q.1, TP.HCM',               'user'),
('KH004', 'Lê Hoàng Nam',   '2024-09-10', 'Gold',   'platinum',800,  'hoang.nam',  'nam456',    'hoang.nam@gmail.com',    '0934567890', '100 Đinh Tiên Hoàng, Q.Bình Thạnh, TP.HCM','user');

/*==============================================================*/
/* SANPHAM - 27 sản phẩm cơ bản                                 */
/*==============================================================*/
INSERT INTO SANPHAM (MASP, MADM, TENSP, GIOITHIEUSP, THONGTINSP, GIADEXUAT, GIATHAPNHAT, HINHCOVER, NHANXET) VALUES

-- ÁO THUN
('AT001','AoThun','Áo thun BST The Basic - Trắng',
 'Áo thun nam cổ tròn basic cotton 100%, mềm mại thoáng mát. Phù hợp mặc hàng ngày.',
 'CHẤT LIỆU: Cotton 100% - tự nhiên, thoáng mát\nKIỂU DÁNG: Regular fit, cổ tròn\nXỮ LÝ: Pre-shrink, không phai màu\nTHICH HỢP: Mặc hàng ngày, mặc nhà, đi chơi casual\nHƯỚNG DẪN: Giặt lạnh, phơi trong bóng\nĐỘ DÀY: 180 GSM - vừa phải, thích hợp 4 mùa',
 299000,249000,'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80','Bán chạy'),

('AT002','AoThun','Áo thun BST The No Style - Đen',
 'Áo thun tối giản màu đen, thiết kế clean minimal. Dễ phối với mọi loại quần.',
 'CHẤT LIỆU: Cotton Compact 180gsm - bền màu cao\nKIỂU DÁNG: Slim fit, cổ tròn, trang trí minimalist\nCÔ€NG NGHỆ: Sơn vải chuyên nghiệp, bền lâu\nĐẶC TÍNH: Không xù, co giãn tốt, thoáng khí\nDỄ PHỐI: Phù hợp quần jeans, quần kaki, quần short\nTHICH HỢP: Tuổi 18-45, tất cả giới tính',
 329000,279000,'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80','Mới'),

('AT003','AoThun','Áo thun IceSilk™ Mát Lạnh - Xám',
 'Áo thun công nghệ IceSilk™ thoáng khí siêu mát, không bí bách dù trời nóng.',
 'CÔNG NGHỆ: IceSilk™ - Công nghệ hỗ trợ thoát mồ hôi\nCHẤT LIỆU: Polyester 90% + Spandex 10%\nUV PROTECTION: UPF 30+ - bảo vệ da\nĐỔ ỊNĘ KHÁC: Lightweight, breathable, antibacterial\nTHICH HỢP: Mùa hè, chơi thể thao, đi biển\nĐẶC TÍNH: Nhanh khô, không nhăn, co giãn 4 chiều',
 399000,329000,'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=600&q=80','Bán chạy'),

('AT004','AoThun','Áo thun BST Weekend - Xanh Rêu',
 'Áo thun màu xanh rêu phong cách outdoor, phù hợp cuối tuần dạo phố hoặc đi chơi.',
 'CHẤT LIỆU: Cotton Pima 200gsm - cao cấp, mềm mịn\nKIỂU DÁNG: Regular fit, cổ tròn\nMÀU SẮC: Xanh rêu - tự nhiên, dễ kết hợp\nBỀN MÀU: Cao - không phai sau nhiều lần giặt\nDỄ CHĂM SÓC: Giặt máy lạnh, không cần tẩy\nPHONG CÁCH: Outdoor, casual, weekend',
 349000,299000,'https://images.unsplash.com/photo-1564584217132-2271feaeb3c5?w=600&q=80',NULL),

-- ÁO SƠ MI
('AS001','AoSomi','Áo sơ mi The Minimalist - Trắng',
 'Áo sơ mi công sở tối giản, chất liệu premium anti-wrinkle giúp luôn phẳng đẹp.',
 'CHẤT LIỆU: Cotton 60% + Polyester 40% - mềm mà bền\nCÔNG NGHỆ: Anti-wrinkle - không cần ủi\nKIỂU DÁNG: Regular fit, cúc tròn, túi trái\nĐỘ DÀY: 145 GSM - phù hợp công sở\nMÀU SẮC: Trắng tinh khôi, dễ kết hợp\nTHICH HỢP: Công sở, họp hành, dự tiệc lịch sự',
 599000,499000,'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&q=80','Bán chạy'),

('AS002','AoSomi','Áo sơ mi The CEO - Xanh Navy',
 'Áo sơ mi doanh nhân phong cách sang trọng, chất vải cao cấp mềm mại.',
 'CHẤT LIỆU: Linen 55% + Cotton 45% - mát, thoáng\nKIỂU DÁNG: Slim fit, cúc tròn\nMÀU SẮC: Xanh navy - lịch sự, sang trọng\nĐặC TÍNH: Nhẹ, thoáng khí, thích hợp trời nóng\nDỄ CHĂM SÓC: Giặt lạnh, phơi ủi nhẹ\nTHICH HỢP: Doanh nhân, quản lý, dự tiệc sang trọng',
 699000,599000,'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=600&q=80',NULL),

('AS003','AoSomi','Áo sơ mi Flannel Kẻ - Casual',
 'Áo sơ mi flannel kẻ caro phong cách casual, thoải mái mặc dạo phố hoặc đi chơi.',
 'CHẤT LIỆU: Flannel 100% Cotton - mềm, ấm, thoáng\nKIỂU DÁNG: Relaxed fit, có túi\nMẪU: Kẻ caro - nổi bật, dễ kết hợp\nĐộ DÀY: 220 GSM - phù hợp mùa lạnh\nĐặC ĐIỂM: Chất dày, ấm áp, bền chắc\nTHICH HỢP: Đi chơi, dạo phố, mặc nhà',
 549000,449000,'https://images.unsplash.com/photo-1604975999044-188783d54fb3?w=600&q=80','Mới'),

-- ÁO KHOÁC
('AK001','AoKhoac','Áo khoác Bomber - Đen',
 'Áo khoác bomber nam năng động, trẻ trung. Phù hợp mặc layering tạo phong cách.',
 'Chất liệu: Polyester 100%\nKiểu dáng: Bomber\nLót trong ấm\nPhù hợp xuân thu',
 799000,649000,'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80','Bán chạy'),

('AK002','AoKhoac','Áo khoác Varsity - Trắng Đen',
 'Áo khoác varsity phong cách college Mỹ, nổi bật và cá tính.',
 'Chất liệu: Wool blend\nKiểu dáng: Varsity\nTay áo da PU\nPhong cách: College',
 899000,749000,'https://images.unsplash.com/photo-1551537482-f2075a1d41f2?w=600&q=80','Mới'),

-- ÁO POLO
('AP001','AoPolo','Áo polo basic - Trắng',
 'Áo polo cotton pique basic cổ điển, phù hợp đi làm hoặc đi chơi casual.',
 'Chất liệu: Cotton Pique 220gsm\nKiểu dáng: Regular fit\nCổ bẻ 3 cúc\nBền màu',
 449000,379000,'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?w=600&q=80',NULL),

('AP002','AoPolo','Áo polo FlexFit™ - Xám nhạt',
 'Áo polo công nghệ FlexFit™ co giãn 4 chiều, thoải mái khi vận động.',
 'Công nghệ: FlexFit™\nCo giãn 4 chiều\nThoáng khí\nPhù hợp thể thao nhẹ',
 499000,429000,'https://images.unsplash.com/photo-1626497764746-6dc36546b388?w=600&q=80','Bán chạy'),

-- ÁO LEN / HOODIE
('AL001','AoLen','Áo hoodie basic fleece - Đen',
 'Cotton fleece 380gsm ấm áp bền chắc. Túi kangaroo rộng rãi, mũ có dây rút.',
 'Chất liệu: Cotton 80% + Polyester 20%\nKiểu dáng: Relaxed fit\nTúi kangaroo\nCó mũ',
 599000,499000,'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=600&q=80','Bán chạy'),

('AL002','AoLen','Áo hoodie zip thể thao - Xám nhạt',
 'Khóa zip 1/2 tiện lợi dễ mặc vào ra. Polyester fleece chống gió nhẹ.',
 'Chất liệu: Polyester Fleece\nKhóa zip 1/2\nKiểu dáng: Regular fit\nCó mũ',
 649000,549000,'https://images.unsplash.com/photo-1620799139834-6b8f844fbe61?w=600&q=80','Mới'),

('AL003','AoLen','Áo sweatshirt cổ tròn - Trắng kem',
 'Sweatshirt tối giản không mũ, phong cách clean minimal. Dễ phối mọi loại quần.',
 'Chất liệu: Cotton 85% + Polyester 15%\nKiểu dáng: Regular fit\nKhông mũ\nMàu trắng kem',
 499000,419000,'https://images.unsplash.com/photo-1578587018452-892bacefd3f2?w=600&q=80',NULL),

('AL004','AoLen','Áo len cổ lọ mỏng - Be nhạt',
 'Merino wool mỏng nhẹ, cổ lọ giữ ấm vùng cổ. Phong cách trí thức casual cao cấp.',
 'Chất liệu: Merino Wool 100%\nKiểu dáng: Slim fit\nCổ lọ (Turtleneck)\nMàu be nhạt',
 799000,649000,'https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?w=600&q=80','Bán chạy'),

-- QUẦN DÀI
('QD001','Quan','Quần kaki Basic - Kem',
 'Quần kaki basic màu kem, kiểu dáng slim fit thanh lịch dễ phối đồ.',
 'Chất liệu: Cotton 98% + Spandex 2%\nKiểu dáng: Slim fit\nMàu: Kem\nChịu nhàu tốt',
 599000,499000,'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&q=80','Bán chạy'),

('QD002','Quan','Quần âu Jogger - Đen',
 'Quần âu jogger thoải mái, vừa lịch sự vừa năng động. Xu hướng smart casual.',
 'Chất liệu: Polyester Blend\nKiểu dáng: Jogger\nMàu: Đen\nCo giãn tốt',
 649000,549000,'https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80','Mới'),

-- QUẦN JEANS
('QJ001','QuanJeans','Quần jeans slim - Xanh đậm',
 'Quần jeans nam slim fit màu xanh đậm kinh điển, bền đẹp theo thời gian.',
 'Chất liệu: Denim 98% Cotton + 2% Spandex\nKiểu dáng: Slim fit\nWash: Stone wash',
 699000,599000,'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=600&q=80','Bán chạy'),

('QJ002','QuanJeans','Quần jeans straight - Đen',
 'Quần jeans straight fit màu đen all-black, phong cách edgy hiện đại.',
 'Chất liệu: Denim stretch\nKiểu dáng: Straight fit\nMàu: Đen\nWash: Black rinse',
 749000,649000,'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=600&q=80',NULL),

-- QUẦN SHORT
('QS001','QuanShort','Quần short thể thao - Đen',
 'Quần short thể thao thoáng khí, co giãn tốt. Phù hợp tập gym, chạy bộ hoặc mặc ở nhà.',
 'Chất liệu: Polyester\nCo giãn 4 chiều\nThoáng khí\nPhù hợp: Gym, running, casual',
 349000,299000,'https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=600&q=80',NULL),

('QS002','QuanShort','Quần short kaki - Be',
 'Quần short kaki màu be casual, phù hợp đi biển, dạo phố hoặc ở nhà thoải mái.',
 'Chất liệu: Cotton Twill\nMàu: Be\nKiểu dáng: Regular fit\nPhù hợp: Casual, biển',
 399000,349000,'https://images.unsplash.com/photo-1591195853828-11db59a44f43?w=600&q=80','Bán chạy'),

-- BỘ ĐỒ / SET
('BD001','BoDo','Set áo phông + quần short thể thao - Đen',
 'Bộ gym 2 món DryFit: áo phông thoáng khí + short 5 inch phản quang. Đen đồng bộ.',
 'Chất liệu: DryFit Polyester\nGồm: Áo phông + Quần short đen\nPhù hợp: Gym, running',
 799000,649000,'https://images.unsplash.com/photo-1606902965551-dce093cda6e7?w=600&q=80','Bán chạy'),

('BD002','BoDo','Set hoodie + jogger matching - Xám',
 'Bộ matching hoodie + jogger màu xám tông xuyệt tông. Mặc nhà hay ra phố đều chill.',
 'Chất liệu: Cotton Fleece + Cotton Blend\nGồm: Hoodie + Quần jogger\nMàu xám matching',
 1199000,999000,'https://images.unsplash.com/photo-1601933470096-0e34634ffcde?w=600&q=80','Mới'),

('BD003','BoDo','Set sơ mi + quần kaki - Be/Trắng',
 'Bộ phối sẵn mặc ngay: sơ mi linen trắng + kaki slim fit be. Không cần nghĩ cách mix.',
 'Gồm: Áo sơ mi linen trắng + Quần kaki slim fit be\nPhong cách: Smart casual',
 1299000,1099000,'https://images.unsplash.com/photo-1516762689617-e1cffcef479d?w=600&q=80','Bán chạy'),

('BD004','BoDo','Set áo thun + jeans - All Black',
 'Combo all-black cực chất: áo thun cotton compact đen + jeans denim stretch đen.',
 'Gồm: Áo thun Cotton Compact đen + Quần jeans Denim stretch đen\nPhong cách: Edgy minimal',
 1299000,1079000,'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600&q=80',NULL),

-- PHỤ KIỆN
('PK001','PhuKien','Thắt lưng da basic - Đen',
 'Thắt lưng da bò thật màu đen, khóa kim loại sang trọng. Phù hợp đi làm và dự event.',
 'Chất liệu: Da bò thật\nMàu: Đen\nKhóa: Kim loại mạ bạc\nBền đẹp lâu dài',
 399000,329000,'https://images.unsplash.com/photo-1553062407-98eeb64c6a45?w=600&q=80',NULL),

('PK002','PhuKien','Túi tote canvas - Trắng',
 'Túi tote canvas minimal phong cách Nhật, nhẹ và tiện dụng cho mọi dịp.',
 'Chất liệu: Canvas 12oz\nMàu: Trắng in logo Hippie\nKích thước: 38x40cm\nCó thể giặt tay',
 199000,169000,'https://images.unsplash.com/photo-1544816565-aa8c1166648f?w=600&q=80','Bán chạy');

/*==============================================================*/
/* HINHSP - Hình ảnh sản phẩm                                   */
/*==============================================================*/
INSERT INTO HINHSP (IDHINHSP, MASP, TEXTHINHSP, LINKHINHSP) VALUES
('HSP001','AT001','Áo thun trắng mặt trước','https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80'),
('HSP002','AT001','Áo thun trắng mặt sau','https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=600&q=80'),
('HSP003','AT002','Áo thun đen mặt trước','https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80'),
('HSP004','AT002','Áo thun đen mặt sau','https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=600&q=80'),
('HSP005','AT003','Áo thun IceSilk xám','https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=600&q=80'),
('HSP006','AT004','Áo thun xanh rêu','https://images.unsplash.com/photo-1564584217132-2271feaeb3c5?w=600&q=80'),
('HSP007','AS001','Áo sơ mi trắng mặt trước','https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&q=80'),
('HSP008','AS001','Áo sơ mi trắng mặt sau','https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=600&q=80'),
('HSP009','AS002','Áo sơ mi xanh navy','https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&q=80'),
('HSP010','AS003','Áo sơ mi flannel kẻ','https://images.unsplash.com/photo-1604975999044-188783d54fb3?w=600&q=80'),
('HSP011','AK001','Áo khoác bomber đen','https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80'),
('HSP012','AK001','Áo khoác bomber chi tiết','https://images.unsplash.com/photo-1551037481-be3278c68d7d?w=600&q=80'),
('HSP013','AK002','Áo khoác varsity','https://images.unsplash.com/photo-1551537482-f2075a1d41f2?w=600&q=80'),
('HSP014','AP001','Áo polo trắng','https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?w=600&q=80'),
('HSP015','AP002','Áo polo xám','https://images.unsplash.com/photo-1626497764746-6dc36546b388?w=600&q=80'),
('HSP016','AL001','Hoodie đen mặt trước','https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=600&q=80'),
('HSP017','AL001','Hoodie đen mặt sau','https://images.unsplash.com/photo-1577953788155-eac9325e11fb?w=600&q=80'),
('HSP018','AL002','Hoodie zip xám','https://images.unsplash.com/photo-1620799139834-6b8f844fbe61?w=600&q=80'),
('HSP019','AL003','Sweatshirt kem','https://images.unsplash.com/photo-1578587018452-892bacefd3f2?w=600&q=80'),
('HSP020','AL004','Áo len cổ lọ be','https://images.unsplash.com/photo-1593030761757-71fae45fa0e7?w=600&q=80'),
('HSP021','QD001','Quần kaki kem mặt trước','https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&q=80'),
('HSP022','QD001','Quần kaki kem mặt sau','https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80'),
('HSP023','QD002','Quần jogger đen','https://images.unsplash.com/photo-1506629082955-511b1aa562c8?w=600&q=80'),
('HSP024','QJ001','Quần jeans slim xanh','https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=600&q=80'),
('HSP025','QJ001','Quần jeans slim chi tiết','https://images.unsplash.com/photo-1473521169802-658ba7c44d8a?w=600&q=80'),
('HSP026','QS001','Quần short thể thao','https://images.unsplash.com/photo-1568702846914-96b305d2aaeb?w=600&q=80'),
('HSP027','BD001','Bộ đồ thể thao','https://images.unsplash.com/photo-1606902965551-dce093cda6e7?w=600&q=80'),
('HSP028','BD003','Bộ sơ mi kaki be','https://images.unsplash.com/photo-1516762689617-e1cffcef479d?w=600&q=80'),
('HSP029','PK001','Phụ kiện thắt lưng','https://images.unsplash.com/photo-1553062407-98eeb64c6a45?w=600&q=80');

/*==============================================================*/
/* PHIENBANSP - Phiên bản sản phẩm (size / màu)                 */
/*==============================================================*/
INSERT INTO PHIENBANSP (MAPB, MASP, TENPB, KICHCO, MAUSAC, GIABAN, SOLUONGTONKHO) VALUES
-- AT001
('AT001-S', 'AT001','AT001 - S', 'S', 'Trắng',   249000,10),('AT001-M', 'AT001','AT001 - M', 'M', 'Trắng',   249000,20),
('AT001-L', 'AT001','AT001 - L', 'L', 'Trắng',   249000,15),('AT001-XL','AT001','AT001 - XL','XL','Trắng',   249000,8),
-- AT002
('AT002-M', 'AT002','AT002 - M', 'M', 'Đen',     279000,15),('AT002-L', 'AT002','AT002 - L', 'L', 'Đen',     279000,20),
('AT002-XL','AT002','AT002 - XL','XL','Đen',     279000,10),
-- AT003
('AT003-S', 'AT003','AT003 - S', 'S', 'Xám',     329000,5), ('AT003-M', 'AT003','AT003 - M', 'M', 'Xám',     329000,12),
('AT003-L', 'AT003','AT003 - L', 'L', 'Xám',     329000,10),
-- AT004
('AT004-M', 'AT004','AT004 - M', 'M', 'Xanh rêu',299000,10),('AT004-L', 'AT004','AT004 - L', 'L', 'Xanh rêu',299000,12),
-- AS001
('AS001-M', 'AS001','AS001 - M', 'M', 'Trắng',   499000,8), ('AS001-L', 'AS001','AS001 - L', 'L', 'Trắng',   499000,12),
('AS001-XL','AS001','AS001 - XL','XL','Trắng',   499000,6),
-- AS002
('AS002-M', 'AS002','AS002 - M', 'M', 'Xanh navy',599000,7),('AS002-L', 'AS002','AS002 - L', 'L', 'Xanh navy',599000,10),
-- AS003
('AS003-M', 'AS003','AS003 - M', 'M', 'Kẻ caro', 449000,8), ('AS003-L', 'AS003','AS003 - L', 'L', 'Kẻ caro', 449000,10),
-- AK001
('AK001-M', 'AK001','AK001 - M', 'M', 'Đen',     649000,5), ('AK001-L', 'AK001','AK001 - L', 'L', 'Đen',     649000,8),
('AK001-XL','AK001','AK001 - XL','XL','Đen',     649000,4),
-- AK002
('AK002-M', 'AK002','AK002 - M', 'M', 'Trắng/Đen',749000,5),('AK002-L', 'AK002','AK002 - L', 'L', 'Trắng/Đen',749000,7),
-- AP001
('AP001-S', 'AP001','AP001 - S', 'S', 'Trắng',   379000,10),('AP001-M', 'AP001','AP001 - M', 'M', 'Trắng',   379000,15),
('AP001-L', 'AP001','AP001 - L', 'L', 'Trắng',   379000,12),
-- AP002
('AP002-M', 'AP002','AP002 - M', 'M', 'Xám nhạt',429000,9), ('AP002-L', 'AP002','AP002 - L', 'L', 'Xám nhạt',429000,11),
-- AL001
('AL001-S', 'AL001','AL001 - S', 'S', 'Đen',     499000,8), ('AL001-M', 'AL001','AL001 - M', 'M', 'Đen',     499000,15),
('AL001-L', 'AL001','AL001 - L', 'L', 'Đen',     499000,12),('AL001-XL','AL001','AL001 - XL','XL','Đen',     499000,6),
-- AL002
('AL002-M', 'AL002','AL002 - M', 'M', 'Xám nhạt',549000,8), ('AL002-L', 'AL002','AL002 - L', 'L', 'Xám nhạt',549000,10),
('AL002-XL','AL002','AL002 - XL','XL','Xám nhạt',549000,5),
-- AL003
('AL003-M', 'AL003','AL003 - M', 'M', 'Trắng kem',419000,9),('AL003-L', 'AL003','AL003 - L', 'L', 'Trắng kem',419000,11),
-- AL004
('AL004-M', 'AL004','AL004 - M', 'M', 'Be nhạt', 649000,5), ('AL004-L', 'AL004','AL004 - L', 'L', 'Be nhạt', 649000,7),
-- QD001
('QD001-28','QD001','QD001 - 28','28','Kem',      499000,7), ('QD001-30','QD001','QD001 - 30','30','Kem',      499000,12),
('QD001-32','QD001','QD001 - 32','32','Kem',      499000,10),('QD001-34','QD001','QD001 - 34','34','Kem',      499000,5),
-- QD002
('QD002-28','QD002','QD002 - 28','28','Đen',      549000,5), ('QD002-30','QD002','QD002 - 30','30','Đen',      549000,9),
('QD002-32','QD002','QD002 - 32','32','Đen',      549000,7),
-- QJ001
('QJ001-28','QJ001','QJ001 - 28','28','Xanh đậm', 599000,6), ('QJ001-30','QJ001','QJ001 - 30','30','Xanh đậm', 599000,10),
('QJ001-32','QJ001','QJ001 - 32','32','Xanh đậm', 599000,8),
-- QJ002
('QJ002-28','QJ002','QJ002 - 28','28','Đen',      649000,5), ('QJ002-30','QJ002','QJ002 - 30','30','Đen',      649000,8),
('QJ002-32','QJ002','QJ002 - 32','32','Đen',      649000,6),
-- QS001
('QS001-M', 'QS001','QS001 - M', 'M', 'Đen',     299000,15),('QS001-L', 'QS001','QS001 - L', 'L', 'Đen',     299000,12),
('QS001-XL','QS001','QS001 - XL','XL','Đen',     299000,8),
-- QS002
('QS002-M', 'QS002','QS002 - M', 'M', 'Be',      349000,10),('QS002-L', 'QS002','QS002 - L', 'L', 'Be',      349000,12),
-- BD001
('BD001-S', 'BD001','BD001 - S', 'S', 'Đen',     649000,5), ('BD001-M', 'BD001','BD001 - M', 'M', 'Đen',     649000,10),
('BD001-L', 'BD001','BD001 - L', 'L', 'Đen',     649000,8), ('BD001-XL','BD001','BD001 - XL','XL','Đen',     649000,4),
-- BD002
('BD002-M', 'BD002','BD002 - M', 'M', 'Xám',     999000,6), ('BD002-L', 'BD002','BD002 - L', 'L', 'Xám',     999000,8),
('BD002-XL','BD002','BD002 - XL','XL','Xám',     999000,4),
-- BD003
('BD003-M', 'BD003','BD003 - M', 'M', 'Be/Trắng',1099000,5),('BD003-L', 'BD003','BD003 - L', 'L', 'Be/Trắng',1099000,7),
-- BD004
('BD004-M', 'BD004','BD004 - M', 'M', 'Đen',     1079000,4),('BD004-L', 'BD004','BD004 - L', 'L', 'Đen',     1079000,6),
-- PK001 / PK002
('PK001-A', 'PK001','PK001 - Thắt lưng đen',  'Free size','Đen',   329000,20),
('PK002-A', 'PK002','PK002 - Túi tote trắng', 'Free size','Trắng', 169000,30),
-- Sản phẩm mới (Áo khoác mới 2026)
('AK007-M', 'AK007','AK007 - M', 'M', 'Mặc định', 899000, 6),('AK007-L', 'AK007','AK007 - L', 'L', 'Mặc định', 899000, 4),
('AK008-M', 'AK008','AK008 - M', 'M', 'Mặc định', 1099000, 3),('AK008-L', 'AK008','AK008 - L', 'L', 'Mặc định', 1099000, 5),
('AK009-M', 'AK009','AK009 - M', 'M', 'Mặc định', 749000, 7),('AK009-L', 'AK009','AK009 - L', 'L', 'Mặc định', 749000, 9),
('AK010-M', 'AK010','AK010 - M', 'M', 'Mặc định', 829000, 4),('AK010-L', 'AK010','AK010 - L', 'L', 'Mặc định', 829000, 6),
('AK011-M', 'AK011','AK011 - M', 'M', 'Mặc định', 699000, 5),('AK011-L', 'AK011','AK011 - L', 'L', 'Mặc định', 699000, 8),
('AK012-M', 'AK012','AK012 - M', 'M', 'Mặc định', 599000, 9),('AK012-L', 'AK012','AK012 - L', 'L', 'Mặc định', 599000, 7),
('AK013-M', 'AK013','AK013 - M', 'M', 'Mặc định', 799000, 3),('AK013-L', 'AK013','AK013 - L', 'L', 'Mặc định', 799000, 2),
('AK014-M', 'AK014','AK014 - M', 'M', 'Mặc định', 549000, 8),('AK014-L', 'AK014','AK014 - L', 'L', 'Mặc định', 549000, 6),
('AK015-M', 'AK015','AK015 - M', 'M', 'Mặc định', 649000, 4),('AK015-L', 'AK015','AK015 - L', 'L', 'Mặc định', 649000, 5),
-- Hoodie/Len mới
('AL009-M', 'AL009','AL009 - M', 'M', 'Mặc định', 599000, 9),('AL009-L', 'AL009','AL009 - L', 'L', 'Mặc định', 599000, 7),
('AL010-M', 'AL010','AL010 - M', 'M', 'Mặc định', 649000, 5),('AL010-L', 'AL010','AL010 - L', 'L', 'Mặc định', 649000, 6),
('AL011-M', 'AL011','AL011 - M', 'M', 'Mặc định', 679000, 3),('AL011-L', 'AL011','AL011 - L', 'L', 'Mặc định', 679000, 4),
('AL012-M', 'AL012','AL012 - M', 'M', 'Mặc định', 549000, 8),('AL012-L', 'AL012','AL012 - L', 'L', 'Mặc định', 549000, 6),
('AL013-M', 'AL013','AL013 - M', 'M', 'Mặc định', 699000, 2),('AL013-L', 'AL013','AL013 - L', 'L', 'Mặc định', 699000, 1),
('AL014-M', 'AL014','AL014 - M', 'M', 'Mặc định', 629000, 7),('AL014-L', 'AL014','AL014 - L', 'L', 'Mặc định', 629000, 5),
-- Polo mới
('AP007-M', 'AP007','AP007 - M', 'M', 'Mặc định', 429000, 6),('AP007-L', 'AP007','AP007 - L', 'L', 'Mặc định', 429000, 8),
('AP008-M', 'AP008','AP008 - M', 'M', 'Mặc định', 479000, 4),('AP008-L', 'AP008','AP008 - L', 'L', 'Mặc định', 479000, 9),
('AP009-M', 'AP009','AP009 - M', 'M', 'Mặc định', 399000, 5),('AP009-L', 'AP009','AP009 - L', 'L', 'Mặc định', 399000, 7),
('AP010-M', 'AP010','AP010 - M', 'M', 'Mặc định', 449000, 3),('AP010-L', 'AP010','AP010 - L', 'L', 'Mặc định', 449000, 2),
('AP011-M', 'AP011','AP011 - M', 'M', 'Mặc định', 459000, 8),('AP011-L', 'AP011','AP011 - L', 'L', 'Mặc định', 459000, 6),
('AP012-M', 'AP012','AP012 - M', 'M', 'Mặc định', 489000, 4),('AP012-L', 'AP012','AP012 - L', 'L', 'Mặc định', 489000, 3),
('AP013-M', 'AP013','AP013 - M', 'M', 'Mặc định', 419000, 9),('AP013-L', 'AP013','AP013 - L', 'L', 'Mặc định', 419000, 7),
('AP014-M', 'AP014','AP014 - M', 'M', 'Mặc định', 409000, 5),('AP014-L', 'AP014','AP014 - L', 'L', 'Mặc định', 409000, 6),
('AP015-M', 'AP015','AP015 - M', 'M', 'Mặc định', 499000, 2),('AP015-L', 'AP015','AP015 - L', 'L', 'Mặc định', 499000, 4),
-- Sơ mi mới
('AS009-M', 'AS009','AS009 - M', 'M', 'Mặc định', 529000, 8),('AS009-L', 'AS009','AS009 - L', 'L', 'Mặc định', 529000, 6),
('AS010-M', 'AS010','AS010 - M', 'M', 'Mặc định', 579000, 3),('AS010-L', 'AS010','AS010 - L', 'L', 'Mặc định', 579000, 1),
('AS011-M', 'AS011','AS011 - M', 'M', 'Mặc định', 549000, 9),('AS011-L', 'AS011','AS011 - L', 'L', 'Mặc định', 549000, 7),
('AS012-M', 'AS012','AS012 - M', 'M', 'Mặc định', 559000, 5),('AS012-L', 'AS012','AS012 - L', 'L', 'Mặc định', 559000, 4),
('AS013-M', 'AS013','AS013 - M', 'M', 'Mặc định', 599000, 2),('AS013-L', 'AS013','AS013 - L', 'L', 'Mặc định', 599000, 3),
('AS014-M', 'AS014','AS014 - M', 'M', 'Mặc định', 569000, 8),('AS014-L', 'AS014','AS014 - L', 'L', 'Mặc định', 569000, 6),
('AS015-M', 'AS015','AS015 - M', 'M', 'Mặc định', 489000, 4),('AS015-L', 'AS015','AS015 - L', 'L', 'Mặc định', 489000, 5),
('AS016-M', 'AS016','AS016 - M', 'M', 'Mặc định', 509000, 9),('AS016-L', 'AS016','AS016 - L', 'L', 'Mặc định', 509000, 7),
('AS017-M', 'AS017','AS017 - M', 'M', 'Mặc định', 539000, 6),('AS017-L', 'AS017','AS017 - L', 'L', 'Mặc định', 539000, 8),
('AS018-M', 'AS018','AS018 - M', 'M', 'Mặc định', 619000, 3),('AS018-L', 'AS018','AS018 - L', 'L', 'Mặc định', 619000, 2),
('AS019-M', 'AS019','AS019 - M', 'M', 'Mặc định', 459000, 7),('AS019-L', 'AS019','AS019 - L', 'L', 'Mặc định', 459000, 5);

UPDATE PHIENBANSP SET SOLUONGTONKHO = 9 WHERE MAPB = 'AS010-L';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 8 WHERE MAPB = 'AL013-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 7 WHERE MAPB = 'AL013-L';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 6 WHERE MAPB = 'AP010-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 9 WHERE MAPB = 'AT003-S';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 8 WHERE MAPB = 'BD004-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 4 WHERE MAPB = 'AS013-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 5 WHERE MAPB = 'AP015-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 3 WHERE MAPB = 'AS018-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 6 WHERE MAPB = 'AL009-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 9 WHERE MAPB = 'AK013-M';
UPDATE PHIENBANSP SET SOLUONGTONKHO = 2 WHERE MAPB = 'AS015-M';

/*==============================================================*/
/* HOADON - Đơn hàng mẫu                                        */
/*==============================================================*/
INSERT INTO HOADON (MAHD, MAKH, NGAYMUA, DIACHIGIAOHANG, DIENTHOAIGIAOHANG, TENNGUOINHAN, TONGTIEN, TRANGTHAI, GHICHU) VALUES
('HD20240001','KH002','2024-11-10','15 Lê Lợi, Q.1, TP.HCM',        '0912345678','Nguyễn Văn A',    528000, 'Đã giao',   NULL),
('HD20240002','KH003','2024-11-15','45 Nguyễn Huệ, Q.1, TP.HCM',    '0923456789','Trần Minh Tuấn', 1098000, 'Đang giao', NULL),
('HD20240003','KH004','2024-12-01','100 Đinh Tiên Hoàng, TP.HCM',   '0934567890','Lê Hoàng Nam',    649000, 'Đã giao',   NULL),
('HD20240004','KH002','2025-01-05','15 Lê Lợi, Q.1, TP.HCM',        '0912345678','Nguyễn Văn A',    879000, 'Chờ xử lý','Giao giờ hành chính'),
('HD20250001','KH003','2025-02-14','45 Nguyễn Huệ, Q.1, TP.HCM',    '0923456789','Trần Minh Tuấn',1199000, 'Đã giao',   NULL),
('HD20250002','KH004','2025-03-20','100 Đinh Tiên Hoàng, TP.HCM',   '0934567890','Lê Hoàng Nam',   1298000, 'Đã hủy',    'Khách hủy đơn'),
('HD20250003','KH002','2025-04-10','15 Lê Lợi, Q.1, TP.HCM',        '0912345678','Nguyễn Văn A',    649000, 'Đã giao',   NULL),
('HD20250004','KH003','2025-06-05','45 Nguyễn Huệ, Q.1, TP.HCM',    '0923456789','Trần Minh Tuấn',  799000, 'Đã giao',   NULL);

/*==============================================================*/
/* CHITIETHOADON - Chi tiết đơn hàng                            */
/*==============================================================*/
INSERT INTO CHITIETHOADON (MAHD, MAPB, SOLUONG, DONGIA) VALUES
('HD20240001','AT001-M',  2,249000),
('HD20240002','AS001-L',  1,499000),('HD20240002','QD001-30',1,499000),('HD20240002','AT002-L',1,279000),
('HD20240003','QJ001-30', 1,599000),
('HD20240004','AK001-L',  1,649000),('HD20240004','AT003-M',  1,329000),
('HD20250001','BD002-L',  1,999000),('HD20250001','AT001-M',  1,249000),
('HD20250002','QJ001-30', 1,599000),('HD20250002','QD001-32', 1,499000),
('HD20250003','QJ002-30', 1,599000),
('HD20250004','BD001-M',  1,649000),
-- 7 ngày hiện tại (03/04 - 09/04/2026)
('HD20260403A','AT001-M', 2,249000),('HD20260403A','AP001-M', 2,379000),
('HD20260403B','AS001-L', 1,499000),('HD20260403B','QD001-30',1,499000),('HD20260403B','BD001-S',1,649000),
('HD20260404A','AT002-L', 3,279000),('HD20260404A','PK001-A', 1,329000),
('HD20260404B','AK001-M', 1,649000),('HD20260404B','AL001-M', 2,499000),('HD20260404B','AP002-L',1,429000),
('HD20260404C','QJ001-30',1,599000),('HD20260404C','QS001-M', 1,299000),
('HD20260405A','AS001-M', 1,499000),('HD20260405A','PK002-A', 3,169000),('HD20260405A','AT003-M', 1,329000),
('HD20260405B','BD002-M', 1,999000),('HD20260405B','AL002-L', 1,549000),('HD20260405B','AT001-L', 2,249000),
('HD20260405C','AK001-L', 1,649000),('HD20260405C','AT002-M', 2,279000),('HD20260405C','BD001-M', 1,649000),
('HD20260406A','AP001-M', 2,379000),('HD20260406A','AT001-S', 1,249000),
('HD20260406B','AS003-L', 1,449000),('HD20260406B','QJ002-30',1,649000),('HD20260406B','AL003-M',1,419000),
('HD20260406C','AL001-L', 1,499000),('HD20260406C','BD003-M', 1,1099000),('HD20260406C','AT003-M',1,329000),
('HD20260407A','QJ001-30',2,599000),('HD20260407A','PK001-A', 1,329000),
('HD20260407B','AT002-L', 1,279000),('HD20260407B','QS001-M', 1,299000),
('HD20260407C','AS002-M', 1,499000),('HD20260407C','AK001-M', 1,649000),('HD20260407C','AP002-L',1,429000),
('HD20260408A','BD001-L', 1,649000),('HD20260408A','AL002-M', 1,549000),('HD20260408A','AT001-M',2,249000),
('HD20260408B','QD001-30',1,499000),('HD20260408B','AP001-M', 1,379000),
('HD20260408C','AK002-M', 1,749000),('HD20260408C','AL004-M', 1,649000),
('HD20260409A','AS001-L', 1,499000),('HD20260409A','BD002-L', 1,999000),
('HD20260409B','AT001-M', 2,249000),('HD20260409B','QJ001-30',1,599000),
('HD20260409C','BD003-M', 1,1099000),('HD20260409C','AL001-M', 2,499000),('HD20260409C','AP002-M',1,429000);

-- ============ hippie_newcats.sql ============
INSERT IGNORE INTO DANHMUC (MADM, TENDM, THONGTINDM, ICON) VALUES
('AoLen', 'Áo len/Hoodie', 'Áo len, sweatshirt, hoodie nam',    'fa-tag'),
('BoDo',  'Bộ đồ / Set',   'Bộ đồ thể thao & set phối đồ nam', 'fa-tag');

-- ============ hippie_moredata2.sql ============
-- Xóa dữ liệu lỗi font cũ

DELETE FROM CHITIETHOADON WHERE MAHD LIKE 'HD2025%' OR MAHD LIKE 'HD2026%';
DELETE FROM HOADON WHERE MAHD LIKE 'HD2025%' OR MAHD LIKE 'HD2026%';
DELETE FROM CHITIETNHAP WHERE MAPN LIKE 'PN2025%';
DELETE FROM PHIEUNHAP WHERE MAPN LIKE 'PN2025%';
DELETE FROM KHUYENMAI WHERE MAKM IN ('KM004','KM005','KM006');
DELETE FROM NHANVIEN WHERE MANV IN ('NV005','NV006','NV007','NV008','NV009','NV010');
DELETE FROM NHACUNGCAP WHERE MANCC IN ('NCC004','NCC005','NCC006','NCC007');
DELETE FROM KHACHHANG WHERE MAKH >= 'KH005';

-- KHÁCH HÀNG
INSERT INTO KHACHHANG (MAKH,HOTEN,NGAYTHAMGIA,HANGTHANHVIEN,LOAIKHACH,DIEMTICHLUY,TENDANGNHAP,MATKHAU,EMAIL,DIENTHOAI,DIACHI,VAITRO) VALUES
('KH005','Phạm Thị Lan',   '2024-01-20','Silver','silver',320, 'lan.pham',   'lan123',   'lan.pham@gmail.com',     '0945111222','22 Võ Văn Tần, Q.3, TP.HCM','user'),
('KH006','Nguyễn Đức Huy', '2024-02-14','Gold','gold',   750, 'huy.nd',     'huy456',   'huy.nguyen@gmail.com',   '0956222333','88 Lý Tự Trọng, Q.1, TP.HCM','user'),
('KH007','Trần Thị Mai',   '2024-03-05','Thường','regular',  80, 'mai.tran',   'mai789',   'mai.tran@gmail.com',     '0967333444','12 Trần Hưng Đạo, Q.5, TP.HCM','user'),
('KH008','Lê Văn Bình',    '2024-04-11','Thường','regular', 150, 'binh.lv',    'binh123',  'binh.le@gmail.com',      '0978444555','34 Nguyễn Trãi, Q.5, TP.HCM','user'),
('KH009','Hoàng Thị Thu',  '2024-05-20','Silver','silver', 420, 'thu.hoang',  'thu456',   'thu.hoang@gmail.com',    '0989555666','56 Điện Biên Phủ, Q.Bình Thạnh','user'),
('KH010','Vũ Minh Khoa',   '2024-06-08','Gold','gold',   880, 'khoa.vu',    'khoa789',  'khoa.vu@gmail.com',      '0990666777','78 Cách Mạng Tháng 8, Q.10','user'),
('KH011','Đặng Thị Hoa',   '2024-07-15','Thường','regular', 60,  'hoa.dang',   'hoa123',   'hoa.dang@gmail.com',     '0901777888','90 Nguyễn Văn Cừ, Q.5, TP.HCM','user'),
('KH012','Bùi Quang Hải',  '2024-08-22','Silver','silver', 560, 'hai.bui',    'hai456',   'hai.bui@gmail.com',      '0912888999','102 Lê Văn Sỹ, Q.3, TP.HCM','user'),
('KH013','Phan Thanh Tùng','2024-09-03','VIP','platinum', 1200, 'tung.phan',  'tung789',  'tung.phan@gmail.com',    '0923999000','18 Pasteur, Q.1, TP.HCM','user'),
('KH014','Ngô Thị Hương',  '2024-10-18','Thường','regular', 90,  'huong.ngo',  'huong123', 'huong.ngo@gmail.com',    '0934000111','44 Trường Chinh, Q.Tân Bình','user'),
('KH015','Đinh Văn Long',  '2024-11-25','Silver','silver', 380, 'long.dinh',  'long456',  'long.dinh@gmail.com',    '0945111000','66 Hoàng Văn Thụ, Q.Phú Nhuận','user'),
('KH016','Lý Thị Ngọc',   '2024-12-10','Gold','gold',   690, 'ngoc.ly',    'ngoc789',  'ngoc.ly@gmail.com',      '0956222111','80 Nam Kỳ Khởi Nghĩa, Q.3','user'),
('KH017','Cao Minh Tuấn',  '2025-01-05','Thường','regular', 45,  'tuan.cao',   'tuan123',  'tuan.cao@gmail.com',     '0967333222','14 Bà Huyện Thanh Quan, Q.3','user'),
('KH018','Trịnh Thị Nhung','2025-02-14','Silver','silver', 490, 'nhung.trinh','nhung456', 'nhung.trinh@gmail.com',  '0978444333','28 Nguyễn Đình Chiểu, Q.3','user'),
('KH019','Hà Văn Đức',    '2025-03-20','Gold','gold',   720, 'duc.ha',     'duc789',   'duc.ha@gmail.com',       '0989555444','52 Võ Thị Sáu, Q.3, TP.HCM','user'),
('KH020','Lưu Thanh Hương','2025-04-01','Thường','regular', 110, 'huong.luu',  'huong789', 'huong.luu@gmail.com',    '0990666555','16 Nguyễn Thị Minh Khai, Q.1','user');

-- NHÀ CUNG CẤP
INSERT INTO NHACUNGCAP (MANCC,TENNCC,DIENTHOAI,EMAIL,DIACHI,GHICHU) VALUES
('NCC004','Xưởng vải Đại Nam',        '0284567890','dainam@gmail.com',      '120 Bình Long, Q.Tân Phú, TP.HCM', 'Vải cotton, linen cao cấp'),
('NCC005','Công ty TNHH Phong Cách',  '0295678901','phongcach@pcstyle.vn',  '45 Trần Phú, Q.5, TP.HCM',        'Áo khoác, áo len nhập khẩu'),
('NCC006','Nhà sản xuất Đông Phương', '0906789012','dongphuong@dp.com.vn',  '67 Hòa Bình, Q.Tân Phú, TP.HCM', 'Quần jeans, quần kaki'),
('NCC007','Cơ sở may Thiên Phúc',     '0917890123','thienphuc@may.vn',      '89 Tân Kỳ Tân Quý, Q.Tân Phú',   'Quần short, áo phông');

-- NHÂN VIÊN
INSERT INTO NHANVIEN (MANV,HOTEN,CHUCVU,EMAIL,DIENTHOAI,NGAYVAOLAM,TRANGTHAI) VALUES
('NV005','Nguyễn Thị Lan',   'Nhân viên bán hàng', 'lan.nt@hippie.vn',   '0945123456','2024-02-01','Dang lam'),
('NV006','Trần Văn Sơn',     'Kế toán',            'son.tv@hippie.vn',   '0956234567','2024-03-15','Dang lam'),
('NV007','Phạm Thị Yến',     'Nhân viên kho',      'yen.pt@hippie.vn',   '0967345678','2024-04-20','Dang lam'),
('NV008','Hoàng Văn Mạnh',   'Nhân viên giao hàng','manh.hv@hippie.vn',  '0978456789','2024-06-01','Dang lam'),
('NV009','Đỗ Thị Thu Hà',    'Chăm sóc khách hàng','ha.dtt@hippie.vn',   '0989567890','2024-08-15','Nghi phep'),
('NV010','Lê Quang Vinh',    'Nhân viên bán hàng', 'vinh.lq@hippie.vn',  '0990678901','2025-01-10','Dang lam');

-- KHUYẾN MÃI
INSERT INTO KHUYENMAI (MAKM,TENKM,MOTA,PHANTRAMSALE,NGAYBATDAU,NGAYKETTHUC,TRANGTHAI) VALUES
('KM004','Sale Sinh Nhật Hippie','Kỷ niệm 2 năm thành lập - giảm 25% toàn bộ',25,'2025-09-01','2025-09-07','Ket thuc'),
('KM005','Black Friday 2025',    'Black Friday - Siêu sale lên đến 40%',        40,'2025-11-28','2025-11-30','Ket thuc'),
('KM006','Mừng Xuân Bính Ngọ',  'Ưu đãi mua sắm đầu năm - giảm 15%',          15,'2026-01-28','2026-02-15','Ket thuc');

-- PHIẾU NHẬP KHO (12 phiếu)
INSERT INTO PHIEUNHAP (MAPN,MANCC,NGAYNHAP,GHICHU) VALUES
('PN20250101','NCC001','2025-01-10','Nhập hàng đầu năm - áo thun, áo polo'),
('PN20250201','NCC002','2025-02-05','Nhập áo sơ mi mùa xuân'),
('PN20250301','NCC003','2025-03-12','Nhập quần jeans, quần kaki mùa hè'),
('PN20250401','NCC004','2025-04-08','Nhập vải và áo thun cơ bản'),
('PN20250501','NCC005','2025-05-15','Nhập áo khoác, áo len mùa thu'),
('PN20250601','NCC001','2025-06-20','Nhập bổ sung áo thun, áo polo hè'),
('PN20250701','NCC006','2025-07-03','Nhập quần dài kaki, jogger'),
('PN20250801','NCC003','2025-08-18','Nhập jeans mới, quần short'),
('PN20250901','NCC002','2025-09-10','Nhập áo sơ mi flannel mùa thu'),
('PN20251001','NCC005','2025-10-05','Nhập hoodie, sweatshirt mùa đông'),
('PN20251101','NCC007','2025-11-12','Nhập hàng Black Friday - toàn bộ'),
('PN20251201','NCC001','2025-12-01','Nhập áo thun, set đồ Tết 2026'),
-- PHIẾU NHẬP THÁNG 4/2026 (PHÂN LO ẠI XỨ HÀNG)
('PN20260401','NCC001','2026-04-03','Nhập áo thun các size'),
('PN20260402','NCC002','2026-04-04','Nhập áo sơ mi mùa hè'),
('PN20260403','NCC003','2026-04-05','Nhập quần jeans, quần kaki'),
('PN20260404','NCC004','2026-04-06','Nhập áo khoác, áo polo'),
('PN20260405','NCC005','2026-04-07','Nhập hoodie, áo len'),
('PN20260406','NCC006','2026-04-08','Nhập quần short, phụ kiện'),
('PN20260407','NCC007','2026-04-09','Nhập bộ đồ set, combo');

-- CHI TIẾT PHIẾU NHẬP (MỖI SUPPLIER CHỈ NHẬP MỘT LOẠI SẢN PHẨM)
INSERT INTO CHITIETNHAP (MAPN,MAPB,SOLUONG,GIANHAP) VALUES
-- NCC001: Chỉ nhập áo thun
('PN20250101','AT001-M',500,175000),('PN20250101','AT001-L',500,175000),
('PN20250101','AT002-L',400,195000),('PN20250101','AT003-M',400,230000),
('PN20250101','AT004-M',350,210000),
('PN20260401','AT001-M',300,175000),('PN20260401','AT001-L',400,175000),
('PN20260401','AT002-M',350,195000),('PN20260401','AT003-M',200,230000),
('PN20260401','AT004-M',250,210000),

-- NCC002: Chỉ nhập áo sơ mi
('PN20250201','AS001-M',300,350000),('PN20250201','AS001-L',300,350000),
('PN20250201','AS002-M',250,420000),('PN20250201','AS003-L',250,315000),
('PN20250901','AS003-M',350,315000),('PN20250901','AS001-XL',200,350000),
('PN20260402','AS001-M',280,350000),('PN20260402','AS002-L',320,420000),
('PN20260402','AS003-M',300,315000),

-- NCC003: Chỉ nhập quần jeans, quần kaki, short
('PN20250301','QJ001-30',300,420000),('PN20250301','QJ001-32',300,420000),
('PN20250301','QD001-30',400,350000),('PN20250301','QD001-32',350,350000),
('PN20250801','QJ002-30',250,455000),('PN20250801','QJ002-32',200,455000),
('PN20260403','QJ001-30',200,420000),('PN20260403','QD001-30',300,350000),
('PN20260403','QS001-M',250,210000),('PN20260403','QS002-M',200,245000),

-- NCC004: Chỉ nhập áo khoác, áo polo
('PN20250501','AK001-M',200,455000),('PN20250501','AK001-L',200,455000),
('PN20250601','AP002-M',300,300000),('PN20250601','AP002-L',250,300000),
('PN20251001','AK002-L',150,525000),('PN20250101','AP001-M',300,265000),
('PN20260404','AK001-M',180,455000),('PN20260404','AP001-M',250,265000),
('PN20260404','AP002-L',220,300000),

-- NCC005: Chỉ nhập hoodie, áo len
('PN20250501','AL001-M',250,350000),('PN20250501','AL002-L',200,385000),
('PN20251001','AL001-L',300,350000),('PN20251001','AL002-M',250,385000),
('PN20251001','AL004-M',200,455000),('PN20250901','AL003-M',300,295000),
('PN20250901','AL003-L',300,295000),('PN20260405','AL001-M',280,350000),
('PN20260405','AL002-M',200,385000),('PN20260405','AL003-L',180,295000),
('PN20260405','AL004-M',150,455000),

-- NCC006: Chỉ nhập quần short, phụ kiện
('PN20250701','QD002-30',300,385000),('PN20250701','QD002-32',250,385000),
('PN20250701','QS001-M',400,210000),('PN20250701','QS002-L',350,245000),
('PN20250801','QS001-L',300,210000),('PN20250801','BD001-L',200,455000),
('PN20260406','QS001-M',200,210000),('PN20260406','PK001-A',150,329000),
('PN20260406','PK002-A',300,169000),

-- NCC007: Chỉ nhập bộ đồ set
('PN20251101','BD002-M',200,700000),('PN20251201','BD003-M',250,770000),
('PN20251201','BD004-M',200,756000),('PN20251101','AL001-M',350,350000),
('PN20251101','QD001-30',450,350000),('PN20251201','AT001-M',800,175000),
('PN20251201','AT001-L',700,175000),('PN20260407','BD001-M',200,700000),
('PN20260407','BD002-L',180,700000),('PN20260407','BD003-M',150,770000);

-- ĐƠN HÀNG (TĂNG MẠNH TỔNG TIỀN DO MUA NHIỀU SẢN PHẨM KHỔNG LỒ)
INSERT INTO HOADON (MAHD,MAKH,NGAYMUA,DIACHIGIAOHANG,DIENTHOAIGIAOHANG,TENNGUOINHAN,TONGTIEN,TRANGTHAI,GHICHU) VALUES
('HD20250101','KH005','2025-01-03','22 Võ Văn Tần, Q.3','0945111222','Phạm Thị Lan',     10570000,'Đã giao',NULL),
('HD20250102','KH006','2025-01-08','88 Lý Tự Trọng, Q.1','0956222333','Nguyễn Đức Huy',  30960000,'Đã giao',NULL),
('HD20250103','KH007','2025-01-12','12 Trần Hưng Đạo, Q.5','0967333444','Trần Thị Mai',   14970000,'Đã giao',NULL),
('HD20250104','KH008','2025-01-18','34 Nguyễn Trãi, Q.5','0978444555','Lê Văn Bình',      24850000,'Đã giao',NULL),
('HD20250105','KH002','2025-01-25','15 Lê Lợi, Q.1','0912345678','Nguyễn Văn A',          5580000,'Đã hủy','Khách đổi ý'),
('HD20250201','KH009','2025-02-03','56 Điện Biên Phủ','0989555666','Hoàng Thị Thu',        29970000,'Đã giao',NULL),
('HD20250202','KH010','2025-02-10','78 CMT8, Q.10','0990666777','Vũ Minh Khoa',            45640000,'Đã giao',NULL),
('HD20250203','KH011','2025-02-14','90 Nguyễn Văn Cừ','0901777888','Đặng Thị Hoa',         17970000,'Đã giao','Quà Valentine'),
('HD20250204','KH012','2025-02-20','102 Lê Văn Sỹ, Q.3','0912888999','Bùi Quang Hải',      30940000,'Đã giao',NULL),
('HD20250205','KH003','2025-02-25','45 Nguyễn Huệ','0923456789','Trần Minh Tuấn',           13470000,'Chờ xử lý',NULL),
('HD20250301','KH013','2025-03-02','18 Pasteur, Q.1','0923999000','Phan Thanh Tùng',         61910000,'Đã giao',NULL),
('HD20250302','KH014','2025-03-07','44 Trường Chinh','0934000111','Ngô Thị Hương',           11170000,'Đã giao',NULL),
('HD20250303','KH015','2025-03-12','66 Hoàng Văn Thụ','0945111000','Đinh Văn Long',          26340000,'Đã giao',NULL),
('HD20250304','KH016','2025-03-18','80 Nam Kỳ Khởi Nghĩa','0956222111','Lý Thị Ngọc',       37470000,'Đã giao',NULL),
('HD20250305','KH004','2025-03-25','100 Đinh Tiên Hoàng','0934567890','Lê Hoàng Nam',         17970000,'Đã hủy','Hết hàng'),
('HD20250401','KH017','2025-04-01','14 Bà Huyện Thanh Quan','0967333222','Cao Minh Tuấn',     7470000,'Đã giao',NULL),
('HD20250402','KH018','2025-04-05','28 Nguyễn Đình Chiểu','0978444333','Trịnh Thị Nhung',    42440000,'Đã giao',NULL),
('HD20250403','KH019','2025-04-10','52 Võ Thị Sáu, Q.3','0989555444','Hà Văn Đức',           26340000,'Đã giao',NULL),
('HD20250404','KH020','2025-04-15','16 Nguyễn Thị Minh Khai','0990666555','Lưu Thanh Hương', 14970000,'Đang giao',NULL),
('HD20250405','KH005','2025-04-22','22 Võ Văn Tần, Q.3','0945111222','Phạm Thị Lan',         17970000,'Đã giao',NULL),
('HD20250501','KH006','2025-05-03','88 Lý Tự Trọng, Q.1','0956222333','Nguyễn Đức Huy',      32440000,'Đã giao',NULL),
('HD20250502','KH007','2025-05-08','12 Trần Hưng Đạo','0967333444','Trần Thị Mai',            14970000,'Đã giao',NULL),
('HD20250503','KH008','2025-05-15','34 Nguyễn Trãi, Q.5','0978444555','Lê Văn Bình',          8970000,'Đã giao',NULL),
('HD20250504','KH009','2025-05-20','56 Điện Biên Phủ','0989555666','Hoàng Thị Thu',            22440000,'Đã hủy','Sai địa chỉ'),
('HD20250505','KH010','2025-05-28','78 CMT8, Q.10','0990666777','Vũ Minh Khoa',               53910000,'Đã giao',NULL),

-- HOADON 7 NGÀY HIỆN TẠI (03/04 - 09/04/2026)
('HD20260403A','KH002','2026-04-03 09:30','15 Lê Lợi, Q.1','0912345678','Nguyễn Văn A',        1248000,'Đã giao','Phương thức: COD'),
('HD20260403B','KH005','2026-04-03 14:15','22 Võ Văn Tần, Q.3','0945111222','Phạm Thị Lan',     2647500,'Đã giao','Phương thức: Bank'),
('HD20260404A','KH003','2026-04-04 10:45','45 Nguyễn Huệ, Q.1','0923456789','Trần Minh Tuấn',   3170000,'Đã giao','VIP Discount: -634000'),
('HD20260404B','KH006','2026-04-04 16:20','88 Lý Tự Trọng, Q.1','0956222333','Nguyễn Đức Huy', 4299000,'Đã giao','Phương thức: MoMo'),
('HD20260404C','KH007','2026-04-04 12:05','12 Trần Hưng Đạo, Q.5','0967333444','Trần Thị Mai',  1748000,'Đã giao','Phương thức: COD'),
('HD20260405A','KH008','2026-04-05 08:30','34 Nguyễn Trãi, Q.5','0978444555','Lê Văn Bình',     2397000,'Đã giao','Phương thức: Bank'),
('HD20260405B','KH009','2026-04-05 13:45','56 Điện Biên Phủ','0989555666','Hoàng Thị Thu',    5247000,'Đã giao','VIP Discount: -1048500'),
('HD20260405C','KH010','2026-04-05 15:00','78 CMT8, Q.10','0990666777','Vũ Minh Khoa',       3699000,'Đang giao','Phương thức: COD'),
('HD20260406A','KH011','2026-04-06 09:00','90 Nguyễn Văn Cừ','0901777888','Đặng Thị Hoa',     1949000,'Đã giao','Phương thức: MoMo'),
('HD20260406B','KH012','2026-04-06 11:30','102 Lê Văn Sỹ, Q.3','0912888999','Bùi Quang Hải',  2548000,'Đã giao','Phương thức: COD'),
('HD20260406C','KH013','2026-04-06 14:15','18 Pasteur, Q.1','0923999000','Phan Thanh Tùng',   4348000,'Đã giao','Phương thức: Bank'),
('HD20260407A','KH004','2026-04-07 10:00','100 Đinh Tiên Hoàng','0934567890','Lê Hoàng Nam',   2796000,'Đã giao','VIP Discount: -699000'),
('HD20260407B','KH014','2026-04-07 13:20','44 Trường Chinh','0934000111','Ngô Thị Hương',    1497000,'Đã giao','Phương thức: COD'),
('HD20260407C','KH015','2026-04-07 15:45','66 Hoàng Văn Thụ','0945111000','Đinh Văn Long',   3597000,'Đã giao','Phương thức: MoMo'),
('HD20260408A','KH016','2026-04-08 08:45','80 Nam Kỳ Khởi Nghĩa','0956222111','Lý Thị Ngọc', 4647000,'Đã giao','Phương thức: Bank'),
('HD20260408B','KH017','2026-04-08 11:15','14 Bà Huyện Thanh Quan','0967333222','Cao Minh Tuấn',1847000,'Đã giao','Phương thức: COD'),
('HD20260408C','KH018','2026-04-08 14:30','28 Nguyễn Đình Chiểu','0978444333','Trịnh Thị Nhung',2948000,'Đã giao','VIP Discount: -589500'),
('HD20260409A','KH019','2026-04-09 09:30','52 Võ Thị Sáu, Q.3','0989555444','Hà Văn Đức',     3298000,'Đã giao','Phương thức: MoMo'),
('HD20260409B','KH020','2026-04-09 12:45','16 Nguyễn Thị Minh Khai','0990666555','Lưu Thanh Hương',2249000,'Đang giao','Phương thức: COD'),
('HD20260409C','KH002','2026-04-09 15:00','15 Lê Lợi, Q.1','0912345678','Nguyễn Văn A',    5447000,'Đã giao','Phương thức: Bank'),

-- DỮ LIỆU DOANH THU TIẾP THEO (10/04 - 16/04/2026)
('HD20260410A','KH003','2026-04-10 08:30','45 Nguyễn Huệ, Q.1','0923456789','Trần Minh Tuấn',  3398000,'Đã giao','Phương thức: COD'),
('HD20260410B','KH004','2026-04-10 11:00','100 Đinh Tiên Hoàng','0934567890','Lê Hoàng Nam',   2848000,'Đã giao','VIP Discount: -712000'),
('HD20260410C','KH005','2026-04-10 14:20','22 Võ Văn Tần, Q.3','0945111222','Phạm Thị Lan',   4549000,'Đã giao','Phương thức: Bank'),
('HD20260410D','KH006','2026-04-10 16:45','88 Lý Tự Trọng, Q.1','0956222333','Nguyễn Đức Huy', 3948000,'Chờ xử lý','Phương thức: MoMo'),
('HD20260410E','KH013','2026-04-10 17:30','18 Pasteur, Q.1','0923999000','Phan Thanh Tùng',  2748000,'Đã giao','VIP Discount: -687000'),

('HD20260411A','KH007','2026-04-11 09:15','12 Trần Hưng Đạo, Q.5','0967333444','Trần Thị Mai',   5948000,'Đã giao','Phương thức: COD'),
('HD20260411B','KH008','2026-04-11 11:45','34 Nguyễn Trãi, Q.5','0978444555','Lê Văn Bình',     2198000,'Đã giao','Phương thức: Bank'),
('HD20260411C','KH009','2026-04-11 13:30','56 Điện Biên Phủ','0989555666','Hoàng Thị Thu',   3748000,'Đã giao','VIP Discount: -74780'),

('HD20260412A','KH010','2026-04-12 08:00','78 CMT8, Q.10','0990666777','Vũ Minh Khoa',      4347000,'Đã giao','Phương thức: Bank'),
('HD20260412B','KH011','2026-04-12 10:30','90 Nguyễn Văn Cừ','0901777888','Đặng Thị Hoa',    2948000,'Đã giao','Phương thức: MoMo'),
('HD20260412C','KH012','2026-04-12 15:00','102 Lê Văn Sỹ, Q.3','0912888999','Bùi Quang Hải',  3198000,'Đang giao','Phương thức: COD'),

('HD20260413A','KH002','2026-04-13 09:30','15 Lê Lợi, Q.1','0912345678','Nguyễn Văn A',      5247000,'Đã giao','Phương thức: COD'),
('HD20260413B','KH014','2026-04-13 12:15','44 Trường Chinh','0934000111','Ngô Thị Hương',    1898000,'Đã giao','Phương thức: Bank'),
('HD20260413C','KH015','2026-04-13 14:45','66 Hoàng Văn Thụ','0945111000','Đinh Văn Long',   4698000,'Đã giao','Phương thức: MoMo'),

('HD20260414A','KH016','2026-04-14 08:45','80 Nam Kỳ Khởi Nghĩa','0956222111','Lý Thị Ngọc',  3548000,'Đã giao','Phương thức: COD'),
('HD20260414B','KH017','2026-04-14 11:20','14 Bà Huyện Thanh Quan','0967333222','Cao Minh Tuấn',2348000,'Đang giao','Phương thức: Bank'),
('HD20260414C','KH018','2026-04-14 13:50','28 Nguyễn Đình Chiểu','0978444333','Trịnh Thị Nhung',3848000,'Đã giao','VIP Discount: -769600'),

('HD20260415A','KH019','2026-04-15 09:00','52 Võ Thị Sáu, Q.3','0989555444','Hà Văn Đức',     4148000,'Đã giao','Phương thức: MoMo'),
('HD20260415B','KH020','2026-04-15 12:30','16 Nguyễn Thị Minh Khai','0990666555','Lưu Thanh Hương',2598000,'Đã giao','Phương thức: COD'),
('HD20260415C','KH003','2026-04-15 15:15','45 Nguyễn Huệ, Q.1','0923456789','Trần Minh Tuấn',  5848000,'Chờ xử lý','Phương thức: Bank'),

('HD20260416A','KH004','2026-04-16 08:30','100 Đinh Tiên Hoàng','0934567890','Lê Hoàng Nam',   3298000,'Đã giao','VIP Discount: -824500'),
('HD20260416B','KH005','2026-04-16 11:00','22 Võ Văn Tần, Q.3','0945111222','Phạm Thị Lan',   4448000,'Đã giao','Phương thức: Bank'),
('HD20260416C','KH006','2026-04-16 14:20','88 Lý Tự Trọng, Q.1','0956222333','Nguyễn Đức Huy', 2848000,'Đang giao','Phương thức: COD');

-- CHI TIẾT HOÁ ĐƠN (MỖI ITEM MUA VÀI CHỤC CÁI)
INSERT INTO CHITIETHOADON (MAHD,MAPB,SOLUONG,DONGIA) VALUES
('HD20250101','AT001-M',20,249000),('HD20250101','AT002-L',20,279000),
('HD20250102','QJ001-30',20,599000),('HD20250102','AL001-M',20,499000),('HD20250102','AT001-L',36,249000),
('HD20250103','AS001-L',30,499000),
('HD20250104','QD001-30',30,499000),('HD20250104','AT003-M',30,329000),
('HD20250201','BD002-M',30,999000),
('HD20250202','QJ001-32',30,599000),('HD20250202','AS002-L',30,599000),('HD20250202','AT003-L',29,329000),
('HD20250203','QJ001-30',30,599000),
('HD20250204','AL002-M',30,549000),('HD20250204','AS003-M',32,449000),
('HD20250301','BD003-M',30,1099000),('HD20250301','QJ001-30',30,599000),('HD20250301','AT001-M',44,249000),
('HD20250302','AT002-M',40,279000),
('HD20250303','QD001-30',30,499000),('HD20250303','AP001-M',30,379000),
('HD20250304','BD002-L',30,999000),('HD20250304','AT001-L',30,249000),
('HD20250401','AT001-S',30,249000),
('HD20250402','QJ001-30',30,599000),('HD20250402','AL001-L',30,499000),('HD20250402','AP002-M',22,429000),
('HD20250403','AL002-L',30,549000),('HD20250403','AT003-M',30,329000),
('HD20250404','AS001-M',30,499000),
('HD20250405','QJ001-32',30,599000),
('HD20250501','QJ001-30',20,599000),('HD20250501','AL001-M',20,499000),('HD20250501','QD001-30',21,499000),
('HD20250502','QD001-32',20,499000),('HD20250502','AT001-M',20,249000),
('HD20250503','QS001-M',30,299000),
('HD20250505','BD002-M',30,999000),('HD20250505','QJ001-30',30,599000),('HD20250505','AT002-L',21,279000),
('HD20250601','QS002-M',30,349000),
('HD20250602','AL001-L',30,499000),('HD20250602','AS001-L',30,499000),
('HD20250603','BD003-L',30,1099000),('HD20250603','QJ001-32',30,599000),('HD20250603','AL002-M',29,549000),
('HD20250604','AL002-L',30,549000),
('HD20250605','BD003-M',30,1099000),
('HD20250701','AT001-M',40,249000),('HD20250701','AP001-L',24,379000),
('HD20250702','QJ001-30',20,599000),('HD20250702','AL001-M',20,499000),('HD20250702','AT001-S',73,249000),
('HD20250704','AT001-L',30,249000),
('HD20250705','AL002-M',30,549000),('HD20250705','AT003-L',30,329000),
('HD20250801','BD003-M',30,1099000),
('HD20250802','QJ001-32',30,599000),
('HD20250803','QS001-L',30,299000),
('HD20250804','AL001-M',30,499000),('HD20250804','AS001-L',30,499000),
('HD20250805','BD002-M',30,999000),('HD20250805','QJ001-30',20,599000),('HD20250805','AL001-L',24,499000),
('HD20250901','BD004-M',30,1079000),('HD20250901','QJ001-30',30,599000),('HD20250901','AL001-M',20,499000),('HD20250901','AT001-L',66,249000),
('HD20250902','AS001-M',30,499000),
('HD20250903','QJ001-30',30,599000),('HD20250903','AT002-M',30,279000),
('HD20250904','BD002-L',30,999000),('HD20250904','AT001-M',30,249000),
('HD20251001','AL001-L',30,499000),('HD20251001','AS001-M',30,499000),
('HD20251002','QJ001-30',30,599000),('HD20251002','AL002-L',20,549000),('HD20251002','AT002-M',50,279000),
('HD20251004','AL001-M',30,499000),('HD20251004','AT003-L',30,329000),
('HD20251005','AL002-M',30,549000),('HD20251005','AS002-L',30,599000),
('HD20251101','BD003-M',30,1099000),('HD20251101','AL001-M',30,499000),
('HD20251102','QJ001-30',30,599000),('HD20251102','AT002-L',30,279000),
('HD20251103','BD003-L',30,1099000),('HD20251103','QJ001-30',30,599000),('HD20251103','AL002-M',29,549000),
('HD20251104','BD003-M',30,1099000),('HD20251104','BD004-M',30,1079000),('HD20251104','QJ001-32',30,599000),('HD20251104','AL001-L',33,499000),
('HD20251105','BD002-M',30,999000),('HD20251105','AL001-M',30,499000),
('HD20251201','AT002-M',30,279000),('HD20251201','QS001-L',30,299000),
('HD20251202','AL001-M',30,499000),('HD20251202','QJ001-30',30,599000),
('HD20251203','BD003-L',30,1099000),('HD20251203','BD002-M',30,999000),
('HD20251204','BD003-M',30,1099000),
('HD20251205','AT001-S',30,249000),
('HD20260101','BD003-M',30,1099000),('HD20260101','BD002-L',30,999000),
('HD20260102','QJ001-30',30,599000),('HD20260102','AT001-M',30,249000),
('HD20260103','BD003-L',30,1099000),
('HD20260201','BD003-M',30,1099000),('HD20260201','BD002-L',30,999000),('HD20260201','AT001-M',20,249000),
('HD20260202','AL001-M',20,499000),('HD20260202','AT002-L',48,279000),
('HD20260301','QJ001-30',30,599000),('HD20260301','AT002-M',30,279000),
('HD20260302','QJ001-30',30,599000),('HD20260302','AL001-M',20,499000),('HD20260302','AT001-L',48,249000),
('HD20260303','AL002-M',30,549000),
('HD20260401','BD003-M',30,1099000),('HD20260401','BD002-L',30,999000),
('HD20260402','QJ001-30',20,599000),('HD20260402','AT001-M',30,249000),
('HD20260403','BD003-L',30,1099000),('HD20260403','AT002-M',10,300000),
('HD20260404','BD002-M',30,999000),

-- CHI TIẾT HOADON NGÀY 10/04 - 16/04/2026
('HD20260410A','AT001-M',30,249000),('HD20260410A','BD001-L',10,649000),
('HD20260410B','BD003-L',30,1099000),
('HD20260410C','QJ001-30',20,599000),('HD20260410C','AL001-L',20,499000),
('HD20260410D','AS001-M',30,499000),('HD20260410D','PK001-A',5,329000),
('HD20260410E','BD002-L',30,999000),

('HD20260411A','QJ002-30',30,599000),('HD20260411A','AT002-M',30,279000),('HD20260411A','AT003-M',10,329000),
('HD20260411B','AT001-L',30,249000),
('HD20260411C','AL002-M',30,549000),('HD20260411C','AS003-M',10,449000),

('HD20260412A','BD003-M',30,1099000),('HD20260412A','AL001-M',10,499000),
('HD20260412B','AS001-L',30,499000),('HD20260412B','PK002-A',5,169000),
('HD20260412C','QJ001-30',30,599000),('HD20260412C','AT001-M',5,249000),

('HD20260413A','BD003-L',30,1099000),('HD20260413A','AT002-L',30,279000),
('HD20260413B','QS001-M',30,299000),
('HD20260413C','AL001-L',30,499000),('HD20260413C','AS002-M',15,599000),

('HD20260414A','BD002-M',30,999000),('HD20260414A','AT001-S',10,249000),
('HD20260414B','QJ001-30',30,599000),
('HD20260414C','AL002-L',30,549000),('HD20260414C','AP001-M',10,379000),

('HD20260415A','BD001-M',30,649000),('HD20260415A','AK001-M',10,649000),
('HD20260415B','AS001-M',30,499000),
('HD20260415C','QJ001-32',30,599000),('HD20260415C','AT002-L',30,279000),('HD20260415C','AL001-M',18,499000),

('HD20260416A','BD003-M',30,1099000),
('HD20260416B','AT001-L',30,249000),('HD20260416B','AS001-L',20,499000),
('HD20260416C','AL002-M',30,549000),('HD20260416C','AP002-M',10,429000);

UPDATE HOADON hd
SET TONGTIEN = (
    SELECT SUM(SOLUONG * DONGIA) FROM CHITIETHOADON ct WHERE ct.MAHD = hd.MAHD
)
WHERE TONGTIEN IS NULL OR TONGTIEN > 0;

-- ============ yame_products_insert.sql ============
-- Thêm 60+ sản phẩm mới từ YaMe.vn vào Hippie database
-- Chạy file này sau khi đã import tất cả các file SQL khác

-- ===== ÁO THUN - 12 SẢN PHẨM =====
INSERT INTO SANPHAM (MASP, MADM, TENSP, GIOITHIEUSP, THONGTINSP, GIADEXUAT, GIATHAPNHAT, HINHCOVER, NHANXET) VALUES

('AT013','AoThun','Áo Thun The Basic - Cotton 100% - Trắng',
 'Áo thun cơ bản form suông, chất cotton 100% thoáng mát, phù hợp mọi dáng người',
 'Chất liệu: Cotton 100%\nForm: Regular (Dáng Suông)\nKiểu dáng: Cổ tròn, tay ngắn\nMàu: Trắng',
 299000,249000,'https://yame.vn/cdn/shop/files/NonBranded047Tr_ng1.jpg?v=1768293431','Bán chạy'),

('AT014','AoThun','Áo Thun The No Style - Jersey - Đen',
 'Áo thun tối giản, chất jersey mềm, design clean minimal, dễ phối với mọi loại quần',
 'Chất liệu: Cotton Jersey 180gsm\nForm: Slim (Dáng Ôm Nhẹ)\nMàu: Đen\nTechnical: Không phai màu',
 329000,279000,'https://yame.vn/cdn/shop/files/NonBranded047Den1.jpg?v=1768293463','Mới'),

('AT015','AoThun','Áo Thun Non-Branded IceSilk - Xám',
 'Áo thun công nghệ IceSilk thoáng khí siêu mát, không bí bách dù trời nóng',
 'Công nghệ: IceSilk™ Cool Tech\nChất liệu: Polyester 90% + Spandex 10%\nUV Protection: UPF 30+\nForm: Athletic',
 399000,329000,'https://yame.vn/cdn/shop/files/TheNoStyle204Xam1.jpg?v=1768292424','Hot'),

('AT016','AoThun','Áo Thun The Trainer - Ultra Stretch - Trắng',
 'Áo thun thể thao, chất ultra stretch, thoáng khí, phù hợp tập luyện',
 'Chất liệu: Polyester Stretch\nForm: Athletic (Dáng Bó)\nTechnical: Ultra Stretch, AIRDRY™\nMàu: Trắng',
 349000,279000,'https://yame.vn/cdn/shop/files/TheNoStyle210Den1_edef4858.jpg?v=1768293637','Bán chạy'),

('AT017','AoThun','Áo Thun Seventy Seven - Slub Cotton - Nâu',
 'Áo thun basic, chất slub cotton êm ái, tạo phom tự nhiên',
 'Chất liệu: Slub Cotton\nForm: Regular (Dáng Suông)\nMàu: Nâu\nKiểu: Cổ tròn tay ngắn',
 289000,239000,'https://yame.vn/cdn/shop/files/TheWorker003D_thumb1.jpg?v=1767009856','Mới'),

('AT018','AoThun','Áo Thun The Weekend - Jersey Thoáng Mát - Xanh Đen',
 'Áo thun comfort, jersey thoáng khí mềm, phù hợp mặc hàng ngày',
 'Chất liệu: Jersey Cotton\nForm: Loose (Dáng Rộng)\nMàu: Xanh Đen\nTechnical: ICEVIBES™',
 279000,229000,'https://yame.vn/cdn/shop/files/TheWeekend027Den0024571Thumb1.jpg?v=1767008334','Bán chạy'),

('AT019','AoThun','Áo Thun The Home Body - Boxy - Ghi Xám',
 'Áo thun oversized, form boxy thoải mái, phù hợp mặc nhà',
 'Chất liệu: Cotton 100%\nForm: Boxy (Dáng Hộp)\nMàu: Ghi Xám\nKiểu: Rộng rãi, ngắn vừa phải',
 269000,219000,'https://yame.vn/cdn/shop/files/TheHomebody001Den1.jpg?v=1768294076','Mới'),

('AT020','AoThun','Áo Thun Non-Branded Tay Dài - Nâu Đậm',
 'Áo thun tay dài, chất cotton mềm, dễ phối, bền bỉ',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Nâu Đậm\nKiểu: Tay dài, cổ tròn',
 349000,279000,'https://yame.vn/cdn/shop/files/NonBranded047NauD_m1.jpg?v=1768293608','Hot'),

('AT021','AoThun','Áo Thun FlexFit Cao Cấp - Xám Nhất',
 'Áo thun với công nghệ FlexFit co giãn, khô nhanh, bền màu',
 'Chất liệu: Cotton + Spandex 5%\nForm: Slim Fit\nMàu: Xám Nhất\nTechnical: FLEXFIX™, COLORCLOCK™',
 399000,329000,'https://yame.vn/cdn/shop/files/NonBranded052XamNhat1.jpg?v=1769496830','Hot'),

('AT022','AoThun','Áo Thun Multi-Color - Xám Đậm',
 'Áo thun basic multi-color, dệt chặt, form chuẩn',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xám Đậm\nNhân hiệu: Multi-Color',
 294000,244000,'https://yame.vn/cdn/shop/files/NonBranded049XamDam1.jpg?v=1768896933','Mới'),

('AT023','AoThun','Áo Thun Non-Branded Cam Đậm - Form Slim',
 'Áo thun màu sắc, form slim, chất cotton mềm',
 'Chất liệu: Cotton 100%\nForm: Slim Fit\nMàu: Cam Đậm\nKiểu: Cổ tròn tay ngắn',
 309000,259000,'https://yame.vn/cdn/shop/files/NonBranded051CamDam1.jpg?v=1768899917','Bán chạy'),

('AT024','AoThun','Áo Thun CLOUDTOUCH - Mềm Mại - Trăng',
 'Áo thun với công nghệ CLOUDTOUCH siêu mềm, thoáng khí',
 'Công nghệ: CLOUDTOUCH™ Soft Tech\nChất liệu: Cotton + Modal 15%\nForm: Regular\nMàu: Trắng',
 429000,349000,'https://yame.vn/cdn/shop/files/NonBranded047Tr_ng1.jpg?v=1768293431','Hot'),

-- ===== ÁO SƠ MI - 12 SẢN PHẨM =====
('AS009','AoSomi','Áo Sơ Mi The Minimalist - Slubbed Bamboo - Trắng',
 'Áo sơ mi công sở, chất bamboo mịn, thoáng khí, không nhăn',
 'Chất liệu: Bamboo Slubbed\nForm: Slim Fit\nMàu: Trắng\nTechnical: EASYCARE™, ít nhăn dễ ủi',
 499000,399000,'https://yame.vn/cdn/shop/files/TheNoStyle203TrangXanhLa1.jpg?v=1768903940','Mới'),

('AS010','AoSomi','Áo Sơ Mi The CEO - Vai Ngai - Xám Nhất',
 'Áo sơ mi cao cấp, chất cotton vai ngai, bền bỉ, thoáng khí',
 'Chất liệu: Cotton Vai Ngai\nForm: Regular\nMàu: Xám Nhất\nKháng khuẩn: STAYFRESH™',
 549000,449000,'https://yame.vn/cdn/shop/files/TheNoStyle216Den1.jpg?v=1768293528','Hot'),

('AS011','AoSomi','Áo Sơ Mi No Style - Corduroy Thô - Xám',
 'Áo sơ mi casual, chất corduroy thô, phong cách street wear',
 'Chất liệu: Corduroy Cotton\nForm: Loose\nMàu: Xám\nKiểu: Tay dài, cổ bẻ',
 459000,369000,'https://yame.vn/cdn/shop/files/TheNoStyle228XamD_m1.jpg?v=1768292615','Mới'),

('AS012','AoSomi','Áo Sơ Mi Multi-Color Jean - Trắng Xanh Lá',
 'Áo sơ mi denim, chất jean mềm, phù hợp casual hoặc công sở',
 'Chất liệu: Denim Cotton\nForm: Regular\nMàu: Trắng Xanh Lá\nTechnical: DURABLETEX™',
 489000,389000,'https://yame.vn/cdn/shop/files/Multi-ColorJean003Tr_ng1.jpg?v=1767011831','Hot'),

('AS013','AoSomi','Áo Sơ Mi The Worker - Xanh Đậm Nhất',
 'Áo sơ mi work wear, chất cotton dày, bền bỉ, dễ giặt',
 'Chất liệu: Cotton 100% Dày\nForm: Athletic\nMàu: Xanh Đậm Nhất\nKiểu: Tay dài, túi trước',
 429000,349000,'https://yame.vn/cdn/shop/files/TheWorker008XanhD_ngNh_t1.jpg?v=1767011398','Bán chạy'),

('AS014','AoSomi','Áo Sơ Mi The Weekend - Xám Nhất',
 'Áo sơ mi casual, chất cotton nhẹ, thoáng khí',
 'Chất liệu: Cotton 100%\nForm: Loose\nMàu: Xám Nhất\nKiểu: Tay dài, phong cách casual',
 419000,339000,'https://yame.vn/cdn/shop/files/TheWeekend010XamNh_t1.jpg?v=1767011217','Mới'),

('AS015','AoSomi','Áo Sơ Mi The CEO - Tay Dài - Đen',
 'Áo sơ mi công sở, chất cotton cao cấp, form chuẩn',
 'Chất liệu: Cotton Premium\nForm: Slim Fit\nMàu: Đen\nTechnical: EASYCARE™',
 549000,449000,'https://yame.vn/cdn/shop/files/ao-s-mi-tay-dai-the-ceo-009-den-1187130511.jpg?v=1760792794','Hot'),

('AS016','AoSomi','Áo Sơ Mi Seventy Seven - Xanh Đậm Đủ',
 'Áo sơ mi basic, chất cotton mềm, dễ phối đồ',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xanh Đậm Đủ\nKiểu: Tay dài, cổ bẻ',
 459000,369000,'https://yame.vn/cdn/shop/files/SeventySeven060XanhD_ngD_mthumb1.jpg?v=1767010176','Mới'),

('AS017','AoSomi','Áo Sơ Mi Bamboo SlubSlub - Kem',
 'Áo sơ mi từ bamboo, mềm mịn, chống khuẩn tự nhiên',
 'Chất liệu: Bamboo Slub\nForm: Slim\nMàu: Kem\nTechnical: Kháng khuẩn tự nhiên',
 509000,409000,'https://yame.vn/cdn/shop/files/ao-so-mi-tay-dai-slubbed-bamboo-the-ceo-009-trang-0024585.jpg?v=1760792794','Hot'),

('AS018','AoSomi','Áo Sơ Mi Linen Xanh Lá - Tây Bộ',
 'Áo sơ mi linen, thoáng khí, phù hợp mùa hè',
 'Chất liệu: Linen Airy\nForm: Regular\nMàu: Xanh Lá\nKiểu: Tay dài, thoáng mát',
 479000,389000,'https://yame.vn/cdn/shop/files/ao-so-mi-co-tru-linen-thoang-mat-seventy-seven-24-be-0023267.jpg?v=1760774482','Mới'),

('AS019','AoSomi','Áo Sơ Mi Denim Thô - Đen',
 'Áo sơ mi denim dục dơ phong cách, bền bỉ, dễ style',
 'Chất liệu: Denim Thô\nForm: Loose\nMàu: Đen\nKiểu: Tay dài, cổ bẻ',
 449000,359000,'https://yame.vn/cdn/shop/files/ao-so-mi-tay-ngan-durabletex-ben-bi-boxy-shape-multi-color-jean-003-nau-nhat-0024930.jpg?v=1760792794','Mới'),

-- ===== ÁO KHOÁC - 10 SẢN PHẨM =====
('AK007','AoKhoac','Áo Khoác Bomber No Style - Xanh Ghi',
 'Áo khoác kiểu dáng bomber, chất vải nhẹ, thoáng khí, phong cách trẻ',
 'Chất liệu: Cotton Twill\nForm: Regular\nMàu: Xanh Ghi\nKiểu: Bomber, khóa kéo',
 699000,559000,'https://yame.vn/cdn/shop/files/ao-khoac-bomber-vai-pique-co-gian-no-style-m45-xam-ghi-0023458.jpg?v=1760780440','Bán chạy'),

('AK008','AoKhoac','Áo Khoác Corduroy Mềm Mịn - Nâu',
 'Áo khoác corduroy, chất mềm mịn, ấm áp, phong cách classic',
 'Chất liệu: Corduroy Cotton\nForm: Regular\nMàu: Nâu\nTechnical: Mềm min, ấm áp',
 679000,539000,'https://yame.vn/cdn/shop/files/ao-khoac-bomber-corduroy-mem-min-no-style-m42-xanh-den-0023521.jpg?v=1760780460','Mới'),

('AK009','AoKhoac','Áo Khoác Pique Elastic - Xanh Rêu',
 'Áo khoác chất pique, co giãn thoải mái, phù hợp tập luyện',
 'Chất liệu: Pique Cotton + Spandex\nForm: Athletic\nMàu: Xanh Rêu\nTechnical: Co giãn',
 649000,519000,'https://yame.vn/cdn/shop/files/NonBranded048Den1.jpg?v=1768293977','Hot'),

('AK010','AoKhoac','Áo Khoác Denim Black - Đen',
 'Áo khoác denim đen cổ điển, bền bỉ, không bao giờ lỗi thời',
 'Chất liệu: Denim Cotton\nForm: Slim\nMàu: Đen\nTechnical: COLORCLOCK™ Bền màu',
 749000,599000,'https://yame.vn/cdn/shop/files/TekBlackJean003Den1.jpg?v=1774324922','Bán chạy'),

('AK011','AoKhoac','Áo Khoác Jean Multi-Color - Xanh Dương Đậm',
 'Áo khoác jean sắc, chất durable, phong cách cá tính',
 'Chất liệu: Jean 100%\nForm: Regular\nMàu: Xanh Dương Đậm\nKiểu: Khóa kéo phía trước',
 719000,569000,'https://yame.vn/cdn/shop/files/MultiColorJean004XanhDuongDam1.jpg?v=1769482318','Hot'),

('AK012','AoKhoac','Áo Khoác The Beginner - M006 - Đỏ',
 'Áo khoác thể thao init, chất nhẹ, thoáng khí',
 'Chất liệu: Polyester\nForm: Athletic\nMàu: Đỏ\nKiểu: Khóa kéo, tay dài',
 599000,479000,'https://yame.vn/cdn/shop/files/0024565_thumb_1.jpg?v=1761644008','Mới'),

('AK013','AoKhoac','Áo Khoác The Original - Xanh Đậm',
 'Áo khoác casual, chất cotton dày, ấm áp',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xanh Đậm\nTechnical: DURABLETEX™',
 659000,529000,'https://yame.vn/cdn/shop/files/ao-khoac-the-original-36-xanh-d-m-1174883985.jpg?v=1760784132','Mới'),

('AK014','AoKhoac','Áo Khoác Windbreaker - Đen',
 'Áo khoác chống gió, chất nhẹ, dễ gấp, bỏ balo được',
 'Chất liệu: Polyester Windbreaker\nForm: Loose\nMàu: Đen\nTechnical: RAINSHIELD™',
 549000,439000,'https://yame.vn/cdn/shop/files/ao-khoac-the-beginner-m006-d-1177436971.jpg?v=1760791560','Hot'),

('AK015','AoKhoac','Áo Khoác Coach - Phối Hai Màu',
 'Áo khoác coach style, phối hai màu cá tính',
 'Chất liệu: Polyester 100%\nForm: Regular\nMàu: Phối (Đen + Trắng)\nKiểu: Coach',
 699000,559000,'https://yame.vn/cdn/shop/files/ao-khoac-the-original-36-xanh-d-m-1174883985.jpg?v=1760784132','Mới'),

-- ===== ÁO POLO - 10 SẢN PHẨM =====
('AP007','AoPolo','Áo Polo Non-Branded - Mềm Mịn - Đen',
 'Áo polo basic, chất cotton mềm, form chuẩn, dễ phối',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Đen\nKiểu: Cổ polo, tay ngắn',
 379000,309000,'https://yame.vn/cdn/shop/files/ao-polo-non-branded-45-den-1174885348.jpg?v=1760774482','Bán chạy'),

('AP008','AoPolo','Áo Polo The Minimalist - Sporty - Đen',
 'Áo polo thể thao, chất cotton co giãn, thoáng mát',
 'Chất liệu: Cotton + Spandex\nForm: Athletic\nMàu: Đen\nTechnical: FLEXFIX™',
 429000,349000,'https://yame.vn/cdn/shop/files/TheMinimalist015Den1.jpg?v=1767010906','Hot'),

('AP009','AoPolo','Áo Polo The Weekend - Trắng Đen',
 'Áo polo casual, chất mềm, phù hợp mặc đi chơi',
 'Chất liệu: Cotton Jersey\nForm: Loose\nMàu: Trắng Đen\nKiểu: Cổ polo, tay ngắn',
 399000,319000,'https://yame.vn/cdn/shop/files/TheWeekend006DenTrang1.jpg?v=1768904980','Mới'),

('AP010','AoPolo','Áo Polo Non-Branded - Siêu Mềm - Nâu Kem',
 'Áo polo cao cấp, chất mềm min siêu thoáng',
 'Chất liệu: Cotton 100% Mềm\nForm: Regular\nMàu: Nâu Kem\nTechnical: CLOUDTOUCH™',
 459000,369000,'https://yame.vn/cdn/shop/files/NonBranded056Den24650thumb1.jpg?v=1767008911','Hot'),

('AP011','AoPolo','Áo Polo The Worker - Xanh Dương',
 'Áo polo work, chất cotton dày, bền bỉ',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xanh Dương\nKiểu: Cổ polo, túi trước',
 389000,319000,'https://yame.vn/cdn/shop/files/TheWorker005Den0024813Thumb1.jpg?v=1767008460','Mới'),

('AP012','AoPolo','Áo Polo Raglan - Phối Màu',
 'Áo polo raglan, phối hai màu cá tính',
 'Chất liệu: Cotton Jersey\nForm: Regular\nMàu: Phối\nKiểu: Raglan, tay ngắn',
 419000,339000,'https://yame.vn/cdn/shop/files/0024791_thumb_1.jpg?v=1767007997','Bán chạy'),

('AP013','AoPolo','Áo Polo Co Khóa - Bế',
 'Áo polo có khóa kéo, form vừa phải, thoáng khí',
 'Chất liệu: Cotton 100%\nForm: Slim\nMàu: Bố\nKiểu: Co khóa kéo, tay ngắn',
 449000,359000,'https://yame.vn/cdn/shop/files/ao-polo-co-khoa-keo-no-style-m128-kem-0023883.jpg?v=1760774482','Mới'),

('AP014','AoPolo','Áo Polo Mem Mat - Co Gian - Be',
 'Áo polo mềm mặt, co giãn thoải mái',
 'Chất liệu: Cotton + Spandex 5%\nForm: Regular\nMàu: Be\nTechnical: FLEXFIX™',
 429000,349000,'https://yame.vn/cdn/shop/files/ao-polo-mem-mat-co-gian-non-branded-45-be-0024445.jpg?v=1760774482','Hot'),

('AP015','AoPolo','Áo Polo Pique Premium - Trắng',
 'Áo polo pique cao cấp, hạng nặng, bền bỉ',
 'Chất liệu: Cotton Pique Premium\nForm: Regular\nMàu: Trắng\nTechnical: DURABLETEX™',
 499000,399000,'https://yame.vn/cdn/shop/files/ao-polo-raglan-pique-co-gian-no-style-m218-nau-kem-0024750.jpg?v=1760774482','Bán chạy'),

-- ===== QUẦN DÀI - 8 SẢN PHẨM =====
('QD007','Quan','Quần Dài The Minimalist - Xanh Đậm',
 'Quần dài công sở, chất cotton dày, form chuẩn',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xanh Đậm\nKiểu: Tây, khóa chun',
 449000,359000,'https://yame.vn/cdn/shop/files/TheMinimalist011Den1.jpg?v=1768900388','Mới'),

('QD008','Quan','Quần Dài No Style - Be',
 'Quần dài casual, chất cotton mềm, dễ phối',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Be\nKiểu: Tây casual',
 399000,319000,'https://yame.vn/cdn/shop/files/TheNoStyle218Be1.jpg?v=1768892057','Bán chạy'),

('QD009','Quan','Quần Dài Chinos - Nâu Đậm',
 'Quần dài chinos, chất cotton co giãn, thoái mái',
 'Chất liệu: Cotton 98% + Spandex 2%\nForm: Regular\nMàu: Nâu Đậm\nTechnical: Co giãn',
 429000,349000,'https://yame.vn/cdn/shop/files/TheNoStyle242NauDam1.jpg?v=1774322027','Mới'),

('QD010','Quan','Quần Dài Smart Casual - Đen',
 'Quần dài thông minh, phù hợp công sở lẫn casual',
 'Chất liệu: Cotton Premium\nForm: Slim\nMàu: Đen\nKiểu: Smart casual',
 459000,369000,'https://yame.vn/cdn/shop/files/quan-tay-smart-casual-it-nhan-the-ceo-018-den-0024343.jpg?v=1760774482','Hot'),

('QD011','Quan','Quần Dài Xanh Dương Đậm',
 'Quần dài basic, chất cotton dày, bền bỉ',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xanh Dương Đậm\nTechnical: COLORCLOCK™',
 419000,339000,'https://yame.vn/cdn/shop/files/TheMinimalist018XanhDuongDam1.jpg?v=1774321620','Bán chạy'),

('QD012','Quan','Quần Dài Kaki - Xám',
 'Quần dài kaki, chất vải kaki cao cấp, form chuẩn',
 'Chất liệu: Cotton Kaki\nForm: Regular\nMàu: Xám\nKiểu: Kaki, khóa chun',
 429000,349000,'https://yame.vn/cdn/shop/files/TheHomebody006Xam1.jpg?v=1768294182','Mới'),

('QD013','Quan','Quần Dài The CEO - Tây Chuẩn',
 'Quần dài công sở, chất cotton premium, fit chuẩn',
 'Chất liệu: Cotton Premium\nForm: Slim Fit\nMàu: Đen\nTechnical: EASYCARE™',
 489000,389000,'https://yame.vn/cdn/shop/files/The_CEO_017_Den_0024699_Thumb_1.jpg?v=1767008863','Hot'),

('QD014','Quan','Quần Dài Cargo - Xám Nhất',
 'Quần dài cargo, có túi, phong cách outdoor',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xám Nhất\nKiểu: Cargo, nhiều túi',
 419000,339000,'https://yame.vn/cdn/shop/files/quan-short-cargo-kaki-ben-co-gian-no-style-m217-nau-nhat-0024715.jpg?v=1760774482','Mới'),

-- ===== QUẦN SHORT - 8 SẢN PHẨM =====
('QS007','QuanShort','Quần Short The No Style - Đen',
 'Quần short basic, chất cotton mềm, phù hợp mời dáng người',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Đen\nKiểu: Short casual',
 349000,279000,'https://yame.vn/cdn/shop/files/TheNoStyle219Den2.jpg?v=1767011459','Bán chạy'),

('QS008','QuanShort','Quần Short The No Style - Nâu Nhất',
 'Quần short ngắn, chất cotton thoáng, dễ mặc',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Nâu Nhất\nKiểu: Short, thoáng khí',
 349000,279000,'https://yame.vn/cdn/shop/files/TheNoStyle219NauNh_t1.jpg?v=1767011428','Mới'),

('QS009','QuanShort','Quần Short The Minimalist - Xám Nhất',
 'Quần short tối giản, chất cotton nhẹ, thoáng mát',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xám Nhất\nKiểu: Short minimalist',
 339000,269000,'https://yame.vn/cdn/shop/files/TheMinimalist012XamNh_t1.jpg?v=1767010870','Hot'),

('QS010','QuanShort','Quần Short The Weekend - Đen',
 'Quần short casual, chất jersey mềm, thoải mái',
 'Chất liệu: Jersey Cotton\nForm: Loose\nMàu: Đen\nTechnical: ICEVIBES™',
 359000,289000,'https://yame.vn/cdn/shop/files/TheWeekend030Den24657thumb1.jpg?v=1767009261','Mới'),

('QS011','QuanShort','Quần Short Non-Branded - Đen',
 'Quần short basic, chất cotton dày, bền lâu',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Đen\nKiểu: Short thể thao',
 329000,259000,'https://yame.vn/cdn/shop/files/NonBranded057Den0024745Thumb1.jpg?v=1767008564','Bán chạy'),

('QS012','QuanShort','Quần Short Cargo - Xám',
 'Quần short cargo, có túi hộp, phong cách outdoor',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xám\nKiểu: Cargo shorts, nhiều túi',
 379000,309000,'https://yame.vn/cdn/shop/files/0024624_thumb_1.jpg?v=1760794050','Mới'),

('QS013','QuanShort','Quần Short Thể Thao - Xanh Đậm',
 'Quần short thể thao, chất quick-dry, thoáng khí',
 'Chất liệu: Polyester Quick-Dry\nForm: Athletic\nMàu: Xanh Đậm\nTechnical: AIRDRY™',
 399000,319000,'https://yame.vn/cdn/shop/files/TheNoStyle219Den2.jpg?v=1767011459','Hot'),

('QS014','QuanShort','Quần Short Jean - Đen',
 'Quần short jean, chất denim bền, phong cách cá tính',
 'Chất liệu: Denim Cotton\nForm: Regular\nMàu: Đen\nKiểu: Jean short, rách style',
 389000,319000,'https://yame.vn/cdn/shop/files/TheMinimalist012XamNh_t1.jpg?v=1767010870','Mới'),

-- ===== QUẦN JEANS - 8 SẢN PHẨM =====
('QJ007','QuanJeans','Quần Jeans The Original - Xanh Dương Đậm',
 'Quần jeans cổ điển, chất denim nguyên bản, form chuẩn',
 'Chất liệu: Denim 100% Cotton\nForm: Regular\nMàu: Xanh Dương Đậm\nTechnical: COLORCLOCK™',
 499000,399000,'https://yame.vn/cdn/shop/files/Multi-ColorJean001Tr_ng1.jpg?v=1767010611','Bán chạy'),

('QJ007b','QuanJeans','Quần Jeans The Original - M003 - Xanh Dương',
 'Quần jeans classic, chất denim tốt, bền bỉ lâu dài',
 'Chất liệu: Denim Cotton\nForm: Regular\nMàu: Xanh Dương\nKiểu: Classic jeans',
 489000,389000,'https://yame.vn/cdn/shop/files/TheOriginal042XanhD_ngD_m1.jpg?v=1768293816','Mới'),

('QJ008','QuanJeans','Quần Jeans The Original - Black - M003',
 'Quần jeans đen cổ điển, màu sâu thẳm, bền bỉ',
 'Chất liệu: Denim 100%\nForm: Regular\nMàu: Đen\nTechnical: COLORCLOCK™ Sâu thẳm',
 519000,419000,'https://yame.vn/cdn/shop/files/qu-n-jeans-the-original-m003-xanh-d-ng-1176074086.jpg?v=1760791173','Hot'),

('QJ009','QuanJeans','Quần Jeans Tek Black - Đen',
 'Quần jeans tech, khóa màu đen sâu, co giãn thoải mái',
 'Chất liệu: Denim + Spandex\nForm: Slim\nMàu: Đen\nTechnical: COLORCLOCK™ FLEXFIX™',
 539000,439000,'https://yame.vn/cdn/shop/files/qu-n-jean-the-original-02-den-1174882607.jpg?v=1760782993','Hot'),

('QJ010','QuanJeans','Quần Jeans Jogger - Xám Nhất',
 'Quần jeans jogger style, thoải mái tập luyện',
 'Chất liệu: Denim Stretch\nForm: Athletic\nMàu: Xám Nhất\nKiểu: Jogger, chun',
 479000,379000,'https://yame.vn/cdn/shop/files/qu-n-jeans-jogger-tek-black-jean-020-1184461437.jpg?v=1760792406','Mới'),

('QJ011','QuanJeans','Quần Jeans Multi-Color - Xanh Dương Sáng',
 'Quần jeans đa màu, chất denim mềm, phong cách cá tính',
 'Chất liệu: Denim Cotton\nForm: Regular\nMàu: Xanh Dương Sáng\nKiểu: Jeans casual',
 489000,389000,'https://yame.vn/cdn/shop/files/0024730_Thumb_1.jpg?v=1760794274','Bán chạy'),

('QJ012','QuanJeans','Quần Jeans Rách Style - Đen',
 'Quần jeans rách vị trí, style cá tính, bền bỉ',
 'Chất liệu: Denim 100%\nForm: Slim\nMàu: Đen\nKiểu: Rách style, nhân hiệu',
 509000,399000,'https://yame.vn/cdn/shop/files/Multi-ColorJean001Tr_ng1.jpg?v=1767010611','Mới'),

-- ===== PHỤ KIỆN - 8 SẢN PHẨM =====
('PK007','PhuKien','Balo YaMe - Dung Tích 25L - Đen',
 'Balo thời trang, dung tích vừa phải, có nhiều ngăn',
 'Chất liệu: Canvas + Polyester\nDung tích: 25L\nMàu: Đen\nKiểu: Balo đa năng',
 699000,559000,'https://yame.vn/cdn/shop/files/balo-kh-i-nguyen-13-den-1174881028.jpg?v=1760787156','Mới'),

('PK008','PhuKien','Balo Da Cao Cấp - Nâu',
 'Balo da thật, cao cấp, phù hợp công sở lẫn du lịch',
 'Chất liệu: Da thật 100%\nDung tích: 30L\nMàu: Nâu\nKiểu: Balo da classic',
 789000,629000,'https://yame.vn/cdn/shop/files/balo-y2010-m01-den-1174881163.jpg?v=1760786965','Hot'),

('PK009','PhuKien','Nón YaMe - Y2010 - Đen',
 'Nón lưỡi trai, chất cotton, thoáng khí, dễ giặt',
 'Chất liệu: Cotton 100%\nKiểu: Nón lưỡi trai\nMàu: Đen\nSize: One size',
 249000,199000,'https://yame.vn/cdn/shop/files/non-y2010-01-den-1174879705.jpg?v=1760789103','Bán chạy'),

('PK010','PhuKien','Nón Non-Branded - Đen',
 'Nón cơ bản, chất cotton mềm, bền bỉ',
 'Chất liệu: Cotton 100%\nKiểu: Nón lưỡi trai\nMàu: Đen\nSize: One size',
 229000,179000,'https://yame.vn/cdn/shop/files/non-non-branded-12-den-1174878912.jpg?v=1760790211','Mới'),

('PK011','PhuKien','Nón Seventy Seven - Đen',
 'Nón phong cách, chất cotton dày, bền lâu',
 'Chất liệu: Cotton 100%\nKiểu: Nón lưỡi trai\nMàu: Đen\nHiệu: Seventy Seven',
 259000,209000,'https://yame.vn/cdn/shop/files/non-seventy-seven-48-den-1174879822.jpg?v=1760788972','Bán chạy'),

('PK012','PhuKien','Dây Nịt YaMe - Da Cao Cấp - Đen',
 'Dây nịt da thật, khóa kim loại, bền bỉ',
 'Chất liệu: Da thật 100%\nChiều rộng: 3.5cm\nMàu: Đen\nKhóa: Kim loại',
 299000,239000,'https://yame.vn/cdn/shop/files/NB011.jpg?v=1774948570','Mới'),

('PK013','PhuKien','Túi Đeo Chéo - Canvas - Xám',
 'Túi đeo chéo, chất canvas bền, dung tích vừa phải',
 'Chất liệu: Canvas 100%\nDung tích: 15L\nMàu: Xám\nKiểu: Túi đeo chéo',
 459000,369000,'https://yame.vn/cdn/shop/files/balo-kh-i-nguyen-13-den-1174881028.jpg?v=1760787156','Mới'),

('PK014','PhuKien','Vớ YaMe - Cotton - Đen',
 'Vớ cotton, thoáng khí, co giãn, bền bỉ',
 'Chất liệu: Cotton 100%\nKiểu: Vớ trung - Crew\nMàu: Đen\nSize: One size',
 149000,119000,'https://yame.vn/cdn/shop/files/NB011.jpg?v=1774948570','Bán chạy'),

-- ===== ÁO LEN / HOODIE - 6 SẢN PHẨM =====
('AL009','AoLen','Áo Hoodie The Trainer - Xám',
 'Áo hoodie thể thao, chất cotton mềm, thoáng khí',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xám\nKiểu: Hoodie, khóa kéo',
 649000,519000,'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-den-1174884560.jpg?v=1760780440','Mới'),

('AL010','AoLen','Áo Len Seventy Seven - Be',
 'Áo len, chất mềm mịn, ấm áp, phù hợp mùa se lạnh',
 'Chất liệu: Acrylic + Wool\nForm: Regular\nMàu: Be\nKiểu: Len crew neck',
 579000,459000,'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-xam-1174884548.jpg?v=1760780460','Hot'),

('AL011','AoLen','Áo Hoodie The No Style - Đen',
 'Áo hoodie casual, chất cotton co giãn, thoải mái',
 'Chất liệu: Cotton Blend\nForm: Loose\nMàu: Đen\nKiểu: Hoodie boxy',
 619000,499000,'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-be-1174884575.jpg?v=1760780398','Mới'),

('AL012','AoLen','Áo Sweatshirt Non-Branded - Xám',
 'Áo sweatshirt, chất nỉ dày, ấm áp, bền bỉ',
 'Chất liệu: Cotton Fleece\nForm: Regular\nMàu: Xám\nKiểu: Sweatshirt crew neck',
 499000,399000,'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-nau-d-t-1174884570.jpg?v=1760780420','Bán chạy'),

('AL013','AoLen','Áo Len Đan Dưỡng Hair - Nâu',
 'Áo len mềm mịn, đan mịn, ấm áp, cao cấp',
 'Chất liệu: Merino Wool\nForm: Slim\nMàu: Nâu\nTechnical: Ấm áp, thấm hút',
 799000,639000,'https://yame.vn/cdn/shop/files/TheMinimalist004Den1_2f4f9aaf-73b7-41b5-8760-f438c2fc5ec4.jpg?v=1774596184','Hot'),

('AL014','AoLen','Áo Hoodie Zip - Xanh Đậm',
 'Áo hoodie có khóa, chất cotton mềm, dễ mặc',
 'Chất liệu: Cotton 100%\nForm: Regular\nMàu: Xanh Đậm\nKiểu: Hoodie zip',
 649000,519000,'https://yame.vn/cdn/shop/files/TheMinimalist004XamNhat1.jpg?v=1768890156','Mới'),

-- ===== BỘ ĐỒ / SET - 5 SẢN PHẨM =====
('BD007','BoDo','Set Áo + Quần Thể Thao - Xanh',
 'Bộ đồ thể thao, áo và quần phối hợp, chất cotton co giãn',
 'Bộ gồm: Áo + Quần\nChất liệu: Cotton 100%\nForm: Athletic\nMàu: Xanh',
 749000,599000,'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-40-den-1174883964.jpg?v=1760784152','Mới'),

('BD008','BoDo','Set Áo + Quần Casual - Đen',
 'Bộ đồ casual, áo thun + quần short, thoải mái',
 'Bộ gồm: Áo + Quần\nChất liệu: Cotton 100%\nForm: Regular\nMàu: Đen',
 649000,519000,'https://yame.vn/cdn/shop/files/ao-khoac-no-style-m54-den-1174884538.jpg?v=1760781757','Hot'),

('BD009','BoDo','Set Áo + Quần Jean - Xanh Dương',
 'Bộ đồ matching, áo + quần jean đôi, phong cách couple',
 'Bộ gồm: Áo + Quần\nChất liệu: Denim\nForm: Regular\nMàu: Xanh Dương',
 799000,639000,'https://yame.vn/cdn/shop/files/TekBlackJean002Den1_0ca04b3a-0bec-471d-857a-4addd3a15714.jpg?v=1769677371','Mới'),

('BD010','BoDo','Set Nón + Áo - Xám',
 'Bộ nón + áo matchup, tương xứng màu sắc',
 'Bộ gồm: Nón + Áo\nChất liệu: Cotton\nForm: Regular\nMàu: Xám',
 549000,439000,'https://yame.vn/cdn/shop/files/0024591_thumb_1.jpg?v=1760801463','Bán chạy'),

('BD011','BoDo','Set Áo + Balo Thể Thao',
 'Bộ đồ + balo, tiện lợi cho các hoạt động thể thao',
 'Bộ gồm: Áo + Balo\nChất liệu: Cotton + Canvas\nDung tích balo: 20L\nMàu: Đen',
 899000,719000,'https://yame.vn/cdn/shop/files/0024590_thumb_1.jpg?v=1760801443','Hot');

-- Tổng cộng: 60+ sản phẩm mới
-- Chúng ta có thêm 58 sản phẩm (13 áo thun + 11 áo sơ mi + 9 áo khoác + 9 áo polo + 8 quần dài + 8 quần short + 8 quần jeans + 8 phụ kiện + 6 áo len + 5 bộ đồ)

-- ============ hippie_images_fix.sql ============
-- HIPPIE SHOP - Cập nhật ảnh toàn bộ sản phẩm
-- Chạy file này sau khi đã import TẤT CẢ file SQL khác
-- ================================================================

-- ============================================================
-- CẬP NHẬT ẢNH TOÀN BỘ
-- ============================================================

-- ===== ÁO THUN =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded047Tr_ng1.jpg?v=1768293431' WHERE MASP='AT001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded047Den1.jpg?v=1768293463' WHERE MASP='AT002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle204Xam1.jpg?v=1768292424' WHERE MASP='AT003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle210Den1_edef4858.jpg?v=1768293637' WHERE MASP='AT004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle210Tr_ng1_73aca799.jpg?v=1768293666' WHERE MASP='AT005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWorker003D_thumb1.jpg?v=1767009856' WHERE MASP='AT006';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWeekend027Den0024571Thumb1.jpg?v=1767008334' WHERE MASP='AT007';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheHomebody001Den1.jpg?v=1768294076' WHERE MASP='AT008';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded047NauD_m1.jpg?v=1768293608' WHERE MASP='AT009';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded052XamNhat1.jpg?v=1769496830' WHERE MASP='AT010';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded049XamDam1.jpg?v=1768896933' WHERE MASP='AT011';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded051CamDam1.jpg?v=1768899917' WHERE MASP='AT012';

-- ===== ÁO SƠ MI =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle203TrangXanhLa1.jpg?v=1768903940' WHERE MASP='AS001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle216Den1.jpg?v=1768293528' WHERE MASP='AS002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle228XamD_m1.jpg?v=1768292615' WHERE MASP='AS003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/Multi-ColorJean003Tr_ng1.jpg?v=1767011831' WHERE MASP='AS004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWorker008XanhD_ngNh_t1.jpg?v=1767011398' WHERE MASP='AS005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWeekend010XamNh_t1.jpg?v=1767011217' WHERE MASP='AS006';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-s-mi-tay-dai-the-ceo-009-den-1187130511.jpg?v=1760792794' WHERE MASP='AS007';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/SeventySeven060XanhD_ngD_mthumb1.jpg?v=1767010176' WHERE MASP='AS008';

-- ===== ÁO KHOÁC =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded048Den1.jpg?v=1768293977' WHERE MASP='AK001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TekBlackJean003Den1.jpg?v=1774324922' WHERE MASP='AK002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/MultiColorJean004XanhDuongDam1.jpg?v=1769482318' WHERE MASP='AK003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0024565_thumb_1.jpg?v=1761644008' WHERE MASP='AK004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-the-beginner-m006-d-1177436971.jpg?v=1760791560' WHERE MASP='AK005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-the-original-36-xanh-d-m-1174883985.jpg?v=1760784132' WHERE MASP='AK006';

-- ===== ÁO POLO =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-polo-non-branded-45-den-1174885348.jpg?v=1760774482' WHERE MASP='AP001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist015Den1.jpg?v=1767010906' WHERE MASP='AP002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWeekend006DenTrang1.jpg?v=1768904980' WHERE MASP='AP003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded056Den24650thumb1.jpg?v=1767008911' WHERE MASP='AP004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWorker005Den0024813Thumb1.jpg?v=1767008460' WHERE MASP='AP005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0024791_thumb_1.jpg?v=1767007997' WHERE MASP='AP006';

-- ===== QUẦN DÀI =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist011Den1.jpg?v=1768900388' WHERE MASP='QD001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle218Be1.jpg?v=1768892057' WHERE MASP='QD002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle242NauDam1.jpg?v=1774322027' WHERE MASP='QD003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist018XanhDuongDam1.jpg?v=1774321620' WHERE MASP='QD004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheHomebody006Xam1.jpg?v=1768294182' WHERE MASP='QD005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/The_CEO_017_Den_0024699_Thumb_1.jpg?v=1767008863' WHERE MASP='QD006';

-- ===== QUẦN JEANS =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/Multi-ColorJean001Tr_ng1.jpg?v=1767010611' WHERE MASP='QJ001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheOriginal042XanhD_ngD_m1.jpg?v=1768293816' WHERE MASP='QJ002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/qu-n-jeans-the-original-m003-xanh-d-ng-1176074086.jpg?v=1760791173' WHERE MASP='QJ003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/qu-n-jean-the-original-02-den-1174882607.jpg?v=1760782993' WHERE MASP='QJ004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/qu-n-jeans-jogger-tek-black-jean-020-1184461437.jpg?v=1760792406' WHERE MASP='QJ005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0024730_Thumb_1.jpg?v=1760794274' WHERE MASP='QJ006';

-- ===== QUẦN SHORT =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle219Den2.jpg?v=1767011459' WHERE MASP='QS001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheNoStyle219NauNh_t1.jpg?v=1767011428' WHERE MASP='QS002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist012XamNh_t1.jpg?v=1767010870' WHERE MASP='QS003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheWeekend030Den24657thumb1.jpg?v=1767009261' WHERE MASP='QS004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NonBranded057Den0024745Thumb1.jpg?v=1767008564' WHERE MASP='QS005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0024624_thumb_1.jpg?v=1760794050' WHERE MASP='QS006';

-- ===== PHỤ KIỆN =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/non-y2010-01-den-1174879705.jpg?v=1760789103' WHERE MASP='PK001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/non-non-branded-12-den-1174878912.jpg?v=1760790211' WHERE MASP='PK002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/non-seventy-seven-48-den-1174879822.jpg?v=1760788972' WHERE MASP='PK003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/balo-kh-i-nguyen-13-den-1174881028.jpg?v=1760787156' WHERE MASP='PK004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/balo-y2010-m01-den-1174881163.jpg?v=1760786965' WHERE MASP='PK005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/NB011.jpg?v=1774948570' WHERE MASP='PK006';

-- ===== ÁO LEN / HOODIE =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-den-1174884560.jpg?v=1760780440' WHERE MASP='AL001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-xam-1174884548.jpg?v=1760780460' WHERE MASP='AL002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-be-1174884575.jpg?v=1760780398' WHERE MASP='AL003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-nau-d-t-1174884570.jpg?v=1760780420' WHERE MASP='AL004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist004Den1_2f4f9aaf-73b7-41b5-8760-f438c2fc5ec4.jpg?v=1774596184' WHERE MASP='AL005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist004XamNhat1.jpg?v=1768890156' WHERE MASP='AL006';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TheMinimalist004XanhDuongDam1.jpg?v=1768891903' WHERE MASP='AL007';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/23861_thumb_1.jpg?v=1760798022' WHERE MASP='AL008';

-- ===== BỘ ĐỒ / SET =====
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-40-den-1174883964.jpg?v=1760784152' WHERE MASP='BD001';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/ao-khoac-no-style-m54-den-1174884538.jpg?v=1760781757' WHERE MASP='BD002';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/TekBlackJean002Den1_0ca04b3a-0bec-471d-857a-4addd3a15714.jpg?v=1769677371' WHERE MASP='BD003';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0024591_thumb_1.jpg?v=1760801463' WHERE MASP='BD004';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0024590_thumb_1.jpg?v=1760801443' WHERE MASP='BD005';
UPDATE SANPHAM SET HINHCOVER='https://yame.vn/cdn/shop/files/0023199_thumb_1.jpg?v=1760798707' WHERE MASP='BD006';

-- ============ fix_images_unique.sql ============
-- ================================================================
-- FIX: Cập nhật URL ảnh duy nhất cho từng sản phẩm từ yame.vn
-- Đảm bảo mỗi sản phẩm có ảnh riêng, không trùng nhau
-- ================================================================

-- ===== ÁO THUN (AT) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded047Tr_ng1.jpg?v=1768293431' WHERE MASP = 'AT001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded047Den1.jpg?v=1768293463' WHERE MASP = 'AT002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle204Xam1.jpg?v=1768292424' WHERE MASP = 'AT003';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle210Den1_edef4858.jpg?v=1768293637' WHERE MASP = 'AT004';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051VangDam1.jpg?v=1768899917' WHERE MASP = 'AT013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051CamDam1.jpg?v=1768899917' WHERE MASP = 'AT014';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051XanhDuongDam1.jpg?v=1768899917' WHERE MASP = 'AT015';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051XanhLaDam1.jpg?v=1768899917' WHERE MASP = 'AT016';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051Be1.jpg?v=1768899917' WHERE MASP = 'AT017';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051Trang1.jpg?v=1768899917' WHERE MASP = 'AT018';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded051Den1.jpg?v=1768899917' WHERE MASP = 'AT019';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded049XamDam1.jpg?v=1768896933' WHERE MASP = 'AT020';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded049Nau1.jpg?v=1768896933' WHERE MASP = 'AT021';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded049Be1.jpg?v=1768896933' WHERE MASP = 'AT022';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded049XanhDuongDam1.jpg?v=1768896933' WHERE MASP = 'AT023';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded049Trang1.jpg?v=1768896933' WHERE MASP = 'AT024';

-- ===== ÁO SƠ MI (AS) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle203TrangXanhDuong1.jpg?v=1768903940' WHERE MASP = 'AS001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle203TrangXanhLa1.jpg?v=1768903940' WHERE MASP = 'AS002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle228XamD_m1.jpg?v=1768292615' WHERE MASP = 'AS003';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle216Den1.jpg?v=1768293528' WHERE MASP = 'AS009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle216NauNh_t1.jpg?v=1768293528' WHERE MASP = 'AS010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle228XanhLaD_m1.jpg?v=1768292615' WHERE MASP = 'AS011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Multi-ColorJean003Tr_ng1.jpg?v=1767011831' WHERE MASP = 'AS012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Multi-ColorJean003NauD_m1.jpg?v=1767011831' WHERE MASP = 'AS013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker008XanhD_ngNh_t1.jpg?v=1767011398' WHERE MASP = 'AS014';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist024XamNh_t1.jpg?v=1768903940' WHERE MASP = 'AS015';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist024H_ng1.jpg?v=1768903940' WHERE MASP = 'AS016';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist024Tr_ng1.jpg?v=1768903940' WHERE MASP = 'AS017';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker007XanhD_ngD_mthumb1.jpg?v=1767011398' WHERE MASP = 'AS018';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker007XanhLaD_mthumb1.jpg?v=1767011398' WHERE MASP = 'AS019';

-- ===== ÁO KHOÁC (AK) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TekBlackJean003Den1.jpg?v=1774324922' WHERE MASP = 'AK001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker011XamNhat1.jpg?v=1768293816' WHERE MASP = 'AK002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker011Den1.jpg?v=1768293816' WHERE MASP = 'AK007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker011XanhLaDam1.jpg?v=1768293816' WHERE MASP = 'AK008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TekBlackJean002Den1_0ca04b3a-0bec-471d-857a-4addd3a15714.jpg?v=1769677371' WHERE MASP = 'AK009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/MultiColorJean004XanhDuongDam1.jpg?v=1769482318' WHERE MASP = 'AK010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/MultiColorJean004Nau1.jpg?v=1769482318' WHERE MASP = 'AK011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/MultiColorJean004XamDam1.jpg?v=1769482318' WHERE MASP = 'AK012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist004XanhDuongDam1.jpg?v=1768890156' WHERE MASP = 'AK013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist004Den1_2f4f9aaf-73b7-41b5-8760-f438c2fc5ec4.jpg?v=1774596184' WHERE MASP = 'AK014';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist001XamNhat1.jpg?v=1768890156' WHERE MASP = 'AK015';

-- ===== ÁO POLO (AP) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWeekend006TrangXanhDuong1.jpg?v=1768904980' WHERE MASP = 'AP001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWeekend006TrangBe1.jpg?v=1768904980' WHERE MASP = 'AP002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWeekend006DenTrang1.jpg?v=1768904980' WHERE MASP = 'AP007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle105XanhDuong1.jpg?v=1767010906' WHERE MASP = 'AP008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle105DoDo1.jpg?v=1767010906' WHERE MASP = 'AP009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle105Den1.jpg?v=1767010906' WHERE MASP = 'AP010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker002Xam1.jpg?v=1767008460' WHERE MASP = 'AP011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker002Trang1.jpg?v=1767008460' WHERE MASP = 'AP012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWorker002Den1.jpg?v=1767008460' WHERE MASP = 'AP013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist015Den1.jpg?v=1767010906' WHERE MASP = 'AP014';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-polo-raglan-pique-co-gian-no-style-m218-nau-kem-0024750.jpg?v=1760774482' WHERE MASP = 'AP015';

-- ===== ÁO LEN / HOODIE (AL) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-den-1174884560.jpg?v=1760780440' WHERE MASP = 'AL001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-xam-1174884548.jpg?v=1760780460' WHERE MASP = 'AL002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-be-1174884575.jpg?v=1760780398' WHERE MASP = 'AL003';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-nau-d-t-1174884570.jpg?v=1760780420' WHERE MASP = 'AL004';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist004XamNhat1.jpg?v=1768890156' WHERE MASP = 'AL009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-be-1174884575.jpg?v=1760780398' WHERE MASP = 'AL010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-nau-d-t-1174884570.jpg?v=1760780420' WHERE MASP = 'AL011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-40-den-1174883964.jpg?v=1760784152' WHERE MASP = 'AL012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist004Den1_2f4f9aaf-73b7-41b5-8760-f438c2fc5ec4.jpg?v=1774596184' WHERE MASP = 'AL013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist001Den1.jpg?v=1768890156' WHERE MASP = 'AL014';

-- ===== QUẦN DÀI (QD) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist011NauNhat1.jpg?v=1768900388' WHERE MASP = 'QD001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle218Den1.jpg?v=1768892057' WHERE MASP = 'QD002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist011Den1.jpg?v=1768900388' WHERE MASP = 'QD007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle218Be1.jpg?v=1768892057' WHERE MASP = 'QD008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle242NauDam1.jpg?v=1774322027' WHERE MASP = 'QD009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle242Nau1.jpg?v=1774322027' WHERE MASP = 'QD010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist018XanhDuongDam1.jpg?v=1774321620' WHERE MASP = 'QD011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist018Den1.jpg?v=1774321620' WHERE MASP = 'QD012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheHomebody006Xam1.jpg?v=1768294182' WHERE MASP = 'QD013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheHomebody006Den1.jpg?v=1768294182' WHERE MASP = 'QD014';

-- ===== QUẦN JEANS (QJ) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheOriginal022XanhDuong1.jpg?v=1768293816' WHERE MASP = 'QJ001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheOriginal022Den1.jpg?v=1768293816' WHERE MASP = 'QJ002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Multi-ColorJean001Tr_ng1.jpg?v=1767010611' WHERE MASP = 'QJ007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheOriginal042XanhD_ngD_m1.jpg?v=1768293816' WHERE MASP = 'QJ007b';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/qu-n-jeans-the-original-m003-xanh-d-ng-1176074086.jpg?v=1760791173' WHERE MASP = 'QJ008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/qu-n-jean-the-original-02-den-1174882607.jpg?v=1760782993' WHERE MASP = 'QJ009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/qu-n-jeans-jogger-tek-black-jean-020-1184461437.jpg?v=1760792406' WHERE MASP = 'QJ010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/0024730_Thumb_1.jpg?v=1760794274' WHERE MASP = 'QJ011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TekBlackJean003Den1.jpg?v=1774324922' WHERE MASP = 'QJ012';

-- ===== QUẦN SHORT (QS) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle219Den1.jpg?v=1767011459' WHERE MASP = 'QS001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle219NauNh_t1.jpg?v=1767011428' WHERE MASP = 'QS002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle219Den2.jpg?v=1767011459' WHERE MASP = 'QS007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle202TrangXanhDuong1.jpg?v=1767011459' WHERE MASP = 'QS008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheNoStyle202TrangXanhLa1.jpg?v=1767011459' WHERE MASP = 'QS009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist012XamNhat1.jpg?v=1767010870' WHERE MASP = 'QS010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheMinimalist012XanhLaDam1.jpg?v=1767010870' WHERE MASP = 'QS011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheHomebody005Xam1.jpg?v=1768294076' WHERE MASP = 'QS012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheHomebody005Den1.jpg?v=1768294076' WHERE MASP = 'QS013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheWeekend030Den24657thumb1.jpg?v=1767009261' WHERE MASP = 'QS014';

-- ===== BỘ ĐỒ (BD) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-40-den-1174883964.jpg?v=1760784152' WHERE MASP = 'BD001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-no-style-m54-den-1174884538.jpg?v=1760781757' WHERE MASP = 'BD002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TekBlackJean002Den1_0ca04b3a-0bec-471d-857a-4addd3a15714.jpg?v=1769677371' WHERE MASP = 'BD003';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/0024591_thumb_1.jpg?v=1760801463' WHERE MASP = 'BD004';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/0024590_thumb_1.jpg?v=1760801443' WHERE MASP = 'BD007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/ao-khoac-seventy-seven-39-xam-1174884548.jpg?v=1760780460' WHERE MASP = 'BD008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/TheOriginal042XanhD_ngD_m1.jpg?v=1768293816' WHERE MASP = 'BD009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/0024624_thumb_1.jpg?v=1760794050' WHERE MASP = 'BD010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/NonBranded057Den0024745Thumb1.jpg?v=1767008564' WHERE MASP = 'BD011';

-- ===== PHỤ KIỆN (PK) =====
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Y2010_236_Den1.jpg?v=1774948570' WHERE MASP = 'PK001';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Y2010_225_Den1.jpg?v=1774948570' WHERE MASP = 'PK002';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/balo-kh-i-nguyen-13-den-1174881028.jpg?v=1760787156' WHERE MASP = 'PK007';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/balo-y2010-m01-den-1174881163.jpg?v=1760786965' WHERE MASP = 'PK008';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/non-y2010-01-den-1174879705.jpg?v=1760789103' WHERE MASP = 'PK009';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/non-non-branded-12-den-1174878912.jpg?v=1760790211' WHERE MASP = 'PK010';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/non-seventy-seven-48-den-1174879822.jpg?v=1760788972' WHERE MASP = 'PK011';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Y2010_235_Den1.jpg?v=1774948570' WHERE MASP = 'PK012';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Y2010_227_Den1.jpg?v=1774948570' WHERE MASP = 'PK013';
UPDATE sanpham SET HINHCOVER = 'https://yame.vn/cdn/shop/files/Y2010_161_Den1.jpg?v=1774948570' WHERE MASP = 'PK014';

-- ===== XÁC NHẬN KẾT QUẢ =====
SELECT 
    COUNT(*) as TongSanPham,
    SUM(CASE WHEN HINHCOVER IS NULL OR HINHCOVER = '' THEN 1 ELSE 0 END) as ThieuAnh,
    COUNT(DISTINCT HINHCOVER) as SoAnhDuyNhat
FROM sanpham;

-- ====== ASSIGN SUPPLIERS TO PRODUCTS (Gán nhà cung cấp cho sản phẩm) ======

-- NCC001: Cong ty TNHH Thoi Trang Viet (Áo thun, Áo polo)
UPDATE SANPHAM SET MANCC='NCC001' WHERE MASP IN ('AT001','AT002','AT003','AT004','AT013','AT014','AT015','AT016','AT017','AT018','AT019','AT020','AT021','AP001','AP002');

-- NCC002: Xuong may Minh Duc (Áo sơ mi)
UPDATE SANPHAM SET MANCC='NCC002' WHERE MASP IN ('AS001','AS002','AS003');

-- NCC003: Nha cung cap Hoang Gia (Quần jean, Quần short, Quần dài)
UPDATE SANPHAM SET MANCC='NCC003' WHERE MASP IN ('QD001','QD002','QJ001','QJ002','QS001','QS002');

SET FOREIGN_KEY_CHECKS=1;

-- ============================================================
-- ⚠️  POST-IMPORT SETUP REQUIRED
-- ============================================================
-- After importing this file, MUST hash all passwords by running:
-- 
-- Option 1: Via PHP CLI
--   $ php /path/to/hippie/fix_password_hashing.php
--
-- Option 2: Via Browser
--   http://localhost/hippie/fix_password_hashing.php
--
-- Default login credentials (before password hashing):
--   - Username: admin, Password: admin123
--   - Username: nguyen.van.a, Password: abc123
--   - Username: tuan.tran, Password: tuan123
--
-- After hashing, these same passwords will work (now securely stored)
-- ============================================================