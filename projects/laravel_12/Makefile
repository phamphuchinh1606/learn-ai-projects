# Makefile for Laravel 12 Docker Project

# Detect docker compose command
DOCKER_COMPOSE := $(shell if command -v docker-compose > /dev/null 2>&1; then echo "docker-compose"; else echo "docker compose"; fi)

# Colors for output
RED := \033[0;31m
GREEN := \033[0;32m
YELLOW := \033[0;33m
NC := \033[0m # No Color

.PHONY: help build up down restart logs ps shell composer artisan npm mysql backup restore clean

# Default target
help: ## Show this help message
	@echo "$(GREEN)Laravel 12 Docker - Available Commands:$(NC)"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "  $(YELLOW)%-15s$(NC) %s\n", $$1, $$2}'

# Docker Commands
build: ## Build all Docker images
	@echo "$(GREEN)Building Docker images...$(NC)"
	$(DOCKER_COMPOSE) build

up: ## Start all containers
	@echo "$(GREEN)Starting containers...$(NC)"
	$(DOCKER_COMPOSE) up -d
	@echo "$(GREEN)Containers started!$(NC)"
	@echo "Laravel App: http://localhost:8012"
	@echo "phpMyAdmin: http://localhost:8013"

down: ## Stop and remove all containers
	@echo "$(YELLOW)Stopping containers...$(NC)"
	$(DOCKER_COMPOSE) down

restart: ## Restart all containers
	@echo "$(YELLOW)Restarting containers...$(NC)"
	$(DOCKER_COMPOSE) restart

logs: ## Show logs from all containers
	$(DOCKER_COMPOSE) logs -f

ps: ## Show running containers
	$(DOCKER_COMPOSE) ps

# Application Commands
install: ## Install Laravel (first time setup)
	@echo "$(GREEN)Installing Laravel dependencies...$(NC)"
	$(DOCKER_COMPOSE) exec php composer install
	@echo "$(GREEN)Copying .env file...$(NC)"
	$(DOCKER_COMPOSE) exec php cp .env.example .env || true
	@echo "$(GREEN)Generating application key...$(NC)"
	$(DOCKER_COMPOSE) exec php php artisan key:generate
	@echo "$(GREEN)Running migrations...$(NC)"
	$(DOCKER_COMPOSE) exec php php artisan migrate
	@echo "$(GREEN)Setup complete!$(NC)"

shell: ## Access PHP container shell
	$(DOCKER_COMPOSE) exec php sh

shell-nginx: ## Access Nginx container shell
	$(DOCKER_COMPOSE) exec nginx sh

shell-mysql: ## Access MySQL container
	$(DOCKER_COMPOSE) exec mysql bash

# Composer Commands
composer: ## Run composer command (use: make composer CMD="install")
	$(DOCKER_COMPOSE) exec php composer $(CMD)

composer-install: ## Install composer dependencies
	$(DOCKER_COMPOSE) exec php composer install

composer-update: ## Update composer dependencies
	$(DOCKER_COMPOSE) exec php composer update

# Artisan Commands
artisan: ## Run artisan command (use: make artisan CMD="migrate")
	$(DOCKER_COMPOSE) exec php php artisan $(CMD)

migrate: ## Run database migrations
	$(DOCKER_COMPOSE) exec php php artisan migrate

migrate-fresh: ## Fresh migration with seeding
	$(DOCKER_COMPOSE) exec php php artisan migrate:fresh --seed

seed: ## Run database seeders
	$(DOCKER_COMPOSE) exec php php artisan db:seed

tinker: ## Open Laravel Tinker
	$(DOCKER_COMPOSE) exec php php artisan tinker

cache-clear: ## Clear all caches
	@echo "$(YELLOW)Clearing caches...$(NC)"
	$(DOCKER_COMPOSE) exec php php artisan cache:clear
	$(DOCKER_COMPOSE) exec php php artisan config:clear
	$(DOCKER_COMPOSE) exec php php artisan route:clear
	$(DOCKER_COMPOSE) exec php php artisan view:clear
	@echo "$(GREEN)Caches cleared!$(NC)"

optimize: ## Optimize Laravel
	$(DOCKER_COMPOSE) exec php php artisan optimize

# NPM Commands
npm: ## Run npm command (use: make npm CMD="install")
	$(DOCKER_COMPOSE) exec php npm $(CMD)

npm-install: ## Install npm dependencies
	$(DOCKER_COMPOSE) exec php npm install

npm-dev: ## Run npm dev
	$(DOCKER_COMPOSE) exec php npm run dev

npm-build: ## Build assets for production
	$(DOCKER_COMPOSE) exec php npm run build

# Database Commands
mysql-cli: ## Access MySQL CLI as root
	$(DOCKER_COMPOSE) exec mysql mysql -u root -proot_password

mysql-cli-user: ## Access MySQL CLI as laravel user
	$(DOCKER_COMPOSE) exec mysql mysql -u laravel_user -plaravel_password laravel12

backup: ## Backup database
	@echo "$(GREEN)Creating database backup...$(NC)"
	$(DOCKER_COMPOSE) exec mysql mysqldump -u root -proot_password laravel12 > backup_$$(date +%Y%m%d_%H%M%S).sql
	@echo "$(GREEN)Backup created!$(NC)"

restore: ## Restore database (use: make restore FILE=backup.sql)
	@echo "$(YELLOW)Restoring database from $(FILE)...$(NC)"
	$(DOCKER_COMPOSE) exec -T mysql mysql -u root -proot_password laravel12 < $(FILE)
	@echo "$(GREEN)Database restored!$(NC)"

# Maintenance Commands
fix-permissions: ## Fix storage and cache permissions
	@echo "$(YELLOW)Fixing permissions...$(NC)"
	$(DOCKER_COMPOSE) exec php chmod -R 775 storage bootstrap/cache
	$(DOCKER_COMPOSE) exec php chown -R www:www storage bootstrap/cache
	@echo "$(GREEN)Permissions fixed!$(NC)"

clean: ## Remove all containers, volumes, and images
	@echo "$(RED)WARNING: This will remove all containers, volumes, and images!$(NC)"
	@read -p "Are you sure? [y/N]: " confirm; \
	if [ "$$confirm" = "y" ] || [ "$$confirm" = "Y" ]; then \
		$(DOCKER_COMPOSE) down -v; \
		docker rmi $$(docker images | grep laravel12 | awk '{print $$3}') 2>/dev/null || true; \
		echo "$(GREEN)Cleanup complete!$(NC)"; \
	else \
		echo "$(YELLOW)Cleanup cancelled.$(NC)"; \
	fi

# Development Commands
dev: up ## Start development (alias for up)

stop: down ## Stop development (alias for down)

fresh: ## Fresh start (rebuild and restart everything)
	@echo "$(GREEN)Fresh start...$(NC)"
	$(DOCKER_COMPOSE) down
	$(DOCKER_COMPOSE) build --no-cache
	$(DOCKER_COMPOSE) up -d
	@echo "$(GREEN)Fresh start complete!$(NC)"

# Laravel specific commands
make-model: ## Create a model (use: make make-model NAME=User)
	$(DOCKER_COMPOSE) exec php php artisan make:model $(NAME) -m

make-controller: ## Create a controller (use: make make-controller NAME=UserController)
	$(DOCKER_COMPOSE) exec php php artisan make:controller $(NAME)

make-migration: ## Create a migration (use: make make-migration NAME=create_users_table)
	$(DOCKER_COMPOSE) exec php php artisan make:migration $(NAME)

make-seeder: ## Create a seeder (use: make make-seeder NAME=UserSeeder)
	$(DOCKER_COMPOSE) exec php php artisan make:seeder $(NAME)

# Testing
test: ## Run tests
	$(DOCKER_COMPOSE) exec php php artisan test

test-coverage: ## Run tests with coverage
	$(DOCKER_COMPOSE) exec php php artisan test --coverage
