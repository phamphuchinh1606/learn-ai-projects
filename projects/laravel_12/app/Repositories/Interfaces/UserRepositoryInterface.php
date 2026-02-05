<?php

declare(strict_types=1);

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    /**
     * Find user by email address
     */
    public function findByEmail(string $email): ?User;

    /**
     * Find user by ID
     */
    public function find(int $userId): ?User;

    /**
     * Create a new user
     * 
     * @param array{name: string, email: string, password: string, email_verified_at?: \DateTime|null} $userData
     */
    public function create(array $userData): User;
}