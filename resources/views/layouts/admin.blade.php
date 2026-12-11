<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - AdopsiPet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        body, h1, h2, h3, h4, h5, h6, .nav-link, .btn, .form-control { font-family:'Plus Jakarta Sans',sans-serif !important; }
        a { color:#16a34a; } a:hover { color:#15803d; }

        .main-sidebar { background:#14532d !important; }
        .brand-link { background:#0f3d20 !important; border-bottom:1px solid rgba(255,255,255,.08) !important; color:#fff !important; display:flex; align-items:center; padding:.9rem 1rem; }
        .brand-link:hover { color:#fff !important; }
        .brand-icon { width:32px; height:32px; border-radius:9px; background:#22c55e; color:#fff; display:inline-flex; align-items:center; justify-content:center; margin-right:10px; font-size:14px; }
        .nav-header { color:#86efac !important; font-size:.7rem; letter-spacing:.08em; font-weight:700; padding:1rem 1rem .4rem !important; }
        .sidebar .nav-link { color:#d1fae5 !important; border-radius:10px; font-weight:500; }
        .sidebar .nav-link:hover { background:rgba(255,255,255,.08) !important; color:#fff !important; }
        .sidebar .nav-link.active { background:#22c55e !important; color:#fff !important; box-shadow:none !important; }
        .sidebar .badge { font-weight:700; }

        .content-wrapper { background:#f6fbf7 !important; }
        .content-header h1 { color:#14532d; font-weight:800; font-size:1.6rem; letter-spacing:-.02em; }
        .main-header { border-bottom:1px solid #e5e7eb !important; }
        .main-footer { background:#fff; color:#166534; border-top:1px solid #e5e7eb; font-size:.85rem; }

        .card { border:1px solid #e5e7eb; border-radius:14px; box-shadow:0 1px 8px rgba(17,24,39,.04); }
        .card-header { background:#fff; border-bottom:1px solid #e5e7eb; border-radius:14px 14px 0 0; padding:1rem 1.25rem; }
        .card-footer { background:#fff; border-top:1px solid #e5e7eb; border-radius:0 0 14px 14px; }
        .card-title { color:#14532d; font-weight:700; }

        .table thead th { background:#f0fdf4; color:#166534; border-bottom:1px solid #dcfce7; border-top:0; font-size:.76rem; text-transform:uppercase; letter-spacing:.04em; font-weight:700; padding:.85rem 1rem; }
        .table td { padding:.85rem 1rem; vertical-align:middle; }

        .btn { border-radius:9px; font-weight:600; }
        .btn-primary { background:#16a34a !important; border-color:#16a34a !important; }
        .btn-primary:hover { background:#15803d !important; border-color:#15803d !important; }
        .btn-secondary { background:#fff !important; border:1px solid #d1d5db !important; color:#374151 !important; }
        .btn-secondary:hover { background:#f9fafb !important; }
        .btn-outline-success { border-color:#16a34a; color:#16a34a; }
        .btn-outline-success:hover { background:#16a34a; color:#fff; }

        .form-control { border-radius:9px; }
        .form-control:focus { border-color:#22c55e; box-shadow:0 0 0 .2rem rgba(34,197,94,.18); }
        .page-link { color:#16a34a; }
        .page-item.active .page-link { background:#16a34a; border-color:#16a34a; color:#fff; }
        .filter-pills .nav-link { color:#374151; border-radius:9px; font-weight:600; }
        .filter-pills .nav-link.active { background:#16a34a; color:#fff; }

        .stat { background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:18px 20px; display:flex; align-items:center; margin-bottom:20px; }
        .stat-icon { width:52px; height:52px; border-radius:14px; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:21px; margin-right:16px; flex-shrink:0; }
        .stat-icon.amber { background:#fef3c7; color:#d97706; }
        .stat-icon.blue { background:#dbeafe; color:#2563eb; }
        .stat-num { font-size:1.5rem; font-weight:800; color:#14532d; line-height:1.1; }
        .stat-label { color:#6b7280; font-size:.82rem; margin-top:4px; }
        .thumb { width:44px; height:44px; border-radius:10px; object-fit:cover; background:#dcfce7; display:inline-flex; align-items:center; justify-content:center; color:#16a34a; }
        .empty { text-align:center; padding:48px 20px; color:#9ca3af; }
        .empty i { font-size:32px; display:block; margin-bottom:10px; color:#bbf7d0; }
        .modal-content { border:0; border-radius:16px; }
        .modal-icon { width:60px; height:60px; border-radius:50%; background:#fee2e2; color:#dc2626; display:inline-flex; align-items:center; justify-content:center; font-size:24px; margin-bottom:14px; }
    </style>
</head>
<body class="hold-transition sidebar-mini">
@php
    $pendingAdoptions = \App\Models\Adoption::where('status', 'pending')->count();
    $waitingPayments = \App\Models\Payment::where('status', 'waiting')->count();
@endphp
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item d-flex align-items-center mr-3">
                <span style="color:#166534;font-weight:600"><i class="fas fa-user-circle mr-1"></i>{{ auth()->user()->name }}</span>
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
            <span class="brand-icon"><i class="fas fa-paw"></i></span>
            <span class="brand-text font-weight-bold">AdopsiPet</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA MASTER</li>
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

                    <li class="nav-header">TRANSAKSI</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.adoptions.index') }}" class="nav-link {{ request()->routeIs('admin.adoptions.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-heart"></i>
                            <p>Pengajuan Adopsi @if($pendingAdoptions)<span class="badge badge-warning right">{{ $pendingAdoptions }}</span>@endif</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-wallet"></i>
                            <p>Transaksi @if($waitingPayments)<span class="badge badge-info right">{{ $waitingPayments }}</span>@endif</p>
                        </a>
                    </li>

                    <li class="nav-header">LAPORAN</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i><p>Laporan Adopsi</p>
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
                        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>AdopsiPet</strong> &mdash; Sistem Informasi Adopsi Hewan
    </footer>
</div>

{{-- Modal konfirmasi umum (hapus, setujui, tolak, verifikasi) --}}
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" id="confirmForm">
                @csrf
                <input type="hidden" name="_method" id="confirmMethod" value="POST">
                <div class="modal-body text-center p-4">
                    <div class="modal-icon" id="confirmIconWrap"><i class="fas fa-question" id="confirmIcon"></i></div>
                    <h5 class="font-weight-bold" id="confirmTitle">Konfirmasi</h5>
                    <p class="text-muted mb-0" id="confirmText"></p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" id="confirmBtn">Ya, lanjutkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    $(document).on('click', '.js-confirm', function () {
        var b = $(this);
        var tone = b.data('tone') || 'danger';
        $('#confirmForm').attr('action', b.data('url'));
        $('#confirmMethod').val(b.data('method') || 'POST');
        $('#confirmTitle').text(b.data('title') || 'Konfirmasi');
        $('#confirmText').text(b.data('text') || '');
        $('#confirmBtn').text(b.data('btn') || 'Ya, lanjutkan').attr('class', 'btn btn-' + tone);
        $('#confirmIconWrap').css(tone === 'success'
            ? {background: '#dcfce7', color: '#16a34a'}
            : {background: '#fee2e2', color: '#dc2626'});
        $('#confirmIcon').attr('class', 'fas ' + (b.data('icon') || 'fa-trash-alt'));
        $('#confirmModal').modal('show');
    });
</script>
@stack('scripts')
</body>
</html>