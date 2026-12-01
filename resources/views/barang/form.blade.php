@extends('layouts.app')
@section('title', $barang->exists ? 'Edit Barang' : 'Tambah Barang')
@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card p-4">
<h3>{{ $barang->exists ? 'Edit Barang' : 'Tambah Barang' }}</h3>
<form method="POST" enctype="multipart/form-data" action="{{ $barang->exists ? route('barang.update',$barang) : route('barang.store') }}">
    @csrf
    @if($barang->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input name="nama_barang" class="form-control" value="{{ old('nama_barang',$barang->nama_barang) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi',$barang->deskripsi) }}</textarea>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tarif per Hari (Rp)</label>
            <input type="number" min="1" name="tarif" class="form-control" value="{{ old('tarif',$barang->tarif) }}" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Stok Tersedia</label>
            <input type="number" min="0" name="stok" class="form-control" value="{{ old('stok',$barang->stok ?? 0) }}" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto Barang (jpg/png/webp, maks. 2 MB)</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
        @if($barang->foto)<small class="text-secondary">Foto saat ini: {{ $barang->foto }}</small>@endif
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div></div>
@endsection
