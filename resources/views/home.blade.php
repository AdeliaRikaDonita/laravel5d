@extends('layouts.app')

@section('title', 'Beranda - Sistem Adopsi Hewan')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="pill pill-green mb-3">🌿 Adopsi, jangan beli</span>
                <h1 class="display-4">Temukan <span>Sahabat Baru</span> untuk Rumahmu</h1>
                <p class="lead text-muted mb-4">Adopsi hewan peliharaan dan beri mereka rumah yang penuh kasih.</p>
                <form method="GET" action="{{ route('home') }}" class="search-box">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama hewan...">
                    <button class="btn btn-green">Cari</button>
                </form>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-art">🐶🐱🐰</div>
            </div>
        </div>
    </div>
</div>

<div class="container pt-5">
    <h3 class="font-weight-bold mb-3" style="color:#14532d">Hewan yang Menunggu Rumah</h3>

    <div class="mb-4">
        <a href="{{ route('home') }}" class="chip {{ request('category') ? '' : 'active' }}">Semua</a>
        @foreach($categories as $cat)
            <a href="{{ route('home', ['category' => $cat->slug]) }}"
               class="chip {{ request('category') === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    <div class="row">
        @forelse($pets as $pet)
            <div class="col-sm-6 col-lg-3 mb-4">
                <div class="pet-card h-100 d-flex flex-column">
                    @if($pet->image)
                        <img src="{{ asset('storage/' . $pet->image) }}" class="pet-img" alt="{{ $pet->name }}">
                    @else
                        <div class="pet-placeholder">🐾</div>
                    @endif
                    <div class="p-3 flex-grow-1">
                        <h5 class="font-weight-bold mb-1" style="color:#14532d">{{ $pet->name }}</h5>
                        <span class="pill pill-green">{{ $pet->category->name }}</span>
                        <p class="text-muted small mt-2 mb-0">{{ $pet->gender }} &bull; {{ $pet->age }} tahun</p>
                    </div>
                    <div class="px-3 pb-3">
                        <a href="{{ route('pets.show', $pet) }}" class="btn btn-green btn-block">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="box text-center text-muted p-5">Belum ada hewan yang tersedia.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection