<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function katalog(Request $request)
    {
        $barangs = Barang::query()
            ->when($request->q, fn ($query, $q) => $query->where('nama_barang', 'like', "%{$q}%"))
            ->latest()
            ->get();

        return view('katalog', compact('barangs'));
    }

    public function index() //menampilkan data awal (READ)
    {
        $barangs = Barang::latest()->get();
        return view('barang.index', compact('barangs'));
    }

    public function create() //menampilkan halaman tambah barang (CREATE)
    {
        return view('barang.form', ['barang' => new Barang()]);
    }

    public function store(Request $request) //untuk menyimpan data baru
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'tarif' => ['required', 'integer', 'min:1'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang) //menampilkan halaman barang yg mau di edit
    {
        return view('barang.form', compact('barang'));
    }

    public function update(Request $request, Barang $barang) //menyimpan perubahan data yg sudah di edit
    {
        $data = $request->validate([
            'nama_barang' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'tarif' => ['required', 'integer', 'min:1'],
            'stok' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($barang->foto) Storage::disk('public')->delete($barang->foto);
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang) //menghapus data
    {
        if ($barang->transaksis()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        if ($barang->foto) Storage::disk('public')->delete($barang->foto);
        $barang->delete();

        return back()->with('success', 'Barang berhasil dihapus.');
    }
}
