<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetailPesananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('detail_pesanan')->insert([
            [
                'pesanan_id' => 1, // Pesanan Budi
                'produk_id' => 1, // Produk Laptop Gaming A
                'jumlah' => 1,
                'harga_satuan' => 8000000.00,
                'subtotal' => 8000000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pesanan_id' => 2, // Pesanan Ani
                'produk_id' => 2, // Produk Mouse Wireless B
                'jumlah' => 2,
                'harga_satuan' => 150000.00,
                'subtotal' => 300000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
