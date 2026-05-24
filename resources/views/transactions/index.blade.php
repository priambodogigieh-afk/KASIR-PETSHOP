@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Petshop Cashier')
@section('page_title', 'Riwayat Transaksi')
@section('page_subtitle', 'Daftar transaksi beserta detail barang yang dibeli')

@section('content')
<div class="panel p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h5 fw-bold mb-0">Daftar Transaksi</h2>
        <a class="btn btn-primary" href="{{ route('transactions.create') }}">Transaksi Baru</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Transaksi</th>
                    <th class="text-center">Barang</th>
                    <th class="text-end">Total Bayar</th>
                    <th class="text-end">Uang Bayar</th>
                    <th class="text-end">Kembalian</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        <td class="fw-semibold">{{ $transaction->code }}</td>
                        <td class="text-center">{{ $transaction->details_count }}</td>
                        <td class="text-end">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('transactions.show', $transaction) }}">Detail</a>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('transactions.receipt', $transaction) }}">Struk</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-5">Belum ada riwayat transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $transactions->links() }}
</div>
@endsection
