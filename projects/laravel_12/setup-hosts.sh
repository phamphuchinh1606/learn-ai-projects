#!/bin/bash

# Script để thêm domain vào /etc/hosts

DOMAIN="learn.laravel-12.dev"
IP="127.0.0.1"

# Kiểm tra xem domain đã tồn tại chưa
if grep -q "$DOMAIN" /etc/hosts; then
    echo "✅ Domain $DOMAIN đã tồn tại trong /etc/hosts"
else
    echo "📝 Thêm $DOMAIN vào /etc/hosts..."
    echo "$IP    $DOMAIN" | sudo tee -a /etc/hosts > /dev/null
    echo "✅ Đã thêm $DOMAIN vào /etc/hosts"
fi

echo ""
echo "🌐 Bạn có thể truy cập:"
echo "   - Laravel: http://$DOMAIN"
echo "   - phpMyAdmin: http://localhost:8013"
