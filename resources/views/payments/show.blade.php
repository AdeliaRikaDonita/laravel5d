@extends('layouts.app')

@section('title', 'Pembayaran ' . $payment->invoice_number)

@section('content')
@php($pet = $payment->adoption->pet)
<div class="container py-5">
    <a href="{{ route('adoptions.mine') }}" class="btn btn-link pl-0 font-weight-bold mb-2"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
    <h3 class="mb-4">Pembayaran adopsi</h3>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="box mb-4">
                <div class="box-head d-flex justify-content-between align-items-center">
                    <span>Ringkasan tagihan</span>
                    <span class="pill pill-{{ $payment->status_tone }}">{{ $payment->status_label }}</span>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center mb-3">
                        @if($pet->image_url)
                            <img src="{{ $pet->image_url }}" class="thumb mr-3" style="width:60px;height:60px" alt="">
                        @else
                            <span class="thumb mr-3" style="width:60px;height:60px"><i class="fas fa-paw"></i></span>
                        @endif
                        <div>
                            <div class="font-weight-bold">{{ $pet->name }}</div>
                            <div class="small text-muted">{{ $pet->category->name }} &bull; {{ $pet->gender }} &bull; {{ $pet->age }} tahun</div>
                        </div>
                    </div>
                    <table class="table table-sm mb-0">
                        <tr><td class="text-muted">Nomor invoice</td><td class="text-right font-weight-bold">{{ $payment->invoice_number }}</td></tr>
                        <tr><td class="text-muted">Tanggal tagihan</td><td class="text-right">{{ $payment->created_at->translatedFormat('d F Y') }}</td></tr>
                        <tr><td class="text-muted">Total yang harus dibayar</td><td class="text-right price" style="font-size:1.3rem">@rupiah($payment->amount)</td></tr>
                    </table>
                </div>
            </div>

            @if($payment->status === 'paid')
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-2"></i>Pembayaran sudah diverifikasi pada {{ $payment->paid_at->translatedFormat('d F Y') }}. Selamat, {{ $pet->name }} resmi menjadi bagian keluargamu.
                </div>
                <a href="{{ route('payments.invoice', $payment) }}" target="_blank" class="btn btn-green"><i class="fas fa-file-invoice mr-2"></i>Lihat dan cetak invoice</a>

            @elseif($payment->status === 'waiting')
                <div class="alert alert-info"><i class="fas fa-hourglass-half mr-2"></i>Bukti pembayaran sudah dikirim. Admin sedang memverifikasinya.</div>
                <div class="box p-3">
                    <div class="small text-muted mb-2">Bukti yang kamu kirim ({{ $payment->method }})</div>
                    <a href="{{ $payment->proof_url }}" target="_blank"><img src="{{ $payment->proof_url }}" class="img-fluid rounded" style="max-height:320px" alt="Bukti pembayaran"></a>
                </div>

            @else
                @if($payment->status === 'rejected')
                    <div class="alert alert-danger">
                        <i class="fas fa-times-circle mr-2"></i><strong>Bukti sebelumnya ditolak.</strong>
                        @if($payment->note) Alasan: {{ $payment->note }} @endif
                        Silakan unggah ulang.
                    </div>
                @endif

                <div class="box">
                    <div class="box-head">Unggah bukti pembayaran</div>
                    <div class="p-4">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 pl-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('payments.proof', $payment) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Metode pembayaran</label>
                                <select name="method" class="form-control">
                                    <option value="">-- Pilih metode --</option>
                                    @foreach(\App\Models\Payment::METHODS as $name => $detail)
                                        <option value="{{ $name }}" {{ old('method') === $name ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Foto bukti transfer</label>
                                <input type="file" name="proof" accept="image/png,image/jpeg,image/webp" class="form-control-file">
                                <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                            </div>
                            <button class="btn btn-green"><i class="fas fa-upload mr-2"></i>Kirim bukti pembayaran</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <div class="box">
                <div class="box-head">Tujuan pembayaran</div>
                <div class="p-4">
                    @foreach(\App\Models\Payment::METHODS as $name => $detail)
                        <div class="mb-3">
                            <div class="font-weight-bold">{{ $name }}</div>
                            <div class="text-muted small">{{ $detail }}</div>
                        </div>
                    @endforeach
                    <div class="small text-muted border-top pt-3">Data rekening di atas adalah contoh untuk keperluan demo aplikasi.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection