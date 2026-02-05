<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\Interfaces\AuthServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthServiceInterface $authService
    ) {}

    /**
     * Show the login form
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $result = $this->authService->login($request->validated());

        if (!$result['success']) {
            return back()
                ->withErrors(['email' => $result['message']])
                ->withInput($request->only('email'));
        }

        // Regenerate session to prevent session fixation
        $request->session()->regenerate();

        return redirect()->intended('/dashboard')
            ->with('success', 'Welcome back, ' . $result['user']->name);
    }

    /**
     * Handle logout request
     */
    public function logout(): RedirectResponse
    {
        $this->authService->logout();

        return redirect('/login')
            ->with('success', 'You have been logged out successfully');
    }

    /**
     * Show dashboard (protected page)
     */
    public function dashboard(): View
    {
        $user = $this->authService->getCurrentUser();
        
        return view('dashboard', compact('user'));
    }
}