@extends('layouts.admin')

@section('title', 'Kategori')
@section('heading', 'Data Kategori')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm" style="color:#fff"><i class="fas fa-plus mr-1"></i> Tambah kategori</a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr><th style="width:60px">No</th><th>Nama</th><th>Slug</th><th>Jumlah hewan</th><th style="width:170px">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse($categories as $c)
                <tr>
                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                    <td class="font-weight-bold">{{ $c->name }}</td>
                    <td class="text-muted">{{ $c->slug }}</td>
                    <td>{{ $c->pets_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-outline-success btn-sm"><i class="fas fa-pen"></i></a>
                        <button type="button" class="btn btn-outline-danger btn-sm js-confirm"
                                data-url="{{ route('admin.categories.destroy', $c) }}" data-method="DELETE"
                                data-title="Hapus kategori?" data-btn="Ya, hapus"
                                data-text="Kategori {{ $c->name }} dan semua hewan di dalamnya akan ikut terhapus."><i class="fas fa-trash-alt"></i></button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty"><i class="fas fa-tags"></i>Belum ada kategori.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $categories->links() }}</div>
</div>
@endsection