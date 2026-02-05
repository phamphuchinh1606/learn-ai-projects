# PHP & Laravel Agent Rules

Mandatory rules when working with PHP and Laravel. **MUST be strictly followed.**

---

## 1. ARCHITECTURE & PATTERNS (CRITICAL)

### 1.1 Repository Pattern - MANDATORY

**PRINCIPLE**: Controllers and Services **MUST NEVER** call Models directly to query the database.

#### Directory Structure:
```
app/
├── Http/
│   └── Controllers/
│       └── UserController.php          # Single Controller
├── Services/
│   ├── Interfaces/
│   │   └── UserServiceInterface.php    # Service Interface
│   └── UserService.php                 # Service Implementation
├── Repositories/
│   ├── Interfaces/
│   │   └── UserRepositoryInterface.php # Repository Interface
│   └── UserRepository.php              # Repository Implementation
└── Models/
    └── User.php                        # Eloquent Model
```

#### Mandatory Rules:

1. **Every Repository MUST have a corresponding Interface**
2. **Every Service MUST have a corresponding Interface**
3. **Controllers ONLY call Services (via Interface)**
4. **Services ONLY call Repositories (via Interface)**
5. **ONLY Repositories are allowed to call Models and execute queries**

### 1.2 Naming Conventions

| Type | Convention | Example |
|------|-----------|---------|
| Controller | `{Entity}Controller` | `UserController`, `ProductController` |
| Service | `{Entity}Service` | `UserService`, `OrderService` |
| Service Interface | `{Entity}ServiceInterface` | `UserServiceInterface` |
| Repository | `{Entity}Repository` | `UserRepository`, `ProductRepository` |
| Repository Interface | `{Entity}RepositoryInterface` | `UserRepositoryInterface` |
| Model | `{Entity}` (singular) | `User`, `Product`, `Order` |

### 1.3 Template Code - MUST FOLLOW

#### Repository Interface:
```php
<?php

declare(strict_types=1);

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?User;
    public function create(array $data): User;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
```

#### Repository Implementation:
```php
<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly User $model
    ) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?User
    {
        return $this->model->find($id);
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $user = $this->model->find($id);
        return $user ? $user->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $user = $this->model->find($id);
        return $user ? $user->delete() : false;
    }
}
```

#### Service Interface:
```php
<?php

declare(strict_types=1);

namespace App\Services\Interfaces;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    public function getAllUsers(): Collection;
    public function getUserById(int $id): ?User;
    public function createUser(array $data): User;
    public function updateUser(int $id, array $data): bool;
    public function deleteUser(int $id): bool;
}
```

#### Service Implementation:
```php
<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Interfaces\UserServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UserService implements UserServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function getAllUsers(): Collection
    {
        return $this->userRepository->all();
    }

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function createUser(array $data): User
    {
        // Business logic here (hash password, validate, etc.)
        $data['password'] = Hash::make($data['password']);
        
        return $this->userRepository->create($data);
    }

    public function updateUser(int $id, array $data): bool
    {
        // Business logic
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        
        return $this->userRepository->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }
}
```

#### Controller (Single Responsibility):
```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\Interfaces\UserServiceInterface;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function __construct(
        private readonly UserServiceInterface $userService
    ) {}

    public function index(): JsonResponse
    {
        $users = $this->userService->getAllUsers();
        return response()->json($users);
    }

    public function show(int $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);
        
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        
        return response()->json($user);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser($request->validated());
        return response()->json($user, 201);
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $updated = $this->userService->updateUser($id, $request->validated());
        
        if (!$updated) {
            return response()->json(['message' => 'User not found'], 404);
        }
        
        return response()->json(['message' => 'User updated successfully']);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->userService->deleteUser($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'User not found'], 404);
        }
        
        return response()->json(['message' => 'User deleted successfully']);
    }
}
```

### 1.4 Service Provider Binding - MANDATORY

**File**: `app/Providers/RepositoryServiceProvider.php`

```php
<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\UserRepository;
use App\Services\Interfaces\UserServiceInterface;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind Repositories
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        
        // Bind Services
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }
}
```

**IMPORTANT**: Register Provider in `config/app.php`:
```php
'providers' => [
    // ...
    App\Providers\RepositoryServiceProvider::class,
],
```

---

## 2. CODING STANDARDS (MANDATORY)

### 2.1 Strict Types
- **MUST** add `declare(strict_types=1);` at the top of every new PHP file
- **MUST** type hint all parameters and return types

### 2.2 Readonly Properties (PHP 8.1+)
- Use `readonly` for properties that don't change after initialization
- Example: `private readonly UserRepositoryInterface $userRepository`

