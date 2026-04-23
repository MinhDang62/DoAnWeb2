-- Restore admin users
INSERT INTO NGUOIDUNG (TENDANGNHAP, MATKHAU, QUYENVAITRO, HODEM, TEN, EMAIL, NGAYSINH, DIACHI, SODIENTHOAI, HINHANH, TRANGTHAI) VALUES
('admin', '$2y$10$3gW1xQc4p0sR8cV5xN2e0OxZqzO9mP8qL7rK6jH5iG4dF3eC2bA1', 'Admin', 'Quản Trị', 'Viên', 'admin@hippie.local', '1990-01-01', 'Hà Nội', '0912345678', NULL, 1),
('staff1', '$2y$10$xL5mK9nJ2sH8qR4pO1tU3vW6xY7zC8aB5dE2fG1hI0jK9lM8nO7', 'Staff', 'Nhân Viên', 'Một', 'staff1@hippie.local', '1995-05-15', 'TPHCM', '0987654321', NULL, 1),
('admin2', '$2y$10$4pR2mL7qK9jH8sG1fE0xZ3yC6wV5uT4sR1pQ0nM9lK8jH7iG6fE5', 'Admin', 'Quản Trị', 'Hai', 'admin2@hippie.local', '1992-03-20', 'Đà Nẵng', '0901234567', NULL, 1),
('cust_user1', '$2y$10$5qS3nM8rL0kI9jH2sG1fE4xD7yC6wV5uT4sR1pQ0nM9lK8jH7iG6', 'Customer', 'Khách Hàng', 'Số 1', 'customer1@email.com', '1998-07-10', 'Hải Phòng', '0922233445', NULL, 1);
