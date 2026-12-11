<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $payment->invoice_number }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#f3f4f6; margin:0; color:#111827; }
        .toolbar { max-width:820px; margin:20px auto 0; display:flex; justify-content:space-between; padding:0 12px; }
        .btn { border:0; background:#16a34a; color:#fff; padding:10px 18px; border-radius:10px; font-weight:700; cursor:pointer; font-family:inherit; text-decoration:none; font-size:14px; }
        .btn.light { background:#fff; color:#166534; border:1px solid #bbf7d0; }
        .sheet { max-width:820px; margin:16px auto 40px; background:#fff; padding:48px; border-radius:16px; box-shadow:0 8px 30px rgba(0,0,0,.06); position:relative; overflow:hidden; }
        .head { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #dcfce7; padding-bottom:24px; }
        .brand { display:flex; align-items:center; font-weight:800; font-size:22px; color:#14532d; }
        .brand i { width:40px; height:40px; background:#16a34a; color:#fff; border-radius:10px; display:inline-flex; align-items:center; justify-content:center; margin-right:12px; font-size:17px; }
        h1 { margin:0; font-size:28px; letter-spacing:.08em; color:#16a34a; text-align:right; }
        .muted { color:#6b7280; font-size:13px; }
        .grid { display:flex; justify-content:space-between; margin:28px 0; }
        .grid div { font-size:14px; line-height:1.7; }
        table { width:100%; border-collapse:collapse; margin-top:8px; }
        th { background:#f0fdf4; color:#166534; text-align:left; padding:12px; font-size:12px; text-transform:uppercase; letter-spacing:.05em; }
        td { padding:14px 12px; border-bottom:1px solid #e5e7eb; font-size:14px; }
        .total { text-align:right; margin-top:20px; }
        .total span { font-size:26px; font-weight:800; color:#15803d; }
        .stamp { position:absolute; right:48px; top:150px; border:4px solid; padding:6px 22px; font-size:26px; font-weight:800; letter-spacing:.1em; transform:rotate(-12deg); opacity:.85; border-radius:8px; }
        .stamp.paid { color:#16a34a; } .stamp.unpaid { color:#d97706; }
        .foot { margin-top:40px; padding-top:18px; border-top:1px dashed #d1d5db; font-size:12px; color:#6b7280; text-align:center; }
        @media print {
            body { background:#fff; }
            .no-print { display:none!important; }
            .sheet { box-shadow:none; margin:0; max-width:none; border-radius:0; }
        }
    </style>
</head>
<body>
@php($adoption = $payment->adoption)
@php($pet = $adoption->pet)
<div class="toolbar no-print">
    <a class="btn light" href="javascript:history.back()"><i class="fas fa-arrow-left"></i> Kembali</a>
    <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Cetak / Simpan PDF</button>
</div>

<div class="sheet">
    <div class="stamp {{ $payment->status === 'paid' ? 'paid' : 'unpaid' }}">{{ $payment->status === 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}</div>

    <div class="head">
        <div>
            <div class="brand"><i class="fas fa-paw"></i>AdopsiPet</div>
            <div class="muted" style="margin-top:8px">Banjarbaru, Kalimantan Selatan</div>
        </div>
        <div>
            <h1>INVOICE</h1>
            <div class="muted" style="text-align:right">{{ $payment->invoice_number }}</div>
        </div>
    </div>

    <div class="grid">
        <div>
            <div class="muted">Ditagihkan kepada</div>
            <strong>{{ $adoption->user->name }}</strong><br>
            {{ $adoption->user->email }}<br>
            {{ $adoption->user->phone }}<br>
            {{ $adoption->user->address }}
        </div>
        <div style="text-align:right">
            <div class="muted">Tanggal terbit</div>
            {{ $payment->created_at->translatedFormat('d F Y') }}<br>
            <div class="muted" style="margin-top:8px">Tanggal pembayaran</div>
            {{ $payment->paid_at ? $payment->paid_at->translatedFormat('d F Y') : '-' }}<br>
            <div class="muted" style="margin-top:8px">Metode</div>
            {{ $payment->method ?? '-' }}
        </div>
    </div>

    <table>
        <thead><tr><th>Deskripsi</th><th>Kategori</th><th style="text-align:right">Jumlah</th></tr></thead>
        <tbody>
            <tr>
                <td><strong>Biaya adopsi {{ $pet->name }}</strong><br><span class="muted">{{ $pet->gender }}, {{ $pet->age }} tahun</span></td>
                <td>{{ $pet->category->name }}</td>
                <td style="text-align:right">@rupiah($payment->amount)</td>
            </tr>
        </tbody>
    </table>

    <div class="total"><div class="muted">Total</div><span>@rupiah($payment->amount)</span></div>

    <div class="foot">Terima kasih telah mengadopsi. Invoice ini dibuat otomatis oleh sistem AdopsiPet dan sah tanpa tanda tangan.</div>
</div>
</body>
</html>