<?php

namespace Database\Seeders; 
use Illuminate\Database\Seeder;
use Database\Seeders\PelangganSeeder;
use Database\Seeders\ProdukSeeder;
use Database\Seeders\PesananSeeder;
use Database\Seeders\DetailPesananSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PelangganSeeder::class,
            ProdukSeeder::class,
            PesananSeeder::class,
            DetailPesananSeeder::class,
        ]);
    }
}