@extends('layouts.app')

@section('title', 'Adopsi Saya - AdopsiPet')

@section('content')
<div class="container py-5">
    <h3 class="mb-1">Pengajuan adopsi saya</h3>
    <p class="text-muted mb-4">Pantau status pengajuan dan selesaikan pembayaran di sini.</p>

    <div class="box overflow-hidden">
        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th>Hewan</th>
                        <th>Biaya</th>
                        <th>Tanggal ajuan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($adoptions as $a)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($a->pet->image_url)
                                    <img src="{{ $a->pet->image_url }}" class="thumb mr-3" alt="">
                                @else
                                    <span class="thumb mr-3"><i class="fas fa-paw"></i></span>
                                @endif
                                <div>
                                    <a href="{{ route('pets.show', $a->pet) }}" class="font-weight-bold">{{ $a->pet->name }}</a>
                                    <div class="small text-muted">{{ $a->pet->category->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="font-weight-bold">@if($a->pet->price > 0) @rupiah($a->pet->price) @else Gratis @endif</td>
                        <td>{{ $a->created_at->translatedFormat('d M Y') }}</td>
                        <td><span class="pill pill-{{ $a->stage['tone'] }}">{{ $a->stage['label'] }}</span></td>
                        <td class="text-right">
                            @if($a->payment)
                                @if(in_array($a->payment->status, ['unpaid', 'rejected']))
                                    <a href="{{ route('payments.show', $a->payment) }}" class="btn btn-green btn-sm">Bayar sekarang</a>
                                @elseif($a->payment->status === 'waiting')
                                    <a href="{{ route('payments.show', $a->payment) }}" class="btn btn-light-green btn-sm">Lihat pembayaran</a>
                                @else
                                    <a href="{{ route('payments.invoice', $a->payment) }}" target="_blank" class="btn btn-outline-green btn-sm"><i class="fas fa-file-invoice mr-1"></i>Invoice</a>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty"><i class="fas fa-heart"></i>Kamu belum mengajukan adopsi.<br><a href="{{ route('home') }}" class="font-weight-bold">Cari hewan</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection