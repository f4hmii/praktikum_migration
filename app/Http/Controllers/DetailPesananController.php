<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan; // Impor Model DetailPesanan
use Illuminate\Http\Request;
use Illuminate\View\View;

class DetailPesananController extends Controller
{
    public function index(): View
    {
        // Mengambil semua data detail pesanan, termasuk relasi pesanan dan produk
        $detailPesanan = DetailPesanan::with(['pesanan', 'produk'])->get(); 
        
        // Mengirim data ke view detail_pesanan.index
        return view('detail_pesanan.index', compact('detailPesanan'));
    }
}