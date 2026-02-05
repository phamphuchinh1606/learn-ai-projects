<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    // Override generic all to sort by latest
    public function all(): Collection
    {
        return $this->model->latest()->get();
    }

    // find, create, update, delete are inherited from BaseRepository


    public function findByStatus(string $status): Collection
    {
        return $this->model
            ->where('status', $status)
            ->latest()
            ->get();
    }

    public function search(string $keyword): Collection
    {
        return $this->model
            ->where('name', 'like', "%{$keyword}%")
            ->orWhere('description', 'like', "%{$keyword}%")
            ->latest()
            ->get();
    }
}