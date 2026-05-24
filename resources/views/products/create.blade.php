@extends('layouts.app')

@section('title', 'Tambah Produk - Petshop Cashier')
@section('page_title', 'Tambah Produk')
@section('page_subtitle', 'Masukkan data produk baru untuk dijual di kasir')

@section('content')
<div class="panel p-4">
    <form method="POST" action="{{ route('products.store') }}">
        @include('products._form', ['submitLabel' => 'Simpan Produk'])
    </form>
</div>
@endsection
