<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::withCount('details')->latest()->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();

        return view('transactions.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'cart_items' => ['required', 'json'],
        ]);

        $cartItems = json_decode($data['cart_items'], true);

        if (! is_array($cartItems) || count($cartItems) === 0) {
            throw ValidationException::withMessages(['cart_items' => 'Keranjang belanja masih kosong.']);
        }

        $transaction = DB::transaction(function () use ($cartItems, $data): Transaction {
            $normalizedItems = [];
            $totalAmount = 0;

            foreach ($cartItems as $item) {
                $productId = $item['product_id'] ?? null;
                $quantity = (int) ($item['quantity'] ?? 0);

                if (! $productId || $quantity < 1) {
                    throw ValidationException::withMessages(['cart_items' => 'Data produk di keranjang tidak valid.']);
                }

                $product = Product::whereKey($productId)->lockForUpdate()->first();

                if (! $product) {
                    throw ValidationException::withMessages(['cart_items' => 'Produk tidak ditemukan.']);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart_items' => "Stok {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.",
                    ]);
                }

                $subtotal = (float) $product->price * $quantity;
                $totalAmount += $subtotal;

                $normalizedItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => (float) $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $paidAmount = (float) $data['paid_amount'];

            if ($paidAmount < $totalAmount) {
                throw ValidationException::withMessages(['paid_amount' => 'Uang bayar kurang dari total belanja.']);
            }

            $transaction = Transaction::create([
                'code' => $this->generateTransactionCode(),
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $paidAmount - $totalAmount,
            ]);

            foreach ($normalizedItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product']->id,
                    'product_code' => $item['product']->code,
                    'product_name' => $item['product']->name,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $transaction;
        });

        return redirect()
            ->route('transactions.receipt', $transaction)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('details.product', 'user');

        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction): View
    {
        $transaction->load('details', 'user');

        return view('transactions.receipt', compact('transaction'));
    }

    private function generateTransactionCode(): string
    {
        do {
            $code = 'TRX-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(4));
        } while (Transaction::where('code', $code)->exists());

        return $code;
    }
}
