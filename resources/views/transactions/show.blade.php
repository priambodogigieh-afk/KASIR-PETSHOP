@extends('layouts.app')

@section('title', 'Detail Transaksi - Petshop Cashier')
@section('page_title', 'Detail Transaksi')
@section('page_subtitle', $transaction->code)

@section('content')
<div class="panel p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold">{{ $transaction->code }}</h2>
            <div class="text-secondary">{{ $transaction->created_at->format('d M Y H:i') }} oleh {{ $transaction->user?->name ?? 'Admin' }}</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-primary" href="{{ route('transactions.receipt', $transaction) }}">Cetak Struk</a>
            <a class="btn btn-light" href="{{ route('transactions.index') }}">Kembali</a>
        </div>
    </div>
    <div class="table-responsive mb-4">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->details as $detail)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $detail->product_name }}</div>
                            <div class="small text-secondary">{{ $detail->product_code }}</div>
                        </td>
                        <td class="text-center">{{ $detail->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="row justify-content-end">
        <div class="col-md-5">
            <div class="border rounded-3 p-3">
                <div class="d-flex justify-content-between mb-2"><span>Total</span><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></div>
                <div class="d-flex justify-content-between mb-2"><span>Uang Bayar</span><strong>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</strong></div>
                <div class="d-flex justify-content-between"><span>Kembalian</span><strong class="text-primary">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</strong></div>
            </div>
        </div>
    </div>
</div>
@endsection
