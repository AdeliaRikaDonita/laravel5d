@extends('layouts.admin')

@section('title', 'Laporan')
@section('heading', 'Laporan Adopsi')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="GET" class="form-row align-items-end">
            <div class="form-group col-md-2">
                <label class="small font-weight-bold">Dari tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
            </div>
            <div class="form-group col-md-2">
                <label class="small font-weight-bold">Sampai tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm">
            </div>
            <div class="form-group col-md-2">
                <label class="small font-weight-bold">Status adopsi</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">Semua</option>
                    @foreach(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $k => $v)
                        <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <label class="small font-weight-bold">Pembayaran</label>
                <select name="payment_status" class="form-control form-control-sm">
                    <option value="">Semua</option>
                    @foreach(['unpaid' => 'Belum dibayar', 'waiting' => 'Menunggu verifikasi', 'paid' => 'Lunas', 'rejected' => 'Bukti ditolak'] as $k => $v)
                        <option value="{{ $k }}" {{ request('payment_status') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <label class="small font-weight-bold">Kategori</label>
                <select name="category_id" class="form-control form-control-sm">
                    <option value="">Semua</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ (string) request('category_id') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <button class="btn btn-primary btn-sm"><i class="fas fa-filter mr-1"></i> Terapkan</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="stat"><div class="stat-icon"><i class="fas fa-file-alt"></i></div>
            <div><div class="stat-num">{{ $summary['total'] }}</div><div class="stat-label">Total pengajuan</div></div></div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat"><div class="stat-icon blue"><i class="fas fa-thumbs-up"></i></div>
            <div><div class="stat-num">{{ $summary['approved'] }}</div><div class="stat-label">Disetujui</div></div></div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat"><div class="stat-icon"><i class="fas fa-home"></i></div>
            <div><div class="stat-num">{{ $summary['completed'] }}</div><div class="stat-label">Adopsi selesai (lunas)</div></div></div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="stat"><div class="stat-icon amber"><i class="fas fa-coins"></i></div>
            <div><div class="stat-num" style="font-size:1.25rem">@rupiah($summary['revenue'])</div><div class="stat-label">Total pendapatan</div></div></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3 class="card-title mb-0">Tren adopsi per bulan</h3></div>
    <div class="card-body">
        @if(count($chart['labels']))
            <div style="height:280px"><canvas id="trendChart"></canvas></div>
        @else
            <div class="empty"><i class="fas fa-chart-bar"></i>Tidak ada data untuk ditampilkan.</div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title mb-0">Rincian pengajuan</h3>
        <div>
            <a href="{{ route('admin.reports.pdf', request()->query()) }}" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf mr-1"></i> Export PDF</a>
            <a href="{{ route('admin.reports.csv', request()->query()) }}" class="btn btn-sm btn-outline-success"><i class="fas fa-file-excel mr-1"></i> Export Excel</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th style="width:50px">No</th><th>Tanggal</th><th>Pengaju</th><th>Hewan</th><th>Kategori</th><th>Status</th><th class="text-right">Nominal</th></tr>
            </thead>
            <tbody>
            @forelse($rows as $a)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $a->created_at->translatedFormat('d M Y') }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td class="font-weight-bold">{{ $a->pet->name }}</td>
                    <td>{{ $a->pet->category->name }}</td>
                    <td><span class="badge badge-{{ $a->stage['tone'] }}">{{ $a->stage['label'] }}</span></td>
                    <td class="text-right">{{ $a->payment ? 'Rp ' . number_format($a->payment->amount, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty"><i class="fas fa-inbox"></i>Tidak ada data sesuai filter.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(count($chart['labels']))
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    var data = @json($chart);
    new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                { label: 'Pengajuan', data: data.totals, backgroundColor: '#bbf7d0', borderRadius: 6 },
                { label: 'Adopsi selesai', data: data.completed, backgroundColor: '#16a34a', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });
</script>
@endif
@endpush