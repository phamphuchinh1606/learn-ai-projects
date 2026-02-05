# Laravel 12 với Docker

## Stack
- PHP 8.5 FPM Alpine
- MySQL 8.4
- Nginx 1.27 Alpine
- phpMyAdmin

## Yêu cầu
- Docker và Docker Compose

## Cài đặt & Chạy

### 1. Setup hosts file
```bash
# Tự động (Linux/Mac)
./setup-hosts.sh

# Hoặc thủ công: Thêm vào /etc/hosts
sudo nano /etc/hosts
# Thêm dòng: 127.0.0.1    learn.laravel-12.dev
```

### 2. Build và Start containers
```bash
docker compose build
docker compose up -d
```

### 3. Cài đặt dependencies
```bash
docker compose exec php composer install
```

### 4. Setup Laravel
```bash
# Copy .env
docker compose exec php cp .env.example .env

# Generate key
docker compose exec php php artisan key:generate

# Run migrations
docker compose exec php php artisan migrate

# Fix permissions
docker compose exec php chmod -R 775 storage bootstrap/cache
docker compose exec php chown -R www:www storage bootstrap/cache
```

## Truy cập

- **Laravel App**: http://learn.laravel-12.dev
- **phpMyAdmin**: http://localhost:8013

## Database Credentials

```env
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel12
DB_USERNAME=laravel_user
DB_PASSWORD=laravel_password
```

**phpMyAdmin Login**:
- Username: `root`
- Password: `root_password`

## Các lệnh thường dùng

### Docker
```bash
# Start
docker compose up -d

# Stop
docker compose down

# Restart
docker compose restart

# Logs
docker compose logs -f

# Status
docker compose ps
```

### Laravel Artisan
```bash
docker compose exec php php artisan migrate
docker compose exec php php artisan make:model ModelName
docker compose exec php php artisan make:controller ControllerName
docker compose exec php php artisan cache:clear
docker compose exec php php artisan config:clear
```

### Composer
```bash
docker compose exec php composer install
docker compose exec php composer require package/name
docker compose exec php composer update
```

### Access Container
```bash
# PHP container
docker compose exec php sh

# MySQL CLI
docker compose exec mysql mysql -u laravel_user -plaravel_password laravel12
```

## Makefile Commands (Optional)

```bash
make help           # Xem tất cả commands
make up             # Start containers
make down           # Stop containers
make shell          # Access PHP shell
make migrate        # Run migrations
make cache-clear    # Clear all caches
make mysql-cli      # MySQL CLI
```

## NPM (Optional)

```bash
# Install Node.js trong container
docker compose exec php apk add --no-cache nodejs npm

# Install packages
docker compose exec php npm install

# Dev
docker compose exec php npm run dev

# Build
docker compose exec php npm run build
```

## Database Backup/Restore

```bash
# Backup
docker compose exec mysql mysqldump -u root -proot_password laravel12 > backup.sql

# Restore
docker compose exec -T mysql mysql -u root -proot_password laravel12 < backup.sql
```

## Troubleshooting

### Permission issues
```bash
docker compose exec php chmod -R 775 storage bootstrap/cache
docker compose exec php chown -R www:www storage bootstrap/cache
```

### Clear all caches
```bash
docker compose exec php php artisan optimize:clear
```

### Fresh start
```bash
docker compose down -v
docker compose build --no-cache
docker compose up -d
```

## Ports

| Service | Port |
|---------|------|
| Nginx (HTTP) | 8012 |
| MySQL | 33012 |
| phpMyAdmin | 8013 |
