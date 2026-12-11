@extends('layouts.admin')

@section('title', 'Transaksi')
@section('heading', 'Transaksi Pembayaran')

@section('content')
@php
    $tabs = ['' => 'Semua', 'unpaid' => 'Belum dibayar', 'waiting' => 'Menunggu verifikasi', 'paid' => 'Lunas', 'rejected' => 'Ditolak'];
@endphp
<ul class="nav nav-pills filter-pills mb-3">
    @foreach($tabs as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ (request('status') ?? '') === $key ? 'active' : '' }}"
               href="{{ route('admin.payments.index', $key ? ['status' => $key] : []) }}">{{ $label }}</a>
        </li>
    @endforeach
</ul>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Invoice</th><th>Pengaju</th><th>Hewan</th><th>Nominal</th><th>Metode</th><th>Status</th><th style="width:100px">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($payments as $p)
                <tr>
                    <td class="font-weight-bold">{{ $p->invoice_number }}<div class="small text-muted font-weight-normal">{{ $p->created_at->translatedFormat('d M Y') }}</div></td>
                    <td>{{ $p->adoption->user->name }}</td>
                    <td>{{ $p->adoption->pet->name }}</td>
                    <td class="font-weight-bold">@rupiah($p->amount)</td>
                    <td>{{ $p->method ?? '-' }}</td>
                    <td><span class="badge badge-{{ $p->status_tone }}">{{ $p->status_label }}</span></td>
                    <td><a href="{{ route('admin.payments.show', $p) }}" class="btn btn-outline-success btn-sm">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty"><i class="fas fa-wallet"></i>Belum ada transaksi.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="card-footer">{{ $payments->links() }}</div>
</div>
@endsection