### 2.3 Constructor Property Promotion (PHP 8.0+)
```php
// ✅ CORRECT
public function __construct(
    private readonly UserServiceInterface $userService
) {}

// ❌ WRONG
private UserServiceInterface $userService;
public function __construct(UserServiceInterface $userService)
{
    $this->userService = $userService;
}
```

### 2.4 Named Arguments (PHP 8.0+)
```php
// ✅ CORRECT - More readable
$user = $this->userService->createUser(
    data: $request->validated(),
    sendWelcomeEmail: true
);
```

### 2.5 Validation
- **NEVER** validate in Controller methods
- **MUST** use Form Request classes
- Create: `php artisan make:request StoreUserRequest`

### 2.6 Type Safety & Function Standards (CRITICAL)

#### 2.6.1 Return Type Declaration - MANDATORY

**ALWAYS** declare return types for every function/method.

```php
// ✅ CORRECT - Explicit return types
public function getUser(int $userId): ?User
{
    return $this->userRepository->find($userId);
}

public function getAllUsers(): Collection
{
    return $this->userRepository->all();
}

public function deleteUser(int $userId): bool
{
    return $this->userRepository->delete($userId);
}

public function processData(): void
{
    // No return value
}

// ❌ WRONG - Missing return type
public function getUser(int $userId)
{
    return $this->userRepository->find($userId);
}
```

#### 2.6.2 Array Return Type Documentation - MANDATORY

When returning an array, **MUST** document the array structure using PHPDoc.

```php
// ✅ CORRECT - Documented array structure
/**
 * Get user statistics
 * 
 * @return array{
 *     total_users: int,
 *     active_users: int,
 *     inactive_users: int,
 *     average_age: float
 * }
 */
public function getUserStatistics(): array
{
    return [
        'total_users' => $this->userRepository->count(),
        'active_users' => $this->userRepository->countActive(),
        'inactive_users' => $this->userRepository->countInactive(),
        'average_age' => $this->userRepository->averageAge(),
    ];
}

/**
 * Get order summary
 * 
 * @return array{
 *     order_id: int,
 *     customer: array{id: int, name: string, email: string},
 *     items: array<int, array{product_id: int, quantity: int, price: float}>,
 *     total: float,
 *     status: string
 * }
 */
public function getOrderSummary(int $orderId): array
{
    // Implementation
}

// ❌ WRONG - No documentation of array structure
public function getUserStatistics(): array
{
    return [
        'total_users' => $this->userRepository->count(),
        'active_users' => $this->userRepository->countActive(),
    ];
}
```

**Better Alternative**: Use DTOs (Data Transfer Objects) instead of arrays:

```php
// ✅ BEST PRACTICE - Use DTO instead of array
readonly class UserStatisticsDto
{
    public function __construct(
        public int $totalUsers,
        public int $activeUsers,
        public int $inactiveUsers,
        public float $averageAge
    ) {}
}

public function getUserStatistics(): UserStatisticsDto
{
    return new UserStatisticsDto(
        totalUsers: $this->userRepository->count(),
        activeUsers: $this->userRepository->countActive(),
        inactiveUsers: $this->userRepository->countInactive(),
        averageAge: $this->userRepository->averageAge()
    );
}
```

#### 2.6.3 Parameter Naming - MANDATORY

Parameter names **MUST** be meaningful and descriptive. **NEVER** use generic names.

```php
// ❌ WRONG - Generic, meaningless parameter names
public function create(array $data): User
{
    return $this->userRepository->create($data);
}

public function update(int $id, array $param): bool
{
    return $this->userRepository->update($id, $param);
}

public function process($data, $param): void
{
    // Bad naming
}

// ✅ CORRECT - Meaningful parameter names
public function createUser(array $userData): User
{
    return $this->userRepository->create($userData);
}

public function updateUserProfile(int $userId, array $profileAttributes): bool
{
    return $this->userRepository->update($userId, $profileAttributes);
}

public function processOrderPayment(
    int $orderId,
    array $paymentDetails,
    string $paymentMethod
): PaymentResult
{
    // Clear, meaningful parameters
}

public function calculateShippingCost(
    float $orderWeight,
    string $destinationCountry,
    bool $isExpressDelivery
): float
{
    // Self-documenting parameters
}
```

#### 2.6.4 Parameter Type Hints - MANDATORY

**ALL** parameters **MUST** have explicit type declarations.

```php
// ✅ CORRECT - All parameters typed
public function createOrder(
    int $userId,
    array $orderItems,
    string $shippingAddress,
    ?string $couponCode = null
): Order {
    // Implementation
}

public function sendNotification(
    User $recipient,
    string $notificationType,
    array $notificationData
): bool {
    // Implementation
}

// ❌ WRONG - Missing type hints
public function createOrder($userId, $orderItems, $shippingAddress)
{
    // No type safety
}

// ❌ WRONG - Mixed type hints (some missing)
public function createOrder(int $userId, $orderItems, string $shippingAddress)
{
    // Inconsistent
}
```

