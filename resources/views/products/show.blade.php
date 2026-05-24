@extends('layouts.app')

@section('title', 'Detail Produk - Petshop Cashier')
@section('page_title', 'Detail Produk')
@section('page_subtitle', $product->name)

@section('content')
<div class="panel p-4">
    <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
        <div>
            <span class="badge bg-primary-soft text-primary mb-2">{{ $product->category }}</span>
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="text-secondary mb-0">{{ $product->code }}</p>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-primary" href="{{ route('products.edit', $product) }}">Edit</a>
            <a class="btn btn-light" href="{{ route('products.index') }}">Kembali</a>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="small text-secondary">Harga</div>
                <div class="h3 fw-bold text-primary mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="border rounded-3 p-3">
                <div class="small text-secondary">Stok</div>
                <div class="h3 fw-bold mb-0">{{ $product->stock }}</div>
            </div>
        </div>
    </div>
    <h3 class="h6 fw-bold">Deskripsi</h3>
    <p class="text-secondary mb-0">{{ $product->description ?: 'Tidak ada deskripsi.' }}</p>
</div>
@endsection
