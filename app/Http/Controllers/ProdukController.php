<?php

namespace App\Http\Controllers;

use App\Models\Produk; // Impor Model Produk
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(): View
    {
        // Mengambil semua data produk
        $produk = Produk::all(); 
        
        // Mengirim data ke view produk.index
        return view('produk.index', compact('produk'));
    }
}