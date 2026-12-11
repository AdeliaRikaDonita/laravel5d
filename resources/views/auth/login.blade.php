@extends('layouts.app')

@section('title', 'Masuk - AdopsiPet')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="box">
                <div class="auth-head">
                    <div class="auth-icon"><i class="fas fa-paw"></i></div>
                    <h4 class="mb-1">Selamat datang kembali</h4>
                    <small>Masuk untuk mengajukan adopsi</small>
                </div>
                <div class="p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 pl-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" autofocus>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">Ingat saya</label>
                        </div>
                        <button class="btn btn-green btn-block">Masuk</button>
                    </form>
                    <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="font-weight-bold">Daftar</a></p>
                    <hr>
                    <p class="small text-muted mb-0">
                        Akun contoh:<br>
                        Admin: admin@example.com / password<br>
                        User: user@example.com / password
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection