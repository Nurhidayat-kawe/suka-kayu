@extends('admin.layout')

@section('title', $product ? 'Edit Barang' : 'Tambah Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="section-title mb-0">{{ $product ? 'Edit Barang' : 'Tambah Barang' }}</h3>
    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-wood"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if($product) @method('PUT') @endif

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Gambar (opsional)</label>
                        <input type="text" name="image" class="form-control" placeholder="https://..." value="{{ old('image', $product->image ?? '') }}">
                        <small class="text-muted">Kosongkan untuk menggunakan placeholder.</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price ?? '') }}" required>
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock ?? 0) }}" required>
                        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control" value="{{ old('rating', $product->rating ?? 5) }}">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_featured" class="form-check-input" id="feat" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="feat">Tampilkan sebagai unggulan</label>
                    </div>
                </div>
            </div>

            <hr>
            <button class="btn btn-wood">Simpan</button>
        </form>

        @if($product)
            <form action="{{ route('admin.products.stock', $product) }}" method="POST" class="d-flex gap-2 align-items-center mt-3 flex-wrap">
                @csrf
                <span class="text-muted small">Atur Stok:</span>
                <select name="type" class="form-select form-select-sm" style="width:auto">
                    <option value="add">Tambah</option>
                    <option value="set">Set ke</option>
                </select>
                <input type="number" name="amount" class="form-control form-control-sm" style="width:100px" placeholder="jml" required>
                <button class="btn btn-outline-wood btn-sm">Update Stok</button>
            </form>
        @endif
    </div>
</div>
@endsection
