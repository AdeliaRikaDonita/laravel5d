@extends('layouts.admin')

@section('title', 'Detail Transaksi')
@section('heading', 'Detail Transaksi')

@section('content')
@php
    $adoption = $payment->adoption;
    $pet = $adoption->pet;
@endphp
<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">{{ $payment->invoice_number }}</h3>
                <span class="badge badge-{{ $payment->status_tone }}" style="font-size:.85rem">{{ $payment->status_label }}</span>
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><td class="text-muted" style="width:170px">Pengaju</td><td class="font-weight-bold">{{ $adoption->user->name }}</td></tr>
                    <tr><td class="text-muted">Kontak</td><td>{{ $adoption->user->email }} &bull; {{ $adoption->user->phone ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Hewan</td><td>{{ $pet->name }} ({{ $pet->category->name }})</td></tr>
                    <tr><td class="text-muted">Nominal</td><td class="font-weight-bold" style="font-size:1.2rem;color:#15803d">@rupiah($payment->amount)</td></tr>
                    <tr><td class="text-muted">Metode</td><td>{{ $payment->method ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tanggal tagihan</td><td>{{ $payment->created_at->translatedFormat('d F Y') }}</td></tr>
                    <tr><td class="text-muted">Tanggal lunas</td><td>{{ $payment->paid_at ? $payment->paid_at->translatedFormat('d F Y') : '-' }}</td></tr>
                    @if($payment->note)
                        <tr><td class="text-muted">Catatan penolakan</td><td class="text-danger">{{ $payment->note }}</td></tr>
                    @endif
                </table>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('payments.invoice', $payment) }}" target="_blank" class="btn btn-outline-success"><i class="fas fa-file-invoice mr-1"></i> Lihat invoice</a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><h3 class="card-title mb-0">Bukti pembayaran</h3></div>
            <div class="card-body text-center">
                @if($payment->proof_url)
                    <a href="{{ $payment->proof_url }}" target="_blank"><img src="{{ $payment->proof_url }}" class="img-fluid rounded" style="max-height:340px" alt="Bukti"></a>
                @else
                    <div class="empty"><i class="fas fa-image"></i>Belum ada bukti yang diunggah.</div>
                @endif
            </div>
            @if($payment->status === 'waiting')
                <div class="card-footer d-flex">
                    <button type="button" class="btn btn-success mr-2 js-confirm"
                            data-url="{{ route('admin.payments.verify', $payment) }}" data-tone="success" data-icon="fa-check"
                            data-title="Verifikasi pembayaran?" data-btn="Ya, verifikasi"
                            data-text="{{ $pet->name }} akan berstatus diadopsi dan invoice ditandai lunas."><i class="fas fa-check mr-1"></i> Verifikasi</button>
                    <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#rejectModal"><i class="fas fa-times mr-1"></i> Tolak bukti</button>
                </div>
            @endif
        </div>
    </div>
</div>

@if($payment->status === 'waiting')
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                @csrf
                <div class="modal-body p-4">
                    <h5 class="font-weight-bold">Tolak bukti pembayaran</h5>
                    <p class="text-muted">Tuliskan alasannya agar pengaju bisa memperbaikinya.</p>
                    <textarea name="note" rows="3" class="form-control" placeholder="Contoh: Nominal tidak sesuai atau foto buram." required></textarea>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button class="btn btn-danger">Tolak bukti</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection