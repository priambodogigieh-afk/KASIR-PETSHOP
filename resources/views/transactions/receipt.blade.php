@extends('layouts.app')

@section('title', 'Cetak Struk - Petshop Cashier')
@section('page_title', 'Cetak Struk')
@section('page_subtitle', $transaction->code)

@section('content')
<div class="mx-auto" style="max-width: 520px;">
    <div class="panel p-4">
        <div class="text-center border-bottom pb-3 mb-3">
            <h2 class="h4 fw-bold mb-1">Petshop Cashier</h2>
            <div class="small text-secondary">Struk Transaksi</div>
            <div class="small text-secondary">{{ $transaction->created_at->format('d M Y H:i') }}</div>
            <div class="small fw-semibold mt-2">{{ $transaction->code }}</div>
        </div>
        <div class="vstack gap-3">
            @foreach ($transaction->details as $detail)
                <div>
                    <div class="d-flex justify-content-between gap-3">
                        <strong>{{ $detail->product_name }}</strong>
                        <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="small text-secondary">{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</div>
                </div>
            @endforeach
        </div>
        <div class="border-top mt-3 pt-3">
            <div class="d-flex justify-content-between mb-2"><span>Total</span><strong>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between mb-2"><span>Uang Bayar</span><strong>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between fs-5"><span>Kembalian</span><strong>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</strong></div>
        </div>
        <div class="text-center small text-secondary border-top mt-3 pt-3">
            Terima kasih sudah berbelanja.
        </div>
    </div>
    <div class="d-flex gap-2 mt-3 no-print">
        <button class="btn btn-primary flex-fill" onclick="window.print()">Print</button>
        <a class="btn btn-light flex-fill" href="{{ route('transactions.index') }}">Riwayat</a>
    </div>
</div>
@endsection
