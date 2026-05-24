@extends('layouts.app')

@section('title', 'Transaksi Kasir - Petshop Cashier')
@section('page_title', 'Transaksi Kasir')
@section('page_subtitle', 'Pilih produk, masukkan jumlah beli, lalu simpan transaksi')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Transaksi belum bisa disimpan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-12 col-xl-7">
        <div class="panel p-4">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center mb-3">
                <h2 class="h5 fw-bold mb-0">Pilih Produk</h2>
                <input class="form-control" id="productSearch" style="max-width: 320px;" placeholder="Cari nama, kode, kategori">
            </div>
            <div class="row g-3" id="productList">
                @forelse ($products as $product)
                    <div class="col-12 col-md-6 product-item" data-keyword="{{ strtolower($product->code.' '.$product->name.' '.$product->category) }}">
                        <div class="product-card panel p-3 h-100"
                            data-id="{{ $product->id }}"
                            data-code="{{ $product->code }}"
                            data-name="{{ $product->name }}"
                            data-price="{{ $product->price }}"
                            data-stock="{{ $product->stock }}">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="fw-bold">{{ $product->name }}</div>
                                    <div class="small text-secondary">{{ $product->code }} - {{ $product->category }}</div>
                                </div>
                                <span class="badge {{ $product->stock <= 5 ? 'text-bg-warning' : 'text-bg-success' }}">Stok {{ $product->stock }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-end mt-3">
                                <div class="h5 fw-bold text-primary mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                <button class="btn btn-sm btn-primary" type="button">Tambah</button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary py-5">Belum ada produk dengan stok tersedia.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <form class="panel p-4" method="POST" action="{{ route('transactions.store') }}" id="checkoutForm">
            @csrf
            <input type="hidden" id="cartItemsInput" name="cart_items" value="{{ old('cart_items', '[]') }}">
            <h2 class="h5 fw-bold mb-3">Keranjang</h2>
            <div class="vstack gap-2 mb-3" id="cartList">
                <div class="text-center text-secondary border rounded-3 py-4" id="emptyCart">Keranjang masih kosong.</div>
            </div>
            <div class="border-top pt-3">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Total Bayar</span>
                    <strong class="fs-4 text-primary" id="totalAmount">Rp 0</strong>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="paidAmount">Uang Bayar</label>
                    <input class="form-control form-control-lg @error('paid_amount') is-invalid @enderror" id="paidAmount" name="paid_amount" type="number" min="0" step="100" value="{{ old('paid_amount', 0) }}" required>
                    @error('paid_amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="bg-primary-soft rounded-3 p-3 mb-3 d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Kembalian</span>
                    <strong class="fs-4 text-primary" id="changeAmount">Rp 0</strong>
                </div>
                <button class="btn btn-primary btn-lg w-100 fw-bold" type="submit">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const cart = new Map();
    const rupiah = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
    const cartList = document.getElementById('cartList');
    const emptyCartTemplate = document.getElementById('emptyCart');
    const totalAmount = document.getElementById('totalAmount');
    const paidAmount = document.getElementById('paidAmount');
    const changeAmount = document.getElementById('changeAmount');
    const cartItemsInput = document.getElementById('cartItemsInput');

    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', () => {
            const product = {
                id: Number(card.dataset.id),
                code: card.dataset.code,
                name: card.dataset.name,
                price: Number(card.dataset.price),
                stock: Number(card.dataset.stock),
            };
            const existing = cart.get(product.id) || { ...product, quantity: 0 };
            if (existing.quantity >= product.stock) {
                alert('Jumlah melebihi stok tersedia.');
                return;
            }
            existing.quantity += 1;
            cart.set(product.id, existing);
            renderCart();
        });
    });

    document.getElementById('productSearch').addEventListener('input', (event) => {
        const keyword = event.target.value.toLowerCase();
        document.querySelectorAll('.product-item').forEach(item => {
            item.classList.toggle('d-none', !item.dataset.keyword.includes(keyword));
        });
    });

    paidAmount.addEventListener('input', renderTotals);

    document.getElementById('checkoutForm').addEventListener('submit', (event) => {
        if (cart.size === 0) {
            event.preventDefault();
            alert('Keranjang belanja masih kosong.');
        }
    });

    function renderCart() {
        cartList.innerHTML = '';

        if (cart.size === 0) {
            cartList.appendChild(emptyCartTemplate);
        }

        cart.forEach(item => {
            const row = document.createElement('div');
            row.className = 'border rounded-3 p-3';
            row.innerHTML = `
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <div class="fw-semibold">${escapeHtml(item.name)}</div>
                        <div class="small text-secondary">${escapeHtml(item.code)} - ${rupiah.format(item.price)}</div>
                    </div>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-remove="${item.id}">Hapus</button>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="input-group input-group-sm" style="max-width: 145px;">
                        <button class="btn btn-outline-secondary" type="button" data-minus="${item.id}">-</button>
                        <input class="form-control text-center" type="number" min="1" max="${item.stock}" value="${item.quantity}" data-qty="${item.id}">
                        <button class="btn btn-outline-secondary" type="button" data-plus="${item.id}">+</button>
                    </div>
                    <strong>${rupiah.format(item.price * item.quantity)}</strong>
                </div>
            `;
            cartList.appendChild(row);
        });

        cartList.querySelectorAll('[data-remove]').forEach(button => button.addEventListener('click', () => {
            cart.delete(Number(button.dataset.remove));
            renderCart();
        }));

        cartList.querySelectorAll('[data-minus]').forEach(button => button.addEventListener('click', () => {
            const item = cart.get(Number(button.dataset.minus));
            item.quantity -= 1;
            if (item.quantity <= 0) cart.delete(item.id);
            renderCart();
        }));

        cartList.querySelectorAll('[data-plus]').forEach(button => button.addEventListener('click', () => {
            const item = cart.get(Number(button.dataset.plus));
            if (item.quantity < item.stock) item.quantity += 1;
            renderCart();
        }));

        cartList.querySelectorAll('[data-qty]').forEach(input => input.addEventListener('input', () => {
            const item = cart.get(Number(input.dataset.qty));
            item.quantity = Math.max(1, Math.min(item.stock, Number(input.value || 1)));
            renderCart();
        }));

        renderTotals();
    }

    function renderTotals() {
        const total = Array.from(cart.values()).reduce((sum, item) => sum + item.price * item.quantity, 0);
        const paid = Number(paidAmount.value || 0);
        totalAmount.textContent = rupiah.format(total);
        changeAmount.textContent = rupiah.format(Math.max(0, paid - total));
        cartItemsInput.value = JSON.stringify(Array.from(cart.values()).map(item => ({
            product_id: item.id,
            quantity: item.quantity,
        })));
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[character]));
    }

    renderCart();
</script>
@endpush
