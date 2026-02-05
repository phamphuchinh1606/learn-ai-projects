# Service Rules

## Principles

1. **Business Logic**: All business logic lives here
2. **Interface-Based**: Always create corresponding Interface
3. **Repository Calls**: Only call Repositories (via Interface)
4. **No Model Access**: Never query Models directly
5. **Transaction Management**: Handle DB transactions here

## Template

### Interface
```php
<?php

declare(strict_types=1);

namespace App\Services\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductServiceInterface
{
    public function getAllProducts(): Collection;
    public function getProductById(int $id): ?Product;
    public function createProduct(array $data): Product;
    public function updateProduct(int $id, array $data): bool;
    public function deleteProduct(int $id): bool;
}
```

### Implementation
```php
<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProductService implements ProductServiceInterface
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    public function getAllProducts(): Collection
    {
        return $this->productRepository->all();
    }

    public function getProductById(int $id): ?Product
    {
        return $this->productRepository->find($id);
    }

    public function createProduct(array $data): Product
    {
        // Business logic
        $data['slug'] = str($data['name'])->slug();
        $data['price'] = round($data['price'], 2);
        
        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data): bool
    {
        // Business logic
        if (isset($data['name'])) {
            $data['slug'] = str($data['name'])->slug();
        }
        
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }
}
```

## Rules

### ✅ DO

- Create Interface for every Service
- Inject Repository via Interface
- Handle business logic transformations
- Use transactions for multi-step operations
- Log important actions
- Throw meaningful exceptions
- Type hint all parameters and returns

### ❌ DON'T

- Don't call Models directly
- Don't handle HTTP requests/responses
- Don't validate (that's FormRequest's job)
- Don't return views
- Don't use static methods unnecessarily

## Advanced Patterns

### Multiple Repositories

```php
class OrderService implements OrderServiceInterface
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function createOrder(int $userId, array $items): Order
    {
        return DB::transaction(function () use ($userId, $items) {
            // Create order
            $order = $this->orderRepository->create([
                'user_id' => $userId,
                'status' => 'pending',
                'total' => 0,
            ]);

            $total = 0;

            // Add items
            foreach ($items as $item) {
                $product = $this->productRepository->find($item['product_id']);
                
                if (!$product || $product->stock < $item['quantity']) {
                    throw new \Exception('Insufficient stock');
                }

                $this->orderRepository->addItem($order->id, [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);

                $total += $product->price * $item['quantity'];
            }

            // Update total
            $this->orderRepository->update($order->id, ['total' => $total]);

            return $order;
        });
    }
}
```

### External API Calls

```php
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentService implements PaymentServiceInterface
{
    public function __construct(
        private readonly OrderRepositoryInterface $orderRepository
    ) {}

    public function processPayment(int $orderId, array $paymentData): bool
    {
        try {
            // Call external payment API
            $response = Http::post('https://payment-api.com/charge', [
                'order_id' => $orderId,
                'amount' => $paymentData['amount'],
                'token' => $paymentData['token'],
            ]);

            if ($response->successful()) {
                $this->orderRepository->update($orderId, [
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);

                return true;
            }

            Log::error('Payment failed', [
                'order_id' => $orderId,
                'response' => $response->json(),
            ]);

            return false;

        } catch (\Exception $e) {
            Log::error('Payment error', [
                'order_id' => $orderId,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
```

### Caching

```php
use Illuminate\Support\Facades\Cache;

class ProductService implements ProductServiceInterface
{
    private const CACHE_TTL = 3600; // 1 hour

    public function getAllProducts(): Collection
    {
        return Cache::remember(
            'products.all',
            self::CACHE_TTL,
            fn () => $this->productRepository->all()
        );
    }

    public function createProduct(array $data): Product
    {
        $product = $this->productRepository->create($data);
        
        // Clear cache
        Cache::forget('products.all');
        
        return $product;
    }
}
```

### Events & Notifications

```php
use App\Events\ProductCreated;
use App\Notifications\NewProductNotification;
use Illuminate\Support\Facades\Notification;

class ProductService implements ProductServiceInterface
{
    public function createProduct(array $data): Product
    {
        $product = $this->productRepository->create($data);
        
        // Dispatch event
        event(new ProductCreated($product));
        
        // Send notification to admins
        $admins = $this->userRepository->getAdmins();
        Notification::send($admins, new NewProductNotification($product));
        
        return $product;
    }
}
```

## Service Provider Binding

```php
// app/Providers/RepositoryServiceProvider.php
public function register(): void
{
    $this->app->bind(
        ProductServiceInterface::class,
        ProductService::class
    );
}
```

## Testing Services

```php
namespace Tests\Unit\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\ProductService;
use Mockery;
use Tests\TestCase;

class ProductServiceTest extends TestCase
{
    public function test_create_product_generates_slug(): void
    {
        $mockRepo = Mockery::mock(ProductRepositoryInterface::class);
        
        $mockRepo->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) {
                return $data['slug'] === 'test-product';
            }))
            ->andReturn(new \App\Models\Product(['name' => 'Test Product']));

        $service = new ProductService($mockRepo);
        $result = $service->createProduct(['name' => 'Test Product']);

        $this->assertEquals('Test Product', $result->name);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
```
