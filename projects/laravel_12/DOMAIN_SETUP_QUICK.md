# ✅ Cấu hình hoàn tất

## Containers (Tiền tố: learn-)

```
learn-nginx        - Nginx web server
learn-php          - PHP 8.5 FPM
learn-mysql        - MySQL 8.4
learn-phpmyadmin   - phpMyAdmin
```

## Domain: learn.laravel-12.dev

### Setup nhanh (Linux/Mac)

```bash
# Thêm vào /etc/hosts
echo "127.0.0.1    learn.laravel-12.dev" | sudo tee -a /etc/hosts

# Chạy script tự động
./setup-hosts.sh
```

### Verify

```bash
ping learn.laravel-12.dev
curl -I http://learn.laravel-12.dev
```

### Access

- http://learn.laravel-12.dev
- http://localhost:8013 (phpMyAdmin)

Xem chi tiết: [SETUP_DOMAIN.md](./SETUP_DOMAIN.md)