#### 2.6.5 Exception Handling - CRITICAL RULES

**DO NOT** use try-catch at low levels (Service/Repository) unless absolutely necessary. If you must catch exceptions, **ALWAYS** re-throw or provide detailed comments explaining why.

```php
// ❌ WRONG - Silent exception catch without reason
public function createUser(array $userData): ?User
{
    try {
        return $this->userRepository->create($userData);
    } catch (\Exception $e) {
        // Silent failure - BAD!
        return null;
    }
}

// ❌ WRONG - Catching and logging without re-throw
public function createUser(array $userData): ?User
{
    try {
        return $this->userRepository->create($userData);
    } catch (\Exception $e) {
        Log::error('User creation failed');
        return null; // Information lost!
    }
}

// ✅ CORRECT - Don't catch, let it bubble up
public function createUser(array $userData): User
{
    // No try-catch - exceptions bubble up to controller
    return $this->userRepository->create($userData);
}

// ✅ CORRECT - Catch only to add context, then re-throw
public function createUser(array $userData): User
{
    try {
        return $this->userRepository->create($userData);
    } catch (\Exception $e) {
        // Add context and re-throw
        throw new UserCreationException(
            "Failed to create user: {$e->getMessage()}",
            previous: $e
        );
    }
}

// ✅ CORRECT - Catch with detailed comment explaining the business reason
public function processPayment(int $orderId, array $paymentData): bool
{
    try {
        $this->paymentGateway->charge($paymentData);
        return true;
    } catch (PaymentGatewayException $e) {
        /**
         * BUSINESS RULE: We catch payment gateway exceptions here because:
         * 1. Payment failures are expected business scenarios
         * 2. We need to mark order as "payment_failed" instead of crashing
         * 3. Customer support needs to be notified for manual follow-up
         * 4. We log the error but return false to allow graceful handling
         */
        Log::error('Payment gateway failure', [
            'order_id' => $orderId,
            'error' => $e->getMessage(),
        ]);
        
        $this->orderRepository->markAsPaymentFailed($orderId);
        $this->notifyCustomerSupport($orderId, $e);
        
        return false;
    }
}

// ✅ CORRECT - Catch to transform into domain exception
public function importUsersFromCsv(string $filePath): void
{
    try {
        $csvData = $this->csvParser->parse($filePath);
        // Process data
    } catch (FileNotFoundException $e) {
        // Transform infrastructure exception to domain exception
        throw new ImportFileNotFoundException(
            "CSV file not found: {$filePath}",
            previous: $e
        );
    }
}
```

**Exception Handling Rules Summary:**

1. **Default behavior**: Don't use try-catch, let exceptions bubble up
2. **If you must catch**: Re-throw with added context
3. **For expected business scenarios**: Catch with detailed comment explaining WHY
4. **Never**: Silently swallow exceptions
5. **Controller level**: Handle exceptions and return appropriate HTTP responses

**Controller Exception Handling Example:**

```php
// ✅ CORRECT - Handle exceptions at controller level
public function store(StoreUserRequest $request): JsonResponse
{
    try {
        $user = $this->userService->createUser($request->validated());
        return response()->json($user, 201);
    } catch (UserCreationException $e) {
        return response()->json([
            'message' => 'Failed to create user',
            'error' => $e->getMessage()
        ], 422);
    } catch (\Exception $e) {
        Log::error('Unexpected error in user creation', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'message' => 'An unexpected error occurred'
        ], 500);
    }
}
```



## 3. LARAVEL BEST PRACTICES

### 3.1 Models
```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ✅ Type hint relationships
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
```

### 3.2 Migrations
- **MUST** implement `down()` method for rollback capability
- Use `after()` when adding columns to existing tables
- Name migrations clearly: `create_users_table`, `add_status_to_users_table`

### 3.3 Routes
```php
// ✅ CORRECT - Named routes
Route::apiResource('users', UserController::class)->names([
    'index' => 'users.index',
    'store' => 'users.store',
    'show' => 'users.show',
    'update' => 'users.update',
    'destroy' => 'users.destroy',
]);

// or simply
Route::apiResource('users', UserController::class);
```

### 3.4 Query Optimization
- Use `with()` for eager loading relationships (prevent N+1 queries)
- Select only necessary columns
- Use `chunk()` for large datasets

```php
// ✅ Repository method with eager loading
public function getAllWithPosts(): Collection
{
    return $this->model->with('posts')->get();
}

// ✅ Select specific columns
public function getNames(): Collection
{
    return $this->model->select('id', 'name')->get();
}
```

---

## 4. SECURITY RULES (CRITICAL)

