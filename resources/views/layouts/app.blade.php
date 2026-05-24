<!doctype html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Petshop Cashier')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        surface: '#f7f9fb',
                        'surface-container-lowest': '#ffffff',
                        'surface-container-low': '#f2f4f6',
                        'surface-container': '#eceef0',
                        'surface-variant': '#e0e3e5',
                        'outline-variant': '#bbcac5',
                        outline: '#6c7a76',
                        primary: '#006b5d',
                        'primary-container': '#30cfb7',
                        'on-primary': '#ffffff',
                        'on-primary-container': '#005448',
                        'on-surface': '#191c1e',
                        'on-surface-variant': '#3c4a46',
                        secondary: '#626200',
                        'secondary-container': '#e7e700',
                        'on-secondary-container': '#666600',
                        tertiary: '#006b5e',
                        'tertiary-fixed': '#9cf2e1',
                        error: '#ba1a1a',
                        'error-container': '#ffdad6',
                        'inverse-surface': '#2d3133',
                        'inverse-on-surface': '#eff1f3',
                    },
                    fontFamily: {
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: Inter, system-ui, sans-serif; background: #f7f9fb; color: #191c1e; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; line-height: 1; }
        .material-symbols-filled { font-variation-settings: 'FILL' 1, 'wght' 500, 'GRAD' 0, 'opsz' 24; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #bbcac5; border-radius: 999px; }
        .glass-effect { backdrop-filter: blur(10px); background: rgba(255, 255, 255, .82); }
        .btn-primary { --bs-btn-bg: #006b5d; --bs-btn-border-color: #006b5d; --bs-btn-hover-bg: #005448; --bs-btn-hover-border-color: #005448; }
        .text-primary { color: #006b5d !important; }
        .bg-primary-soft { background: #dff8f3; }
        .stat-card, .panel { background: #fff; border: 1px solid #bbcac5; border-radius: 12px; box-shadow: 0 10px 30px rgba(15, 23, 42, .05); }
        .table > :not(caption) > * > * { padding: .9rem .75rem; }
        @media print {
            .admin-sidebar, .admin-topbar, .no-print { display: none !important; }
            .admin-main { margin-left: 0 !important; }
            body { background: #fff; }
            .panel { box-shadow: none; border: none; }
        }
    </style>
</head>
<body class="@yield('body_class', 'min-h-screen bg-surface')">
    @auth
        <aside id="sidebar" class="admin-sidebar fixed left-0 top-0 z-30 flex h-screen w-[280px] -translate-x-full flex-col border-r border-outline-variant bg-surface-container-lowest p-4 transition-transform lg:translate-x-0">
            <div class="mb-8 px-2">
                <h1 class="font-display text-2xl font-bold text-primary">Petshop Cashier</h1>
                <p class="font-mono text-sm text-on-surface-variant/70">Terminal #01</p>
            </div>

            <a href="{{ route('transactions.create') }}" class="mb-6 flex w-full items-center justify-center gap-2 rounded-lg bg-primary-container py-3 font-semibold text-on-primary-container no-underline transition-transform active:scale-95">
                <span class="material-symbols-outlined">add_shopping_cart</span>
                New Sale
            </a>

            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 rounded-lg px-4 py-3 font-mono text-sm no-underline duration-200 {{ request()->routeIs('dashboard') ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-variant' }}" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('dashboard') ? 'material-symbols-filled' : '' }}">dashboard</span>
                    Dashboard
                </a>
                <a class="flex items-center gap-3 rounded-lg px-4 py-3 font-mono text-sm no-underline duration-200 {{ request()->routeIs('products.*') ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-variant' }}" href="{{ route('products.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('products.*') ? 'material-symbols-filled' : '' }}">inventory_2</span>
                    Product Management
                </a>
                <a class="flex items-center gap-3 rounded-lg px-4 py-3 font-mono text-sm no-underline duration-200 {{ request()->routeIs('transactions.create') ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-variant' }}" href="{{ route('transactions.create') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('transactions.create') ? 'material-symbols-filled' : '' }}">point_of_sale</span>
                    Cashier Transaction
                </a>
                <a class="flex items-center gap-3 rounded-lg px-4 py-3 font-mono text-sm no-underline duration-200 {{ request()->routeIs('transactions.index', 'transactions.show', 'transactions.receipt') ? 'bg-primary-container text-on-primary-container font-bold' : 'text-on-surface-variant hover:bg-surface-variant' }}" href="{{ route('transactions.index') }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('transactions.index', 'transactions.show', 'transactions.receipt') ? 'material-symbols-filled' : '' }}">receipt_long</span>
                    Transaction History
                </a>
            </nav>

            <div class="mt-auto space-y-2 border-t border-outline-variant pt-6">
                <div class="flex items-center gap-3 rounded-lg px-4 py-3 text-on-surface-variant">
                    <span class="material-symbols-outlined text-primary">account_circle</span>
                    <div class="min-w-0 flex-1">
                        <p class="mb-0 truncate font-mono text-sm">{{ auth()->user()->name }}</p>
                        <p class="mb-0 truncate text-xs text-outline">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-error" type="submit" title="Logout">
                            <span class="material-symbols-outlined">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="sidebarBackdrop" class="admin-sidebar fixed inset-0 z-20 hidden bg-black/30 lg:hidden"></div>
    @endauth

    <main class="{{ auth()->check() ? 'admin-main min-h-screen lg:ml-[280px]' : '' }}">
        @auth
            <header class="admin-topbar sticky top-0 z-10 flex h-16 items-center justify-between border-b border-outline-variant bg-surface px-4 lg:px-6">
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <button id="sidebarToggle" class="rounded-full p-2 text-on-surface-variant hover:bg-surface-variant lg:hidden" type="button">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <div class="relative hidden w-full max-w-xl sm:block">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                        <input id="globalSearch" class="w-full rounded-full border-0 bg-surface-container-low py-2 pl-10 pr-4 text-sm outline-none focus:ring-2 focus:ring-primary" placeholder="Search products (F1) or scan barcode..." type="text">
                    </div>
                    <div class="sm:hidden">
                        <h2 class="mb-0 font-display text-lg font-bold text-on-surface">@yield('page_title', 'Petshop Cashier')</h2>
                    </div>
                </div>

                <div class="ml-4 flex items-center gap-3">
                    <button class="rounded-full p-2 text-on-surface-variant transition-colors hover:bg-primary-container/10" type="button">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <button class="rounded-full p-2 text-on-surface-variant transition-colors hover:bg-primary-container/10" type="button">
                        <span class="material-symbols-outlined">help</span>
                    </button>
                    <div class="mx-1 hidden h-8 w-px bg-outline-variant md:block"></div>
                    <div class="hidden items-center gap-2 md:flex">
                        <span class="material-symbols-outlined text-primary">account_circle</span>
                        <span class="font-mono text-sm font-bold">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>
        @endauth

        <div class="@yield('content_wrapper_class', auth()->check() ? 'p-4 lg:p-6' : '')">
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
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            sidebar?.classList.toggle('-translate-x-full');
            backdrop?.classList.toggle('hidden');
        });
        backdrop?.addEventListener('click', () => {
            sidebar?.classList.add('-translate-x-full');
            backdrop?.classList.add('hidden');
        });
        window.addEventListener('keydown', (event) => {
            if (event.key === 'F1') {
                event.preventDefault();
                document.getElementById('productSearch')?.focus();
                document.getElementById('globalSearch')?.focus();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
