@extends('layouts.app')
@section('title', 'Laporan Transaksi')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Riwayat Transaksi</h3>
    <a href="{{ route('transaksi.create') }}" class="btn btn-success">+ Penyewaan Baru</a>
</div>
<div class="card p-3 mb-3">
    <form class="row g-2 align-items-end" method="GET">
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                <option value="disewa" @selected(request('status')==='disewa')>Disewa</option>
                <option value="dikembalikan" @selected(request('status')==='dikembalikan')>Dikembalikan</option>
            </select>
        </div>
        <div class="col-md-3"><label class="form-label">Dari Tanggal</label><input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}"></div>
        <div class="col-md-3"><label class="form-label">Sampai Tanggal</label><input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}"></div>
        <div class="col-md-3"><button class="btn btn-primary">Terapkan Filter</button> <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div>
<div class="card p-3 mb-3">
    <span class="text-secondary">Total Omzet Transaksi Selesai (seluruh periode)</span>
    <h3 class="text-success mb-0">Rp {{ number_format($omzet,0,',','.') }}</h3>
</div>
<div class="card p-3 table-responsive">
<table class="table table-hover align-middle mb-0">
<thead><tr><th>No</th><th>Penyewa</th><th>Barang</th><th>Jumlah</th><th>Durasi</th><th>Total</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($transaksis as $trx)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $trx->nama_penyewa }}</td>
    <td>{{ $trx->barang->nama_barang }}</td>
    <td>{{ $trx->jumlah }}</td>
    <td>{{ $trx->durasi }} hari</td>
    <td>Rp {{ number_format($trx->total_biaya,0,',','.') }}</td>
    <td>{{ $trx->tanggal_sewa->format('d-m-Y') }}</td>
    <td><span class="badge {{ $trx->status==='disewa' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($trx->status) }}</span></td>
    <td class="text-nowrap">
        <a href="{{ route('transaksi.nota',$trx) }}" class="btn btn-outline-primary btn-sm">Nota</a>
        @if($trx->status==='disewa')
        <form class="d-inline" method="POST" action="{{ route('transaksi.kembalikan',$trx) }}" onsubmit="return confirm('Konfirmasi barang sudah dikembalikan?')">
            @csrf @method('PATCH')
            <button class="btn btn-success btn-sm">Kembalikan</button>
        </form>
        @endif
    </td>
</tr>
@empty <tr><td colspan="9" class="text-center">Belum ada transaksi.</td></tr>
@endforelse
</tbody>
</table>
</div>
@endsection
