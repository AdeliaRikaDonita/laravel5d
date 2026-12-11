@extends('layouts.admin')

@section('title', 'Tambah Hewan')
@section('heading', 'Tambah Hewan')

@section('content')
<div class="card">
    <form action="{{ route('admin.pets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            @include('admin.pets._form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.pets.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection