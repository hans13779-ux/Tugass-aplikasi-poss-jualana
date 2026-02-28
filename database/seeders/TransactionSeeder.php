<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = [
            [
                'user_id' => 2, // Cashier User
                'customer_id' => 1, // Ahmad Surya
                'transaction_number' => 'TRX-001',
                'payment_method' => 'cash',
                'subtotal' => 4500000.00,
                'tax' => 0.00,
                'discount' => 0.00,
                'total' => 4500000.00,
                'amount_paid' => 4500000.00,
                'change' => 0.00,
                'status' => 'completed',
                'notes' => 'Pembelian smartphone',
            ],
            [
                'user_id' => 2, // Cashier User
                'customer_id' => 2, // PT. Maju Bersama
                'transaction_number' => 'TRX-002',
                'payment_method' => 'transfer',
                'subtotal' => 1975000.00,
                'tax' => 0.00,
                'discount' => 25000.00,
                'total' => 1950000.00,
                'amount_paid' => 1950000.00,
                'change' => 0.00,
                'status' => 'completed',
                'notes' => 'Pembelian kaos dan sepatu dengan diskon',
            ],
            [
                'user_id' => 3, // Manager User
                'customer_id' => 3, // Siti Nurhaliza
                'transaction_number' => 'TRX-003',
                'payment_method' => 'credit_card',
                'subtotal' => 18500.00,
                'tax' => 0.00,
                'discount' => 0.00,
                'total' => 18500.00,
                'amount_paid' => 18500.00,
                'change' => 0.00,
                'status' => 'completed',
                'notes' => 'Pembelian produk perawatan pribadi',
            ],
            [
                'user_id' => 2, // Cashier User
                'customer_id' => 4, // CV. Sukses Abadi
                'transaction_number' => 'TRX-004',
                'payment_method' => 'debit_card',
                'subtotal' => 10900000.00,
                'tax' => 0.00,
                'discount' => 100000.00,
                'total' => 10800000.00,
                'amount_paid' => 10800000.00,
                'change' => 0.00,
                'status' => 'completed',
                'notes' => 'Pembelian laptop dan vacuum cleaner dengan diskon',
            ],
        ];

        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }
    }
}
