@extends('admin.layout')

@section('title', 'Pengaturan')

@section('content')
<h3 class="section-title mb-3">Pengaturan Toko</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Perusahaan</label>
                <input type="text" name="company_name" class="form-control"
                    value="{{ old('company_name', $settings['company_name'] ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tagline / Deskripsi Singkat</label>
                <input type="text" name="company_tagline" class="form-control"
                    value="{{ old('company_tagline', $settings['company_tagline'] ?? '') }}" required>
                <div class="form-text">Contoh: Lembaga Pendidikan dan Produksi Kerajinan Kayu</div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="address" class="form-control" rows="2" required>{{ old('address', $settings['address'] ?? '') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', $settings['email'] ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nomor WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control"
                    value="{{ old('whatsapp', $settings['whatsapp'] ?? '') }}" required>
                <div class="form-text">Format internasional tanpa tanda +, mis. 628123456789</div>
            </div>
            <button type="submit" class="btn btn-wood"><i class="bi bi-save"></i> Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
