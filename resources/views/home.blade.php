@extends('layouts.app')

@section('title', 'Beranda - AdopsiPet')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="eyebrow"><i class="fas fa-heart"></i>Adopsi, jangan beli</span>
                <h1>Temukan <span>sahabat baru</span> untuk rumahmu</h1>
                <p class="lead text-muted my-4">Adopsi hewan peliharaan dengan proses yang jelas dan transparan, lalu beri mereka rumah yang penuh kasih.</p>
                <form method="GET" action="{{ route('home') }}#hewan" class="search-box">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <i class="fas fa-search"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama hewan...">
                    <button class="btn btn-green">Cari</button>
                </form>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="steps-card">
                    <div class="step">
                        <div class="step-no">1</div>
                        <div><h6>Pilih hewan</h6><p>Telusuri hewan berdasarkan kategori dan lihat profil lengkapnya.</p></div>
                    </div>
                    <div class="step">
                        <div class="step-no">2</div>
                        <div><h6>Ajukan adopsi</h6><p>Ceritakan alasanmu. Admin akan meninjau pengajuanmu.</p></div>
                    </div>
                    <div class="step">
                        <div class="step-no">3</div>
                        <div><h6>Bayar dan bawa pulang</h6><p>Selesaikan biaya adopsi, lalu unduh invoice sebagai bukti.</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container pt-5" id="hewan">
    <div class="d-flex justify-content-between align-items-end flex-wrap mb-3">
        <div>
            <h3 class="mb-1">Hewan yang menunggu rumah</h3>
            <p class="text-muted mb-0">{{ $pets->total() }} hewan tersedia untuk diadopsi</p>
        </div>
    </div>

    <div class="mb-4 mt-3">
        <a href="{{ route('home') }}#hewan" class="chip {{ request('category') ? '' : 'active' }}">Semua</a>
        @foreach($categories as $cat)
            <a href="{{ route('home', ['category' => $cat->slug]) }}#hewan"
               class="chip {{ request('category') === $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
        @endforeach
    </div>

    <div class="row">
        @forelse($pets as $pet)
            <div class="col-sm-6 col-lg-3 mb-4">
                <div class="pet-card h-100 d-flex flex-column">
                    @if($pet->image_url)
                        <img src="{{ $pet->image_url }}" class="pet-img" alt="{{ $pet->name }}">
                    @else
                        <div class="pet-placeholder"><i class="fas fa-paw"></i></div>
                    @endif
                    <div class="p-3 flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h5 class="mb-0">{{ $pet->name }}</h5>
                            <span class="pill pill-green">{{ $pet->category->name }}</span>
                        </div>
                        <div class="pet-meta mt-2">
                            <span class="mr-3"><i class="fas {{ $pet->gender === 'Jantan' ? 'fa-mars' : 'fa-venus' }}"></i>{{ $pet->gender }}</span>
                            <span><i class="fas fa-birthday-cake"></i>{{ $pet->age }} tahun</span>
                        </div>
                    </div>
                    <div class="px-3 pb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">Biaya adopsi</small>
                            <span class="price">@if($pet->price > 0) @rupiah($pet->price) @else Gratis @endif</span>
                        </div>
                        <a href="{{ route('pets.show', $pet) }}" class="btn btn-light-green btn-block">Lihat detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="box empty"><i class="fas fa-search"></i>Tidak ada hewan yang cocok dengan pencarianmu.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">{{ $pets->links() }}</div>
</div>
@endsection