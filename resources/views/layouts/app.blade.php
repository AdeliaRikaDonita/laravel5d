<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AdopsiPet')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --g-900:#14532d; --g-800:#166534; --g-700:#15803d; --g-600:#16a34a; --g-500:#22c55e;
            --g-200:#bbf7d0; --g-100:#dcfce7; --g-50:#f0fdf4;
            --ink:#111827; --muted:#6b7280; --line:#e5e7eb;
        }
        body { font-family:'Plus Jakarta Sans',sans-serif; color:var(--ink); background:#fff; -webkit-font-smoothing:antialiased; }
        h1,h2,h3,h4,h5 { font-weight:800; letter-spacing:-.02em; color:var(--g-900); }
        a { color:var(--g-600); } a:hover { color:var(--g-700); text-decoration:none; }
        .text-muted { color:var(--muted)!important; }

        /* Navbar */
        .navbar-main { background:rgba(255,255,255,.94); backdrop-filter:blur(8px); border-bottom:1px solid var(--line); padding:.7rem 0; }
        .brand { display:flex; align-items:center; font-weight:800; color:var(--g-900)!important; font-size:1.15rem; letter-spacing:-.02em; }
        .brand-icon { width:36px; height:36px; border-radius:10px; background:var(--g-600); color:#fff; display:inline-flex; align-items:center; justify-content:center; margin-right:10px; font-size:15px; }
        .navbar-main .nav-link { color:#374151; font-weight:600; font-size:.92rem; padding:.5rem .9rem!important; border-radius:8px; }
        .navbar-main .nav-link:hover, .navbar-main .nav-link.active { color:var(--g-700); background:var(--g-50); }
        .user-chip { display:inline-flex; align-items:center; background:var(--g-50); color:var(--g-800); border-radius:10px; padding:.4rem .8rem; font-size:.88rem; font-weight:600; }
        .user-chip i { margin-right:.45rem; color:var(--g-600); }

        /* Tombol */
        .btn { font-weight:600; border-radius:10px; }
        .btn-green { background:var(--g-600); border:1px solid var(--g-600); color:#fff; padding:.5rem 1.2rem; }
        .btn-green:hover { background:var(--g-700); border-color:var(--g-700); color:#fff; }
        .btn-outline-green { background:#fff; border:1px solid var(--g-600); color:var(--g-700); }
        .btn-outline-green:hover { background:var(--g-600); color:#fff; }
        .btn-light-green { background:var(--g-50); color:var(--g-700); border:1px solid var(--g-100); }
        .btn-light-green:hover { background:var(--g-100); color:var(--g-800); }

        /* Label status */
        .pill { display:inline-flex; align-items:center; padding:.3em .75em; border-radius:50px; font-size:.75rem; font-weight:700; }
        .pill-green,.pill-success { background:var(--g-100); color:var(--g-800); }
        .pill-warning { background:#fef3c7; color:#92400e; }
        .pill-danger { background:#fee2e2; color:#991b1b; }
        .pill-info { background:#dbeafe; color:#1e40af; }
        .pill-secondary { background:#f3f4f6; color:#4b5563; }

        /* Hero */
        .hero { background:linear-gradient(180deg,var(--g-50) 0%,#fff 100%); padding:72px 0 56px; border-bottom:1px solid var(--g-100); }
        .eyebrow { display:inline-flex; align-items:center; background:#fff; border:1px solid var(--g-200); color:var(--g-800); border-radius:50px; padding:.35rem .9rem; font-size:.8rem; font-weight:700; margin-bottom:1.1rem; }
        .eyebrow i { color:var(--g-600); margin-right:.5rem; }
        .hero h1 { font-size:3rem; line-height:1.12; }
        .hero h1 span { color:var(--g-600); }
        .search-box { display:flex; max-width:500px; background:#fff; border:1px solid var(--g-200); border-radius:14px; padding:6px; box-shadow:0 8px 24px rgba(22,163,74,.10); }
        .search-box i { color:var(--g-600); align-self:center; margin-left:14px; }
        .search-box input { flex:1; border:0; outline:0; padding:0 12px; background:transparent; font-size:.95rem; }
        .steps-card { background:#fff; border:1px solid var(--g-100); border-radius:20px; padding:26px; box-shadow:0 16px 40px rgba(22,163,74,.12); }
        .step { display:flex; align-items:flex-start; padding:12px 0; }
        .step + .step { border-top:1px dashed var(--g-200); }
        .step-no { width:38px; height:38px; flex-shrink:0; border-radius:12px; background:var(--g-100); color:var(--g-700); font-weight:800; display:flex; align-items:center; justify-content:center; margin-right:14px; }
        .step h6 { margin:0 0 2px; font-weight:700; color:var(--g-900); }
        .step p { margin:0; font-size:.85rem; color:var(--muted); }

        /* Filter kategori */
        .chip { display:inline-block; padding:.42rem 1.05rem; margin:0 .3rem .5rem 0; border-radius:10px; border:1px solid var(--line); background:#fff; color:#374151; font-weight:600; font-size:.87rem; }
        .chip:hover { background:var(--g-50); color:var(--g-700); border-color:var(--g-200); }
        .chip.active { background:var(--g-600); border-color:var(--g-600); color:#fff; }

        /* Kartu hewan */
        .pet-card { border:1px solid var(--line); border-radius:16px; overflow:hidden; background:#fff; transition:transform .2s, box-shadow .2s, border-color .2s; }
        .pet-card:hover { transform:translateY(-4px); box-shadow:0 14px 32px rgba(22,163,74,.14); border-color:var(--g-200); }
        .pet-img { height:210px; width:100%; object-fit:cover; display:block; }
        .pet-placeholder { height:210px; display:flex; align-items:center; justify-content:center; font-size:44px; color:var(--g-500); background:linear-gradient(135deg,var(--g-50),var(--g-100)); }
        .pet-placeholder-lg { height:400px; display:flex; align-items:center; justify-content:center; font-size:90px; color:var(--g-500); background:linear-gradient(135deg,var(--g-50),var(--g-100)); border-radius:20px; }
        .pet-img-lg { width:100%; max-height:460px; object-fit:cover; border-radius:20px; }
        .pet-meta { font-size:.83rem; color:var(--muted); }
        .pet-meta i { color:var(--g-600); width:16px; }
        .price { font-weight:800; color:var(--g-700); font-size:1.05rem; }

        /* Kartu, form, tabel */
        .box { background:#fff; border:1px solid var(--line); border-radius:16px; box-shadow:0 2px 12px rgba(17,24,39,.04); }
        .box-head { padding:18px 22px; border-bottom:1px solid var(--line); font-weight:700; color:var(--g-900); }
        .form-control { border-radius:10px; border-color:#d1d5db; padding:.6rem .85rem; height:auto; }
        .form-control:focus { border-color:var(--g-500); box-shadow:0 0 0 .2rem rgba(34,197,94,.18); }
        label { font-weight:600; font-size:.88rem; color:#374151; }
        .table-clean thead th { background:var(--g-50); color:var(--g-800); border-top:0; border-bottom:1px solid var(--g-100); font-size:.78rem; text-transform:uppercase; letter-spacing:.04em; font-weight:700; padding:.9rem 1rem; }
        .table-clean td { padding:.9rem 1rem; vertical-align:middle; border-color:var(--line); }
        .thumb { width:46px; height:46px; border-radius:10px; object-fit:cover; background:var(--g-100); display:inline-flex; align-items:center; justify-content:center; color:var(--g-600); }
        .auth-head { background:linear-gradient(135deg,var(--g-700),var(--g-500)); color:#fff; padding:30px; text-align:center; border-radius:16px 16px 0 0; }
        .auth-head h4 { color:#fff; }
        .auth-icon { width:56px; height:56px; border-radius:16px; background:rgba(255,255,255,.2); display:inline-flex; align-items:center; justify-content:center; font-size:24px; margin-bottom:12px; }
        .alert { border:0; border-radius:12px; }
        .page-link { color:var(--g-600); }
        .page-item.active .page-link { background:var(--g-600); border-color:var(--g-600); color:#fff; }
        .empty { text-align:center; padding:56px 20px; color:var(--muted); }
        .empty i { font-size:34px; color:var(--g-200); margin-bottom:12px; display:block; }

        footer.site-footer { background:var(--g-900); color:#bbf7d0; padding:44px 0 26px; margin-top:72px; }
        footer.site-footer h6 { color:#fff; font-weight:700; }
        footer.site-footer a { color:#bbf7d0; }
        footer.site-footer .brand { color:#fff!important; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light navbar-main sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}"><span class="brand-icon"><i class="fas fa-paw"></i></span>AdopsiPet</a>
        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ml-auto align-items-md-center">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('adoptions.*', 'payments.*') ? 'active' : '' }}" href="{{ route('adoptions.mine') }}">Adopsi Saya</a></li>
                    @endif
                    <li class="nav-item ml-md-3 my-2 my-md-0"><span class="user-chip"><i class="fas fa-user-circle"></i>{{ auth()->user()->name }}</span></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="form-inline">
                            @csrf
                            <button class="btn btn-outline-green btn-sm ml-md-2"><i class="fas fa-sign-out-alt mr-1"></i>Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-green btn-sm ml-md-2" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if(session('success') || session('error'))
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success mb-0"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger mb-0"><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</div>
        @endif
    </div>
@endif

@yield('content')

<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-3">
                <a class="brand mb-2" href="{{ route('home') }}"><span class="brand-icon"><i class="fas fa-paw"></i></span>AdopsiPet</a>
                <p class="small mb-0">Platform adopsi hewan peliharaan. Beri mereka rumah yang penuh kasih.</p>
            </div>
            <div class="col-md-3 mb-3">
                <h6>Menu</h6>
                <div class="small"><a href="{{ route('home') }}">Beranda</a></div>
                <div class="small"><a href="{{ route('login') }}">Masuk</a></div>
                <div class="small"><a href="{{ route('register') }}">Daftar</a></div>
            </div>
            <div class="col-md-3 mb-3">
                <h6>Kontak</h6>
                <div class="small"><i class="fas fa-map-marker-alt mr-2"></i>Banjarbaru, Kalimantan Selatan</div>
                <div class="small"><i class="fas fa-envelope mr-2"></i>halo@adopsipet.test</div>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,.12)">
        <div class="small text-center">&copy; {{ date('Y') }} AdopsiPet. Seluruh hak cipta dilindungi.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>