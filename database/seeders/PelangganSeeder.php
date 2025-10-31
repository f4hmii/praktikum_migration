<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pelanggan')->insert([
            [
                'nama' => 'Budi Setiawan',
                'alamat' => 'Jl. Merdeka No. 10',
                'email' => 'budi@mail.com',
                'no_telepon' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ani Rahmawati',
                'alamat' => 'Jl. Mawar No. 5',
                'email' => 'ani@mail.com',
                'no_telepon' => '0850987654321',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
