@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="box">
                <div class="auth-head">
                    <div style="font-size:40px">🌿</div>
                    <h4 class="font-weight-bold mb-0">Buat Akun Baru</h4>
                    <small>Gabung dan temukan sahabat barumu</small>
                </div>
                <div class="p-4">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>No. Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="address" rows="2" class="form-control">{{ old('address') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Password (minimal 6 karakter)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Ulangi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                        <button class="btn btn-green btn-block">Daftar</button>
                    </form>
                    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="font-weight-bold">Masuk</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection