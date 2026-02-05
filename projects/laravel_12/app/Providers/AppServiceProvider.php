<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind UserRepository
        $this->app->bind(
            \App\Repositories\Interfaces\UserRepositoryInterface::class ,
            \App\Repositories\UserRepository::class
        );

        // Bind AuthService
        $this->app->bind(
            \App\Services\Interfaces\AuthServiceInterface::class ,
            \App\Services\AuthService::class
        );

        // Bind ProductRepository
        $this->app->bind(
            \App\Repositories\Interfaces\ProductRepositoryInterface::class ,
            \App\Repositories\ProductRepository::class
        );

        // Bind ProductService
        $this->app->bind(
            \App\Services\Interfaces\ProductServiceInterface::class ,
            \App\Services\ProductService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
    //
    }
}