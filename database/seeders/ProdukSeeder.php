<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('produk')->insert([
            [
                'nama' => 'Laptop Gaming A',
                'harga' => 8000000.00,
                'stok' => 10,
                'deskripsi' => 'Laptop untuk gaming dan desain grafis.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Mouse Wireless B',
                'harga' => 150000.00,
                'stok' => 50,
                'deskripsi' => 'Mouse ergonomis tanpa kabel.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}