### 4.1 Never Trust User Input
- **MUST** validate all user input
- Use Form Request or `$request->validate()`

### 4.2 SQL Injection Prevention
- **NEVER** use raw queries with string interpolation
- **MUST** use parameter binding or Eloquent/Query Builder

```php
// ❌ WRONG - SQL Injection risk
DB::select("SELECT * FROM users WHERE email = '$email'");

// ✅ CORRECT
DB::select('SELECT * FROM users WHERE email = ?', [$email]);
// or
User::where('email', $email)->first();
```

### 4.3 Mass Assignment Protection
- **MUST** define `$fillable` or `$guarded` in Models
- Never use `$guarded = []` in production

### 4.4 Environment Variables
- **NEVER** hardcode credentials/secrets in code
- **MUST** use `.env` and `config()`

---

## 5. TESTING REQUIREMENTS

### 5.1 Test Structure
```
tests/
├── Feature/         # Integration tests
│   └── UserControllerTest.php
└── Unit/            # Unit tests
    ├── Services/
    │   └── UserServiceTest.php
    └── Repositories/
        └── UserRepositoryTest.php
```

### 5.2 Testing Rules
- Each Service MUST have Unit tests
- Each Repository MUST have Unit tests
- Feature tests for Controllers/API endpoints
- Use Factories to generate test data

---

## 6. AGENT WORKFLOW

### 6.1 When Creating New Entity (e.g., Product)

**Order MUST be followed:**

1. **Create Migration**: `make:migration create_products_table`
2. **Create Model**: `make:model Product`
3. **Create Repository Interface**: `app/Repositories/Interfaces/ProductRepositoryInterface.php`
4. **Create Repository Implementation**: `app/Repositories/ProductRepository.php`
5. **Create Service Interface**: `app/Services/Interfaces/ProductServiceInterface.php`
6. **Create Service Implementation**: `app/Services/ProductService.php`
7. **Bind Interfaces** in `RepositoryServiceProvider`
8. **Create Form Requests**: `make:request StoreProductRequest`, `UpdateProductRequest`
9. **Create Controller**: `make:controller ProductController --api`
10. **Create Routes**: Add to `routes/api.php`

### 6.2 Docker Commands
- **MUST** use: `docker compose exec php php artisan ...`
- **OR** use Makefile: `make artisan CMD="..."`
- **NEVER** run `php artisan` directly on host

### 6.3 Code Quality Checks
Before completing any task:
- ✅ Added `declare(strict_types=1);`
- ✅ All methods have type hints
- ✅ Repository/Service have Interfaces and are bound
- ✅ No debug code (`dd()`, `dump()`)
- ✅ Migration has `down()` method

---

## 7. FORBIDDEN PRACTICES

### ❌ ABSOLUTELY NEVER:

1. Call Model directly from Controller
2. Call Model directly from Service
3. Create Repository/Service without Interface
4. Don't bind Interface in ServiceProvider
5. Validate in Controller method (must use FormRequest)
6. Hardcode credentials/API keys
7. Leave `dd()`, `dump()`, `var_dump()` in code
8. Omit `declare(strict_types=1);`
9. Don't type hint parameters/returns
10. Use raw SQL with string concatenation
11. **Use generic parameter names** (`$data`, `$param`, `$arr`, `$val`)
12. **Return undocumented arrays** (must have PHPDoc with array shape)
13. **Omit return type declarations**
14. **Silent exception catching** without re-throw or detailed comment
15. **Use try-catch in Service/Repository** without clear business justification

---

## 8. CHECKLIST - Definition of Done

Every completed task MUST check:

**Architecture:**
- [ ] All PHP files have `declare(strict_types=1);`
- [ ] Repository Interface + Implementation created
- [ ] Service Interface + Implementation created
- [ ] Interfaces bound in ServiceProvider
- [ ] Controller only calls Service (not Repository/Model)
- [ ] Service only calls Repository (not Model)

**Type Safety:**
- [ ] All functions have explicit return type declarations
- [ ] All parameters have type hints
- [ ] No generic parameter names (`$data`, `$param`)
- [ ] Arrays returned have PHPDoc documentation of structure
- [ ] Consider using DTOs instead of arrays where applicable

**Code Quality:**
- [ ] Validation uses FormRequest
- [ ] Migration has `down()` method
- [ ] No debug statements (`dd()`, `dump()`, `var_dump()`)
- [ ] No silent exception catches
- [ ] Try-catch at service/repository level has clear comments or re-throws
- [ ] Parameter names are meaningful and self-documenting

**Execution:**
- [ ] Code runs successfully in Docker container
- [ ] Tests pass (if applicable)

---

**Note**: These rules are MANDATORY. Agent MUST follow 100% when working with Laravel.

