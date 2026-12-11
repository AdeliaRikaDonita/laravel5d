@extends('layouts.admin')

@section('title', 'Data Hewan')
@section('heading', 'Data Hewan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <a href="{{ route('admin.pets.create') }}" class="btn btn-primary btn-sm" style="color:#fff"><i class="fas fa-plus mr-1"></i> Tambah hewan</a>
        <form method="GET" class="form-inline">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm mr-2" placeholder="Cari nama hewan...">
            <button class="btn btn-sm btn-secondary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Hewan</th>
                    <th>Kategori</th>
                    <th>Umur</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th style="width:120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pets as $p)
                <tr>
                    <td>{{ $pets->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($p->image_url)
                                <img src="{{ $p->image_url }}" class="thumb mr-3" alt="">
                            @else
                                <span class="thumb mr-3"><i class="fas fa-paw"></i></span>
                            @endif
                            <div>
                                <div class="font-weight-bold">{{ $p->name }}</div>
                                <div class="small text-muted">{{ $p->gender }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $p->category->name }}</td>
                    <td>{{ $p->age }} tahun</td>
                    <td>@if($p->price > 0) @rupiah($p->price) @else <span class="text-muted">Gratis</span> @endif</td>
                    <td>
                        @if($p->status === 'available')
                            <span class="badge badge-success">Tersedia</span>
                        @else
                            <span class="badge badge-secondary">Diadopsi</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pets.edit', $p) }}" class="btn btn-outline-success btn-sm"><i class="fas fa-pen"></i></a>
                        <button type="button" class="btn btn-outline-danger btn-sm js-confirm"
                                data-url="{{ route('admin.pets.destroy', $p) }}" data-method="DELETE"
                                data-title="Hapus data hewan?" data-btn="Ya, hapus"
                                data-text="Data {{ $p->name }} beserta foto dan riwayat adopsinya akan dihapus permanen."><i class="fas fa-trash-alt"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7"><div class="empty"><i class="fas fa-paw"></i>Belum ada data hewan.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>
    <div class="card-footer">{{ $pets->links() }}</div>
</div>
@endsection