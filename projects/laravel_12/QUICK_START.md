# ✅ Laravel 12 Docker Project - Setup Hoàn Tất!

## 📦 Tổng quan
Project Laravel 12 đã được setup thành công với Docker, sử dụng:
- ✅ **PHP 8.5-FPM-Alpine** với tất cả extensions Laravel cần thiết
- ✅ **MySQL 8.4** với hỗ trợ UTF8MB4 và timezone Việt Nam  
- ✅ **Nginx 1.27-Alpine**
- ✅ **phpMyAdmin** để quản lý database dễ dàng
- ✅ **Redis extension** đã được cài đặt sẵn

## 🚀 Containers đang chạy

| Service | Container Name | Port | Status |
|---------|---------------|------|--------|
| Nginx | laravel12_nginx | http://localhost:8012 | ✅ Running |
| PHP-FPM | laravel12_php | 9000 (internal) | ✅ Running |
| MySQL | laravel12_mysql | 33012 (external), 3306 (internal) | ✅ Running |
| phpMyAdmin | laravel12_phpmyadmin | http://localhost:8013 | ✅ Running |

## 🔗 Truy cập

### Laravel Application
```
http://localhost:8012
```

### phpMyAdmin
```
http://localhost:8013
Username: root
Password: root_password
```

### MySQL từ host machine
```bash
mysql -h 127.0.0.1 -P 33012 -u root -proot_password
# hoặc
mysql -h 127.0.0.1 -P 33012 -u laravel_user -plaravel_password laravel12
```

## 📂 Cấu trúc Project

```
laravel_12/
├── app/                        # Laravel application files
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── docker/                     # Docker configuration
│   ├── php/
│   │   ├── Dockerfile         # PHP 8.5 with extensions
│   │   └── conf.d/
│   │       └── custom.ini     # PHP settings
│   ├── nginx/
│   │   ├── Dockerfile
│   │   └── conf.d/
│   │       └── default.conf   # Nginx Laravel config
│   └── mysql/
│       ├── Dockerfile
│       └── conf.d/
│           └── custom.cnf     # MySQL settings
├── docker-compose.yml          # Services definition
├── .env                        # Laravel environment (đã config MySQL)
├── Makefile                    # Helper commands
├── dc.sh                       # Docker compose wrapper
├── README.md                   # Laravel default README
└── DOCKER_SETUP.md            # Hướng dẫn Docker chi tiết
```

## 🛠️ Các lệnh nhanh (sử dụng Makefile)

### Quản lý Docker
```bash
make help           # Xem tất cả commands
make up             # Start containers
make down           # Stop containers
make restart        # Restart containers
make logs           # View logs
make ps             # Show containers status
```

### Laravel Commands
```bash
make shell          # Access PHP container
make composer CMD="install"         # Run composer
make artisan CMD="migrate"          # Run artisan
make migrate        # Run migrations
make migrate-fresh  # Fresh migrations with seed
make cache-clear    # Clear all caches
make optimize       # Optimize Laravel
```

### Database
```bash
make mysql-cli      # MySQL CLI as root
make backup         # Backup database
make restore FILE=backup.sql  # Restore database
```

### Nếu không dùng Make
```bash
docker compose up -d                          # Start
docker compose down                           # Stop
docker compose exec php composer install     # Composer
docker compose exec php php artisan migrate  # Artisan
```

## 🔐 Database Credentials

### Root User (Full access)
```
Host: mysql (trong Docker) hoặc 127.0.0.1:33012 (từ host)
Username: root
Password: root_password
```

### Laravel User (Recommended cho Laravel)
```
Host: mysql
Username: laravel_user
Password: laravel_password
Database: laravel12
```

## ⚙️ Cấu hình hiện tại

### PHP Extensions đã cài
- ✅ PDO & PDO MySQL
- ✅ Mbstring, XML, Ctype, JSON
- ✅ BCMath, Tokenizer
- ✅ GD (với FreeType và JPEG)
- ✅ Zip, Intl
- ✅ OPcache (configured)
- ✅ Redis
- ✅ PCNTL, Exif

### MySQL
- Character set: UTF8MB4
- Collation: utf8mb4_unicode_ci
- Timezone: +07:00 (Vietnam)
- InnoDB buffer pool: 256MB
- Max connections: 200

### PHP
- Memory limit: 512M
- Upload max filesize: 50M
- Max execution time: 300s
- OPcache: Enabled
- Timezone: Asia/Ho_Chi_Minh

## 📝 Bước tiếp theo

### 1. Cài đặt Laravel dependencies (nếu chưa)
```bash
docker compose exec php composer install
```

### 2. Set permissions
```bash
docker compose exec php chmod -R 775 storage bootstrap/cache
docker compose exec php chown -R www:www storage bootstrap/cache
```

### 3. Generate application key (nếu chưa có)
```bash
docker compose exec php php artisan key:generate
```

### 4. Run migrations
```bash
docker compose exec php php artisan migrate
```

### 5. (Optional) Install npm packages
```bash
# Cài Node.js vào container
docker compose exec php apk add --no-cache nodejs npm

# Install dependencies
docker compose exec php npm install

# Run dev
docker compose exec php npm run dev
```

## 🎯 Testing

Mở trình duyệt và truy cập:
- **http://localhost:8012** - Bạn sẽ thấy Laravel welcome page
- **http://localhost:8013** - phpMyAdmin interface

## 🔧 Troubleshooting

### Permission issues
```bash
make fix-permissions
# hoặc
docker compose exec php chmod -R 775 storage bootstrap/cache
docker compose exec php chown -R www:www storage bootstrap/cache
```

### MySQL connection issues
```bash
# Kiểm tra MySQL đang chạy
docker compose ps mysql

# Xem MySQL logs
docker compose logs mysql
```

### Restart all services
```bash
make restart
# hoặc
docker compose restart
```

### Fresh start
```bash
make fresh
# hoặc
docker compose down && docker compose up -d --build
```

## 📚 Tài liệu

- [DOCKER_SETUP.md](./DOCKER_SETUP.md) - Hướng dẫn Docker chi tiết
- [Makefile](./Makefile) - Xem tất cả commands có sẵn
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)

## 🎉 Hoàn thành!

Project của bạn đã sẵn sàng để phát triển! Tất cả services đang chạy và Laravel đã được cấu hình đúng với MySQL.

Happy coding! 🚀
