@extends('admin.layout')

@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="section-title mb-0">Kategori</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-wood btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Icon</th><th>Nama</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td style="font-size:1.4rem">{{ $cat->icon }}</td>
                            <td>{{ $cat->name }}</td>
                            <td>{{ $cat->products_count }}</td>
                            <td>
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-wood"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
{{ $categories->links() }}
@endsection
