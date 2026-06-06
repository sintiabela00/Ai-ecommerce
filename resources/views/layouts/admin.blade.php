<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin TokoKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0b1726;
            --sidebar-hover: #15263a;
            --accent: #f59e0b;
            --paper: #f5f7fb;
            --ink: #0f172a;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: var(--paper);
            color: var(--ink);
        }

        .admin-shell {
            min-height: 100vh;
            display: flex;
        }

        .admin-sidebar {
            width: 260px;
            background: linear-gradient(180deg, #0b1726 0%, #111e31 100%);
            color: #cdd8ea;
            padding: 1rem;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .admin-brand {
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            display: block;
            margin-bottom: 1rem;
        }

        .admin-link {
            display: block;
            color: #cdd8ea;
            text-decoration: none;
            padding: 0.65rem 0.8rem;
            border-radius: 0.7rem;
            margin-bottom: 0.35rem;
            font-weight: 600;
        }

        .admin-link:hover,
        .admin-link.active {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .admin-main {
            flex: 1;
            padding: 1.2rem;
        }

        .admin-topbar {
            background: #fff;
            border-radius: 1rem;
            border: 1px solid #e8edf5;
            padding: 0.8rem 1rem;
            margin-bottom: 1rem;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
        }

        .mobile-sidebar {
            display: none;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                display: none;
            }

            .mobile-sidebar {
                display: block;
            }

            .admin-main {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">Admin TokoKu</a>
            <a class="admin-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="admin-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Produk</a>
            <a class="admin-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Kategori</a>
            <a class="admin-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">Brand</a>
            <a class="admin-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">Pesanan</a>
            <a class="admin-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">Pembayaran</a>
            <a class="admin-link {{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}" href="{{ route('admin.shipments.index') }}">Pengiriman</a>
            <a class="admin-link {{ request()->routeIs('admin.warehouses.*') ? 'active' : '' }}" href="{{ route('admin.warehouses.index') }}">Gudang</a>
            <a class="admin-link {{ request()->routeIs('admin.warehouse-stocks.*') ? 'active' : '' }}" href="{{ route('admin.warehouse-stocks.index') }}">Stok Gudang</a>
        </aside>

        <main class="admin-main">
            <div class="admin-topbar d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-0 fw-bold">@yield('title', 'Dashboard')</h6>
                    <small class="text-muted">Selamat datang, {{ Auth::guard('admin')->user()->name }}</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="mobile-sidebar dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Menu</button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.products.index') }}">Produk</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.brands.index') }}">Brand</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.payments.index') }}">Pembayaran</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.shipments.index') }}">Pengiriman</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.warehouses.index') }}">Gudang</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.warehouse-stocks.index') }}">Stok Gudang</a></li>
                        </ul>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
                    </form>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
