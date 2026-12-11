@extends('layouts.admin')

@section('title', 'Pengajuan Adopsi')
@section('heading', 'Pengajuan Adopsi')

@section('content')
@php
    $tabs = ['' => 'Semua', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
@endphp
<ul class="nav nav-pills filter-pills mb-3">
    @foreach($tabs as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ (request('status') ?? '') === $key ? 'active' : '' }}"
               href="{{ route('admin.adoptions.index', $key ? ['status' => $key] : []) }}">{{ $label }}</a>
        </li>
    @endforeach
</ul>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Pengaju</th><th>Hewan</th><th>Alasan</th><th>Tanggal</th><th>Status</th><th style="width:170px">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($adoptions as $a)
                <tr>
                    <td>
                        <div class="font-weight-bold">{{ $a->user->name }}</div>
                        <div class="small text-muted">{{ $a->user->phone ?: $a->user->email }}</div>
                    </td>
                    <td>
                        <div class="font-weight-bold">{{ $a->pet->name }}</div>
                        <div class="small text-muted">{{ $a->pet->category->name }} &bull; @rupiah($a->pet->price)</div>
                    </td>
                    <td class="text-muted" style="max-width:260px">{{ \Illuminate\Support\Str::limit($a->reason, 80) }}</td>
                    <td>{{ $a->created_at->translatedFormat('d M Y') }}</td>
                    <td><span class="badge badge-{{ $a->stage['tone'] }}">{{ $a->stage['label'] }}</span></td>
                    <td>
                        @if($a->status === 'pending')
                            <button type="button" class="btn btn-success btn-sm js-confirm"
                                    data-url="{{ route('admin.adoptions.approve', $a) }}" data-tone="success" data-icon="fa-check"
                                    data-title="Setujui pengajuan?" data-btn="Ya, setujui"
                                    data-text="Tagihan sebesar @rupiah($a->pet->price) akan dibuat untuk {{ $a->user->name }}."><i class="fas fa-check"></i></button>
                            <button type="button" class="btn btn-outline-danger btn-sm js-confirm"
                                    data-url="{{ route('admin.adoptions.reject', $a) }}" data-icon="fa-times"
                                    data-title="Tolak pengajuan?" data-btn="Ya, tolak"
                                    data-text="Pengajuan {{ $a->user->name }} untuk {{ $a->pet->name }} akan ditolak."><i class="fas fa-times"></i></button>
                        @elseif($a->payment)
                            <a href="{{ route('admin.payments.show', $a->payment) }}" class="btn btn-outline-success btn-sm">Lihat transaksi</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty"><i class="fas fa-inbox"></i>Belum ada pengajuan.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="card-footer">{{ $adoptions->links() }}</div>
</div>
@endsection