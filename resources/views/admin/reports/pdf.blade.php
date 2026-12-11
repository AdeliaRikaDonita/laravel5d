<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Adopsi</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #111827; }
        h1 { font-size: 20px; margin: 0 0 4px; color: #14532d; }
        .muted { color: #6b7280; }
        .summary { width: 100%; margin: 16px 0; border-collapse: separate; border-spacing: 8px 0; }
        .summary td { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 10px; text-align: center; }
        .summary .num { font-size: 16px; font-weight: bold; color: #15803d; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #16a34a; color: #fff; padding: 7px; text-align: left; }
        table.data td { padding: 6px 7px; border-bottom: 1px solid #e5e7eb; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Adopsi AdopsiPet</h1>
    <div class="muted">
        Periode: {{ $from ? \Carbon\Carbon::parse($from)->translatedFormat('d F Y') : 'Awal' }}
        s/d {{ $to ? \Carbon\Carbon::parse($to)->translatedFormat('d F Y') : 'Sekarang' }}
        &nbsp;|&nbsp; Dicetak: {{ now()->translatedFormat('d F Y H:i') }}
    </div>

    <table class="summary">
        <tr>
            <td><div class="num">{{ $summary['total'] }}</div>Total pengajuan</td>
            <td><div class="num">{{ $summary['approved'] }}</div>Disetujui</td>
            <td><div class="num">{{ $summary['completed'] }}</div>Adopsi selesai</td>
            <td><div class="num">@rupiah($summary['revenue'])</div>Total pendapatan</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr><th>No</th><th>Tanggal</th><th>Pengaju</th><th>Hewan</th><th>Kategori</th><th>Status</th><th>Pembayaran</th><th class="right">Nominal</th></tr>
        </thead>
        <tbody>
        @forelse($rows as $a)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $a->created_at->translatedFormat('d M Y') }}</td>
                <td>{{ $a->user->name }}</td>
                <td>{{ $a->pet->name }}</td>
                <td>{{ $a->pet->category->name }}</td>
                <td>{{ $a->status_label }}</td>
                <td>{{ $a->payment ? $a->payment->status_label : '-' }}</td>
                <td class="right">{{ $a->payment ? 'Rp ' . number_format($a->payment->amount, 0, ',', '.') : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" style="text-align:center">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>