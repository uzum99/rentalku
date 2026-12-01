@extends('layouts.app')
@section('title', 'Dashboard - RentalKu')
@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3">
    @foreach([
        ['Jumlah Jenis Barang', $jumlahBarang],
        ['Total Stok Tersedia', $stokTersedia],
        ['Transaksi Aktif', $transaksiAktif],
        ['Omzet Selesai', 'Rp '.number_format($omzet,0,',','.')]
    ] as $item)
    <div class="col-md-6 col-xl-3">
        <div class="card p-3 h-100">
            <div class="text-secondary">{{ $item[0] }}</div>
            <h3 class="mt-2 mb-0">{{ $item[1] }}</h3>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('barang.create') }}" class="btn btn-primary">+ Tambah Barang</a>
    <a href="{{ route('transaksi.create') }}" class="btn btn-success">+ Transaksi Sewa</a>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary">Lihat Laporan</a>
</div>
@endsection
