# ✅ Blade Layout Structure với Filament PHP

## Đã hoàn thành

### 1. **Cài đặt Filament PHP** ✅
```bash
composer require filament/filament:"^3.2"
php artisan filament:install --panels
```

**Package:** Filament v3.3.47  
**Panel ID:** admin  
**Access:** `http://learn.laravel-12.dev/admin`

---

### 2. **Layout Structure** ✅

#### **2 Layouts riêng biệt:**

##### **A. Guest Layout** (`layouts/guest.blade.php`)
**Cho:** Trang chưa đăng nhập (Login, Register, Forgot Password)

**Features:**
- Gradient background
- Centered card layout
- Minimal, clean design
- No navigation/footer

**Sử dụng:**
```blade
<x-layouts.guest>
    <x-slot name="title">Login</x-slot>
    
    <!-- Your content here -->
</x-layouts.guest>
```

##### **B. App Layout** (`layouts/app.blade.php`)
**Cho:** Trang đã đăng nhập (Dashboard, Profile, Settings)

**Features:**
- Navigation bar với user info & logout
- Footer với version info
- Filament integration (`@filamentStyles`, `@filamentScripts`)
- Full-width layout

**Sử dụng:**
```blade
<x-layouts.app>
    <x-slot name="title">Dashboard</x-slot>
    
    <!-- Your content here -->
</x-layouts.app>
```

---

### 3. **Blade Components** ✅

#### **A. Navigation Component** (`components/navigation.blade.php`)
- Logo/Brand
- Menu links
- User info (name, email)
- Logout button
- Responsive mobile menu

**Usage:**
```blade
@include('components.navigation')
```

#### **B. Footer Component** (`components/footer.blade.php`)
- Copyright
- Laravel version
- PHP version

**Usage:**
```blade
@include('components.footer')
```

#### **C. Alert Component** (`components/alert.blade.php`)
**Types:** success, error, warning, info

**Usage:**
```blade
<x-alert type="success">
    Login successful!
</x-alert>

<x-alert type="error">
    Invalid credentials
</x-alert>
```

---

### 4. **Updated Views** ✅

#### **Login Page** (`auth/login.blade.php`)
```blade
<x-layouts.guest>
    <x-slot name="title">Login</x-slot>
    
    <div class="login-card">
        @if (session('success'))
            <x-alert type="success">
                {{ session('success') }}
            </x-alert>
        @endif
        
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <!-- form fields -->
        </form>
    </div>
    
    @push('styles')
        <style>
            /* Page-specific styles */
        </style>
    @endpush
</x-layouts.guest>
```

#### **Dashboard** (`dashboard.blade.php`)
```blade
<x-layouts.app>
    <x-slot name="title">Dashboard</x-slot>
    
    <div class="container">
        @if (session('success'))
            <x-alert type="success">
                {{ session('success') }}
            </x-alert>
        @endif
        
        <div class="welcome-card">
            <!-- Dashboard content -->
        </div>
    </div>
    
    @push('styles')
        <style>
            /* Page-specific styles */
        </style>
    @endpush
</x-layouts.app>
```

---

## File Structure

```
resources/views/
├── layouts/
│   ├── guest.blade.php          # Layout cho chưa đăng nhập
│   └── app.blade.php            # Layout cho đã đăng nhập
├── components/
│   ├── navigation.blade.php     # Nav bar component
│   ├── footer.blade.php         # Footer component
│   └── alert.blade.php          # Alert component
├── auth/
│   └── login.blade.php          # Login page (uses guest layout)
└── dashboard.blade.php          # Dashboard (uses app layout)
```

---

## Layout Features

### Guest Layout
```blade
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=inter..." />
    
    <!-- Base styles -->
    <style>/* Gradient background, centered layout */</style>
    
    @stack('styles')  <!-- Page-specific styles -->
</head>
<body>
    <div class="guest-container">
        {{ $slot }}  <!-- Content slot -->
    </div>
    
    @stack('scripts')  <!-- Page-specific scripts -->
</body>
</html>
```

### App Layout
```blade
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    
    <!-- Filament styles -->
    @filamentStyles
    @vite('resources/css/app.css')
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @include('components.navigation')
    
    <!-- Main content -->
    <main>
        {{ $slot }}
    </main>
    
    <!-- Footer -->
    @include('components.footer')
    
    <!-- Filament scripts -->
    @filamentScripts
    @vite('resources/js/app.js')
    @stack('scripts')
</body>
</html>
```

---

## Blade Syntax Usage

