@extends('layouts.app')

@section('title', 'Edit Produk - Petshop Cashier')
@section('page_title', 'Edit Produk')
@section('page_subtitle', 'Perbarui data produk petshop')

@section('content')
<div class="panel p-4">
    <form method="POST" action="{{ route('products.update', $product) }}">
        @method('PUT')
        @include('products._form', ['submitLabel' => 'Update Produk'])
    </form>
</div>
@endsection
