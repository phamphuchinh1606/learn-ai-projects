# Repository Rules

## Principles

1. **Data Access Only**: ONLY layer that queries database
2. **Interface-Based**: Always create corresponding Interface
3. **Model Injection**: Inject Model in constructor
4. **No Business Logic**: Pure data operations only
5. **Query Optimization**: Use eager loading, chunking

## Template

### Interface
```php
<?php

declare(strict_types=1);

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Product;
    public function create(array $data): Product;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
}
```

### Implementation
```php
<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly Product $model
    ) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): ?Product
    {
        return $this->model->find($id);
    }

    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $product = $this->model->find($id);
        return $product ? $product->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $product = $this->model->find($id);
        return $product ? $product->delete() : false;
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->paginate($perPage);
    }
}
```

## Rules

### ✅ DO

- Create Interface for every Repository
- Inject Model in constructor as `readonly`
- Keep methods focused on data access
- Use type hints for all parameters/returns
- Optimize queries (eager loading, select specific columns)
- Return Eloquent Collections or Models

### ❌ DON'T

- Don't put business logic here
- Don't handle validation
- Don't dispatch events (Service's job)
- Don't call other Repositories
- Don't use static Model methods

## Common Patterns

### Eager Loading

```php
public function getAllWithCategory(): Collection
{
    return $this->model->with('category')->get();
}

public function getAllWithRelations(): Collection
{
    return $this->model->with(['category', 'tags', 'images'])->get();
}
```

### Search & Filter

```php
public function search(string $query): Collection
{
    return $this->model
        ->where('name', 'like', "%{$query}%")
        ->orWhere('description', 'like', "%{$query}%")
        ->get();
}

public function findByCategory(int $categoryId): Collection
{
    return $this->model
        ->where('category_id', $categoryId)
        ->get();
}

public function findActive(): Collection
{
    return $this->model
        ->where('is_active', true)
        ->get();
}
```

### Ordering

```php
public function getLatest(int $limit = 10): Collection
{
    return $this->model
        ->latest()
        ->limit($limit)
        ->get();
}

public function getByPopularity(): Collection
{
    return $this->model
        ->orderBy('views_count', 'desc')
        ->get();
}
```

### Specific Columns

```php
public function getAllNames(): Collection
{
    return $this->model
        ->select('id', 'name', 'slug')
        ->get();
}
```

### Exists Check

```php
public function exists(int $id): bool
{
    return $this->model->where('id', $id)->exists();
}

public function existsBySlug(string $slug): bool
{
    return $this->model->where('slug', $slug)->exists();
}
```

### Count

```php
public function count(): int
{
    return $this->model->count();
}

public function countByCategory(int $categoryId): int
{
    return $this->model
        ->where('category_id', $categoryId)
        ->count();
}
```

### Advanced Queries

#### With Scopes

```php
public function getFeatured(): Collection
{
    return $this->model
        ->featured()  // Model scope
        ->active()    // Model scope
        ->get();
}
```

#### With Filters

```php
public function filter(array $filters): Collection
{
    $query = $this->model->query();

    if (isset($filters['category_id'])) {
        $query->where('category_id', $filters['category_id']);
    }

    if (isset($filters['min_price'])) {
        $query->where('price', '>=', $filters['min_price']);
    }

    if (isset($filters['max_price'])) {
        $query->where('price', '<=', $filters['max_price']);
    }

    if (isset($filters['search'])) {
        $query->where('name', 'like', "%{$filters['search']}%");
    }

    return $query->get();
}
```

#### Chunk for Large Datasets

```php
public function processAll(callable $callback): void
{
    $this->model->chunk(100, function ($products) use ($callback) {
        foreach ($products as $product) {
            $callback($product);
        }
    });
}
```

### Relationships

#### Attach/Detach (Many-to-Many)

```php
public function attachTags(int $productId, array $tagIds): void
{
    $product = $this->model->find($productId);
    $product?->tags()->attach($tagIds);
}

public function detachTags(int $productId, array $tagIds): void
{
    $product = $this->model->find($productId);
    $product?->tags()->detach($tagIds);
}

public function syncTags(int $productId, array $tagIds): void
{
    $product = $this->model->find($productId);
    $product?->tags()->sync($tagIds);
}
```

#### Create with Relationship

```php
public function createWithCategory(array $data, int $categoryId): Product
{
    $data['category_id'] = $categoryId;
    return $this->model->create($data);
}
```

### Soft Deletes

```php
public function forceDelete(int $id): bool
{
    $product = $this->model->withTrashed()->find($id);
    return $product ? $product->forceDelete() : false;
}

public function restore(int $id): bool
{
    $product = $this->model->withTrashed()->find($id);
    return $product ? $product->restore() : false;
}

public function getTrashed(): Collection
{
    return $this->model->onlyTrashed()->get();
}
```

### Batch Operations

```php
public function updateMany(array $ids, array $data): int
{
    return $this->model->whereIn('id', $ids)->update($data);
}

public function deleteMany(array $ids): int
{
    return $this->model->whereIn('id', $ids)->delete();
}
```

## Service Provider Binding

```php
// app/Providers/RepositoryServiceProvider.php
public function register(): void
{
    $this->app->bind(
        ProductRepositoryInterface::class,
        ProductRepository::class
    );
}
```

## Testing Repositories

```php
namespace Tests\Unit\Repositories;

use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private ProductRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new ProductRepository(new Product());
    }

    public function test_can_create_product(): void
    {
        $data = [
            'name' => 'Test Product',
            'slug' => 'test-product',
            'price' => 99.99,
        ];
        
        $product = $this->repository->create($data);
        
        $this->assertDatabaseHas('products', ['name' => 'Test Product']);
        $this->assertEquals('Test Product', $product->name);
    }

    public function test_can_find_product(): void
    {
        $product = Product::factory()->create();
        
        $found = $this->repository->find($product->id);
        
        $this->assertNotNull($found);
        $this->assertEquals($product->id, $found->id);
    }

    public function test_can_update_product(): void
    {
        $product = Product::factory()->create();
        
        $updated = $this->repository->update($product->id, [
            'name' => 'Updated Name'
        ]);
        
        $this->assertTrue($updated);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Name'
        ]);
    }

    public function test_can_delete_product(): void
    {
        $product = Product::factory()->create();
        
        $deleted = $this->repository->delete($product->id);
        
        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
```

## Performance Tips

1. **Eager Load**: Use `with()` to prevent N+1 queries
2. **Select Columns**: Only select needed columns
3. **Chunk Large Sets**: Use `chunk()` for processing large datasets
4. **Index Columns**: Ensure frequently queried columns are indexed
5. **Cache Results**: Cache frequently accessed data (in Service layer)
