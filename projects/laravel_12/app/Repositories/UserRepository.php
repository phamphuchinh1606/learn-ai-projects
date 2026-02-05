<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly User $model
    ) {}

    /**
     * Find user by email address
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Find user by ID
     */
    public function find(int $userId): ?User
    {
        return $this->model->find($userId);
    }

    /**
     * Create a new user
     * 
     * @param array{name: string, email: string, password: string, email_verified_at?: \DateTime|null} $userData
     */
    public function create(array $userData): User
    {
        return $this->model->create($userData);
    }
}