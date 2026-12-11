@extends('layouts.admin')

@section('title', 'Kategori')
@section('heading', 'Data Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm" style="color:#fff"><i class="fas fa-plus"></i> Tambah Kategori</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th style="width:60px">No</th><th>Nama</th><th>Slug</th><th>Jumlah Hewan</th><th style="width:170px">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($categories as $c)
                <tr>
                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->slug }}</td>
                    <td>{{ $c->pets_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-outline-success btn-sm">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus kategori ini? Semua hewan di dalamnya ikut terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $categories->links() }}</div>
</div>
@endsection