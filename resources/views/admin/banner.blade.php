@extends('admin.layout')

@section('title', 'Header / Banner')

@section('content')
<h3 class="section-title mb-3">Header Banner (Carousel)</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="alert alert-info small">
    Ukuran banner dipaksa <strong>{{ $width }} x {{ $height }} px</strong> (crop otomatis). Maksimal <strong>{{ $remaining }}</strong> banner lagi (total 5).
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.banner.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Gambar (bisa lebih dari 1)</label>
                <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Judul (opsional, untuk seluruh set)</label>
                    <input type="text" name="titles[0]" class="form-control" placeholder="Mis. Promo Akhir Tahun">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subjudul (opsional)</label>
                    <input type="text" name="subtitles[0]" class="form-control" placeholder="Mis. Diskon sampai 30%">
                </div>
            </div>
            <button type="submit" class="btn btn-wood"><i class="bi bi-upload"></i> Unggah Banner</button>
        </form>
    </div>
</div>

<h5 class="section-title mb-3">Banner Saat Ini</h5>
@if($banners->count() == 0)
    <p class="text-muted">Belum ada banner. Header akan menampilkan hero default.</p>
@else
    <div class="row g-3">
        @foreach($banners as $banner)
            <div class="col-md-4">
                <div class="card">
                    <img src="{{ asset('banners/' . $banner->image) }}" class="card-img-top" style="height:120px;object-fit:cover" alt="{{ $banner->title }}">
                    <div class="card-body p-2">
                        <div class="small fw-semibold">{{ $banner->title ?? '-' }}</div>
                        <div class="small text-muted">{{ $banner->subtitle ?? '' }}</div>
                        <form method="POST" action="{{ route('admin.banner.destroy', $banner) }}" class="mt-2"
                              onsubmit="return confirm('Hapus banner ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
