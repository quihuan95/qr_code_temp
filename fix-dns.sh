#!/bin/bash

echo "🚀 Bắt đầu sửa lỗi DNS..."

# 🛑 Tắt systemd-resolved nếu đang chạy
echo "🛑 Tắt systemd-resolved nếu đang chạy..."
sudo systemctl stop systemd-resolved
sudo systemctl disable systemd-resolved

# 🔗 Xóa symlink nếu /etc/resolv.conf là symbolic link
if [ -L /etc/resolv.conf ]; then
    echo "🔗 Xoá symlink /etc/resolv.conf"
    sudo rm -f /etc/resolv.conf
fi

# 📝 Ghi lại DNS chuẩn
echo "📝 Ghi file /etc/resolv.conf với DNS Google & Cloudflare"
echo -e "nameserver 8.8.8.8\nnameserver 1.1.1.1" | sudo tee /etc/resolv.conf

# 🔒 Khóa file lại để tránh bị ghi đè
echo "🔒 Khoá /etc/resolv.conf để tránh bị ghi đè"
sudo chattr +i /etc/resolv.conf

# 🔁 Restart Apache
echo "🔁 Restart Apache để PHP nhận DNS mới"
sudo systemctl restart apache2

echo "✅ Hoàn tất! Vui lòng test lại Pusher hoặc mở dns-test.php để xác minh."
