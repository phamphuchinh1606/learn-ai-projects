<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Services\Interfaces\ProductServiceInterface;
use Illuminate\Database\Eloquent\Collection;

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

    public function createProduct(array $productData): Product
    {
        // Business logic: Set default status if not provided
        if (!isset($productData['status'])) {
            $productData['status'] = 'active';
        }

        // Business logic: Ensure quantity is non-negative
        if (isset($productData['quantity']) && $productData['quantity'] < 0) {
            $productData['quantity'] = 0;
        }

        return $this->productRepository->create($productData);
    }

    public function updateProduct(int $id, array $productData): bool
    {
        // Business logic: Ensure quantity is non-negative
        if (isset($productData['quantity']) && $productData['quantity'] < 0) {
            $productData['quantity'] = 0;
        }

        return $this->productRepository->update($id, $productData);
    }

    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }

    public function getActiveProducts(): Collection
    {
        return $this->productRepository->findByStatus('active');
    }

    public function searchProducts(string $keyword): Collection
    {
        return $this->productRepository->search($keyword);
    }
}