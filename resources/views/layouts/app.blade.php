<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Petshop Cashier')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #006b5d; --primary-soft: #dff8f3; --surface: #f6f8fb; --ink: #1f2937; }
        body { font-family: Inter, system-ui, sans-serif; background: var(--surface); color: var(--ink); }
        .sidebar { width: 280px; background: #ffffff; border-right: 1px solid #e5e7eb; min-height: 100vh; position: fixed; inset: 0 auto 0 0; z-index: 1020; }
        .content { margin-left: 280px; min-height: 100vh; }
        .brand-mark { width: 42px; height: 42px; display: grid; place-items: center; background: var(--primary-soft); color: var(--primary); border-radius: 12px; font-weight: 800; }
        .nav-link { color: #52615d; border-radius: 12px; font-weight: 600; padding: .75rem 1rem; }
        .nav-link.active, .nav-link:hover { background: var(--primary-soft); color: var(--primary); }
        .topbar { background: rgba(255,255,255,.9); backdrop-filter: blur(12px); border-bottom: 1px solid #e5e7eb; position: sticky; top: 0; z-index: 1010; }
        .stat-card, .panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 10px 30px rgba(15, 23, 42, .05); }
        .btn-primary { --bs-btn-bg: var(--primary); --bs-btn-border-color: var(--primary); --bs-btn-hover-bg: #005448; --bs-btn-hover-border-color: #005448; }
        .text-primary { color: var(--primary) !important; }
        .bg-primary-soft { background: var(--primary-soft); }
        .table > :not(caption) > * > * { padding: .9rem .75rem; }
        .product-card { cursor: pointer; transition: .2s ease; }
        .product-card:hover { transform: translateY(-2px); border-color: var(--primary); }
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); transition: .2s ease; }
            .sidebar.show { transform: translateX(0); box-shadow: 0 20px 60px rgba(15,23,42,.2); }
            .content { margin-left: 0; }
        }
        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .content { margin-left: 0; }
            body { background: #fff; }
            .panel { box-shadow: none; border: none; }
        }
    </style>
</head>
<body>
    @auth
        <aside class="sidebar p-3" id="sidebar">
            <div class="d-flex align-items-center gap-3 mb-4 px-2">
                <div class="brand-mark">PC</div>
                <div>
                    <div class="fw-bold fs-5">Petshop Cashier</div>
                    <div class="small text-secondary">Admin Terminal</div>
                </div>
            </div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">CRUD Produk</a>
                <a class="nav-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}" href="{{ route('transactions.create') }}">Transaksi Kasir</a>
                <a class="nav-link {{ request()->routeIs('transactions.index', 'transactions.show', 'transactions.receipt') ? 'active' : '' }}" href="{{ route('transactions.index') }}">Riwayat Transaksi</a>
            </nav>
            <div class="mt-auto position-absolute bottom-0 start-0 end-0 p-3 border-top">
                <div class="small text-secondary mb-2">Login sebagai</div>
                <div class="fw-semibold mb-3">{{ auth()->user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger w-100" type="submit">Logout</button>
                </form>
            </div>
        </aside>
    @endauth

    <main class="{{ auth()->check() ? 'content' : '' }}">
        @auth
            <header class="topbar px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button">Menu</button>
                    <div>
                        <h1 class="h4 fw-bold mb-0">@yield('page_title', 'Petshop Cashier')</h1>
                        <div class="small text-secondary">@yield('page_subtitle', 'Kelola transaksi dan produk petshop')</div>
                    </div>
                </div>
                <div class="d-none d-md-flex align-items-center gap-2">
                    <span class="badge rounded-pill bg-primary-soft text-primary px-3 py-2">Online</span>
                    <span class="small text-secondary">{{ now()->format('d M Y') }}</span>
                </div>
            </header>
        @endauth

        <div class="{{ auth()->check() ? 'p-3 p-lg-4' : '' }}">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.getElementById('sidebar')?.classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>
