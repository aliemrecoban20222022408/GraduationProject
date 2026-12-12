<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — {{ config('app.name', 'Electro') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <style>
        :root {
            --admin-sidebar-width: 260px;
            --admin-header-height: 64px;
            --admin-bg: #f3f4f6;
            --admin-surface: #ffffff;
            --admin-ink: #1f2937;
            --admin-muted: #6b7280;
            --admin-border: #e5e7eb;
            --admin-accent: #f28b00;
            --admin-sidebar: #1e293b;
            --admin-sidebar-hover: #334155;
            --admin-sidebar-active: #f28b00;
        }

        * {
            box-sizing: border-box;
        }

        body.admin-body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Open Sans', sans-serif;
            background: var(--admin-bg);
            color: var(--admin-ink);
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--admin-sidebar-width);
            background: var(--admin-sidebar);
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform 0.25s ease;
        }

        .admin-sidebar__brand {
            height: var(--admin-header-height);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            font-weight: 700;
            letter-spacing: 0.02em;
            flex-shrink: 0;
        }

        .admin-sidebar__brand img {
            height: 40px;
            width: auto;
        }

        .admin-sidebar__nav {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .admin-sidebar__link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            font-size: 0.925rem;
            font-weight: 500;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .admin-sidebar__link i {
            width: 1.25rem;
            text-align: center;
            opacity: 0.9;
        }

        .admin-sidebar__link:hover {
            background: var(--admin-sidebar-hover);
            color: #fff;
        }

        .admin-sidebar__link.is-active,
        .admin-sidebar__link:focus-visible {
            background: var(--admin-sidebar-active);
            color: #fff;
        }

        .admin-sidebar__toggle {
            width: 100%;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
        }

        .admin-sidebar__chevron {
            width: auto;
            margin-left: auto;
            font-size: 0.75rem;
            transition: transform 0.15s ease;
        }

        .admin-sidebar__group.is-open .admin-sidebar__chevron {
            transform: rotate(180deg);
        }

        .admin-sidebar__submenu {
            display: none;
            flex-direction: column;
            gap: 0.15rem;
            margin: 0.15rem 0 0.35rem;
            padding-left: 2.35rem;
        }

        .admin-sidebar__group.is-open .admin-sidebar__submenu {
            display: flex;
        }

        .admin-sidebar__sublink {
            display: block;
            padding: 0.45rem 0.75rem;
            border-radius: 0.4rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            font-size: 0.875rem;
        }

        .admin-sidebar__sublink:hover,
        .admin-sidebar__sublink.is-active {
            background: var(--admin-sidebar-hover);
            color: #fff;
        }

        .admin-main {
            flex: 1;
            margin-left: var(--admin-sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
        }

        .admin-header {
            height: var(--admin-header-height);
            background: var(--admin-surface);
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .admin-header__title {
            margin: 0;
            font-size: 1.125rem;
            font-weight: 700;
        }

        .admin-header__meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--admin-muted);
            font-size: 0.875rem;
        }

        .admin-header__toggle {
            display: none;
            border: 1px solid var(--admin-border);
            background: var(--admin-surface);
            color: var(--admin-ink);
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .admin-content {
            flex: 1;
            padding: 1.5rem;
        }

        .admin-footer {
            border-top: 1px solid var(--admin-border);
            background: var(--admin-surface);
            color: var(--admin-muted);
            font-size: 0.875rem;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .admin-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1035;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-shell.sidebar-open .admin-sidebar {
                transform: translateX(0);
            }

            .admin-shell.sidebar-open .admin-overlay {
                display: block;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-header__toggle {
                display: inline-flex;
            }
        }
    </style>

    @stack('styles')
</head>
<body class="admin-body">
<div class="admin-shell" id="adminShell">
    <div class="admin-overlay" id="adminOverlay" aria-hidden="true"></div>

    <aside class="admin-sidebar" aria-label="Admin side menu">
        <div class="admin-sidebar__brand">
            <img src="{{ asset('img/intergsm-logo.png') }}" alt="Inter GSM">
            <span>Admin Panel</span>
        </div>

        <nav class="admin-sidebar__nav">
            <a href="{{ route('admin.homepage') }}" class="admin-sidebar__link {{ request()->routeIs('admin.homepage') ? 'is-active' : '' }}">
                <i class="fas fa-home"></i>
                <span>Homepage</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Categories</span>
            </a>
            <a href="{{ route('admin.product.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.product.*') ? 'is-active' : '' }}">
                <i class="fas fa-box"></i>
                <span>Products</span>
            </a>
            <a href="{{ route('admin.comments.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.comments.*') ? 'is-active' : '' }}">
                <i class="fas fa-star"></i>
                <span>Reviews</span>
            </a>
            <div class="admin-sidebar__group {{ request()->routeIs('admin.orders.*') ? 'is-open' : '' }}" id="ordersMenu">
                <button type="button" class="admin-sidebar__link admin-sidebar__toggle {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" id="ordersMenuToggle">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                    <i class="fas fa-chevron-down admin-sidebar__chevron"></i>
                </button>
                <div class="admin-sidebar__submenu">
                    <a href="{{ route('admin.orders.index') }}" class="admin-sidebar__sublink {{ request()->routeIs('admin.orders.index') && ! request()->filled('status') ? 'is-active' : '' }}">All Orders</a>
                    @foreach (\App\Models\Order::STATUSES as $orderStatus)
                        <a href="{{ route('admin.orders.index', ['status' => $orderStatus]) }}" class="admin-sidebar__sublink {{ request('status') === $orderStatus ? 'is-active' : '' }}">{{ $orderStatus }}</a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}">
                <i class="fas fa-envelope"></i>
                <span>Contact Messages</span>
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.faqs.*') ? 'is-active' : '' }}">
                <i class="fas fa-question-circle"></i>
                <span>FAQ</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Setting</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="admin-sidebar__link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>

        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-header">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="admin-header__toggle" id="adminMenuToggle" aria-label="Toggle side menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="admin-header__title">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="admin-header__meta">
                <span><i class="far fa-user-circle me-1"></i> Admin</span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

        @section('footer')
            @include('admin.footer')
        @show
    </div>
</div>


<script>
    (function () {
        const shell = document.getElementById('adminShell');
        const toggle = document.getElementById('adminMenuToggle');
        const overlay = document.getElementById('adminOverlay');

        if (!shell || !toggle || !overlay) {
            return;
        }

        const closeSidebar = () => shell.classList.remove('sidebar-open');
        const toggleSidebar = () => shell.classList.toggle('sidebar-open');

        toggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', closeSidebar);

        const ordersToggle = document.getElementById('ordersMenuToggle');
        const ordersMenu = document.getElementById('ordersMenu');

        if (ordersToggle && ordersMenu) {
            ordersToggle.addEventListener('click', () => ordersMenu.classList.toggle('is-open'));
        }
    })();
</script>

@stack('scripts')
</body>
</html>
