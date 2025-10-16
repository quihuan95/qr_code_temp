<?php

/**
 * Tạo các logo demo để test QR Code với logo
 * Chạy file này để tạo các file logo mẫu
 */

// Tạo logo PNG đơn giản
function createDemoLogo($filename, $size, $text, $bgColor = 'blue', $textColor = 'white')
{
    $image = imagecreate($size, $size);

    // Màu nền
    $colors = [
        'blue' => [0, 100, 200],
        'green' => [0, 150, 0],
        'red' => [200, 0, 0],
        'orange' => [255, 140, 0]
    ];

    $textColors = [
        'white' => [255, 255, 255],
        'black' => [0, 0, 0]
    ];

    $bg = imagecolorallocate($image, ...$colors[$bgColor]);
    $textCol = imagecolorallocate($image, ...$textColors[$textColor]);

    // Tạo hình tròn
    imagefilledellipse($image, $size / 2, $size / 2, $size - 10, $size - 10, $bg);

    // Thêm text
    $fontSize = $size > 100 ? 5 : 3;
    $textBox = imagettfbbox($fontSize, 0, __DIR__ . '/arial.ttf', $text);
    $textWidth = $textBox[4] - $textBox[0];
    $textHeight = $textBox[1] - $textBox[7];

    // Fallback nếu không có font
    imagestring($image, $fontSize, ($size - strlen($text) * 10) / 2, ($size - 15) / 2, $text, $textCol);

    // Lưu file
    imagepng($image, $filename);
    imagedestroy($image);

    return $filename;
}

// Tạo các logo demo
echo "🎨 Tạo logo demo...\n";

createDemoLogo(__DIR__ . '/logo.png', 120, 'HBG', 'blue', 'white');
echo "✅ Đã tạo logo.png\n";

createDemoLogo(__DIR__ . '/logo-small.png', 80, 'HB', 'green', 'white');
echo "✅ Đã tạo logo-small.png\n";

createDemoLogo(__DIR__ . '/brand-logo.png', 100, 'BRAND', 'orange', 'white');
echo "✅ Đã tạo brand-logo.png\n";

// Tạo logo SVG
$svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg">
  <circle cx="50" cy="50" r="45" fill="#007cba" stroke="#005288" stroke-width="2"/>
  <text x="50" y="55" font-family="Arial, sans-serif" font-size="16" font-weight="bold" 
        text-anchor="middle" fill="white">HBG</text>
</svg>';

file_put_contents(__DIR__ . '/logo.svg', $svg);
echo "✅ Đã tạo logo.svg\n";

echo "\n🎉 Hoàn thành! Các file logo đã được tạo tại thư mục public/images/\n";
echo "Bạn có thể sử dụng chúng trong QR Code Generator.\n";
