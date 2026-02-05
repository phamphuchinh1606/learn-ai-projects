<?php

declare(strict_types=1);

namespace App\Services\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

interface ProductServiceInterface
{
    public function getAllProducts(): Collection;

    public function getProductById(int $id): ?Product;

    public function createProduct(array $productData): Product;

    public function updateProduct(int $id, array $productData): bool;

    public function deleteProduct(int $id): bool;

    public function getActiveProducts(): Collection;

    public function searchProducts(string $keyword): Collection;
}