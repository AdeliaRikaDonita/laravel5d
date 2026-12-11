@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-paw"></i></div>
            <div><div class="stat-num">{{ $stats['pets'] }}</div><div class="stat-label">Total hewan</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon amber"><i class="fas fa-hourglass-half"></i></div>
            <div><div class="stat-num">{{ $stats['pending'] }}</div><div class="stat-label">Pengajuan menunggu</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
            <div><div class="stat-num">{{ $stats['waiting'] }}</div><div class="stat-label">Bukti perlu diverifikasi</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-coins"></i></div>
            <div><div class="stat-num" style="font-size:1.25rem">@rupiah($stats['revenue'])</div><div class="stat-label">Total pendapatan</div></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div><div class="stat-num">{{ $stats['available'] }}</div><div class="stat-label">Hewan tersedia</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-home"></i></div>
            <div><div class="stat-num">{{ $stats['adopted'] }}</div><div class="stat-label">Hewan diadopsi</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-tags"></i></div>
            <div><div class="stat-num">{{ $stats['categories'] }}</div><div class="stat-label">Kategori</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div><div class="stat-num">{{ $stats['users'] }}</div><div class="stat-label">Pengguna terdaftar</div></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Pengajuan adopsi terbaru</h3>
        <a href="{{ route('admin.adoptions.index') }}" class="btn btn-sm btn-outline-success">Lihat semua</a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr><th>Pengaju</th><th>Hewan</th><th>Alasan</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($latest as $a)
                <tr>
                    <td>{{ $a->user->name }}</td>
                    <td class="font-weight-bold">{{ $a->pet->name }}</td>
                    <td class="text-muted">{{ \Illuminate\Support\Str::limit($a->reason, 55) }}</td>
                    <td>{{ $a->created_at->translatedFormat('d M Y') }}</td>
                    <td><span class="badge badge-{{ $a->stage['tone'] }}">{{ $a->stage['label'] }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty"><i class="fas fa-inbox"></i>Belum ada pengajuan.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection