<?php

/**
 * Demo QR Code với Logo - Sử dụng Endroid\QrCode
 * 
 * Ví dụ này minh họa cách tạo QR code có chèn logo sử dụng thư viện Endroid\QrCode
 */

require_once 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Encoding\Encoding;

try {
    // Cách 1: Sử dụng Builder Pattern (Khuyến nghị)
    echo "<h2>Cách 1: Sử dụng Builder Pattern</h2>";

    $result = Builder::create()
        ->data('https://hoabinhgroup.vn') // Dữ liệu QR Code
        ->size(300) // Kích thước
        ->margin(10) // Margin
        ->encoding(new Encoding('UTF-8'))
        ->errorCorrectionLevel(new ErrorCorrectionLevelHigh()) // Mức sửa lỗi cao để logo không làm hỏng QR
        ->logoPath('public/images/logo.png') // Đường dẫn logo
        ->logoResizeToWidth(80) // Resize logo về width 80px
        ->logoResizeToHeight(80) // Resize logo về height 80px
        ->logoPunchoutBackground(true) // Tạo nền trắng cho logo (tùy chọn)
        ->build();

    // Lưu file
    file_put_contents('qrcode_with_logo_1.png', $result->getString());
    echo '<p>QR Code đã được tạo với logo: <img src="qrcode_with_logo_1.png" alt="QR with logo" style="border: 1px solid #ccc; margin: 10px;"></p>';

    // Cách 2: Sử dụng class riêng biệt
    echo "<h2>Cách 2: Sử dụng class riêng biệt</h2>";

    $writer = new PngWriter();

    // Tạo QR Code
    $qrCode = \Endroid\QrCode\QrCode::create('https://github.com/hoabinhgroup')
        ->setSize(300)
        ->setMargin(10)
        ->setErrorCorrectionLevel(new ErrorCorrectionLevelHigh());

    // Tạo Logo
    $logo = Logo::create('public/images/logo.png')
        ->setResizeToWidth(60)
        ->setResizeToHeight(60)
        ->setPunchoutBackground(false);

    $result2 = $writer->write($qrCode, $logo);
    file_put_contents('qrcode_with_logo_2.png', $result2->getString());
    echo '<p>QR Code thứ 2 đã được tạo: <img src="qrcode_with_logo_2.png" alt="QR with logo 2" style="border: 1px solid #ccc; margin: 10px;"></p>';

    // Cách 3: Tạo base64 để hiển thị trực tiếp
    echo "<h2>Cách 3: Hiển thị trực tiếp dưới dạng base64</h2>";

    $result3 = Builder::create()
        ->data('Xin chào từ Hoa Bình Group!')
        ->size(250)
        ->margin(10)
        ->logoPath('public/images/logo.png')
        ->logoResizeToWidth(50)
        ->logoResizeToHeight(50)
        ->build();

    $base64 = 'data:image/png;base64,' . base64_encode($result3->getString());
    echo '<p>QR Code base64: <img src="' . $base64 . '" alt="QR base64" style="border: 1px solid #ccc; margin: 10px;"></p>';

    echo "<h2>Lưu ý quan trọng:</h2>";
    echo "<ul>";
    echo "<li><strong>Error Correction Level:</strong> Khi thêm logo, nên sử dụng ErrorCorrectionLevelHigh để đảm bảo QR code vẫn đọc được dù logo che mất một phần dữ liệu.</li>";
    echo "<li><strong>Kích thước logo:</strong> Logo không nên quá lớn (khuyến nghị <= 30% kích thước QR code) để không ảnh hưởng việc quét.</li>";
    echo "<li><strong>Định dạng logo:</strong> Hỗ trợ PNG, JPG, GIF. PNG với nền trong suốt sẽ cho kết quả tốt nhất.</li>";
    echo "<li><strong>Punch-out background:</strong> Tạo nền trắng cho logo, hữu ích với logo có nền trong suốt.</li>";
    echo "</ul>";
} catch (Exception $e) {
    echo "Lỗi: " . $e->getMessage();
    echo "<br>Đảm bảo file logo tồn tại tại đường dẫn 'public/images/logo.png'";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Demo QR Code với Logo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #007cba;
            padding-bottom: 5px;
        }

        .code-example {
            background: #f4f4f4;
            padding: 15px;
            border-left: 4px solid #007cba;
            margin: 10px 0;
            overflow-x: auto;
        }

        ul {
            line-height: 1.6;
        }

        li {
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <h1>🎯 Demo: QR Code với Logo sử dụng Endroid\QrCode</h1>

    <div class="code-example">
        <h3>📋 Tích hợp vào Helper hiện tại:</h3>
        <pre><code>// Sử dụng trong helper Qr.php
$qr = new Zend_Controller_Action_Helper_Qr();
$qr->setData('https://hoabinhgroup.vn')
   ->setSize(300)
   ->setMargin(10)
   ->setLogoPath('public/images/logo.png')
   ->setLogoWidth(80)
   ->setLogoHeight(80)
   ->setLogoPunchoutBackground(true);

// Render QR code với logo
echo $qr->renderViaAjax();</code></pre>
    </div>
</body>

</html>