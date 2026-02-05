# Hướng dẫn Docker Setup cho Laravel 12

## 📋 Tổng quan

Project này sử dụng Docker để chạy Laravel 12 với:
- ✅ **PHP 8.5** (FPM Alpine) với tất cả extensions Laravel cần thiết
- ✅ **MySQL 8.4** (với hỗ trợ tiếng Việt)
- ✅ **Nginx** (latest Alpine)
- ✅ **phpMyAdmin** (để quản lý database)
- ✅ **Redis** extension (sẵn sàng sử dụng)

## 🚀 Bắt đầu nhanh

### 1. Build Docker Images

```bash
docker-compose build
```

### 2. Khởi động tất cả services

```bash
docker-compose up -d
```

### 3. Cài đặt Laravel dependencies

```bash
docker-compose exec php composer install
```

### 4. Copy file .env và generate key

```bash
docker-compose exec php cp .env.example .env
docker-compose exec php php artisan key:generate
```

### 5. Chạy migrations

```bash
docker-compose exec php php artisan migrate
```

### 6. Truy cập ứng dụng

- **Laravel App**: http://localhost:8012
- **phpMyAdmin**: http://localhost:8013

## 📁 Cấu trúc Docker

```
laravel_12/
├── docker/
│   ├── php/
│   │   ├── Dockerfile              # PHP 8.5 với extensions
│   │   └── conf.d/
│   │       └── custom.ini          # PHP configuration
│   ├── nginx/
│   │   ├── Dockerfile              # Nginx Alpine
│   │   └── conf.d/
│   │       └── default.conf        # Nginx config cho Laravel
│   └── mysql/
│       ├── Dockerfile              # MySQL 8.4
│       └── conf.d/
│           └── custom.cnf          # MySQL configuration
└── docker-compose.yml              # Docker services definition
```

## 🔧 Chi tiết Services

### PHP Service
- **Image**: PHP 8.5 FPM Alpine
- **Extensions đã cài**:
  - PDO & PDO MySQL
  - Mbstring, XML, Ctype, JSON
  - BCMath, Tokenizer
  - GD (với FreeType và JPEG)
  - Zip, Intl
  - OPcache (enabled)
  - Redis
  - PCNTL, Exif
- **Composer**: Latest version
- **User**: www (uid: 1000, gid: 1000)

### Nginx Service
- **Image**: Nginx 1.27 Alpine
- **Port**: 8012
- **Document Root**: `/var/www/html/public`
- **Timeout**: 300s

### MySQL Service
- **Image**: MySQL 8.4
- **Port**: 33012 (external), 3306 (internal)
- **Database**: laravel12
- **Charset**: UTF8MB4
- **Timezone**: +07:00 (Vietnam)
- **Volume**: mysql_data (persistent)

### phpMyAdmin Service
- **Image**: phpMyAdmin latest
- **Port**: 8013
- **Auto-login**: No

## 🔐 Database Credentials

### Root User
```
Host: mysql (hoặc localhost:33012 từ host machine)
Username: root
Password: root_password
```

### Laravel User (recommended)
```
Host: mysql
Username: laravel_user
Password: laravel_password
Database: laravel12
```

## 📝 Cấu hình Laravel .env

```env
DB_CONNECTION=mysql
DB_HOST=mysql          # Tên service trong docker-compose
DB_PORT=3306           # Port internal
DB_DATABASE=laravel12
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_password
```

## 🛠️ Các lệnh thường dùng

### Composer Commands
```bash
# Install packages
docker-compose exec php composer install

# Update packages
docker-compose exec php composer update

# Require new package
docker-compose exec php composer require vendor/package

# Dump autoload
docker-compose exec php composer dump-autoload
```

### Artisan Commands
```bash
# Run migrations
docker-compose exec php php artisan migrate

# Fresh migration with seeding
docker-compose exec php php artisan migrate:fresh --seed

# Create model
docker-compose exec php php artisan make:model ModelName -m

# Create controller
docker-compose exec php php artisan make:controller ControllerName

# Create seeder
docker-compose exec php php artisan make:seeder SeederName

# Cache clear
docker-compose exec php php artisan cache:clear
docker-compose exec php php artisan config:clear
docker-compose exec php php artisan route:clear
docker-compose exec php php artisan view:clear

# Optimize
docker-compose exec php php artisan optimize
```

### NPM/Node Commands
```bash
# Cài Node.js vào container (chỉ cần 1 lần)
docker-compose exec php apk add --no-cache nodejs npm

# Install dependencies
docker-compose exec php npm install

# Run dev
docker-compose exec php npm run dev

# Build assets
docker-compose exec php npm run build
```

