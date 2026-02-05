# Model Rules

## Principles

1. **Eloquent ORM**: Representation of database table
2. **Fillable/Guarded**: Always define mass assignment protection
3. **Relationships**: Type hint all relationships
4. **Casts**: Use new `casts()` method (Laravel 11+)
5. **Scopes**: Define reusable query scopes

## Template

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'category_id',
        'is_active',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_active' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Accessors
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }
}
```

## Rules

### ✅ DO

- Use `declare(strict_types=1);`
- Define `$fillable` or `$guarded`
- Type hint all relationships
- Use `casts()` method for type casting
- Create scopes for reusable queries
- Use SoftDeletes when needed
- Use Factories for testing

### ❌ DON'T

- Don't use `$guarded = []` in production
- Don't put business logic in models
- Don't query other models directly
- Don't suppress timestamps unless necessary

## Relationships

### One-to-Many

```php
// Category has many Products
public function products(): HasMany
{
    return $this->hasMany(Product::class);
}

// Product belongs to Category
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
```

### Many-to-Many

```php
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

public function tags(): BelongsToMany
{
    return $this->belongsToMany(Tag::class)
        ->withTimestamps()
        ->withPivot('order');
}
```

### One-to-One

```php
use Illuminate\Database\Eloquent\Relations\HasOne;

public function profile(): HasOne
{
    return $this->hasOne(Profile::class);
}
```

### Polymorphic

```php
use Illuminate\Database\Eloquent\Relations\MorphMany;

public function images(): MorphMany
{
    return $this->morphMany(Image::class, 'imageable');
}
```

## Scopes

### Global Scope

```php
protected static function booted(): void
{
    static::addGlobalScope('active', function ($query) {
        $query->where('is_active', true);
    });
}
```

### Local Scope

```php
public function scopePopular($query, int $minViews = 100)
{
    return $query->where('views_count', '>=', $minViews);
}

// Usage: Product::popular()->get();
// Usage: Product::popular(500)->get();
```

## Accessors & Mutators (Modern Syntax)

```php
use Illuminate\Database\Eloquent\Casts\Attribute;

protected function name(): Attribute
{
    return Attribute::make(
        get: fn (string $value) => ucfirst($value),
        set: fn (string $value) => strtolower($value),
    );
}

protected function price(): Attribute
{
    return Attribute::make(
        get: fn ($value) => $value / 100, // Store in cents
        set: fn ($value) => $value * 100,
    );
}
```

## Events

```php
protected static function booted(): void
{
    static::creating(function ($product) {
        $product->slug = str($product->name)->slug();
    });

    static::updating(function ($product) {
        if ($product->isDirty('name')) {
            $product->slug = str($product->name)->slug();
        }
    });
}
```

## Factories

```php
// database/factories/ProductFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'slug' => fake()->slug(),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 1000),
            'stock' => fake()->numberBetween(0, 100),
            'is_active' => fake()->boolean(80),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}
```

## Best Practices

1. **Mass Assignment**: Always protect against mass assignment
2. **Hidden Fields**: Hide sensitive fields from JSON
3. **Timestamps**: Use timestamps unless specific reason not to
4. **Soft Deletes**: Use for recoverable data
5. **Observers**: Extract complex event logic to Observers
