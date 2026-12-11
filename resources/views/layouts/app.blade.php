<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Adopsi Hewan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        :root {
            --g-900: #14532d;
            --g-700: #15803d;
            --g-600: #16a34a;
            --g-500: #22c55e;
            --g-200: #bbf7d0;
            --g-100: #dcfce7;
            --g-50: #f0fdf4;
        }
        body { font-family: 'Poppins', sans-serif; background: #fff; color: #1f2937; }
        a { color: var(--g-600); }
        a:hover { color: var(--g-700); }

        /* Navbar */
        .navbar-green { background: #fff; border-bottom: 1px solid var(--g-100); box-shadow: 0 2px 12px rgba(22,163,74,.08); }
        .navbar-green .navbar-brand { color: var(--g-700); font-weight: 700; }
        .navbar-green .nav-link { color: #374151; font-weight: 500; }
        .navbar-green .nav-link:hover { color: var(--g-600); }
        .user-chip { background: var(--g-50); color: var(--g-700); border-radius: 50px; padding: .3rem .9rem; font-size: .9rem; font-weight: 500; }

        /* Tombol */
        .btn-green { background: var(--g-600); border: 2px solid var(--g-600); color: #fff; border-radius: 50px; font-weight: 600; padding: .45rem 1.3rem; }
        .btn-green:hover { background: var(--g-700); border-color: var(--g-700); color: #fff; }
        .btn-outline-green { background: #fff; border: 2px solid var(--g-600); color: var(--g-600); border-radius: 50px; font-weight: 600; padding: .45rem 1.3rem; }
        .btn-outline-green:hover { background: var(--g-600); color: #fff; }

        /* Hero */
        .hero { background: linear-gradient(135deg, var(--g-50) 0%, #fff 70%); padding: 70px 0 50px; border-bottom: 1px solid var(--g-100); }
        .hero h1 { color: var(--g-900); font-weight: 700; line-height: 1.2; }
        .hero h1 span { color: var(--g-600); }
        .hero-art { width: 280px; height: 280px; border-radius: 50%; background: var(--g-100); display: flex; align-items: center; justify-content: center; font-size: 64px; margin: auto; box-shadow: 0 0 0 18px var(--g-50); }
        .search-box { display: flex; max-width: 480px; background: #fff; border: 1px solid var(--g-200); border-radius: 50px; padding: 5px; box-shadow: 0 4px 16px rgba(22,163,74,.12); }
        .search-box input { flex: 1; border: 0; outline: 0; padding: 0 18px; background: transparent; }

        /* Label kecil */
        .pill { display: inline-block; padding: .35em .85em; border-radius: 50px; font-size: .78rem; font-weight: 600; }
        .pill-green { background: var(--g-100); color: var(--g-700); }
        .pill-wait { background: #fef9c3; color: #854d0e; }
        .pill-ok { background: var(--g-100); color: var(--g-700); }
        .pill-no { background: #fee2e2; color: #991b1b; }
        .pill-gray { background: #f3f4f6; color: #4b5563; }

        /* Filter kategori */
        .chip { display: inline-block; padding: .4rem 1.1rem; margin: 0 .25rem .5rem 0; border-radius: 50px; border: 1px solid var(--g-200); background: #fff; color: #374151; font-weight: 500; font-size: .9rem; }
        .chip:hover { background: var(--g-50); color: var(--g-700); text-decoration: none; }
        .chip.active { background: var(--g-600); border-color: var(--g-600); color: #fff; }

        /* Kartu hewan */
        .pet-card { border: 1px solid var(--g-100); border-radius: 18px; overflow: hidden; background: #fff; box-shadow: 0 2px 10px rgba(22,163,74,.06); transition: transform .2s, box-shadow .2s; }
        .pet-card:hover { transform: translateY(-5px); box-shadow: 0 12px 28px rgba(22,163,74,.18); }
        .pet-img { height: 200px; object-fit: cover; width: 100%; }
        .pet-placeholder { height: 200px; display: flex; align-items: center; justify-content: center; font-size: 64px; background: linear-gradient(135deg, var(--g-50), var(--g-100)); }
        .pet-placeholder-lg { height: 380px; display: flex; align-items: center; justify-content: center; font-size: 120px; background: linear-gradient(135deg, var(--g-50), var(--g-100)); border-radius: 20px; }
        .pet-img-lg { width: 100%; max-height: 440px; object-fit: cover; border-radius: 20px; }

        /* Kartu umum, form, tabel */
        .box { background: #fff; border: 1px solid var(--g-100); border-radius: 18px; box-shadow: 0 4px 18px rgba(22,163,74,.08); }
        .form-control { border-radius: 10px; border-color: #d1d5db; }
        .form-control:focus { border-color: var(--g-500); box-shadow: 0 0 0 .2rem rgba(34,197,94,.2); }
        .table-green thead th { background: var(--g-50); color: var(--g-700); border-bottom: 2px solid var(--g-200); border-top: 0; font-weight: 600; }
        .auth-head { background: linear-gradient(135deg, var(--g-600), var(--g-500)); color: #fff; padding: 28px; text-align: center; border-radius: 18px 18px 0 0; }

        footer.site-footer { background: var(--g-900); color: #d1fae5; padding: 28px 0; margin-top: 60px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light navbar-green sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🐾 Adopsi Hewan</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ml-auto align-items-md-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('adoptions.mine') }}">Adopsi Saya</a></li>
                    @endif
                    <li class="nav-item ml-md-3"><span class="user-chip">👤 {{ auth()->user()->name }}</span></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="form-inline">
                            @csrf
                            <button class="btn btn-outline-green btn-sm ml-md-3">Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-green btn-sm ml-md-2" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if(session('success') || session('error'))
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success mb-0">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-0">{{ session('error') }}</div>
        @endif
    </div>
@endif

@yield('content')

<footer class="site-footer text-center">
    <div class="container">
        <div class="font-weight-bold mb-1">🐾 Sistem Adopsi Hewan</div>
        <small>&copy; {{ date('Y') }} Beri mereka rumah yang penuh kasih.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>