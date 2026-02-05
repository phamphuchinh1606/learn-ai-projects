@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="login-card">
    <div class="login-header">
        <h1>🚀 Laravel 12</h1>
        <p>Welcome back! Please login to your account</p>
    </div>

    @if ($errors->any())
    <x-alert type="error">
        {{ $errors->first() }}
    </x-alert>
    @endif

    @if (session('success'))
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="login-form">
        @csrf

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="form-input @error('email') input-error @enderror" placeholder="user01@example.com" required
                autofocus>
            @error('email')
            <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                class="form-input @error('password') input-error @enderror" placeholder="Enter your password" required>
            @error('password')
            <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>

    <div class="test-credentials">
        <p><strong>Test Account:</strong></p>
        <p>Email: <span class="credentials">user01@example.com</span></p>
        <p>Password: <span class="credentials">user01</span></p>
    </div>
</div>
@endsection

@push('styles')
<style>
    .login-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        padding: 40px;
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .login-header h1 {
        color: #333;
        font-size: 28px;
        margin-bottom: 8px;
    }

    .login-header p {
        color: #666;
        font-size: 14px;
    }

    .login-form {
        margin-bottom: 24px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .input-error {
        border-color: #e53e3e !important;
        background: #fff5f5 !important;
    }

    .field-error {
        color: #e53e3e;
        font-size: 13px;
        margin-top: 6px;
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .test-credentials {
        padding: 16px;
        background: #f0f4ff;
        border-radius: 8px;
        border: 1px solid #d0d9ff;
    }

    .test-credentials p {
        color: #4a5568;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .test-credentials p:last-child {
        margin-bottom: 0;
    }

    .test-credentials .credentials {
        font-family: 'Courier New', monospace;
        color: #2d3748;
        font-weight: 600;
        background: white;
        padding: 4px 8px;
        border-radius: 4px;
        display: inline-block;
    }
</style>
@endpush