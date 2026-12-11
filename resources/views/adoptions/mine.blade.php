@extends('layouts.app')

@section('title', 'Adopsi Saya')

@section('content')
<div class="container py-5">
    <h3 class="font-weight-bold mb-3" style="color:#14532d">Pengajuan Adopsi Saya</h3>
    <div class="box overflow-hidden">
        <div class="table-responsive">
            <table class="table table-green mb-0">
                <thead>
                    <tr>
                        <th>Hewan</th>
                        <th>Kategori</th>
                        <th>Alasan</th>
                        <th>Tanggal Ajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($adoptions as $a)
                    <tr>
                        <td><a href="{{ route('pets.show', $a->pet) }}" class="font-weight-bold">{{ $a->pet->name }}</a></td>
                        <td>{{ $a->pet->category->name }}</td>
                        <td>{{ $a->reason }}</td>
                        <td>{{ $a->created_at->format('d-m-Y') }}</td>
                        <td>
                            @if($a->status === 'pending')
                                <span class="pill pill-wait">Menunggu</span>
                            @elseif($a->status === 'approved')
                                <span class="pill pill-ok">Disetujui</span>
                            @else
                                <span class="pill pill-no">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">Kamu belum mengajukan adopsi. <a href="{{ route('home') }}" class="font-weight-bold">Cari hewan</a></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection