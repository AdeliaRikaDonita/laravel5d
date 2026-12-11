@extends('layouts.app')

@section('title', $pet->name . ' - AdopsiPet')

@section('content')
<div class="container py-4">
    <a href="{{ route('home') }}" class="btn btn-link pl-0 font-weight-bold"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
    <div class="row mt-2">
        <div class="col-md-6 mb-4">
            @if($pet->image_url)
                <img src="{{ $pet->image_url }}" class="pet-img-lg" alt="{{ $pet->name }}">
            @else
                <div class="pet-placeholder-lg"><i class="fas fa-paw"></i></div>
            @endif
        </div>
        <div class="col-md-6">
            <div class="box p-4">
                <div class="d-flex align-items-center flex-wrap mb-2">
                    <h2 class="mb-0 mr-3">{{ $pet->name }}</h2>
                    <span class="pill pill-green mr-2">{{ $pet->category->name }}</span>
                    @if($pet->status === 'available')
                        <span class="pill pill-success">Tersedia</span>
                    @else
                        <span class="pill pill-secondary">Sudah diadopsi</span>
                    @endif
                </div>

                <div class="my-3 p-3 rounded" style="background:var(--g-50)">
                    <small class="text-muted d-block">Biaya adopsi</small>
                    <span class="price" style="font-size:1.6rem">@if($pet->price > 0) @rupiah($pet->price) @else Gratis @endif</span>
                </div>

                <table class="table table-sm mb-2">
                    <tr><th style="width:150px" class="text-muted font-weight-normal">Umur</th><td>{{ $pet->age }} tahun</td></tr>
                    <tr><th class="text-muted font-weight-normal">Jenis kelamin</th><td>{{ $pet->gender }}</td></tr>
                </table>
                <p class="text-muted">{{ $pet->description }}</p>

                <hr>
                @if($pet->status !== 'available')
                    <div class="alert alert-secondary mb-0">Hewan ini sudah menemukan rumah baru.</div>
                @elseif($sudahMengajukan)
                    <div class="alert alert-success mb-0">Kamu sudah mengajukan adopsi untuk hewan ini. Pantau statusnya di halaman <a href="{{ route('adoptions.mine') }}" class="font-weight-bold">Adopsi Saya</a>.</div>
                @elseif($sedangDiproses)
                    <div class="alert alert-warning mb-0">Hewan ini sedang dalam proses adopsi oleh pengaju lain.</div>
                @else
                    @auth
                        <h5>Ajukan adopsi</h5>
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 pl-3">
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
                            <button class="btn btn-green btn-lg btn-block">Ajukan adopsi</button>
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