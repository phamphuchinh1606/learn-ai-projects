# 🌐 Setup Domain: learn.laravel-12.dev

## Containers đã được đổi tên thành công

✅ Tất cả containers bây giờ có tiền tố `learn-`:
- `learn-nginx`
- `learn-php`
- `learn-mysql`
- `learn-phpmyadmin`

## Cấu hình Hosts File

### Linux / Mac

```bash
# Cách 1: Tự động
./setup-hosts.sh
# (Cần nhập sudo password)

# Cách 2: Thủ công
sudo nano /etc/hosts
# Thêm dòng này:
127.0.0.1    learn.laravel-12.dev
# Lưu: Ctrl+O, Enter, Thoát: Ctrl+X
```

### Windows

```
1. Mở Notepad với quyền Administrator
2. Mở file: C:\Windows\System32\drivers\etc\hosts
3. Thêm dòng:
   127.0.0.1    learn.laravel-12.dev
4. Lưu file
```

## Kiểm tra

```bash
# Ping domain
ping learn.laravel-12.dev

# Test với curl
curl -I http://learn.laravel-12.dev

# Hoặc mở trình duyệt
# http://learn.laravel-12.dev
```

## Truy cập

Sau khi setup hosts file:

- **Laravel App**: http://learn.laravel-12.dev
- **phpMyAdmin**: http://localhost:8013

## Xóa hosts entry (nếu cần)

### Linux/Mac
```bash
sudo sed -i '/learn.laravel-12.dev/d' /etc/hosts
```

### Windows
- Mở file hosts với quyền Administrator
- Xóa dòng chứa `learn.laravel-12.dev`
- Lưu file

## Lưu ý

- Port vẫn là **8012** nhưng bạn không cần chỉ định khi dùng domain
- Nginx sẽ tự động nhận diện domain `learn.laravel-12.dev`
- Nếu không setup hosts, vẫn có thể dùng: http://localhost:8012
