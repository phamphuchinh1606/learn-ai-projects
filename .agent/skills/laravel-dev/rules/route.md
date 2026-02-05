# Route Rules

## Principles

1. **RESTful**: Follow REST conventions
2. **Named Routes**: Always name your routes
3. **Route Groups**: Group related routes
4. **API Versioning**: Version your APIs
5. **Middleware**: Apply middleware appropriately

## API Routes Template

```php
<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// API Resource Routes
Route::apiResource('products', ProductController::class);

// Custom routes
Route::prefix('products')->group(function () {
    Route::get('featured', [ProductController::class, 'featured'])
        ->name('products.featured');
    Route::get('search', [ProductController::class, 'search'])
        ->name('products.search');
});
```

## RESTful Conventions

| Verb | URI | Action | Route Name |
|------|-----|--------|------------|
| GET | `/products` | index | products.index |
| GET | `/products/{id}` | show | products.show |
| POST | `/products` | store | products.store |
| PUT/PATCH | `/products/{id}` | update | products.update |
| DELETE | `/products/{id}` | destroy | products.destroy |

## Route Groups

### With Middleware

```php
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::apiResource('categories', CategoryController::class);
});
```

### With Prefix

```php
Route::prefix('admin')->group(function () {
    Route::apiResource('products', Admin\ProductController::class);
    Route::apiResource('users', Admin\UserController::class);
});
```

### With Namespace (if needed)

```php
Route::namespace('Admin')->prefix('admin')->group(function () {
    Route::apiResource('products', ProductController::class);
});
```

## API Versioning

```php
// Version 1
Route::prefix('v1')->group(function () {
    Route::apiResource('products', V1\ProductController::class);
});

// Version 2
Route::prefix('v2')->group(function () {
    Route::apiResource('products', V2\ProductController::class);
});
```

## Route Model Binding

### Implicit Binding

```php
// Route
Route::get('products/{product}', [ProductController::class, 'show']);

// Controller
public function show(Product $product): JsonResponse
{
    return response()->json($product);
}
```

### Custom Key

```php
// In Model
public function getRouteKeyName(): string
{
    return 'slug';
}

// Route: /products/my-product-slug
Route::get('products/{product}', [ProductController::class, 'show']);
```

### Explicit Binding

```php
// In RouteServiceProvider
use App\Models\Product;

public function boot(): void
{
    Route::model('product', Product::class);
    
    // Or with custom resolution
    Route::bind('product', function ($value) {
        return Product::where('slug', $value)->firstOrFail();
    });
}
```

## Rate Limiting

```php
Route::middleware(['throttle:api'])->group(function () {
    Route::apiResource('products', ProductController::class);
});

// Custom rate limit
Route::middleware(['throttle:60,1'])->group(function () {
    // 60 requests per minute
});
```

## CORS

Add to `bootstrap/app.php` or middleware:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->api(prepend: [
        \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    ]);
})
```

## Route Caching

```bash
# Cache routes (production)
docker compose exec php php artisan route:cache

# Clear route cache
docker compose exec php php artisan route:clear
```

## Best Practices

✅ Use `apiResource` for standard CRUD
✅ Name all routes
✅ Version your APIs
✅ Use route groups for organization
✅ Apply appropriate middleware
✅ Use route model binding
✅ Implement rate limiting

❌ Don't use closures in routes (use controllers)
❌ Don't expose unnecessary routes
❌ Don't forget authentication middleware
