<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Data contoh untuk mencoba alur lelang.
     * Semua akun memakai password: password
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin ThriftLoop',
            'email' => 'admin@thriftloop.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $seller = User::create([
            'name' => 'Seller Demo',
            'email' => 'seller@thriftloop.test',
            'password' => 'password',
            'role' => 'seller',
        ]);

        // Rekening contoh untuk menerima transfer dari pemenang lelang
        $seller->forceFill([
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_name' => 'Seller Demo',
        ])->save();

        User::create([
            'name' => 'Nizar Satrio Indarto',
            'email' => 'buyer1@thriftloop.test',
            'password' => 'password',
            'role' => 'buyer',
        ]);

        User::create([
            'name' => 'Buyer Kedua',
            'email' => 'buyer2@thriftloop.test',
            'password' => 'password',
            'role' => 'buyer',
        ]);

        // Produk yang sudah lolos kurasi, siap dibuka lelangnya oleh seller
        $products = [
            ['title' => "Jaket Denim Levi's Vintage", 'base_price' => 150000, 'condition_percentage' => 92, 'size_detail' => 'L (LD 112 cm, P 68 cm)'],
            ['title' => 'Kemeja Flanel Uniqlo', 'base_price' => 80000, 'condition_percentage' => 88, 'size_detail' => 'M (LD 104 cm, P 72 cm)'],
        ];

        foreach ($products as $data) {
            $product = Product::create($data + [
                'seller_id' => $seller->id,
                'description' => 'Barang thrift pre-loved, sudah dicek kurator ThriftLoop.',
                'min_price' => $data['base_price'],
            ]);

            $product->forceFill(['status' => 'verified'])->save();
        }
    }
}
