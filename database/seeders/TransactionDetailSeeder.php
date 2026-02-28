<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionDetailSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = Transaction::all();
        $products = Product::all();

        $transactionDetails = [
            // Transaction 1 details
            [
                'transaction_id' => $transactions->first()->id,
                'product_id' => $products->first()->id,
                'quantity' => 1,
                'unit_price' => 4500000.00,
                'discount_per_item' => 0.00,
                'line_total' => 4500000.00,
            ],
            [
                'transaction_id' => $transactions->first()->id,
                'product_id' => $products->skip(1)->first()->id,
                'quantity' => 1,
                'unit_price' => 8500000.00,
                'discount_per_item' => 0.00,
                'line_total' => 8500000.00,
            ],
            [
                'transaction_id' => $transactions->first()->id,
                'product_id' => $products->skip(2)->first()->id,
                'quantity' => 5,
                'unit_price' => 75000.00,
                'discount_per_item' => 0.00,
                'line_total' => 375000.00,
            ],

            // Transaction 2 details
            [
                'transaction_id' => $transactions->skip(1)->first()->id,
                'product_id' => $products->skip(3)->first()->id,
                'quantity' => 2,
                'unit_price' => 1200000.00,
                'discount_per_item' => 100000.00,
                'line_total' => 2200000.00,
            ],
            [
                'transaction_id' => $transactions->skip(1)->first()->id,
                'product_id' => $products->skip(8)->first()->id,
                'quantity' => 1,
                'unit_price' => 2500000.00,
                'discount_per_item' => 0.00,
                'line_total' => 2500000.00,
            ],

            // Transaction 3 details
            [
                'transaction_id' => $transactions->skip(2)->first()->id,
                'product_id' => $products->skip(4)->first()->id,
                'quantity' => 10,
                'unit_price' => 3500.00,
                'discount_per_item' => 0.00,
                'line_total' => 35000.00,
            ],

            // Transaction 4 details
            [
                'transaction_id' => $transactions->skip(3)->first()->id,
                'product_id' => $products->skip(5)->first()->id,
                'quantity' => 5,
                'unit_price' => 5000.00,
                'discount_per_item' => 500.00,
                'line_total' => 22500.00,
            ],
            [
                'transaction_id' => $transactions->skip(3)->first()->id,
                'product_id' => $products->skip(6)->first()->id,
                'quantity' => 3,
                'unit_price' => 3500.00,
                'discount_per_item' => 0.00,
                'line_total' => 10500.00,
            ],
            [
                'transaction_id' => $transactions->skip(3)->first()->id,
                'product_id' => $products->skip(9)->first()->id,
                'quantity' => 1,
                'unit_price' => 350000.00,
                'discount_per_item' => 0.00,
                'line_total' => 350000.00,
            ],
        ];

        foreach ($transactionDetails as $detail) {
            TransactionDetail::create($detail);
        }
    }
}
