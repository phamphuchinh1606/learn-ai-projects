# Migration Rules

## Principles

1. **Reversible**: Always implement `down()` method
2. **Atomic**: One migration per change
3. **Descriptive Names**: Clear, action-oriented names
4. **Indexes**: Add indexes for foreign keys and frequently queried columns

## Template

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('is_active');
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

## Column Types

| Method | SQL Type | Usage |
|--------|----------|-------|
| `id()` | BIGINT UNSIGNED AUTO_INCREMENT | Primary key |
| `foreignId()` | BIGINT UNSIGNED | Foreign key |
| `string()` | VARCHAR(255) | Text < 255 chars |
| `text()` | TEXT | Long text |
| `integer()` | INT | Whole numbers |
| `decimal(10,2)` | DECIMAL(10,2) | Money/Prices |
| `boolean()` | TINYINT(1) | True/False |
| `timestamp()` | TIMESTAMP | Dates with time |
| `json()` | JSON | JSON data |

## Common Patterns

### Foreign Keys

```php
$table->foreignId('user_id')
    ->constrained()
    ->cascadeOnDelete();

// Custom table name
$table->foreignId('author_id')
    ->constrained('users')
    ->cascadeOnDelete();
```

### Indexes

```php
// Single column
$table->index('email');

// Multiple columns
$table->index(['category_id', 'is_active']);

// Unique
$table->unique('email');
$table->unique(['user_id', 'product_id']);
```

### Nullable & Defaults

```php
$table->string('middle_name')->nullable();
$table->boolean('is_active')->default(true);
$table->integer('views_count')->default(0);
```

## Adding Columns to Existing Table

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('sku')->after('name')->nullable();
        $table->index('sku');
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropIndex(['sku']);
        $table->dropColumn('sku');
    });
}
```

## Dropping Columns

```php
public function up(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->dropColumn(['old_column1', 'old_column2']);
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        $table->string('old_column1')->nullable();
        $table->string('old_column2')->nullable();
    });
}
```

## Pivot Tables (Many-to-Many)

```php
Schema::create('product_tag', function (Blueprint $table) {
    $table->id();
    $table->foreignId('product_id')->constrained()->cascadeOnDelete();
    $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
    $table->integer('order')->default(0);
    $table->timestamps();
    
    $table->unique(['product_id', 'tag_id']);
});
```

## Best Practices

✅ Always implement `down()` method
✅ Use descriptive migration names
✅ Add indexes for foreign keys
✅ Add indexes for frequently queried columns
✅ Use `after()` when adding columns
✅ Use `cascadeOnDelete()` for related records

❌ Don't modify existing migrations (create new ones)
❌ Don't use `dropColumn` without backup
❌ Don't forget indexes on foreign keys
