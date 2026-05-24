@extends('layouts.app')

@section('title', 'Transaksi Kasir - Petshop Cashier')
@section('page_title', 'Transaksi Kasir')
@section('page_subtitle', 'Pilih produk, masukkan jumlah beli, lalu simpan transaksi')
@section('content_wrapper_class', 'p-0')

@section('content')
@if ($errors->any())
    <div class="no-print m-4 rounded-lg border border-error-container bg-error-container/40 p-4 text-sm text-error">
        <strong>Transaksi belum bisa disimpan.</strong>
        <ul class="mb-0 mt-2 list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="flex min-h-[calc(100vh-64px)] flex-col overflow-hidden bg-surface xl:flex-row">
    <div class="flex min-h-0 flex-1 flex-col border-r border-outline-variant xl:w-3/5">
        <div class="flex gap-2 overflow-x-auto bg-surface-container-low p-4 custom-scrollbar">
            <button class="category-filter rounded-full bg-primary px-6 py-2 font-mono text-sm font-bold text-on-primary shadow-sm" data-category="all" type="button">All Items</button>
            @foreach ($products->pluck('category')->unique()->sort() as $category)
                <button class="category-filter whitespace-nowrap rounded-full border border-outline-variant bg-surface-container-lowest px-6 py-2 font-mono text-sm text-on-surface-variant transition-colors hover:border-primary" data-category="{{ strtolower($category) }}" type="button">{{ $category }}</button>
            @endforeach
        </div>

        <div class="border-b border-outline-variant bg-surface px-4 py-3 sm:hidden">
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input id="productSearchMobile" class="w-full rounded-full border-0 bg-surface-container-low py-2 pl-10 pr-4 text-sm outline-none focus:ring-2 focus:ring-primary" placeholder="Cari produk atau scan barcode..." type="text">
            </div>
        </div>

        <div id="productList" class="grid flex-1 grid-cols-1 gap-4 overflow-y-auto p-4 custom-scrollbar sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
            @forelse ($products as $product)
                @php
                    $icon = match (strtolower($product->category)) {
                        'toys' => 'toys',
                        'accessories' => 'pets',
                        'medicine' => 'medication',
                        'grooming' => 'shower',
                        default => 'nutrition',
                    };
                    $categoryColor = match (strtolower($product->category)) {
                        'toys' => 'from-yellow-100 to-teal-100',
                        'accessories' => 'from-sky-100 to-teal-100',
                        'medicine' => 'from-red-50 to-teal-100',
                        'grooming' => 'from-indigo-50 to-teal-100',
                        default => 'from-emerald-50 to-teal-100',
                    };
                @endphp
                <button class="product-card group flex min-h-[260px] flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest text-left transition-all hover:border-primary"
                    data-id="{{ $product->id }}"
                    data-code="{{ $product->code }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ $product->price }}"
                    data-stock="{{ $product->stock }}"
                    data-category="{{ strtolower($product->category) }}"
                    data-keyword="{{ strtolower($product->code.' '.$product->name.' '.$product->category) }}"
                    type="button">
                    <div class="relative grid h-32 place-items-center bg-gradient-to-br {{ $categoryColor }}">
                        <span class="material-symbols-outlined text-[56px] text-primary transition-transform duration-500 group-hover:scale-110">{{ $icon }}</span>
                        @if ($product->stock <= 5)
                            <span class="absolute right-2 top-2 rounded bg-secondary-container px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-on-secondary-container">Low Stock</span>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-3">
                        <p class="mb-1 line-clamp-2 font-semibold leading-tight text-on-surface-variant">{{ $product->name }}</p>
                        <p class="mb-3 font-mono text-xs text-outline">SKU: {{ $product->code }}</p>
                        <div class="mt-auto flex items-center justify-between">
                            <div>
                                <span class="font-bold text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <p class="mb-0 text-xs text-outline">Stok {{ $product->stock }}</p>
                            </div>
                            <span class="grid h-9 w-9 place-items-center rounded-lg bg-primary/10 text-primary transition-colors group-hover:bg-primary group-hover:text-on-primary">
                                <span class="material-symbols-outlined">add</span>
                            </span>
                        </div>
                    </div>
                </button>
            @empty
                <div class="col-span-full grid place-items-center rounded-xl border border-dashed border-outline-variant bg-surface-container-lowest p-10 text-center text-on-surface-variant">
                    Belum ada produk dengan stok tersedia.
                </div>
            @endforelse
        </div>
    </div>

    <form class="flex min-h-0 flex-col border-l border-outline-variant bg-surface-container-low xl:w-2/5" method="POST" action="{{ route('transactions.store') }}" id="checkoutForm">
        @csrf
        <input type="hidden" id="cartItemsInput" name="cart_items" value="{{ old('cart_items', '[]') }}">

        <div class="flex items-center justify-between border-b border-outline-variant bg-surface-container-lowest p-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">shopping_cart</span>
                <h2 class="mb-0 font-display text-xl font-semibold">Current Order</h2>
            </div>
            <button id="clearCart" class="rounded-lg px-3 py-1 font-mono text-sm text-error transition-colors hover:bg-error-container/30" type="button">Clear All</button>
        </div>

        <div id="cartList" class="flex-1 space-y-3 overflow-y-auto p-4 custom-scrollbar">
            <div id="emptyCart" class="rounded-xl border border-dashed border-outline-variant bg-surface-container-lowest p-8 text-center text-on-surface-variant">
                Keranjang masih kosong.
            </div>
        </div>

        <div class="space-y-4 border-t border-outline-variant bg-surface-container-lowest p-4 lg:p-6">
            <div class="space-y-2">
                <div class="flex justify-between font-mono text-sm text-on-surface-variant">
                    <span id="subtotalText">Subtotal (0 items)</span>
                    <span id="subtotalAmount">Rp 0</span>
                </div>
                <div class="border-t border-dashed border-outline-variant pt-2">
                    <div class="flex items-end justify-between gap-4">
                        <span class="font-display text-xl font-semibold">Grand Total</span>
                        <span class="text-right font-display text-3xl font-bold text-primary" id="totalAmount">Rp 0</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="space-y-1">
                    <label class="font-mono text-xs font-bold uppercase tracking-wider text-outline" for="paidAmount">Payment Received</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 font-bold text-primary">Rp</span>
                        <input class="w-full rounded-lg border border-outline-variant bg-surface py-3 pl-10 pr-3 text-right font-display text-xl font-semibold outline-none focus:border-primary focus:ring-2 focus:ring-primary/40 @error('paid_amount') border-error @enderror" id="paidAmount" name="paid_amount" type="number" min="0" step="100" value="{{ old('paid_amount', 0) }}" required>
                    </div>
                    @error('paid_amount') <p class="mb-0 text-sm text-error">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-1">
                    <label class="font-mono text-xs font-bold uppercase tracking-wider text-outline">Change Due</label>
                    <div class="w-full rounded-lg border border-secondary-container bg-secondary-container/30 py-3 pr-3 text-right font-display text-xl font-semibold text-on-secondary-container" id="changeAmount">
                        Rp 0
                    </div>
                </div>
            </div>

            <div class="flex gap-2">
                <button class="flex flex-1 items-center justify-center gap-2 rounded-xl bg-primary py-4 font-display text-lg font-bold text-on-primary shadow-lg shadow-primary/20 transition-all active:scale-[0.98]" type="submit">
                    <span class="material-symbols-outlined">print</span>
                    Save & Print
                </button>
                <button class="grid w-16 place-items-center rounded-xl bg-tertiary-fixed py-4 font-bold text-primary transition-colors hover:bg-primary-container" type="button" title="Card payment">
                    <span class="material-symbols-outlined">credit_card</span>
                </button>
            </div>

            <div class="flex items-center gap-3 rounded-lg border border-secondary-container/20 bg-secondary-container/10 p-3">
                <span class="material-symbols-outlined text-secondary">loyalty</span>
                <div>
                    <p class="mb-0 font-mono text-xs font-bold text-secondary">Loyalty Points Earned</p>
                    <p class="mb-0 font-mono text-sm text-on-secondary-container" id="loyaltyText">+0 Points for this transaction</p>
                </div>
            </div>
        </div>
    </form>
