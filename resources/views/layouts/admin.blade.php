<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Adopsi Hewan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        body, h1, h2, h3, h4, h5, .nav-link, .btn { font-family: 'Poppins', sans-serif !important; }
        a { color: #16a34a; }
        a:hover { color: #15803d; }

        /* Sidebar */
        .main-sidebar { background: #14532d !important; }
        .brand-link { background: #0f3d20 !important; border-bottom: 1px solid rgba(255,255,255,.1) !important; color: #fff !important; }
        .brand-link:hover { color: #fff !important; }
        .sidebar .nav-link { color: #d1fae5 !important; border-radius: 10px; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,.08) !important; color: #fff !important; }
        .sidebar .nav-link.active { background: #22c55e !important; color: #fff !important; box-shadow: none !important; }

        /* Isi */
        .content-wrapper { background: #f0fdf4 !important; }
        .content-header h1 { color: #14532d; font-weight: 700; font-size: 1.7rem; }
        .main-header { border-bottom: 1px solid #dcfce7 !important; }
        .main-footer { background: #fff; color: #166534; border-top: 1px solid #dcfce7; }

        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 12px rgba(22,163,74,.08); }
        .card-header { background: #fff; border-bottom: 1px solid #dcfce7; border-radius: 14px 14px 0 0; }
        .card-footer { background: #fff; border-top: 1px solid #dcfce7; border-radius: 0 0 14px 14px; }
        .card-title { color: #14532d; font-weight: 600; }

        .table thead th { background: #f0fdf4; color: #166534; border-bottom: 2px solid #bbf7d0; border-top: 0; }
        .table-striped tbody tr:nth-of-type(odd) { background: #f9fefb; }

        /* Tombol */
        .btn-primary { background: #16a34a !important; border-color: #16a34a !important; border-radius: 8px; }
        .btn-primary:hover { background: #15803d !important; border-color: #15803d !important; }
        .btn-secondary { background: #fff !important; border: 1px solid #bbf7d0 !important; color: #166534 !important; border-radius: 8px; }
        .btn-secondary:hover { background: #f0fdf4 !important; }
        .btn-outline-success { border-color: #16a34a; color: #16a34a; border-radius: 8px; }
        .btn-outline-success:hover { background: #16a34a; color: #fff; }
        .btn-outline-danger { border-radius: 8px; }

        .form-control { border-radius: 8px; }
        .form-control:focus { border-color: #22c55e; box-shadow: 0 0 0 .2rem rgba(34,197,94,.2); }
        .page-link { color: #16a34a; }
        .page-item.active .page-link { background: #16a34a; border-color: #16a34a; color: #fff; }

        /* Kartu statistik */
        .stat { background: #fff; border-radius: 14px; padding: 18px 20px; display: flex; align-items: center; box-shadow: 0 2px 12px rgba(22,163,74,.08); margin-bottom: 20px; }
        .stat-icon { width: 56px; height: 56px; border-radius: 14px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-right: 16px; flex-shrink: 0; }
        .stat-num { font-size: 28px; font-weight: 700; color: #14532d; line-height: 1; }
        .stat-label { color: #6b7280; font-size: 14px; margin-top: 4px; }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item d-flex align-items-center mr-3">
                <span style="color:#166534"><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</span>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-success mt-1"><i class="fas fa-sign-out-alt"></i> Keluar</button>
                </form>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-bold pl-3">🐾 Adopsi Hewan</span>
        </a>
        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i><p>Kategori</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.pets.index') }}" class="nav-link {{ request()->routeIs('admin.pets.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-paw"></i><p>Data Hewan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link" target="_blank">
                            <i class="nav-icon fas fa-globe"></i><p>Lihat Website</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>@yield('heading')</h1>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>🐾 Sistem Adopsi Hewan</strong>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>