# 🎯 QR Generator với Upload Logo

## ✅ Hoàn thành cập nhật

Đã thay đổi thành công từ **dropdown chọn logo** sang **input upload logo từ máy**.

## 🚀 Tính năng mới

### 📤 Upload Logo

- **File input** cho phép upload từ máy tính
- **Validation**: JPG, PNG, GIF, SVG (tối đa 2MB)
- **Preview** logo ngay sau khi upload
- **Progress indicator** khi đang upload
- **Clear button** để xóa logo đã upload

### 🔒 Bảo mật

- Upload vào thư mục `/public/uploads/logos/`
- `.htaccess` prevent execution PHP files
- Validation file type và size
- Unique filename với timestamp

### ⚡ UX Improvements

- **Real-time preview** logo đã chọn
- **Auto QR generation** sau khi upload
- **Error handling** thân thiện
- **Loading states** với animations
- **File info display** (tên file, kích thước)

## 🎮 Cách sử dụng

1. **Truy cập**: `/qr/generator`
2. **Nhập nội dung** QR code
3. **Click "Chọn tệp"** để upload logo từ máy
4. **Tùy chỉnh** kích thước logo (20-200px)
5. **Bật/tắt** nền trắng cho logo
6. **QR code tự động tạo** với logo
7. **Download** QR code có logo

## 🛠️ API Endpoints

### Upload Logo

```
POST /qr/upload-logo
Content-Type: multipart/form-data

Body: FormData with 'logo' file

Response:
{
  "success": true,
  "filename": "logo_1697123456_abc123.png",
  "path": "uploads/logos/logo_1697123456_abc123.png",
  "url": "/uploads/logos/logo_1697123456_abc123.png",
  "size": 150000,
  "type": "image/png"
}
```

### Generate QR với Logo

```
GET /qr/base64?data=...&logoPath=uploads/logos/logo_123.png&logoWidth=80&logoHeight=80&logoPunchout=1

Response:
{
  "image": "data:image/png;base64,iVBORw0KGgoAAAANS..."
}
```

## 📁 File Structure

```
public/
├── uploads/
│   └── logos/
│       ├── .gitignore          # Ignore uploaded files
│       ├── .htaccess          # Security rules
│       └── logo_*.png         # Uploaded logos (ignored by git)
└── ...

application/modules/default/
├── controllers/
│   └── QrController.php       # ✅ Added uploadLogoAction()
└── views/scripts/qr/
    └── generator.phtml        # ✅ Updated to file upload UI
```

## ⚠️ Lưu ý

### 🔒 Security

- **Không execute** PHP files trong upload directory
- **Chỉ cho phép** image files
- **Validate** file type và size server-side
- **Unique filenames** prevent conflicts

### 📏 Recommendations

- **Logo size**: ≤ 30% QR code size
- **File size**: ≤ 2MB
- **Formats**: PNG với transparent background tốt nhất
- **Punchout**: Bật cho logo có màu sáng

### 🐛 Troubleshooting

- **Upload failed**: Check file permissions on `/public/uploads/logos/`
- **Logo not showing**: Verify file was uploaded successfully
- **QR unreadable**: Reduce logo size, increase QR size

## 🎉 Done!

✅ **Thay đổi thành công** từ dropdown sang file upload  
✅ **Upload workflow** hoàn chỉnh với validation  
✅ **Security measures** implemented  
✅ **UX** mượt mà với preview và loading states  
✅ **Error handling** robust

**Ready to use! 🚀**
