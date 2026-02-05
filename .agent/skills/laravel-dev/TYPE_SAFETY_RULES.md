# Type Safety & Function Standards - Quick Reference

This document summarizes the critical type safety and function standards added to PHP rules.

## 🎯 Core Rules

### 1. Return Type Declaration (MANDATORY)

**ALWAYS** declare return types for every function/method.

```php
// ✅ CORRECT
public function getUser(int $userId): ?User
public function getAllUsers(): Collection
public function deleteUser(int $userId): bool
public function processData(): void

// ❌ WRONG
public function getUser(int $userId) // Missing return type
```

---

### 2. Array Return Documentation (MANDATORY)

When returning arrays, **MUST** document structure with PHPDoc.

```php
/**
 * @return array{
 *     total_users: int,
 *     active_users: int,
 *     average_age: float
 * }
 */
public function getUserStatistics(): array
{
    return [
        'total_users' => $this->userRepository->count(),
        'active_users' => $this->userRepository->countActive(),
        'average_age' => $this->userRepository->averageAge(),
    ];
}
```

**Better**: Use DTOs instead of arrays
```php
readonly class UserStatisticsDto
{
    public function __construct(
        public int $totalUsers,
        public int $activeUsers,
        public float $averageAge
    ) {}
}

public function getUserStatistics(): UserStatisticsDto
```

---

### 3. Meaningful Parameter Names (MANDATORY)

**NEVER** use generic names: `$data`, `$param`, `$arr`, `$val`

```php
// ❌ WRONG
public function create(array $data): User
public function update(int $id, array $param): bool

// ✅ CORRECT
public function createUser(array $userData): User
public function updateUserProfile(int $userId, array $profileAttributes): bool
public function processOrderPayment(
    int $orderId,
    array $paymentDetails,
    string $paymentMethod
): PaymentResult
```

---

### 4. Parameter Type Hints (MANDATORY)

**ALL** parameters **MUST** have explicit type declarations.

```php
// ✅ CORRECT
public function createOrder(
    int $userId,
    array $orderItems,
    string $shippingAddress,
    ?string $couponCode = null
): Order

// ❌ WRONG
public function createOrder($userId, $orderItems, $shippingAddress)
```

---

### 5. Exception Handling Rules (CRITICAL)

**Default**: Don't use try-catch in Service/Repository. Let exceptions bubble up.

**If you must catch:**
1. Re-throw with added context, OR
2. Provide detailed comment explaining business reason

```php
// ✅ CORRECT - No try-catch
public function createUser(array $userData): User
{
    return $this->userRepository->create($userData);
}

// ✅ CORRECT - Catch and re-throw with context
public function createUser(array $userData): User
{
    try {
        return $this->userRepository->create($userData);
    } catch (\Exception $e) {
        throw new UserCreationException(
            "Failed to create user: {$e->getMessage()}",
            previous: $e
        );
    }
}

// ✅ CORRECT - Catch with detailed business reason
public function processPayment(int $orderId, array $paymentData): bool
{
    try {
        $this->paymentGateway->charge($paymentData);
        return true;
    } catch (PaymentGatewayException $e) {
        /**
         * BUSINESS RULE: We catch payment gateway exceptions here because:
         * 1. Payment failures are expected business scenarios
         * 2. We need to mark order as "payment_failed"
         * 3. Customer support needs notification
         * 4. Return false to allow graceful handling
         */
        Log::error('Payment failed', ['order_id' => $orderId]);
        $this->orderRepository->markAsPaymentFailed($orderId);
        return false;
    }
}

// ❌ WRONG - Silent catch
public function createUser(array $userData): ?User
{
    try {
        return $this->userRepository->create($userData);
    } catch (\Exception $e) {
        return null; // Information lost!
    }
}
```

---

## 📋 Updated Forbidden Practices

**NEVER:**

11. Use generic parameter names (`$data`, `$param`, `$arr`)
12. Return undocumented arrays (must have PHPDoc)
13. Omit return type declarations
14. Silent exception catching without re-throw
15. Use try-catch in Service/Repository without justification

---

## ✅ Updated Checklist

**Type Safety:**
- [ ] All functions have explicit return type declarations
- [ ] All parameters have type hints
- [ ] No generic parameter names (`$data`, `$param`)
- [ ] Arrays have PHPDoc documentation
- [ ] Consider DTOs instead of arrays

**Exception Handling:**
- [ ] No silent exception catches
- [ ] Try-catch has clear comments or re-throws
- [ ] Exceptions bubble up to Controller

---

## 📚 Full Documentation

See `.agent/rules/php.md` Section 2.6 for complete details and examples.
