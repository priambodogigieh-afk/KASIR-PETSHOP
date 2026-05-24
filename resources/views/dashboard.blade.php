@extends('layouts.app')

@section('title', 'Dashboard - Petshop Cashier')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan produk, transaksi, pendapatan, dan stok menipis')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card p-4">
            <div class="text-secondary small fw-semibold mb-2">Total Produk</div>
            <div class="display-6 fw-bold">{{ number_format($totalProducts) }}</div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card p-4">
            <div class="text-secondary small fw-semibold mb-2">Total Transaksi</div>
            <div class="display-6 fw-bold">{{ number_format($totalTransactions) }}</div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card p-4">
            <div class="text-secondary small fw-semibold mb-2">Total Pendapatan</div>
            <div class="h2 fw-bold text-primary mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
        <div class="stat-card p-4">
            <div class="text-secondary small fw-semibold mb-2">Produk Stok Menipis</div>
            <div class="display-6 fw-bold">{{ $lowStockProducts->count() }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-7">
        <div class="panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Transaksi Terbaru</h2>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('transactions.index') }}">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td><a class="fw-semibold text-decoration-none" href="{{ route('transactions.show', $transaction) }}">{{ $transaction->code }}</a></td>
                                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold mb-0">Stok Menipis</h2>
                <a class="btn btn-sm btn-primary" href="{{ route('products.create') }}">Tambah Produk</a>
            </div>
            <div class="vstack gap-2">
                @forelse ($lowStockProducts as $product)
                    <div class="d-flex justify-content-between align-items-center border rounded-3 p-3">
                        <div>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <div class="small text-secondary">{{ $product->code }} - {{ $product->category }}</div>
                        </div>
                        <span class="badge text-bg-warning">{{ $product->stock }} stok</span>
                    </div>
                @empty
                    <div class="text-center text-secondary py-4">Semua stok masih aman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
