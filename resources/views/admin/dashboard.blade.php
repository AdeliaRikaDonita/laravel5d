@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-paw"></i></div>
            <div><div class="stat-num">{{ $stats['pets'] }}</div><div class="stat-label">Total Hewan</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-heart"></i></div>
            <div><div class="stat-num">{{ $stats['available'] }}</div><div class="stat-label">Hewan Tersedia</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div><div class="stat-num">{{ $stats['pending'] }}</div><div class="stat-label">Pengajuan Menunggu</div></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat">
            <div class="stat-icon"><i class="fas fa-tags"></i></div>
            <div><div class="stat-num">{{ $stats['categories'] }}</div><div class="stat-label">Kategori</div></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title">Pengajuan Adopsi Terbaru</h3></div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>Pengaju</th><th>Hewan</th><th>Alasan</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($latest as $a)
                <tr>
                    <td>{{ $a->user->name }}</td>
                    <td>{{ $a->pet->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($a->reason, 60) }}</td>
                    <td>
                        @if($a->status === 'pending')
                            <span class="badge badge-warning">Menunggu</span>
                        @elseif($a->status === 'approved')
                            <span class="badge badge-success">Disetujui</span>
                        @else
                            <span class="badge badge-danger">Ditolak</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada pengajuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection