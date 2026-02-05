---
name: laravel-dev
description: Expert Laravel 12 development skill containing best practices, patterns, and workflows for building modern PHP applications.
---

# Laravel Development Skill

This skill provides comprehensive guidelines for developing Laravel applications following Repository-Service-Interface architecture with strict typing and modern PHP features.

## Architecture Overview

```
Request → Controller → Service → Repository → Model → Database
                ↓          ↓          ↓
            Interface  Interface  Eloquent
```

**Layer Responsibilities:**
- **Controller**: Handle HTTP requests/responses, call Service via Interface
- **Service**: Business logic, orchestrate repositories, call Repository via Interface
- **Repository**: Data access layer, ONLY layer that queries database via Model
- **Model**: Eloquent ORM representation of database table

## Documentation Structure

### Patterns
Architectural patterns and implementations:
- [Repository Pattern](./patterns/repository.md) - Data access layer
- [Service Pattern](./patterns/service.md) - Business logic layer
- [Dependency Injection](./patterns/dependency-injection.md) - Interface binding

### Rules
Component-specific rules and standards:
- [Controller Rules](./rules/controller.md) - Controller best practices
- [Service Rules](./rules/service.md) - Service layer guidelines
- [Repository Rules](./rules/repository.md) - Repository standards
- [Model Rules](./rules/model.md) - Eloquent model conventions
- [Migration Rules](./rules/migration.md) - Database migration rules
- [Validation Rules](./rules/validation.md) - Form request validation
- [Route Rules](./rules/route.md) - Routing best practices

### Examples
Complete code examples:
- [CRUD Example](./examples/crud-example.md) - Full CRUD implementation
- [Testing Example](./examples/testing-example.md) - Unit and Feature tests
- [Advanced Patterns](./examples/advanced-patterns.md) - Complex scenarios

## Quick Start

### Creating a New Entity (e.g., Product)

```bash
# 1. Migration & Model
docker compose exec php php artisan make:migration create_products_table
docker compose exec php php artisan make:model Product

# 2. Repository (see patterns/repository.md)
# Create: app/Repositories/Interfaces/ProductRepositoryInterface.php
# Create: app/Repositories/ProductRepository.php

# 3. Service (see patterns/service.md)
# Create: app/Services/Interfaces/ProductServiceInterface.php
# Create: app/Services/ProductService.php

# 4. Bind in ServiceProvider
# Update: app/Providers/RepositoryServiceProvider.php

# 5. Validation
docker compose exec php php artisan make:request StoreProductRequest
docker compose exec php php artisan make:request UpdateProductRequest

# 6. Controller
docker compose exec php php artisan make:controller ProductController --api

# 7. Routes
# Add to routes/api.php
```

## Core Principles

1. ✅ **Single Responsibility**: One controller, service, repository per entity
2. ✅ **Interface-Based**: Always use interfaces for dependency injection
3. ✅ **Strict Types**: Always use `declare(strict_types=1);`
4. ✅ **Type Hints**: All parameters and returns must be type-hinted
5. ✅ **Readonly**: Use `readonly` for injected dependencies
6. ✅ **No Direct Model Access**: Controller/Service never query Model directly
7. ✅ **FormRequest Validation**: Never validate in controller methods
8. ✅ **Docker-First**: All commands via `docker compose exec php`

## Common Commands

### Docker Workflow
```bash
# Artisan commands
docker compose exec php php artisan migrate
docker compose exec php php artisan make:model Product

# Composer
docker compose exec php composer require package/name

# Using Makefile (recommended)
make artisan CMD="migrate"
make composer CMD="require package/name"
make shell
```

### Testing
```bash
# Run all tests
docker compose exec php php artisan test

# Run specific test
docker compose exec php php artisan test --filter UserServiceTest

# With coverage
docker compose exec php php artisan test --coverage
```

## AI Integration

### Laravel Boost
- [Boost Integration Guide](./BOOST_INTEGRATION.md) - Laravel MCP server integration
- Boost provides AI agents with direct access to:
  - Codebase search and inspection
  - Database schema and queries
  - Laravel Tinker execution
  - Application logs and debugging
  - Laravel documentation search
  - 15+ AI-powered tools

**Important**: Boost complements our custom `.agent/rules/` patterns. Use both together for:
- Custom architectural patterns (Repository-Service-Interface)
- Laravel framework expertise (from Boost)
- Type safety standards (from custom rules)
- AI-powered code generation and assistance

## References

- Laravel 12 Documentation: https://laravel.com/docs/12.x
- Laravel Boost: https://boost.laravel.com
- PHP 8.5 Features: https://www.php.net/releases/8.5/
- Agent Rules: `.agent/rules/php.md`
- Type Safety Rules: `./TYPE_SAFETY_RULES.md`
