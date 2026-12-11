@extends('layouts.admin')

@section('title', 'Data Hewan')
@section('heading', 'Data Hewan')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.pets.create') }}" class="btn btn-primary btn-sm" style="color:#fff"><i class="fas fa-plus"></i> Tambah Hewan</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Status</th>
                    <th style="width:170px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pets as $p)
                <tr>
                    <td>{{ $pets->firstItem() + $loop->index }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->category->name }}</td>
                    <td>{{ $p->age }} tahun</td>
                    <td>{{ $p->gender }}</td>
                    <td>
                        @if($p->status === 'available')
                            <span class="badge badge-success">Tersedia</span>
                        @else
                            <span class="badge badge-secondary">Diadopsi</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pets.edit', $p) }}" class="btn btn-outline-success btn-sm">Edit</a>
                        <form action="{{ route('admin.pets.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data hewan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada data hewan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $pets->links() }}</div>
</div>
@endsection