</section>

<div class="no-print fixed bottom-6 left-4 hidden gap-2 lg:left-[300px] lg:flex">
    <div class="glass-effect flex items-center gap-2 rounded-full border border-outline/20 bg-inverse-surface px-4 py-2 text-inverse-on-surface shadow-lg">
        <span class="h-2 w-2 animate-pulse rounded-full bg-primary-container"></span>
        <span class="font-mono text-sm">System Online • Cloud Sync Active</span>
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
    const subtotalAmount = document.getElementById('subtotalAmount');
    const subtotalText = document.getElementById('subtotalText');
    const paidAmount = document.getElementById('paidAmount');
    const changeAmount = document.getElementById('changeAmount');
    const loyaltyText = document.getElementById('loyaltyText');
    const cartItemsInput = document.getElementById('cartItemsInput');
    const productCards = document.querySelectorAll('.product-card');
    const searchInputs = [
        document.getElementById('globalSearch'),
        document.getElementById('productSearchMobile'),
    ].filter(Boolean);
    let activeCategory = 'all';
    let activeKeyword = '';

    productCards.forEach(card => {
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
            card.classList.add('scale-95');
            setTimeout(() => card.classList.remove('scale-95'), 100);
            renderCart();
        });
    });

    document.querySelectorAll('.category-filter').forEach(button => {
        button.addEventListener('click', () => {
            activeCategory = button.dataset.category;
            document.querySelectorAll('.category-filter').forEach(item => {
                item.classList.remove('bg-primary', 'text-on-primary');
                item.classList.add('bg-surface-container-lowest', 'text-on-surface-variant', 'border', 'border-outline-variant');
            });
            button.classList.add('bg-primary', 'text-on-primary');
            button.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant', 'border-outline-variant');
            filterProducts();
        });
    });

    searchInputs.forEach(input => input.addEventListener('input', (event) => {
        activeKeyword = event.target.value.toLowerCase();
        searchInputs.forEach(otherInput => {
            if (otherInput !== event.target) otherInput.value = event.target.value;
        });
        filterProducts();
    }));

    document.getElementById('clearCart').addEventListener('click', () => {
        cart.clear();
        renderCart();
    });

    paidAmount.addEventListener('input', renderTotals);

    document.getElementById('checkoutForm').addEventListener('submit', (event) => {
        if (cart.size === 0) {
            event.preventDefault();
            alert('Keranjang belanja masih kosong.');
        }
    });

    function filterProducts() {
        productCards.forEach(card => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesKeyword = card.dataset.keyword.includes(activeKeyword);
            card.classList.toggle('hidden', !(matchesCategory && matchesKeyword));
        });
    }

    function renderCart() {
        cartList.innerHTML = '';

        if (cart.size === 0) {
            cartList.appendChild(emptyCartTemplate);
        }

        cart.forEach(item => {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-3';
            row.innerHTML = `
                <div class="grid h-16 w-16 flex-shrink-0 place-items-center overflow-hidden rounded-lg bg-surface-variant">
                    <span class="material-symbols-outlined text-primary">pets</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="mb-0 truncate font-semibold text-on-surface">${escapeHtml(item.name)}</h3>
                    <p class="mb-0 font-mono text-xs font-bold text-primary">${rupiah.format(item.price)}</p>
                </div>
                <div class="flex items-center gap-2 rounded-lg border border-outline-variant bg-surface p-1">
                    <button class="grid h-7 w-7 place-items-center rounded transition-colors hover:bg-surface-variant" type="button" data-minus="${item.id}">-</button>
                    <input class="w-10 border-0 bg-transparent p-0 text-center font-mono text-sm outline-none focus:ring-0" type="number" min="1" max="${item.stock}" value="${item.quantity}" data-qty="${item.id}">
                    <button class="grid h-7 w-7 place-items-center rounded transition-colors hover:bg-surface-variant" type="button" data-plus="${item.id}">+</button>
                </div>
                <div class="w-24 text-right">
                    <p class="mb-1 font-bold">${rupiah.format(item.price * item.quantity)}</p>
                    <button class="text-outline transition-colors hover:text-error" type="button" data-remove="${item.id}">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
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
        const items = Array.from(cart.values());
        const total = items.reduce((sum, item) => sum + item.price * item.quantity, 0);
        const quantity = items.reduce((sum, item) => sum + item.quantity, 0);
        const paid = Number(paidAmount.value || 0);
        subtotalText.textContent = `Subtotal (${quantity} items)`;
        subtotalAmount.textContent = rupiah.format(total);
        totalAmount.textContent = rupiah.format(total);
        changeAmount.textContent = rupiah.format(Math.max(0, paid - total));
        loyaltyText.textContent = `+${Math.floor(total / 1000)} Points for this transaction`;
        cartItemsInput.value = JSON.stringify(items.map(item => ({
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
