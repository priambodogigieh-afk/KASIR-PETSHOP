@extends('layouts.app')

@section('title', 'Produk - Petshop Cashier')
@section('page_title', 'CRUD Produk')
@section('page_subtitle', 'Kelola kode produk, kategori, harga, stok, dan deskripsi')

@section('content')
<div class="panel p-4">
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center mb-4">
        <form class="d-flex gap-2" method="GET" action="{{ route('products.index') }}">
            <input class="form-control" name="search" value="{{ $search }}" placeholder="Cari produk, kode, kategori">
            <button class="btn btn-outline-primary" type="submit">Cari</button>
        </form>
        <a class="btn btn-primary fw-semibold" href="{{ route('products.create') }}">Tambah Produk</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-end">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="fw-semibold">{{ $product->code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category }}</td>
                        <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge {{ $product->stock <= 5 ? 'text-bg-warning' : 'text-bg-success' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('products.show', $product) }}">Detail</a>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('products.edit', $product) }}">Edit</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-start-0" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">Produk belum tersedia.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection
