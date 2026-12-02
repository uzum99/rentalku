@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<h3>Tambah Barang</h3>

<div class="card p-4">

    <form action="{{ route('barang.store') }}" method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control"
                   value="{{ old('nama_barang') }}">
            @error('nama_barang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tarif Sewa</label>
            <input type="number" name="tarif" class="form-control"
                   value="{{ old('tarif') }}">
            @error('tarif')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control"
                   value="{{ old('stok') }}">
            @error('stok')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Foto Barang</label>
            <input type="file" name="foto" class="form-control">
            @error('foto')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>

        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
