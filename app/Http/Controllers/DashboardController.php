<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBarang = Barang::count();
        $stokTersedia = Barang::sum('stok');
        $transaksiAktif = Transaksi::where('status', 'disewa')->count();
        $omzet = Transaksi::where('status', 'dikembalikan')->sum('total_biaya');

        return view('dashboard', compact('jumlahBarang', 'stokTersedia', 'transaksiAktif', 'omzet'));
    }
}
