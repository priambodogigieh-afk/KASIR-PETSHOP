<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Ekstensi pdo_sqlite tidak tersedia di lingkungan PHP ini.');
        }

        parent::setUp();
    }

    public function test_cashier_can_save_transaction_and_product_stock_is_reduced(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'code' => 'PK-TEST',
            'name' => 'Test Kibble',
            'category' => 'Pet Food',
            'price' => 10000,
            'stock' => 5,
            'description' => 'Produk untuk testing.',
        ]);

        $response = $this->actingAs($user)->post('/cashier', [
            'paid_amount' => 30000,
            'cart_items' => json_encode([
                ['product_id' => $product->id, 'quantity' => 2],
            ]),
        ]);

        $transaction = Transaction::first();

        $response->assertRedirect(route('transactions.receipt', $transaction));
        $this->assertSame('20000.00', $transaction->total_amount);
        $this->assertSame('30000.00', $transaction->paid_amount);
        $this->assertSame('10000.00', $transaction->change_amount);
        $this->assertSame(3, $product->fresh()->stock);

        $this->assertDatabaseHas('transaction_details', [
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'subtotal' => 20000,
        ]);
    }

    public function test_cashier_cannot_sell_more_than_available_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'code' => 'PK-STOCK',
            'name' => 'Limited Food',
            'category' => 'Pet Food',
            'price' => 15000,
            'stock' => 1,
            'description' => null,
        ]);

        $this->actingAs($user)->post('/cashier', [
            'paid_amount' => 50000,
            'cart_items' => json_encode([
                ['product_id' => $product->id, 'quantity' => 3],
            ]),
        ])->assertSessionHasErrors('cart_items');

        $this->assertSame(1, $product->fresh()->stock);
        $this->assertDatabaseCount('transactions', 0);
    }
}
