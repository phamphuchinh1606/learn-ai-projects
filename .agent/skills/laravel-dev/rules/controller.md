# Controller Rules

## Principles

1. **Single Responsibility**: One controller per entity
2. **Thin Controllers**: Delegate logic to Services
3. **No Direct Model Access**: Never query Models directly
4. **No Validation**: Use FormRequest classes
5. **Dependency Injection**: Inject Service via Interface

## Template

```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductServiceInterface $productService
    ) {}

    public function index(): JsonResponse
    {
        $products = $this->productService->getAllProducts();
        return response()->json($products);
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->productService->getProductById($id);
        
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json($product);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = $this->productService->createProduct($request->validated());
        return response()->json($product, 201);
    }

    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        $updated = $this->productService->updateProduct($id, $request->validated());
        
        if (!$updated) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json(['message' => 'Product updated']);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->productService->deleteProduct($id);
        
        if (!$deleted) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json(['message' => 'Product deleted']);
    }
}
```

## Rules

### ✅ DO

- Use constructor dependency injection for Services
- Use FormRequest for validation
- Return JsonResponse for APIs
- Keep methods short (< 20 lines)
- Type hint all parameters and returns
- Use meaningful HTTP status codes
- Handle errors gracefully

### ❌ DON'T

- Don't call Models directly
- Don't call Repositories directly
- Don't validate in controller methods
- Don't put business logic in controllers
- Don't use static methods
- Don't return views from API controllers

## Creating Controllers

```bash
# API Resource Controller
docker compose exec php php artisan make:controller ProductController --api

# Web Controller with views
docker compose exec php php artisan make:controller ProductController --resource
```

## HTTP Status Codes

| Code | Usage |
|------|-------|
| 200 | Success (GET, PUT, PATCH) |
| 201 | Created (POST) |
| 204 | No Content (DELETE) |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

## Response Format

### Success Response
```php
return response()->json([
    'data' => $product,
    'message' => 'Product created successfully'
], 201);
```

### Error Response
```php
return response()->json([
    'message' => 'Product not found',
    'error' => 'PRODUCT_NOT_FOUND'
], 404);
```

## Pagination

```php
public function index(): JsonResponse
{
    $products = $this->productService->getPaginatedProducts(
        perPage: 15
    );
    
    return response()->json($products);
}
```

## Middleware

```php
class ProductController extends Controller
{
    public function __construct(
        private readonly ProductServiceInterface $productService
    ) {
        $this->middleware('auth:sanctum');
        $this->middleware('can:delete,product')->only('destroy');
    }
}
```
