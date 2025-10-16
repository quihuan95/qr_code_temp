# 🎯 QR Generator với Logo - Hướng dẫn sử dụng

## 📋 Tổng quan tính năng mới

QR Generator đã được nâng cấp để **hỗ trợ chèn logo vào QR Code** với giao diện thân thiện và tính năng tự động cập nhật.

## 🚀 Tính năng đã thêm

### ✨ Frontend (generator.phtml)

- 🖼️ **Dropdown chọn logo** từ các logo có sẵn
- 📏 **Tùy chỉnh kích thước logo** (width, height)
- 🎨 **Punchout Background** - nền trắng cho logo
- 👀 **Preview logo** được chọn
- 🔄 **Tự động tạo lại** QR code khi thay đổi logo
- ⏳ **Loading state** với animation
- ❌ **Error handling** thân thiện
- 📱 **Responsive design** đẹp mắt

### ⚙️ Backend (QrController)

- 📡 **API hỗ trợ logo parameters**:
  - `logoPath` - Đường dẫn logo
  - `logoWidth` - Chiều rộng logo
  - `logoHeight` - Chiều cao logo
  - `logoPunchout` - Bật/tắt nền trắng

## 🎮 Cách sử dụng

### 🌐 Truy cập Generator

```
http://your-domain/qr/generator
```

### 🖼️ Chọn Logo

1. **Nhập nội dung QR**: URL, text, hoặc dữ liệu bất kỳ
2. **Chọn logo từ dropdown**:
   - 🔵 Logo HBG (Chính) - 120px, màu xanh
   - 🟢 Logo HB (Nhỏ) - 80px, màu xanh lá
   - 🟠 Logo Brand (Vuông) - 100px, màu cam
3. **Tùy chỉnh kích thước logo** (20-200px)
4. **Bật Punchout Background** nếu muốn nền trắng
5. **QR Code tự động cập nhật** khi thay đổi

### 📱 Tính năng UX

- ✅ **Preview logo** ngay khi chọn
- 🔄 **Auto-refresh** QR code khi thay đổi logo/size
- ⏳ **Loading animation** khi tạo QR
- ❌ **Error messages** rõ ràng
- 📥 **Download** với tên file mô tả logo
- 📊 **Thông tin QR** (size, logo dimensions)

## 🛠️ API Usage

### 📡 Endpoint với Logo

```javascript
// URL format
/qr/base64?data=${encodeURIComponent(data)}
          &size=${size}
          &margin=${margin}
          &logoPath=${encodeURIComponent(logoPath)}
          &logoWidth=${logoWidth}
          &logoHeight=${logoHeight}
          &logoPunchout=${logoPunchout ? '1' : '0'}

// Example
fetch('/qr/base64?data=https://hoabinhgroup.vn&size=300&logoPath=images/logo.svg&logoWidth=80&logoHeight=80&logoPunchout=1')
  .then(res => res.json())
  .then(result => {
    if (result.image) {
      document.getElementById('qr').src = result.image;
    }
  });
```

### 📊 Response Format

```json
{
  "image": "data:image/png;base64,iVBORw0KGgoAAAANS...",
  "error": null
}
```

## 🎨 Logo Assets

### 📁 Thư mục: `/public/images/`

- `logo.svg` - Logo chính HBG (120px, xanh)
- `logo-small.svg` - Logo nhỏ HB (80px, xanh lá)
- `brand-logo.svg` - Logo thương hiệu (100px, cam)

### 🔧 Thêm logo mới

1. **Upload file** vào `/public/images/`
2. **Cập nhật dropdown** trong `generator.phtml`:

```html
<option value="images/my-logo.svg">🆕 Logo mới</option>
```

## ⚠️ Lưu ý kỹ thuật

### 🔥 Error Correction Level

- **Tự động sử dụng ErrorCorrectionLevelHigh** khi có logo
- Đảm bảo QR code vẫn đọc được khi logo che phần dữ liệu

### 📏 Khuyến nghị kích thước

- **Logo ≤ 30%** kích thước QR code
- **QR 300px** → Logo tối đa 90px
- **QR 200px** → Logo tối đa 60px

### 🖼️ Định dạng logo hỗ trợ

- ✅ **SVG** (Khuyến nghị - vector, nhỏ gọn)
- ✅ **PNG** (Với nền trong suốt)
- ✅ **JPG** (Có nền trắng)

### 🎨 Punchout Background

- `true`: Tạo nền tròn trắng cho logo
- `false`: Logo đặt trực tiếp lên QR
- **Khuyến nghị `true`** cho logo có màu sáng

## 🐛 Troubleshooting

### ❌ Logo không hiển thị

```php
// Check file path trong controller
$logoPath = APPLICATION_PATH . '/../public/' . $_GET['logoPath'];
if (!file_exists($logoPath)) {
    // Logo file không tồn tại
}
```

### ❌ QR code quá lâu load

- Giảm kích thước QR (`size`)
- Giảm kích thước logo
- Kiểm tra file logo có quá lớn không

### ❌ Logo bị vỡ/mờ

- Dùng SVG thay vì PNG/JPG
- Tăng kích thước QR, giữ nguyên logo size
- Sử dụng Punchout Background

## 📊 Performance

### ⚡ Optimization

- **SVG logos** nhỏ gọn hơn PNG
- **Auto-refresh** có debounce ngầm
- **Caching** QR result trong session
- **Lazy loading** logo preview

### 📈 Monitoring

- Check error logs cho QR generation
- Monitor API response time
- Track logo file sizes

## 🎉 Tính năng nâng cao

### 🔮 Có thể mở rộng

- **Upload logo** từ user
- **Logo library** với nhiều options
- **QR batch generation** với logo
- **Logo positioning** (không chỉ giữa)
- **Logo effects** (drop shadow, border)

### 🎯 Integration

Tích hợp với:

- **QrlogoController** cho advanced features
- **Batch generation** cho nhiều QR cùng lúc
- **Admin panel** để quản lý logos
- **API endpoints** cho mobile apps

---

## 🏁 Kết luận

✅ **QR Generator** hiện đã hỗ trợ đầy đủ logo với UI/UX tốt  
✅ **Auto-refresh** giúp UX mượt mà  
✅ **Error handling** và validation hoàn chỉnh  
✅ **API flexible** cho integration  
✅ **Performance optimized** với SVG logos

🚀 **Ready for production!**
