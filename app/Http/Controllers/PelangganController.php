<?php
namespace App\Http\Controllers;
use app\Http\Controllers\PelangganController;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(): View
    {
        $pelanggan = Pelanggan::all(); // Mengambil semua data pelanggan
        return view('pelanggan.index', compact('pelanggan'));
    }
}