<?php

namespace App\Http\Controllers;

use App\Models\Pesanan; // Impor Model Pesanan
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        // Mengambil semua data pesanan. Kita juga menggunakan with('pelanggan')
        // untuk mengambil data relasi pelanggan secara efisien.
        $pesanan = Pesanan::with('pelanggan')->get(); 
        
        // Mengirim data ke view pesanan.index
        return view('pesanan.index', compact('pesanan'));
    }
}