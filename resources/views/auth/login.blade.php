@extends('layouts.app')

@section('title', 'Login - Suka Kayu')

@section('content')
<section class="py-5">
    <div class="container" style="max-width:440px">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="section-title text-center mb-4">Masuk</h3>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-wood w-100">Masuk</button>
                </form>
                <p class="text-center mt-3 small">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
                <p class="text-center small text-muted">Admin: admin@sukakayu.com / password</p>
            </div>
        </div>
    </div>
</section>
@endsection
