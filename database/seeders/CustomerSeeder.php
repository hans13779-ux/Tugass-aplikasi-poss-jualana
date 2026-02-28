<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Ahmad Surya',
                'email' => 'ahmad.surya@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Sudirman No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '10230',
                'credit_limit' => 5000000.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
            [
                'name' => 'PT. Maju Bersama',
                'email' => 'contact@majubersama.com',
                'phone' => '021-5551234',
                'address' => 'Jl. Thamrin No. 456',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '10340',
                'credit_limit' => 25000000.00,
                'outstanding_balance' => 5000000.00,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com',
                'phone' => '081345678901',
                'address' => 'Jl. Malioboro No. 78',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'postal_code' => '55281',
                'credit_limit' => 2000000.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
            [
                'name' => 'CV. Sukses Abadi',
                'email' => 'info@suksesabadi.com',
                'phone' => '031-7778888',
                'address' => 'Jl. Tunjungan No. 234',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60275',
                'credit_limit' => 15000000.00,
                'outstanding_balance' => 2000000.00,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081456789012',
                'address' => 'Jl. Braga No. 56',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40111',
                'credit_limit' => 1000000.00,
                'outstanding_balance' => 0.00,
                'customer_type' => 'retail',
                'is_active' => true,
            ],
            [
                'name' => 'UD. Makmur Jaya',
                'email' => 'sales@makmurjaya.com',
                'phone' => '024-9990000',
                'address' => 'Jl. Pahlawan No. 789',
                'city' => 'Semarang',
                'province' => 'Jawa Tengah',
                'postal_code' => '50241',
                'credit_limit' => 10000000.00,
                'outstanding_balance' => 1000000.00,
                'customer_type' => 'wholesale',
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