### Docker Management
```bash
# Start services
docker-compose up -d

# Stop services
docker-compose down

# Restart specific service
docker-compose restart php

# View logs
docker-compose logs -f

# View logs for specific service
docker-compose logs -f nginx

# Rebuild images
docker-compose build --no-cache

# Access container shell
docker-compose exec php sh
docker-compose exec nginx sh
docker-compose exec mysql bash
```

## 🐛 Xử lý lỗi thường gặp

### 1. Permission Denied

```bash
# Fix storage và bootstrap/cache permissions
docker-compose exec php chmod -R 775 storage bootstrap/cache
docker-compose exec php chown -R www:www storage bootstrap/cache
```

### 2. MySQL Connection Refused

Đợi MySQL khởi động xong:
```bash
# Check MySQL status
docker-compose exec mysql mysqladmin -u root -proot_password ping

# View MySQL logs
docker-compose logs mysql
```

### 3. Nginx 502 Bad Gateway

Kiểm tra PHP-FPM đang chạy:
```bash
# Check PHP container
docker-compose ps php

# Restart PHP
docker-compose restart php
```

### 4. Clear All Caches

```bash
docker-compose exec php php artisan optimize:clear
```

### 5. Composer Memory Limit

Nếu composer báo lỗi memory:
```bash
docker-compose exec php php -d memory_limit=-1 /usr/bin/composer install
```

## 📊 Database Management

### Backup Database
```bash
# Export database
docker-compose exec mysql mysqldump -u root -proot_password laravel12 > backup_$(date +%Y%m%d_%H%M%S).sql

# Or specific tables
docker-compose exec mysql mysqldump -u root -proot_password laravel12 users posts > partial_backup.sql
```

### Restore Database
```bash
# Import database
docker-compose exec -T mysql mysql -u root -proot_password laravel12 < backup.sql
```

### Access MySQL CLI
```bash
# As root
docker-compose exec mysql mysql -u root -proot_password

# As laravel user
docker-compose exec mysql mysql -u laravel_user -plaravel_password laravel12
```

## 🔄 Update PHP/MySQL Configuration

### PHP Configuration

Edit `docker/php/conf.d/custom.ini`:
```ini
memory_limit = 512M
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
```

Sau đó restart:
```bash
docker-compose restart php
```

### Nginx Configuration

Edit `docker/nginx/conf.d/default.conf` và restart:
```bash
docker-compose restart nginx
```

### MySQL Configuration

Edit `docker/mysql/conf.d/custom.cnf` và restart:
```bash
docker-compose restart mysql
```

## 🌐 Networks & Volumes

### Networks
- `laravel12_network`: Bridge network kết nối tất cả services

### Volumes
- `mysql_data`: Persistent storage cho MySQL data
- Các thư mục bind mount:
  - `./src` → `/var/www/html` (source code)
  - PHP, Nginx, MySQL configs

## 🔒 Security Notes

### Development Environment (hiện tại)
- ✅ Root password đơn giản cho dễ sử dụng
- ✅ Debug mode enabled
- ✅ All error reporting on
- ✅ Ports exposed cho external access

### Production Environment (cần thay đổi)
- ❌ Đổi tất cả passwords thành strong passwords
- ❌ Disable debug mode (`APP_DEBUG=false`)
- ❌ Turn off PHP error display
- ❌ Setup SSL/TLS cho Nginx
- ❌ Restrict MySQL port (không expose ra ngoài)
- ❌ Use environment-specific .env files
- ❌ Enable opcache và optimize autoload
- ❌ Setup proper logging và monitoring

## 📚 Tài liệu tham khảo

- [Laravel Documentation](https://laravel.com/docs)
- [Docker Documentation](https://docs.docker.com/)
- [PHP Official Images](https://hub.docker.com/_/php)
- [MySQL Official Images](https://hub.docker.com/_/mysql)
- [Nginx Official Images](https://hub.docker.com/_/nginx)

## 💡 Tips & Tricks

### Auto-restart containers
Thêm `restart: unless-stopped` vào mỗi service trong docker-compose.yml

### View real-time logs
```bash
docker-compose logs -f --tail=100
```

### Access specific container
```bash
docker-compose exec php sh
```

### Check container resource usage
```bash
docker stats
```

### Clean up unused Docker resources
```bash
# Remove stopped containers
docker-compose down

# Remove unused images
docker image prune -a

# Remove unused volumes
docker volume prune
```

## ❓ Troubleshooting

### Container không start
```bash
# Check logs
docker-compose logs [service_name]

# Check if ports are already in use
netstat -tuln | grep -E '8012|8013|33012'
```

### Cannot connect to MySQL from host
Sử dụng port 33012 thay vì 3306:
```bash
mysql -h 127.0.0.1 -P 33012 -u root -proot_password
```

### Volume permission issues
```bash
# Check current user ID
id -u

# Update Dockerfile nếu cần match với host user ID
```
