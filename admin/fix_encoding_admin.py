#!/usr/bin/env python3
# -*- coding: utf-8 -*-

import os
import glob

# Dictionary of replacements
fixes = {
    'Quáº£n lÃ½': 'Quản lý',
    'Danh sÃ¡ch': 'Danh sách',
    'ThÃªm': 'Thêm',
    'TÃ¬m': 'Tìm',
    'TÃªn': 'Tên',
    'Danh má»¥c': 'Danh mục',
    'GiÃ¡': 'Giá',
    'Sáº£n pháº©m': 'Sản phẩm',
    'Sáº¯p': 'Sắp',
    'Háº¿t': 'Hết',
    'hÃ ng': 'hàng',
    'Thao tÃ¡c': 'Thao tác',
    'Sá»­a': 'Sửa',
    'XÃ³a': 'Xóa',
    'Cáº­p nháº­t': 'Cập nhật',
    'Táº¡o': 'Tạo',
    'Chæ°Æ¡ng': 'Chương',
    'TrÃ¬nh': 'trình',
    'Khuyáº¿n mÃ£i': 'Khuyến mãi',
    'Nhân viên': 'Nhân viên',
    'ThÃ nh cÃ´ng': 'Thành công',
    'Pháº§n trÄƒm': 'Phần trăm',
    'Kho hÃ ng': 'Kho hàng',
    'Cáº£nh báº¡o': 'Cảnh báo',
    'hoÃ n láº¡i': 'hoàn lại',
    'tá»"n kho': 'tồn kho',
    'Phiáº¿u nháº­p': 'Phiếu nhập',
    'NgÃ y': 'Ngày',
    'Tiá»•ng': 'Tổng',
    'Chi tiáº¿t': 'Chi tiết',
    'MÃ u': 'Màu',
    'Ã­t nháº¥t': 'ít nhất',
    'Chæ°a': 'Chưa',
    'cÃ³': 'có',
    'nÃ o': 'nào',
    'sáº½': 'sẽ',
    'Tiáº¿p tá»¥c': 'Tiếp tục',
    'ghi chÃº': 'ghi chú',
    'tuá»³y': 'tùy',
    'chá»n': 'chọn',
    'NhÃ  cung cáº¥p': 'Nhà cung cấp',
    'Äang': 'Đang',
    'Vui lÃ²ng': 'Vui lòng',
    'cháº»n': 'chọn',
    'â‰¤': '≤', 
    'â„«': '₫',
}

folder = r'c:\xampp\htdocs\Hippie\admin'
admin_files = glob.glob(os.path.join(folder, '*.php'))

for filepath in admin_files:
    with open(filepath, 'rb') as f:
        content_bytes = f.read()
    
    try:
        content = content_bytes.decode('utf-8')
    except:
        content = content_bytes.decode('latin-1')
    
    # Apply all replacements
    for old, new in fixes.items():
        content = content.replace(old, new)
    
    # Write back
    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(content)
    
    print(f"Fixed: {os.path.basename(filepath)}")

print("All admin files fixed!")
