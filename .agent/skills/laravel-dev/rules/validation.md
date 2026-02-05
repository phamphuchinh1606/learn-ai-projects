# Validation Rules

## Principles

1. **FormRequest**: Always use FormRequest classes for validation
2. **Never in Controller**: Don't validate directly in controller methods
3. **Reusable**: Extract common validation rules
4. **Custom Messages**: Provide clear error messages

## Template

```php
<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Or check permissions
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'unique:products,slug'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'is_active' => ['boolean'],
            'tags' => ['array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Product name is required',
            'price.min' => 'Price must be greater than or equal to 0',
            'category_id.exists' => 'Selected category does not exist',
        ];
    }
}
```

## Update Request

```php
class UpdateProductRequest extends FormRequest
{
    public function rules(): array
    {
        $productId = $this->route('product'); // Get ID from route

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'slug' => [
                'sometimes',
                'string',
                Rule::unique('products', 'slug')->ignore($productId)
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'category_id' => ['sometimes', 'exists:categories,id'],
        ];
    }
}
```

## Common Validation Rules

### String Rules
```php
'field' => ['required', 'string', 'min:3', 'max:255']
'email' => ['required', 'email', 'unique:users,email']
'url' => ['required', 'url']
'alpha' => ['required', 'alpha'] // Letters only
'alpha_num' => ['required', 'alpha_num'] // Letters and numbers
```

### Numeric Rules
```php
'age' => ['required', 'integer', 'min:18', 'max:100']
'price' => ['required', 'numeric', 'min:0']
'rating' => ['required', 'integer', 'between:1,5']
```

### Date Rules
```php
'date' => ['required', 'date']
'start_date' => ['required', 'date', 'after:today']
'end_date' => ['required', 'date', 'after:start_date']
'birth_date' => ['required', 'date', 'before:today']
```

### File Rules
```php
'avatar' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048']
'document' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240']
```

### Array Rules
```php
'items' => ['required', 'array', 'min:1']
'items.*.id' => ['required', 'integer', 'exists:products,id']
'items.*.quantity' => ['required', 'integer', 'min:1']
```

## Conditional Validation

```php
public function rules(): array
{
    return [
        'type' => ['required', Rule::in(['physical', 'digital'])],
        'weight' => [
            Rule::requiredIf($this->type === 'physical'),
            'nullable',
            'numeric',
            'min:0'
        ],
    ];
}
```

## Custom Validation Rules

```php
use Illuminate\Validation\Rule;

public function rules(): array
{
    return [
        'status' => [
            'required',
            Rule::in(['draft', 'published', 'archived']),
        ],
    ];
}
```

## Authorization

```php
public function authorize(): bool
{
    // Check if user can create product
    return $this->user()->can('create', Product::class);
}
```

## Prepare for Validation

```php
protected function prepareForValidation(): void
{
    $this->merge([
        'slug' => str($this->name)->slug(),
        'is_active' => $this->boolean('is_active', true),
    ]);
}
```

## After Validation Hook

```php
public function withValidator($validator): void
{
    $validator->after(function ($validator) {
        if ($this->somethingElseIsInvalid()) {
            $validator->errors()->add('field', 'Something is wrong!');
        }
    });
}
```

## Creating FormRequests

```bash
# Store request
docker compose exec php php artisan make:request StoreProductRequest

# Update request
docker compose exec php php artisan make:request UpdateProductRequest
```

## Best Practices

✅ Use FormRequest for all validation
✅ Provide custom error messages
✅ Use `sometimes` for optional fields in update requests
✅ Use `Rule::unique()->ignore()` for update requests
✅ Validate arrays and nested data
✅ Use authorization in FormRequest

❌ Don't validate in Controller methods
❌ Don't repeat validation logic
❌ Don't skip validation
