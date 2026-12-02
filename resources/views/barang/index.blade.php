@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')

<h3>Data Barang</h3>

<a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">
    + Tambah Barang
</a>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Barang</th>
            <th>Tarif</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($barangs as $barang)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>
                    @if ($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}"
                             width="70" height="60"
                             style="object-fit: cover;">
                    @else
                        Tidak ada foto
                    @endif
                </td>

                <td>{{ $barang->nama_barang }}</td>
                <td>Rp{{ number_format($barang->tarif, 0, ',', '.') }}</td>
                <td>{{ $barang->stok }}</td>

                <td>
                    <a href="{{ route('barang.edit', $barang->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('barang.destroy', $barang->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus barang?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">
                    Belum ada data barang.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