### 1. **Layout Inheritance**
```blade
{{-- Không sử dụng @extends/@section nữa --}}
{{-- Sử dụng Component syntax --}}

<x-layouts.app>
    <x-slot name="title">Page Title</x-slot>
    
    <!-- Content here -->
</x-layouts.app>
```

### 2. **Named Slots**
```blade
{{-- Set title --}}
<x-slot name="title">Dashboard</x-slot>

{{-- In layout: --}}
<title>{{ $title ?? config('app.name') }}</title>
```

### 3. **Default Slot**
```blade
<x-layouts.app>
    <!-- This goes into {{ $slot }} -->
    <div>Content here</div>
</x-layouts.app>
```

### 4. **Push/Stack (for styles/scripts)**
```blade
{{-- In page: --}}
@push('styles')
    <style>
        .custom-class { color: red; }
    </style>
@endpush

{{-- In layout: --}}
@stack('styles')
```

### 5. **Component Props**
```blade
{{-- Alert component with type prop --}}
<x-alert type="success">
    Message here
</x-alert>

{{-- In component: --}}
@props(['type' => 'info'])
```

### 6. **Include Partials**
```blade
{{-- Include navigation --}}
@include('components.navigation')

{{-- With data --}}
@include('components.card', ['title' => 'Card Title'])
```

---

## Creating New Pages

### For Guest Pages (Login, Register, etc.)

```blade
{{-- resources/views/auth/register.blade.php --}}
<x-layouts.guest>
    <x-slot name="title">Register</x-slot>
    
    <div class="register-card">
        <h2>Create Account</h2>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <!-- Form fields -->
        </form>
    </div>
    
    @push('styles')
        <style>
            .register-card { /* styles */ }
        </style>
    @endpush
</x-layouts.guest>
```

### For Authenticated Pages

```blade
{{-- resources/views/profile.blade.php --}}
<x-layouts.app>
    <x-slot name="title">Profile</x-slot>
    
    <div class="container">
        <h2>User Profile</h2>
        
        <div class="profile-card">
            <!-- Profile content -->
        </div>
    </div>
    
    @push('styles')
        <style>
            .profile-card { /* styles */ }
        </style>
    @endpush
</x-layouts.app>
```

---

## Filament Integration

### Access Filament Admin Panel
```
URL: http://learn.laravel-12.dev/admin
```

### Create Filament User
```bash
docker compose exec php php artisan make:filament-user
```

### Filament Resources
```bash
# Create resource (CRUD)
docker compose exec php php artisan make:filament-resource Product

# Create resource with pages
docker compose exec php php artisan make:filament-resource Product --generate
```

---

## Benefits of This Structure

### 1. **Separation of Concerns**
- Guest pages look completely different from auth pages
- Each layout has its own purpose and styling

### 2. **Reusability**
```blade
{{-- Reuse alert component everywhere --}}
<x-alert type="success">Success message</x-alert>
```

### 3. **Maintainability**
- Change navigation once → affects all auth pages
- Update guest layout → affects all guest pages

### 4. **Blade Components**
- Modern Laravel way
- Type-safe with props
- Clean syntax

### 5. **Scoped Styles**
```blade
@push('styles')
    {{-- Page-specific CSS without conflicts --}}
</style>
@endpush
```

---

## Examples

### Adding New Alert
```blade
@if (session('warning'))
    <x-alert type="warning">
        {{ session('warning') }}
    </x-alert>
@endif
```

### Custom Navigation Link
```blade
{{-- In components/navigation.blade.php --}}
<a href="{{ route('profile') }}" class="nav-link">
    Profile
</a>
```

### New Component
```blade
{{-- resources/views/components/card.blade.php --}}
@props(['title'])

<div class="card">
    <h3>{{ $title }}</h3>
    <div class="card-body">
        {{ $slot }}
    </div>
</div>

{{-- Usage: --}}
<x-card title="Statistics">
    <p>Card content here</p>
</x-card>
```

---

## Testing

### Test Login (Guest Layout)
```
http://learn.laravel-12.dev/login
```

### Test Dashboard (App Layout)
```
http://learn.laravel-12.dev/dashboard
```

### Test Filament Admin
```
http://learn.laravel-12.dev/admin
```

---

## Next Steps

1. **Create more pages** following the layout patterns
2. **Add Filament resources** for CRUD operations
3. **Customize components** as needed
4. **Add middleware** to protect routes

---

## Summary

✅ **Filament PHP installed** (v3.3.47)  
✅ **2 separate layouts** (guest & app)  
✅ **Blade components** (navigation, footer, alert)  
✅ **Login & Dashboard** refactored to use layouts  
✅ **Clean, maintainable structure**  
✅ **Ready for expansion**

**All pages now use proper Blade component syntax và layout inheritance! 🚀**
