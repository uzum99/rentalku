<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $transaksis = Transaksi::with('barang')
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->tanggal_mulai, fn ($q, $tanggal) => $q->whereDate('tanggal_sewa', '>=', $tanggal))
            ->when($request->tanggal_akhir, fn ($q, $tanggal) => $q->whereDate('tanggal_sewa', '<=', $tanggal))
            ->latest()
            ->get();

        $omzet = Transaksi::where('status', 'dikembalikan')->sum('total_biaya');

        return view('transaksi.index', compact('transaksis', 'omzet'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('transaksi.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => ['required', 'exists:barangs,id'],
            'nama_penyewa' => ['required', 'string', 'max:150'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'durasi' => ['required', 'integer', 'min:1'],
            'tanggal_sewa' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data) {
            $barang = Barang::whereKey($data['barang_id'])->lockForUpdate()->firstOrFail();

            if ($data['jumlah'] > $barang->stok) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok,
                ]);
            }

            $total = $barang->tarif * $data['jumlah'] * $data['durasi'];

            Transaksi::create([
                ...$data,
                'total_biaya' => $total,
                'status' => 'disewa',
            ]);

            $barang->decrement('stok', $data['jumlah']);
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function kembalikan(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            $trx = Transaksi::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();

            if ($trx->status === 'dikembalikan') {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi ini sudah dikembalikan.',
                ]);
            }

            $barang = Barang::whereKey($trx->barang_id)->lockForUpdate()->firstOrFail();
            $barang->increment('stok', $trx->jumlah);

            $trx->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);
        });

        return back()->with('success', 'Barang berhasil dikembalikan dan stok telah diperbarui.');
    }

    public function nota(Transaksi $transaksi)
    {
        $transaksi->load('barang');
        return view('transaksi.nota', compact('transaksi'));
    }
}
