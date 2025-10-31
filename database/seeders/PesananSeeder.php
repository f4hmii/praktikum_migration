<?php


namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pesanan')->insert([
            [
                'tanggal_pesanan' => '2025-10-31',
                'pelanggan_id' => 1, // ID Pelanggan Budi Setiawan
                'total_harga' => 8000000.00,
                'status' => 'diproses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tanggal_pesanan' => '2025-10-30',
                'pelanggan_id' => 2, // ID Pelanggan Ani Rahmawati
                'total_harga' => 300000.00,
                'status' => 'selesai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}