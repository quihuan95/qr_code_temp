# 🎯 QR Code với Logo - Endroid\QrCode

## 📋 Tổng quan

Dự án này đã được nâng cấp để hỗ trợ **chèn logo vào QR Code** sử dụng thư viện **Endroid\QrCode**.

✅ **Câu trả lời:** Có, thư viện Endroid\QrCode **hoàn toàn hỗ trợ** chèn logo vào QR code!

## 🚀 Tính năng mới

### ✨ Các tính năng được thêm vào Helper `Qr.php`:

- 🖼️ **Chèn logo** vào giữa QR code
- 📏 **Tùy chỉnh kích thước logo** (width, height)
- 🎨 **Punchout Background** - tạo nền trắng cho logo
- 🔧 **Tích hợp hoàn chỉnh** với helper hiện tại

### 🎯 Các method mới trong Helper:

```php
// Thiết lập logo
setLogoPath($logoPath)           // Đường dẫn file logo
setLogoWidth($width)             // Chiều rộng logo (px)
setLogoHeight($height)           // Chiều cao logo (px)
setLogoPunchoutBackground($bool) // Tạo nền trắng cho logo
```

## 📖 Cách sử dụng

### 🔸 1. Sử dụng cơ bản trong Controller

```php
<?php
// Trong controller
public function logoQrAction()
{
    $this->_helper->viewRenderer->setNoRender(true);
    $this->_helper->layout->disableLayout();

    $qr = $this->_helper->Qr();
    $qr->setData('https://hoabinhgroup.vn')
       ->setSize(300)
       ->setMargin(10)
       ->setLogoPath('public/images/logo.png')  // 🎯 Đặt logo
       ->setLogoWidth(80)                       // 📏 Kích thước
       ->setLogoHeight(80)
       ->setLogoPunchoutBackground(true)        // 🎨 Nền trắng
       ->generateQrCodeUrl('https://hoabinhgroup.vn');
}
```

### 🔸 2. Tạo Base64 để hiển thị trong HTML

```php
<?php
$qr = $this->_helper->Qr();
$qr->setData('https://hoabinhgroup.vn')
   ->setSize(250)
   ->setLogoPath('public/images/logo.png')
   ->setLogoWidth(60)
   ->setLogoHeight(60);

$base64 = $qr->getBase64QrCode('https://hoabinhgroup.vn');
echo '<img src="' . $base64 . '" alt="QR with Logo" />';
```

### 🔸 3. Tạo qua AJAX JSON

```php
<?php
public function ajaxQrAction()
{
    $this->_helper->viewRenderer->setNoRender(true);
    $this->_helper->layout->disableLayout();

    $data = $this->_request->getParam('data');

    $qr = $this->_helper->Qr();
    $qr->setData($data)
       ->setLogoPath('public/images/logo.png')
       ->setLogoWidth(50)
       ->setLogoHeight(50);

    $qr->renderJson(); // Trả về JSON với base64
}
```

## 🎮 Demo & Test

### 🔧 Các file demo đã tạo:

1. **`qr_logo_example.php`** - Demo standalone
2. **`QrlogoController.php`** - Controller với nhiều action demo
3. **`qrlogo/index.phtml`** - View template tương tác

### 🌐 Truy cập demo:

```
http://your-domain/default/qrlogo/          # Trang demo đầy đủ
http://your-domain/default/qrlogo/basic     # QR cơ bản
http://your-domain/default/qrlogo/with-logo # QR có logo
http://your-domain/default/qrlogo/ajax      # API AJAX
```

## ⚙️ Các tham số Logo

| Tham số                  | Mô tả                | Giá trị mặc định | Ghi chú                   |
| ------------------------ | -------------------- | ---------------- | ------------------------- |
| `logoPath`               | Đường dẫn file logo  | `null`           | PNG, JPG, GIF             |
| `logoWidth`              | Chiều rộng logo (px) | `null`           | Khuyến nghị ≤ 30% QR size |
| `logoHeight`             | Chiều cao logo (px)  | `null`           | Tự động nếu chỉ set width |
| `logoPunchoutBackground` | Tạo nền trắng        | `false`          | Hữu ích với logo sáng màu |

## 🎨 Ví dụ sử dụng Builder Pattern

```php
<?php
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;

$result = Builder::create()
    ->data('https://hoabinhgroup.vn')
    ->size(300)
    ->margin(10)
    ->errorCorrectionLevel(new ErrorCorrectionLevelHigh()) // 🔥 Quan trọng với logo
    ->logoPath('public/images/logo.png')
    ->logoResizeToWidth(80)
    ->logoResizeToHeight(80)
    ->logoPunchoutBackground(true)
    ->build();

file_put_contents('qr-with-logo.png', $result->getString());
```

## ⚠️ Lưu ý quan trọng

### 🔥 Error Correction Level

- **Bắt buộc** sử dụng `ErrorCorrectionLevelHigh` khi có logo
- Logo che mất một phần dữ liệu, mức sửa lỗi cao đảm bảo QR vẫn đọc được

### 📏 Kích thước Logo

- Logo **không nên quá lớn** (≤ 30% kích thước QR)
- Kích thước khuyến nghị: 60-100px cho QR 300px

### 🖼️ Định dạng Logo

- **PNG với nền trong suốt**: Kết quả đẹp nhất
- **JPG**: Hoạt động tốt nhưng có nền trắng
- **GIF**: Hỗ trợ nhưng chất lượng thấp hơn

### 🎨 Punchout Background

- `true`: Tạo nền trắng tròn cho logo
- `false`: Logo được đặt trực tiếp lên QR
- Khuyến nghị `true` cho logo có màu sáng

## 🛠️ Troubleshooting

### ❌ Logo không hiển thị

```php
// Kiểm tra đường dẫn file
$logoPath = APPLICATION_PATH . '/../public/images/logo.png';
if (!file_exists($logoPath)) {
    throw new Exception('Logo file not found: ' . $logoPath);
}
```

### ❌ QR code không quét được

```php
// Sử dụng Error Correction Level cao
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
$qrCode->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());
```

### ❌ Logo quá mờ

```php
// Tăng kích thước QR code, giảm logo
$qr->setSize(400)        // QR lớn hơn
   ->setLogoWidth(60)    // Logo nhỏ hơn
   ->setLogoHeight(60);
```

## 📁 Cấu trúc file

```
application/
├── helpers/
│   └── Qr.php                          # ✅ Helper đã nâng cấp
├── modules/default/
│   ├── controllers/
│   │   └── QrlogoController.php        # 🆕 Controller demo
│   └── views/scripts/qrlogo/
│       └── index.phtml                 # 🆕 View demo
└── ...

public/
├── images/
│   └── logo.png                        # 📁 Thư mục logo
└── ...

qr_logo_example.php                     # 🆕 File demo standalone
```

## 🎉 Kết luận

**Endroid\QrCode hoàn toàn hỗ trợ chèn logo vào QR code** với các tính năng:

✅ Chèn logo ở giữa QR code  
✅ Tùy chỉnh kích thước logo  
✅ Punchout background  
✅ Hỗ trợ nhiều định dạng ảnh  
✅ Error correction level cao  
✅ Tích hợp dễ dàng với helper hiện tại

Bây giờ bạn có thể tạo QR code đẹp mắt với logo thương hiệu một cách dễ dàng! 🚀
