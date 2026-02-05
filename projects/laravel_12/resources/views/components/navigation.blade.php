<nav class="navbar">
    <div class="navbar-content">
        <div class="navbar-brand">
            <h1>
                <a href="{{ route('dashboard') }}">
                    🚀 Laravel <span class="gradient-text">App</span>
                </a>
            </h1>
        </div>

        <div class="navbar-menu">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('products.index') }}"
                class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                Products
            </a>
        </div>

        <div class="navbar-user">
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-email">{{ Auth::user()->email }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>
</nav>

<style>
    .navbar {
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .navbar-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
    }

    .navbar-brand h1 {
        font-size: 24px;
        color: #333;
    }

    .navbar-brand a {
        text-decoration: none;
        color: inherit;
    }

    .gradient-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .navbar-menu {
        flex: 1;
        display: flex;
        gap: 8px;
    }

    .nav-link {
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        color: #666;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        background: #f0f4ff;
        color: #667eea;
    }

    .nav-link.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .navbar-user {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .user-info {
        text-align: right;
    }

    .user-name {
        font-weight: 600;
        color: #333;
        font-size: 15px;
    }

    .user-email {
        font-size: 13px;
        color: #666;
    }

    .logout-form {
        margin: 0;
    }

    .btn-logout {
        padding: 10px 24px;
        background: #ef4444;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background: #dc2626;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    @media (max-width: 768px) {
        .navbar-content {
            flex-wrap: wrap;
        }

        .navbar-menu {
            order: 3;
            width: 100%;
        }

        .user-info {
            display: none;
        }
    }
</style>