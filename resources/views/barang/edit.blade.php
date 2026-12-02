
@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<h3>Edit Barang</h3>

<div class="card p-4">

    <form action="{{ route('barang.update', $barang->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control"
                   value="{{ old('nama_barang', $barang->nama_barang) }}">
            @error('nama_barang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tarif Sewa</label>
            <input type="number" name="tarif" class="form-control"
                   value="{{ old('tarif', $barang->tarif) }}">
            @error('tarif')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control"
                   value="{{ old('stok', $barang->stok) }}">
            @error('stok')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label>Foto Barang Saat Ini</label><br>

            @if ($barang->foto)
                <img src="{{ asset('storage/' . $barang->foto) }}"
                     width="100" class="mb-2">
            @else
                <p>Belum ada foto.</p>
            @endif

            <input type="file" name="foto" class="form-control">
            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti foto.
            </small>

            @error('foto')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>

        <a href="{{ route('barang.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
