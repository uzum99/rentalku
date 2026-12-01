@extends('layouts.app')
@section('title', 'Nota Penyewaan')
@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card p-4">
    <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
        <div><h2 class="mb-0">RentalKu</h2><small class="text-secondary">Bukti Transaksi Penyewaan</small></div>
        <div class="text-end"><strong>NOTA #{{ str_pad($transaksi->id,5,'0',STR_PAD_LEFT) }}</strong><br><small>{{ $transaksi->created_at->format('d/m/Y H:i') }}</small></div>
    </div>
    <p><strong>Nama Penyewa:</strong> {{ $transaksi->nama_penyewa }}</p>
    <p><strong>Tanggal Sewa:</strong> {{ $transaksi->tanggal_sewa->format('d/m/Y') }}</p>
    <table class="table">
        <tr><th>Barang</th><td>{{ $transaksi->barang->nama_barang }}</td></tr>
        <tr><th>Tarif per Hari</th><td>Rp {{ number_format($transaksi->barang->tarif,0,',','.') }}</td></tr>
        <tr><th>Jumlah</th><td>{{ $transaksi->jumlah }} unit</td></tr>
        <tr><th>Durasi</th><td>{{ $transaksi->durasi }} hari</td></tr>
        <tr><th>Total Biaya</th><td class="fw-bold">Rp {{ number_format($transaksi->total_biaya,0,',','.') }}</td></tr>
        <tr><th>Status</th><td>{{ ucfirst($transaksi->status) }}</td></tr>
    </table>
    <p class="text-center mt-4">Terima kasih telah menggunakan layanan RentalKu.</p>
    <div class="no-print d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary">Cetak Nota</button>
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
</div></div>
@endsection
