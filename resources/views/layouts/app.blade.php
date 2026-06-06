<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce') - TokoKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-soft: #f4f8fb;
            --ink: #0f172a;
            --brand: #0ea5a4;
            --brand-dark: #0b7a79;
            --card-border: #e5edf3;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background:
                radial-gradient(circle at 100% 0%, #dff4ff 0%, rgba(223, 244, 255, 0) 45%),
                radial-gradient(circle at 0% 100%, #d6fff6 0%, rgba(214, 255, 246, 0) 42%),
                var(--bg-soft);
            color: var(--ink);
            min-height: 100vh;
        }

        .topbar {
            backdrop-filter: blur(8px);
            background: rgba(8, 25, 40, 0.92);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .glass-card {
            border: 1px solid var(--card-border);
            border-radius: 1rem;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
            background: #fff;
        }

        .btn-brand {
            background: linear-gradient(135deg, var(--brand), #14b8a6);
            border: 0;
            color: #fff;
        }

        .btn-brand:hover {
            background: linear-gradient(135deg, var(--brand-dark), #0ea5a4);
            color: #fff;
        }

        .fade-up {
            animation: fadeUp 0.45s ease-out;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark topbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('products.index') }}">TokoKu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.index') }}">Produk</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                Keranjang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">Pesanan Saya</a>
                        </li>
                        <li class="nav-item">
                            <span class="nav-link">{{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-sm btn-brand px-3 mt-1 mt-lg-0" href="{{ route('admin.login') }}">Admin Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 pb-5 fade-up">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show glass-card">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show glass-card">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
