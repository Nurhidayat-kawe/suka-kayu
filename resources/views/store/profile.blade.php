@extends('layouts.app')

@section('title', 'Profil - Suka Kayu')

@section('content')
<section class="py-4">
    <div class="container" style="max-width:680px">
        <h3 class="section-title mb-4">Profil Saya</h3>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                    </div>
                    <hr>
                    <p class="text-muted small">Kosongkan password jika tidak ingin mengubah.</p>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <button class="btn btn-wood">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
