@extends('layouts.app')
@section('title', 'Transaksi Sewa')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card p-4">
<h3>Transaksi Penyewaan</h3>
<form method="POST" action="{{ route('transaksi.store') }}" id="formSewa">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nama Penyewa</label>
        <input name="nama_penyewa" class="form-control" value="{{ old('nama_penyewa') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Barang</label>
        <select name="barang_id" id="barang_id" class="form-select" required>
            <option value="">-- Pilih Barang --</option>
            @foreach($barangs as $barang)
                <option value="{{ $barang->id }}" data-tarif="{{ $barang->tarif }}" data-stok="{{ $barang->stok }}">
                    {{ $barang->nama_barang }} | Rp {{ number_format($barang->tarif,0,',','.') }}/hari | stok {{ $barang->stok }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Jumlah Unit</label>
            <input type="number" min="1" name="jumlah" id="jumlah" class="form-control" value="1" required>
            <small id="infoStok" class="text-secondary"></small>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Durasi (Hari)</label>
            <input type="number" min="1" name="durasi" id="durasi" class="form-control" value="1" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal Sewa</label>
        <input type="date" name="tanggal_sewa" class="form-control" value="{{ old('tanggal_sewa',date('Y-m-d')) }}" required>
    </div>
    <div class="alert alert-primary">
        <div>Estimasi Total Biaya</div>
        <h3 id="total">Rp 0</h3>
        <small>Tarif x jumlah unit x durasi hari</small>
    </div>
    <button class="btn btn-success">Simpan Transaksi</button>
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div></div>
@endsection
@push('scripts')
<script>
const barang = document.getElementById('barang_id');
const jumlah = document.getElementById('jumlah');
const durasi = document.getElementById('durasi');
const total = document.getElementById('total');
const infoStok = document.getElementById('infoStok');

function hitung() {
    const option = barang.options[barang.selectedIndex];
    const tarif = Number(option?.dataset.tarif || 0);
    const stok = Number(option?.dataset.stok || 0);
    const j = Number(jumlah.value || 0);
    const d = Number(durasi.value || 0);
    total.textContent = 'Rp ' + (tarif * j * d).toLocaleString('id-ID');
    infoStok.textContent = barang.value ? 'Stok tersedia: ' + stok : '';
    jumlah.max = stok || '';
}
[barang, jumlah, durasi].forEach(el => el.addEventListener('input', hitung));
hitung();
</script>
@endpush
