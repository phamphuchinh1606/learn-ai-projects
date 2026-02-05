<?php

declare(strict_types=1);

namespace App\Services\Interfaces;

use App\Models\User;

interface AuthServiceInterface
{
    /**
     * Attempt to authenticate user with credentials
     * 
     * @param array{email: string, password: string} $credentials
     * @return array{success: bool, user: User|null, token: string|null, message: string}
     */
    public function login(array $credentials): array;

    /**
     * Logout the authenticated user
     */
    public function logout(): bool;

    /**
     * Get the currently authenticated user
     */
    public function getCurrentUser(): ?User;
}