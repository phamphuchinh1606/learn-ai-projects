<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Interfaces\AuthServiceInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    /**
     * Attempt to authenticate user with credentials
     * 
     * @param array{email: string, password: string} $credentials
     * @return array{success: bool, user: User|null, token: string|null, message: string}
     */
    public function login(array $credentials): array
    {
        // Find user by email via Repository (NOT Model)
        $user = $this->userRepository->findByEmail($credentials['email']);

        // Check if user exists and password is correct
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return [
                'success' => false,
                'user' => null,
                'token' => null,
                'message' => 'Invalid credentials',
            ];
        }

        // Authenticate user in session
        Auth::login($user, remember: true);

        // Generate token for API (if using Sanctum)
        // $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'success' => true,
            'user' => $user,
            'token' => null, // Set token if using API
            'message' => 'Login successful',
        ];
    }

    /**
     * Logout the authenticated user
     */
    public function logout(): bool
    {
        Auth::logout();
        
        // Invalidate session
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return true;
    }

    /**
     * Get the currently authenticated user
     */
    public function getCurrentUser(): ?User
    {
        return Auth::user();
    }
}