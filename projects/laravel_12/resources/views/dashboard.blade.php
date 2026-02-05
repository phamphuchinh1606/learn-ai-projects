@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    @if (session('success'))
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>
    @endif

    <div class="welcome-card">
        <h2>Welcome back, {{ $user->name }}! 👋</h2>
        <p>You are successfully logged in to your Laravel 12 application</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #dbeafe;">📊</div>
            <div class="stat-label">Laravel Version</div>
            <div class="stat-value">{{ app()->version() }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #fce7f3;">🐘</div>
            <div class="stat-label">PHP Version</div>
            <div class="stat-value">{{ PHP_VERSION }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #d1fae5;">✨</div>
            <div class="stat-label">Status</div>
            <div class="stat-value">Active</div>
        </div>
    </div>

    <div class="info-section">
        <h3>Account Information</h3>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Full Name:</span>
                <span class="info-value">{{ $user->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Account Created:</span>
                <span class="info-value">{{ $user->created_at->format('F d, Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Last Updated:</span>
                <span class="info-value">{{ $user->updated_at->diffForHumans() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 24px;
    }

    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        margin-bottom: 32px;
        animation: slideIn 0.6s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .welcome-card h2 {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .welcome-card p {
        font-size: 16px;
        opacity: 0.9;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        animation: fadeIn 0.6s ease-out backwards;
    }

    .stat-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .stat-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .stat-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }

    .stat-label {
        color: #666;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .stat-value {
        color: #333;
        font-size: 28px;
        font-weight: 700;
    }

    .info-section {
        background: white;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .info-section h3 {
        color: #333;
        font-size: 20px;
        margin-bottom: 20px;
    }

    .info-grid {
        display: grid;
        gap: 16px;
    }

    .info-item {
        display: flex;
        padding: 16px;
        background: #f8fafc;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .info-item:hover {
        background: #f1f5f9;
    }

    .info-label {
        font-weight: 600;
        color: #666;
        min-width: 150px;
    }

    .info-value {
        color: #333;
    }

    @media (max-width: 768px) {
        .container {
            padding: 20px 16px;
        }

        .welcome-card {
            padding: 24px;
        }

        .welcome-card h2 {
            font-size: 24px;
        }

        .info-item {
            flex-direction: column;
            gap: 8px;
        }

        .info-label {
            min-width: auto;
        }
    }
</style>
@endpush