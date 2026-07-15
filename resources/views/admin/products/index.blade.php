@extends('admin.layout')

@section('title', 'Master Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h3 class="section-title mb-0">Master Barang</h3>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari...">
            <button class="btn btn-wood btn-sm"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="btn btn-wood btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Featured</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->imageUrl() }}" width="44" height="44" style="object-fit:cover;border-radius:6px">
                                    <span>{{ $product->name }}</span>
                                </div>
                            </td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ format_rupiah($product->price) }}</td>
                            <td><span class="badge {{ $product->stock > 0 ? 'text-bg-light border' : 'text-bg-danger' }}">{{ $product->stock }}</span></td>
                            <td>{!! $product->is_featured ? '<i class="bi bi-star-fill text-warning"></i>' : '-' !!}</td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-wood"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $products->links() }}
@endsection
