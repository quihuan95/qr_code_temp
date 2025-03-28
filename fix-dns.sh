#!/bin/bash

echo "🚀 Bắt đầu sửa lỗi DNS..."

# Stop systemd-resolved nếu có
echo "🛑 Tắt systemd-resolved nếu đang chạy..."
sudo systemctl stop systemd-resolved
sudo systemctl disable systemd-resolved

# Xoá resolv.conf nếu là symlink
if [ -L /etc/resolv.conf ]; then
    echo "🔗 Xoá symlink /etc/resolv.conf"
    sudo rm -f /etc/resolv.conf
fi

# Ghi DNS mới
echo "📝 Ghi file /etc/resolv.conf với DNS Google & Cloudflare"
echo -e "nameserver 8.8.8.8\nnameserver 1.1.1.1" | sudo tee /etc/resolv.conf

# Khóa file lại để không bị ghi đè
echo "🔒 Khoá /etc/resolv.conf để tránh bị ghi đè"
sudo chattr +i /etc/resolv.conf

# Restart PHP-FPM hoặc Apache
echo "🔁 Khởi động lại PHP và Web Server..."
if pgrep php-fpm >/dev/null; then
    sudo systemctl restart php7.4-fpm || sudo systemctl restart php8.0-fpm || echo "⚠️ PHP-FPM không khởi động được!"
fi

if pgrep apache2 >/dev/null; then
    sudo systemctl restart apache2
fi

echo "✅ Hoàn tất! Vui lòng test lại Pusher."