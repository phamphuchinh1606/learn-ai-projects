# Laravel Development Skill Documentation

Complete Laravel development guidelines following Repository-Service-Interface architecture.

## 📁 Structure

```
.agent/
├── rules/
│   └── php.md                    # Core PHP & Laravel rules (MANDATORY)
└── skills/
    └── laravel-dev/
        ├── SKILL.md              # Main entry point & overview
        ├── rules/                # Component-specific rules
        │   ├── controller.md     # Controller best practices
        │   ├── service.md        # Service layer guidelines
        │   ├── repository.md     # Repository patterns
        │   ├── model.md          # Eloquent model conventions
        │   ├── migration.md      # Database migration rules
        │   ├── validation.md     # FormRequest validation
        │   └── route.md          # Routing standards
        ├── patterns/             # (Reserved for architectural patterns)
        └── examples/             # (Reserved for complete examples)
```

## 🎯 Quick Start

1. **Read Core Rules**: Start with `.agent/rules/php.md`
2. **Understand Architecture**: Read `SKILL.md` for overview
3. **Component Rules**: Dive into specific component rules as needed

## 📖 Component Rules

### [Controller Rules](./rules/controller.md)
- Single responsibility per entity
- Dependency injection via Service Interface
- No direct Model/Repository access
- FormRequest for validation
- Proper HTTP status codes

### [Service Rules](./rules/service.md)
- Business logic layer
- Interface-based injection
- Repository orchestration
- Transaction management
- Caching patterns

### [Repository Rules](./rules/repository.md)
- Data access only
- ONLY layer to query database
- Interface implementation
- Query optimization
- Common patterns (pagination, search, etc.)

### [Model Rules](./rules/model.md)
- Eloquent ORM representation
- Mass assignment protection
- Relationship type hints
- Scopes and accessors
- Factory definitions

### [Migration Rules](./rules/migration.md)
- Reversible migrations
- Index management
- Foreign key constraints
- Naming conventions

### [Validation Rules](./rules/validation.md)
- FormRequest classes
- Custom messages
- Conditional validation
- Authorization

### [Route Rules](./rules/route.md)
- RESTful conventions
- Named routes
- Route groups
- API versioning
- Middleware application

## 🏗️ Architecture Flow

```
HTTP Request
    ↓
Route (routes/api.php)
    ↓
Controller (app/Http/Controllers)
    ↓ (calls via Interface)
Service (app/Services)
    ↓ (calls via Interface)
Repository (app/Repositories)
    ↓ (queries)
Model (app/Models)
    ↓
Database
```

## ✅ Core Principles

1. **Single Responsibility**: One controller, service, repository per entity
2. **Interface-Based DI**: Always inject via interfaces
3. **Strict Types**: `declare(strict_types=1);` in all files
4. **Type Hints**: All parameters and returns
5. **No Direct Model Access**: Controller/Service never query directly
6. **FormRequest**: Always use for validation
7. **Docker-First**: All commands via container

## 🚀 Creating New Entity Example

```bash
# 1. Migration & Model
docker compose exec php php artisan make:migration create_products_table
docker compose exec php php artisan make:model Product

# 2. Repository Interface & Implementation
#    See: rules/repository.md

# 3. Service Interface & Implementation
#    See: rules/service.md

# 4. Bind in RepositoryServiceProvider
#    See: rules/php.md (Section 1.4)

# 5. FormRequests
docker compose exec php php artisan make:request StoreProductRequest
docker compose exec php php artisan make:request UpdateProductRequest

# 6. Controller
docker compose exec php php artisan make:controller ProductController --api

# 7. Routes
#    See: rules/route.md
```

## 📚 References

- **Core Rules**: `.agent/rules/php.md` (MUST READ FIRST)
- **Laravel Docs**: https://laravel.com/docs/12.x
- **PHP Manual**: https://www.php.net/manual/en/

## 🔄 Workflow Order

When implementing a feature, follow this order:

1. Read relevant rule files
2. Create migration
3. Create model
4. Create repository (interface + implementation)
5. Create service (interface + implementation)
6. Bind in ServiceProvider
7. Create FormRequests
8. Create controller
9. Add routes
10. Test

## ⚡ Common Commands

```bash
# Artisan (always via Docker)
docker compose exec php php artisan migrate
docker compose exec php php artisan make:model Product

# Or use Makefile
make artisan CMD="migrate"
make shell

# Testing
docker compose exec php php artisan test
```

---

**Last Updated**: 2026-02-05
**Version**: 1.0.0
