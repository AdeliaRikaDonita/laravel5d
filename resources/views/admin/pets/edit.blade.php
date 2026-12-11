@extends('layouts.admin')

@section('title', 'Edit Hewan')
@section('heading', 'Edit Hewan')

@section('content')
<div class="card">
    <form action="{{ route('admin.pets.update', $pet) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.pets._form')
        </div>
        <div class="card-footer">
            <button class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.pets.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection