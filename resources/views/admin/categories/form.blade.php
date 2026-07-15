@extends('admin.layout')

@section('title', $category ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="section-title mb-0">{{ $category ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-outline-wood"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" style="max-width:480px">
            @csrf
            @if($category) @method('PUT') @endif
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name ?? '') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Icon (emoji)</label>
                <input type="text" name="icon" class="form-control" value="{{ old('icon', $category->icon ?? '') }}" placeholder="🪑">
            </div>
            <button class="btn btn-wood">Simpan</button>
        </form>
    </div>
</div>
@endsection
