@extends('layouts.app')

@section('title', $pet->name . ' - Sistem Adopsi Hewan')

@section('content')
<div class="container py-4">
    <a href="{{ route('home') }}" class="btn btn-link pl-0 font-weight-bold">&larr; Kembali</a>
    <div class="row mt-2">
        <div class="col-md-6 mb-4">
            @if($pet->image)
                <img src="{{ asset('storage/' . $pet->image) }}" class="pet-img-lg" alt="{{ $pet->name }}">
            @else
                <div class="pet-placeholder-lg">🐾</div>
            @endif
        </div>
        <div class="col-md-6">
            <div class="box p-4">
                <h2 class="font-weight-bold" style="color:#14532d">{{ $pet->name }}</h2>
                <span class="pill pill-green">{{ $pet->category->name }}</span>
                @if($pet->status === 'available')
                    <span class="pill pill-ok">Tersedia</span>
                @else
                    <span class="pill pill-gray">Sudah diadopsi</span>
                @endif

                <table class="table table-sm mt-3 mb-2">
                    <tr><th style="width:140px" class="text-muted font-weight-normal">Umur</th><td>{{ $pet->age }} tahun</td></tr>
                    <tr><th class="text-muted font-weight-normal">Jenis Kelamin</th><td>{{ $pet->gender }}</td></tr>
                </table>
                <p class="text-muted">{{ $pet->description }}</p>

                <hr>
                @if($pet->status !== 'available')
                    <div class="alert alert-secondary mb-0">Hewan ini sudah menemukan rumah baru.</div>
                @elseif($sudahMengajukan)
                    <div class="alert alert-success mb-0">Kamu sudah mengajukan adopsi untuk hewan ini. Tunggu persetujuan admin ya.</div>
                @else
                    @auth
                        <h5 class="font-weight-bold" style="color:#14532d">Ajukan Adopsi</h5>
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('adoptions.store', $pet) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Alasan ingin mengadopsi</label>
                                <textarea name="reason" rows="4" class="form-control" placeholder="Ceritakan kenapa kamu ingin mengadopsi {{ $pet->name }} (minimal 10 karakter)">{{ old('reason') }}</textarea>
                            </div>
                            <button class="btn btn-green btn-lg btn-block">Ajukan Adopsi</button>
                        </form>
                    @else
                        <div class="alert alert-success mb-0">
                            Silakan <a href="{{ route('login') }}" class="font-weight-bold">masuk</a> atau <a href="{{ route('register') }}" class="font-weight-bold">daftar</a> dulu untuk mengajukan adopsi.
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</div>
@endsection