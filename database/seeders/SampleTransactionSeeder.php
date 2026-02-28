<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class SampleTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $product = Product::first();

        if (!$user || !$product) {
            $this->command->info('No user or product found, skipping sample transaction.');
            return;
        }

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'customer_id' => null,
            'payment_method' => 'cash',
            'subtotal' => $product->price,
            'tax' => 0,
            'discount' => 0,
            'total' => $product->price,
            'amount_paid' => $product->price,
            'change' => 0,
            'status' => 'completed',
            'notes' => 'Sample transaction created by seeder',
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => $product->price,
            'discount_per_item' => 0,
            'line_total' => $product->price,
        ]);

        $product->decrement('stock', 1);

        $this->command->info('Sample transaction created: ' . $transaction->transaction_number);
    }
}
